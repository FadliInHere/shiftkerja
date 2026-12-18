<?php
require '../config/koneksi.php';
wajib_admin();

$judul_halaman = 'Laporan';
$awal = $_GET['awal'] ?? date('Y-m-01');
$akhir = $_GET['akhir'] ?? date('Y-m-t');

$sqlLaporan = "SELECT
                 p.nama,
                 COUNT(CASE WHEN j.status = 'Terjadwal' THEN 1 END) AS total_kerja,
                 COUNT(CASE WHEN j.status = 'Libur' THEN 1 END) AS total_libur
               FROM petugas p
               LEFT JOIN jadwal j
                 ON j.petugas_id = p.id
                AND j.tanggal BETWEEN ? AND ?
               GROUP BY p.id
               ORDER BY p.nama";
$stmt = $pdo->prepare($sqlLaporan);
$stmt->execute([$awal, $akhir]);
$rows = $stmt->fetchAll();

include '../includes/layout_top.php';
?>
<div class="card">
  <div class="card-header">
    <h3 class="card-title">Rekapitulasi Shift Petugas</h3>
    <button onclick="window.print()" class="btn btn-outline-primary btn-sm float-end">Cetak</button>
  </div>
  <div class="card-body">
    <form class="row g-2 mb-3">
      <div class="col-md-3">
        <label>Dari</label>
        <input type="date" name="awal" class="form-control" value="<?= e($awal) ?>">
      </div>
      <div class="col-md-3">
        <label>Sampai</label>
        <input type="date" name="akhir" class="form-control" value="<?= e($akhir) ?>">
      </div>
      <div class="col-auto align-self-end">
        <button class="btn btn-secondary">Tampilkan</button>
      </div>
    </form>

    <table class="table table-bordered">
      <tr>
        <th>No</th>
        <th>Nama Petugas</th>
        <th>Total Hari Kerja</th>
        <th>Total Hari Libur</th>
      </tr>
      <?php foreach ($rows as $index => $row): ?>
        <tr>
          <td><?= $index + 1 ?></td>
          <td><?= e($row['nama']) ?></td>
          <td><?= (int)$row['total_kerja'] ?></td>
          <td><?= (int)$row['total_libur'] ?></td>
        </tr>
      <?php endforeach; ?>
    </table>

    <small class="text-muted">Periode <?= e($awal) ?> sampai <?= e($akhir) ?></small>
  </div>
</div>
<?php include '../includes/footer.php'; ?>