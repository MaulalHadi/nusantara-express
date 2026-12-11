<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Ongkir extends CI_Controller {
    public function __construct()
    {
        parent::__construct();
        $this->load->library('biteship');
        $this->config->load('biteship', TRUE);
    }

    public function index()
    {
        $data['couriers'] = $this->config->item('biteship_couriers', 'biteship');
        $this->load->view('layout/header', array('title' => 'Cek Ongkir'));
        $this->load->view('ongkir/index', $data);
        $this->load->view('layout/footer');
    }

    /** Endpoint AJAX (POST) -> JSON */
    public function cek()
    {
        if ( ! $this->input->is_ajax_request() || $this->input->method() !== 'post') {
            return $this->_json(array('ok' => FALSE, 'message' => 'Akses ditolak.'), 403);
        }
        $this->form_validation->set_rules('kodepos_asal', 'Kode pos asal', 'required|numeric|exact_length[5]');
        $this->form_validation->set_rules('kodepos_tujuan', 'Kode pos tujuan', 'required|numeric|exact_length[5]');
        $this->form_validation->set_rules('berat', 'Berat', 'required|integer|greater_than[0]');
        $this->form_validation->set_rules('kurir[]', 'Kurir', 'required');

        if ($this->form_validation->run() === FALSE) {
            return $this->_json(array('ok' => FALSE, 'message' => trim(strip_tags(validation_errors(' ', ' ')))), 422);
        }
        $allowed = array_keys($this->config->item('biteship_couriers', 'biteship'));
        $kurir = array_values(array_intersect($allowed, (array) $this->input->post('kurir', TRUE)));

        $res = $this->biteship->cek_tarif(
            $this->input->post('kodepos_asal', TRUE),
            $this->input->post('kodepos_tujuan', TRUE),
            $this->input->post('berat', TRUE),
            $kurir
        );
        $this->_json($res, $res['ok'] ? 200 : 502);
    }

    private function _json($data, $code = 200)
    {
        $this->output->set_status_header($code)
            ->set_content_type('application/json', 'utf-8')
            ->set_output(json_encode($data));
    }
}
