<?php
require '../config/koneksi.php';
wajib_admin();

$judul_halaman = 'Pengajuan Tukar Shift';

$sqlPengajuan = "SELECT
                   t.*,
                   j.tanggal,
                   asal.nama AS nama_asal,
                   p.nama AS pengganti,
                   s.nama_shift
                 FROM tukar_shift t
                 JOIN jadwal j ON j.id = t.jadwal_id
                 JOIN petugas asal ON asal.id = t.petugas_asal_id
                 JOIN petugas p ON p.id = t.petugas_pengganti_id
                 LEFT JOIN shifts s ON s.id = j.shift_id
                 ORDER BY t.id DESC";
$rows = $pdo->query($sqlPengajuan)->fetchAll();

include '../includes/layout_top.php';
?>
<div class="card">
  <div class="card-header">
    <h3 class="card-title">Daftar Pengajuan</h3>
    <a href="tambah.php" class="btn btn-primary btn-sm float-end">Buat Pengajuan</a>
  </div>
  <div class="card-body table-responsive">
    <table class="table table-bordered">
      <tr>
        <th>Tanggal</th>
        <th>Petugas Asal</th>
        <th>Pengganti</th>
        <th>Shift</th>
        <th>Alasan</th>
        <th>Status</th>
        <th>Proses</th>
      </tr>
      <?php foreach ($rows as $row): ?>
        <?php
        $pengajuanId = (int)$row['id'];
        $isMenunggu = ($row['status'] ?? '') === 'Menunggu';
        ?>
        <tr>
          <td><?= e($row['tanggal']) ?></td>
          <td><?= e($row['nama_asal']) ?></td>
          <td><?= e($row['pengganti']) ?></td>
          <td><?= e($row['nama_shift']) ?></td>
          <td><?= e($row['alasan']) ?></td>
          <td><?= e($row['status']) ?></td>
          <td>
            <?php if ($isMenunggu): ?>
              <form method="post" action="proses.php" class="d-flex gap-1">
                <?= csrf() ?>
                <input type="hidden" name="id" value="<?= $pengajuanId ?>">
                <button name="status" value="Disetujui" class="btn btn-success btn-sm">Setujui</button>
                <button name="status" value="Ditolak" class="btn btn-danger btn-sm">Tolak</button>
              </form>
            <?php else: ?>
              -
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
    </table>
  </div>
</div>
<?php include '../includes/footer.php'; ?>