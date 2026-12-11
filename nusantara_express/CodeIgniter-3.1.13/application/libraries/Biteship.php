<?php defined('BASEPATH') OR exit('No direct script access allowed');

/** Dedicated library pemanggil REST API Biteship via cURL. */
class Biteship {
    private $key, $base, $timeout;

    public function __construct()
    {
        $ci =& get_instance();
        $ci->config->load('biteship', TRUE);
        $c = $ci->config->item('biteship');
        $this->key     = $c['biteship_api_key'];
        $this->base    = $c['biteship_base_url'];
        $this->timeout = $c['biteship_timeout'];
    }

    /** @return array ['ok'=>bool, 'message'=>string, 'data'=>array] */
    public function cek_tarif($kodepos_asal, $kodepos_tujuan, $berat, array $kurir)
    {
        if ($this->key === '') {
            return $this->fail('API Key Biteship belum dikonfigurasi.');
        }
        $payload = array(
            'origin_postal_code'      => (int) $kodepos_asal,
            'destination_postal_code' => (int) $kodepos_tujuan,
            'couriers'                => implode(',', $kurir),
            'items'                   => array(array(
                'name' => 'Paket', 'value' => 10000, 'weight' => (int) $berat, 'quantity' => 1
            )),
        );

        $ch = curl_init($this->base.'rates/couriers');
        curl_setopt_array($ch, array(
            CURLOPT_POST           => TRUE,
            CURLOPT_POSTFIELDS     => json_encode($payload),
            CURLOPT_RETURNTRANSFER => TRUE,
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_TIMEOUT        => $this->timeout,
            CURLOPT_SSL_VERIFYPEER => TRUE,
            CURLOPT_HTTPHEADER     => array(
                'Content-Type: application/json',
                'Authorization: '.$this->key,
            ),
        ));
        $body  = curl_exec($ch);
        $errno = curl_errno($ch);
        $http  = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($errno !== 0) {   // timeout / DNS / tidak ada internet
            log_message('error', 'Biteship cURL error #'.$errno);
            return $this->fail('Tidak dapat terhubung ke Biteship. Periksa koneksi internet Anda.');
        }
        $json = json_decode($body, TRUE);
        if (json_last_error() !== JSON_ERROR_NONE) {
            return $this->fail('Respons Biteship tidak valid (HTTP '.$http.').');
        }
        if (in_array($http, array(401, 403), TRUE)) {
            return $this->fail('API Key Biteship tidak valid atau tidak berwenang.');
        }
        if ($http >= 400 || empty($json['success'])) {
            $msg = isset($json['error']) ? $json['error'] : 'Permintaan ditolak (HTTP '.$http.').';
            return $this->fail('Biteship: '.$msg);
        }

        $out = array();
        foreach ((isset($json['pricing']) ? $json['pricing'] : array()) as $p) {
            $out[] = array(
                'kurir'    => strtoupper($p['courier_name']),
                'kode'     => $p['courier_code'],
                'layanan'  => $p['courier_service_name'],
                'tarif'    => (int) $p['price'],
                'estimasi' => isset($p['shipment_duration_range'])
                    ? $p['shipment_duration_range'].' '.$p['shipment_duration_unit']
                    : (isset($p['duration']) ? $p['duration'] : '-'),
            );
        }
        usort($out, function ($a, $b) { return $a['tarif'] - $b['tarif']; });
        return array('ok' => TRUE, 'message' => count($out) ? 'OK' : 'Tidak ada layanan tersedia untuk rute ini.', 'data' => $out);
    }

    private function fail($msg)
    {
        return array('ok' => FALSE, 'message' => $msg, 'data' => array());
    }
}
