<?php defined('BASEPATH') OR exit('No direct script access allowed');

/** Controller hanya mengatur alur: tidak ada SQL / Active Record di sini. */
class Paket extends CI_Controller {
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Paket_model');
    }

    public function index()
    {
        $this->_render('paket/index', 'Data Paket', array('pakets' => $this->Paket_model->get_all()));
    }

    public function create()
    {
        $this->_rules_create();
        if ($this->form_validation->run() === FALSE) {
            $prefill = $this->input->get(NULL, TRUE) ?: array();   // dari halaman Cek Ongkir
            return $this->_render('paket/create', 'Tambah Paket', array('prefill' => $prefill));
        }
        $resi = trim((string) $this->input->post('no_resi', TRUE));
        $this->Paket_model->insert(array(
            'no_resi'        => $resi !== '' ? $resi : $this->Paket_model->generate_resi(),
            'nama_pengirim'  => $this->input->post('nama_pengirim', TRUE),
            'nama_penerima'  => $this->input->post('nama_penerima', TRUE),
            'kota_asal'      => $this->input->post('kota_asal', TRUE),
            'kodepos_asal'   => $this->input->post('kodepos_asal', TRUE),
            'kota_tujuan'    => $this->input->post('kota_tujuan', TRUE),
            'kodepos_tujuan' => $this->input->post('kodepos_tujuan', TRUE),
            'berat'          => (int) $this->input->post('berat'),
            'kurir'          => $this->input->post('kurir', TRUE),
            'layanan'        => $this->input->post('layanan', TRUE),
            'tarif'          => (int) $this->input->post('tarif'),
            'estimasi'       => $this->input->post('estimasi', TRUE),
            'status'         => 'Pending',
        ));
        $this->session->set_flashdata('ok', 'Paket berhasil disimpan.');
        redirect('paket');
    }

    public function edit($id = 0)
    {
        $paket = $this->Paket_model->get($id);
        if ( ! $paket) show_404();

        $this->form_validation->set_rules('nama_penerima', 'Nama penerima', 'required|trim|max_length[100]|xss_clean');
        $this->form_validation->set_rules('kota_tujuan', 'Kota tujuan', 'required|trim|max_length[100]|xss_clean');
        $this->form_validation->set_rules('kodepos_tujuan', 'Kode pos tujuan', 'required|numeric|exact_length[5]');
        $this->form_validation->set_rules('status', 'Status', 'required|in_list['.implode(',', Paket_model::$status).']');

        if ($this->form_validation->run() === FALSE) {
            return $this->_render('paket/edit', 'Ubah Paket', array('paket' => $paket));
        }
        $this->Paket_model->update($id, array(
            'nama_penerima'  => $this->input->post('nama_penerima', TRUE),
            'kota_tujuan'    => $this->input->post('kota_tujuan', TRUE),
            'kodepos_tujuan' => $this->input->post('kodepos_tujuan', TRUE),
            'status'         => $this->input->post('status', TRUE),
        ));
        $this->session->set_flashdata('ok', 'Paket berhasil diperbarui.');
        redirect('paket');
    }

    /** Hanya POST (dilindungi CSRF); dialog konfirmasi ada di view. */
    public function delete($id = 0)
    {
        if ($this->input->method() !== 'post') show_error('Metode tidak diizinkan.', 405);
        if ($this->Paket_model->get($id)) {
            $this->Paket_model->delete($id);
            $this->session->set_flashdata('ok', 'Paket dihapus.');
        }
        redirect('paket');
    }

    private function _rules_create()
    {
        $v = $this->form_validation;
        $v->set_rules('no_resi', 'No Resi', 'trim|alpha_dash|max_length[30]|is_unique[pakets.no_resi]|xss_clean');
        $v->set_rules('nama_pengirim', 'Nama pengirim', 'required|trim|max_length[100]|xss_clean');
        $v->set_rules('nama_penerima', 'Nama penerima', 'required|trim|max_length[100]|xss_clean');
        $v->set_rules('kota_asal', 'Kota asal', 'required|trim|max_length[100]|xss_clean');
        $v->set_rules('kodepos_asal', 'Kode pos asal', 'required|numeric|exact_length[5]');
        $v->set_rules('kota_tujuan', 'Kota tujuan', 'required|trim|max_length[100]|xss_clean');
        $v->set_rules('kodepos_tujuan', 'Kode pos tujuan', 'required|numeric|exact_length[5]');
        $v->set_rules('berat', 'Berat', 'required|integer|greater_than[0]');
        $v->set_rules('kurir', 'Kurir', 'required|max_length[50]|xss_clean');
        $v->set_rules('layanan', 'Layanan', 'required|max_length[50]|xss_clean');
        $v->set_rules('tarif', 'Tarif', 'required|integer|greater_than_equal_to[0]');
        $v->set_rules('estimasi', 'Estimasi', 'max_length[50]|xss_clean');
    }

    private function _render($view, $title, $data = array())
    {
        $this->load->view('layout/header', array('title' => $title));
        $this->load->view($view, $data);
        $this->load->view('layout/footer');
    }
}
