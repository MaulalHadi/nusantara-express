<h4 class="mb-3">Daftar Paket</h4>
<div class="table-responsive"><table class="table table-striped table-bordered bg-white align-middle">
<thead class="table-dark"><tr><th>No Resi</th><th>Pengirim</th><th>Penerima</th><th>Rute</th><th>Berat</th><th>Kurir</th><th>Tarif</th><th>Status</th><th>Aksi</th></tr></thead>
<tbody>
<?php if (empty($pakets)): ?><tr><td colspan="9" class="text-center text-muted">Belum ada data.</td></tr><?php endif; ?>
<?php $badge = array('Pending' => 'secondary', 'Diproses' => 'warning', 'Selesai' => 'success');
foreach ($pakets as $p): ?>
<tr>
  <td><?= html_escape($p['no_resi']) ?></td>
  <td><?= html_escape($p['nama_pengirim']) ?></td>
  <td><?= html_escape($p['nama_penerima']) ?></td>
  <td><?= html_escape($p['kota_asal']) ?> &rarr; <?= html_escape($p['kota_tujuan']) ?></td>
  <td><?= number_format($p['berat']) ?> g</td>
  <td><?= html_escape($p['kurir'].' '.$p['layanan']) ?></td>
  <td>Rp <?= number_format($p['tarif'], 0, ',', '.') ?></td>
  <td><span class="badge text-bg-<?= $badge[$p['status']] ?>"><?= html_escape($p['status']) ?></span></td>
  <td class="text-nowrap">
    <a class="btn btn-sm btn-primary" href="<?= site_url('paket/edit/'.$p['id']) ?>">Ubah</a>
    <?= form_open('paket/delete/'.$p['id'], array('class' => 'd-inline', 'onsubmit' => "return confirm('Hapus paket ".html_escape($p['no_resi'])."? Tindakan ini tidak dapat dibatalkan.');")) ?>
      <button class="btn btn-sm btn-danger">Hapus</button>
    <?= form_close() ?>
  </td>
</tr>
<?php endforeach; ?>
</tbody></table></div>
