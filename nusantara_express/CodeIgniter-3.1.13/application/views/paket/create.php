<?php
$f = function ($k, $d = '') use ($prefill) { return set_value($k, isset($prefill[$k]) ? $prefill[$k] : $d); };
$in = function ($k, $label, $type = 'text', $extra = '') use ($f) {
  echo '<div class="col-md-6"><label class="form-label">'.$label.'</label>'
     . '<input type="'.$type.'" name="'.$k.'" value="'.html_escape($f($k)).'" class="form-control" '.$extra.'>'
     . form_error($k, '<div class="text-danger small">', '</div>').'</div>';
};
?>
<h4 class="mb-3">Tambah Paket</h4>
<div class="alert alert-info py-2">Belum tahu tarif? <a href="<?= site_url('ongkir') ?>">Cek ongkir dulu</a>, lalu pilih layanan untuk mengisi form ini otomatis.</div>
<?= form_open('paket/create', array('class' => 'row g-3 bg-white p-3 border rounded')) ?>
<?php
$in('no_resi', 'No Resi (kosongkan = otomatis)');
$in('nama_pengirim', 'Nama Pengirim');
$in('nama_penerima', 'Nama Penerima');
$in('berat', 'Berat (gram)', 'number', 'min="1"');
$in('kota_asal', 'Kota/Alamat Asal');
$in('kodepos_asal', 'Kode Pos Asal', 'text', 'maxlength="5"');
$in('kota_tujuan', 'Kota/Alamat Tujuan');
$in('kodepos_tujuan', 'Kode Pos Tujuan', 'text', 'maxlength="5"');
$in('kurir', 'Kurir');
$in('layanan', 'Layanan');
$in('tarif', 'Tarif (Rp)', 'number', 'min="0"');
$in('estimasi', 'Estimasi');
?>
<div class="col-12"><button class="btn btn-danger">Simpan</button> <a class="btn btn-outline-secondary" href="<?= site_url('paket') ?>">Batal</a></div>
<?= form_close() ?>
