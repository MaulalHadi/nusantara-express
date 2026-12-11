<h4 class="mb-3">Ubah Paket <?= html_escape($paket['no_resi']) ?></h4>
<?= form_open('paket/edit/'.$paket['id'], array('class' => 'row g-3 bg-white p-3 border rounded')) ?>
<div class="col-md-6"><label class="form-label">Nama Penerima</label>
  <input name="nama_penerima" class="form-control" value="<?= html_escape(set_value('nama_penerima', $paket['nama_penerima'])) ?>">
  <?= form_error('nama_penerima', '<div class="text-danger small">', '</div>') ?></div>
<div class="col-md-6"><label class="form-label">Status</label>
  <select name="status" class="form-select">
  <?php foreach (Paket_model::$status as $s): ?>
    <option <?= set_select('status', $s, $s === $paket['status']) ?>><?= $s ?></option>
  <?php endforeach; ?></select>
  <?= form_error('status', '<div class="text-danger small">', '</div>') ?></div>
<div class="col-md-6"><label class="form-label">Kota/Alamat Tujuan</label>
  <input name="kota_tujuan" class="form-control" value="<?= html_escape(set_value('kota_tujuan', $paket['kota_tujuan'])) ?>">
  <?= form_error('kota_tujuan', '<div class="text-danger small">', '</div>') ?></div>
<div class="col-md-6"><label class="form-label">Kode Pos Tujuan</label>
  <input name="kodepos_tujuan" maxlength="5" class="form-control" value="<?= html_escape(set_value('kodepos_tujuan', $paket['kodepos_tujuan'])) ?>">
  <?= form_error('kodepos_tujuan', '<div class="text-danger small">', '</div>') ?></div>
<div class="col-12"><button class="btn btn-danger">Perbarui</button> <a class="btn btn-outline-secondary" href="<?= site_url('paket') ?>">Batal</a></div>
<?= form_close() ?>
