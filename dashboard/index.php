<?php
require '../config/koneksi.php';
wajib_admin();

$judul_halaman = 'Dashboard';

$aktif = (int)$pdo->query("SELECT COUNT(*) FROM petugas WHERE status = 'Aktif'")->fetchColumn();
$hari = (int)$pdo->query("SELECT COUNT(*) FROM jadwal WHERE tanggal = CURDATE() AND status = 'Terjadwal'")->fetchColumn();
$pending = (int)$pdo->query("SELECT COUNT(*) FROM tukar_shift WHERE status = 'Menunggu'")->fetchColumn();

$sqlTerbaru = "SELECT j.tanggal, j.status, p.nama, s.nama_shift, s.jam_mulai, s.jam_selesai
               FROM jadwal j
               JOIN petugas p ON p.id = j.petugas_id
               LEFT JOIN shifts s ON s.id = j.shift_id
               ORDER BY j.tanggal DESC, j.id DESC
               LIMIT 8";
$terbaru = $pdo->query($sqlTerbaru)->fetchAll();

include '../includes/layout_top.php';
?>
<div class="row">
  <div class="col-lg-4">
    <div class="small-box text-bg-primary">
      <div class="inner">
        <h3><?= $aktif ?></h3>
        <p>Petugas Aktif</p>
      </div>
      <i class="small-box-icon bi bi-people"></i>
      <a href="../petugas/index.php" class="small-box-footer link-light">Kelola petugas</a>
    </div>
  </div>
  <div class="col-lg-4">
    <div class="small-box text-bg-success">
      <div class="inner">
        <h3><?= $hari ?></h3>
        <p>Petugas Bertugas Hari Ini</p>
      </div>
      <i class="small-box-icon bi bi-calendar-check"></i>
      <a href="../jadwal/index.php" class="small-box-footer link-light">Lihat jadwal</a>
    </div>
  </div>
  <div class="col-lg-4">
    <div class="small-box text-bg-warning">
      <div class="inner">
        <h3><?= $pending ?></h3>
        <p>Tukar Shift Menunggu</p>
      </div>
      <i class="small-box-icon bi bi-arrow-left-right"></i>
      <a href="../tukar_shift/index.php" class="small-box-footer link-dark">Periksa pengajuan</a>
    </div>
  </div>
</div>

<div class="card">
  <div class="card-header">
    <h3 class="card-title">Jadwal Terbaru</h3>
  </div>
  <div class="card-body table-responsive">
    <table class="table table-striped">
      <tr>
        <th>Tanggal</th>
        <th>Petugas</th>
        <th>Shift</th>
        <th>Jam</th>
        <th>Status</th>
      </tr>
      <?php foreach ($terbaru as $row): ?>
        <?php
        $shiftLabel = $row['status'] === 'Libur' ? 'Libur' : $row['nama_shift'];
        $jamLabel = '-';
        if ($row['jam_mulai']) {
            $jamLabel = substr($row['jam_mulai'], 0, 5) . ' - ' . substr($row['jam_selesai'], 0, 5);
        }
        ?>
        <tr>
          <td><?= e($row['tanggal']) ?></td>
          <td><?= e($row['nama']) ?></td>
          <td><?= e($shiftLabel) ?></td>
          <td><?= e($jamLabel) ?></td>
          <td><?= e($row['status']) ?></td>
        </tr>
      <?php endforeach; ?>
    </table>
  </div>
</div>
<?php include '../includes/footer.php'; ?>