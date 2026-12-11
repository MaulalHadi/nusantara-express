<h4 class="mb-3">Cek Ongkos Kirim (Biteship)</h4>
<?= form_open('ongkir/cek', array('id' => 'frm', 'class' => 'row g-3 bg-white p-3 border rounded')) ?>
  <div class="col-md-4"><label class="form-label">Kode Pos Asal</label><input name="kodepos_asal" maxlength="5" class="form-control" required></div>
  <div class="col-md-4"><label class="form-label">Kode Pos Tujuan</label><input name="kodepos_tujuan" maxlength="5" class="form-control" required></div>
  <div class="col-md-4"><label class="form-label">Berat (gram)</label><input type="number" min="1" name="berat" class="form-control" required></div>
  <div class="col-12"><label class="form-label d-block">Kurir</label>
  <?php foreach ($couriers as $code => $name): ?>
    <div class="form-check form-check-inline"><input class="form-check-input" type="checkbox" name="kurir[]" value="<?= html_escape($code) ?>" id="k<?= html_escape($code) ?>" checked>
    <label class="form-check-label" for="k<?= html_escape($code) ?>"><?= html_escape($name) ?></label></div>
  <?php endforeach; ?></div>
  <div class="col-12"><button class="btn btn-danger" id="btn">Cek Tarif</button></div>
<?= form_close() ?>

<div id="msg" class="mt-3"></div>
<table class="table table-bordered bg-white mt-2 d-none" id="tbl">
  <thead class="table-dark"><tr><th>Kurir</th><th>Layanan</th><th>Tarif</th><th>Estimasi</th><th></th></tr></thead><tbody></tbody>
</table>

<script>
const frm = document.getElementById('frm'), msg = document.getElementById('msg'),
      tbl = document.getElementById('tbl'), btn = document.getElementById('btn');
const esc = s => String(s).replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
const rupiah = n => 'Rp ' + Number(n).toLocaleString('id-ID');

frm.addEventListener('submit', async e => {
  e.preventDefault();
  btn.disabled = true; btn.textContent = 'Memeriksa...'; msg.innerHTML = ''; tbl.classList.add('d-none');
  try {
    const r = await fetch(frm.action, { method: 'POST', body: new FormData(frm), headers: {'X-Requested-With': 'XMLHttpRequest'} });
    const j = await r.json();
    if (!j.ok) { msg.innerHTML = '<div class="alert alert-danger">' + esc(j.message) + '</div>'; return; }
    if (!j.data.length) { msg.innerHTML = '<div class="alert alert-warning">' + esc(j.message) + '</div>'; return; }
    const tb = tbl.querySelector('tbody'); tb.innerHTML = '';
    j.data.forEach(d => {
      const q = new URLSearchParams({
        kodepos_asal: frm.kodepos_asal.value, kodepos_tujuan: frm.kodepos_tujuan.value, berat: frm.berat.value,
        kurir: d.kurir, layanan: d.layanan, tarif: d.tarif, estimasi: d.estimasi
      });
      tb.insertAdjacentHTML('beforeend',
        '<tr><td>' + esc(d.kurir) + '</td><td>' + esc(d.layanan) + '</td><td>' + rupiah(d.tarif) + '</td><td>' + esc(d.estimasi) +
        '</td><td><a class="btn btn-sm btn-success" href="<?= site_url('paket/create') ?>?' + esc(q.toString()) + '">Pilih &amp; buat paket</a></td></tr>');
    });
    tbl.classList.remove('d-none');
  } catch (err) {
    msg.innerHTML = '<div class="alert alert-danger">Koneksi bermasalah. Coba lagi.</div>';
  } finally { btn.disabled = false; btn.textContent = 'Cek Tarif'; }
});
</script>
