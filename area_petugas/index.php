<?php
require '../config/koneksi.php';
wajib_petugas();

$judul_halaman = 'Dashboard Petugas';
$userId = (int)$_SESSION['user_id'];

$stmt = $pdo->prepare("SELECT COUNT(*) FROM jadwal WHERE petugas_id=? AND tanggal>=CURDATE() AND status='Terjadwal'");
$stmt->execute([$userId]);
$mendatang = (int)$stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT COUNT(*) FROM tukar_shift t WHERE t.petugas_asal_id=? AND t.status='Menunggu'");
$stmt->execute([$userId]);
$pending = (int)$stmt->fetchColumn();

$sql = "SELECT j.tanggal, j.status, s.nama_shift, s.jam_mulai, s.jam_selesai
        FROM jadwal j
        LEFT JOIN shifts s ON s.id = j.shift_id
        WHERE j.petugas_id = ?
        ORDER BY j.tanggal DESC
        LIMIT 8";
$stmt = $pdo->prepare($sql);
$stmt->execute([$userId]);
$rows = $stmt->fetchAll();

include '../includes/layout_top.php';
?>
<div class="row">
  <div class="col-md-6">
    <div class="small-box text-bg-primary">
      <div class="inner">
        <h3><?= $mendatang ?></h3>
        <p>Jadwal Kerja Mendatang</p>
      </div>
      <i class="small-box-icon bi bi-calendar-check"></i>
    </div>
  </div>
  <div class="col-md-6">
    <div class="small-box text-bg-warning">
      <div class="inner">
        <h3><?= $pending ?></h3>
        <p>Pengajuan Menunggu</p>
      </div>
      <i class="small-box-icon bi bi-arrow-left-right"></i>
    </div>
  </div>
</div>

<div class="card">
  <div class="card-header">
    <h3 class="card-title">Jadwal Terakhir</h3>
    <a href="jadwal.php" class="btn btn-primary btn-sm float-end">Lihat semua jadwal</a>
  </div>
  <div class="card-body table-responsive">
    <table class="table table-striped">
      <tr>
        <th>Tanggal</th>
        <th>Shift</th>
        <th>Jam</th>
        <th>Status</th>
      </tr>
      <?php foreach ($rows as $row): ?>
        <?php
        $shiftLabel = $row['status'] === 'Libur' ? 'Libur' : ($row['nama_shift'] ?? '-');
        $jamLabel = '-';
        if ($row['jam_mulai']) {
            $jamLabel = substr($row['jam_mulai'], 0, 5) . ' - ' . substr($row['jam_selesai'], 0, 5);
        }
        ?>
        <tr>
          <td><?= e($row['tanggal']) ?></td>
          <td><?= e($shiftLabel) ?></td>
          <td><?= e($jamLabel) ?></td>
          <td><?= e($row['status']) ?></td>
        </tr>
      <?php endforeach; ?>
    </table>
  </div>
</div>
<?php include '../includes/footer.php'; ?>