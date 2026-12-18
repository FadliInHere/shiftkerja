<?php
require '../config/koneksi.php';
wajib_petugas();

$judul_halaman = 'Jadwal Saya';
$userId = (int)$_SESSION['user_id'];

$sql = "SELECT j.*, s.nama_shift, s.jam_mulai, s.jam_selesai
        FROM jadwal j
        LEFT JOIN shifts s ON s.id = j.shift_id
        WHERE j.petugas_id = ?
        ORDER BY j.tanggal DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute([$userId]);
$rows = $stmt->fetchAll();

include '../includes/layout_top.php';
?>
<div class="card">
  <div class="card-header">
    <h3 class="card-title">Daftar Jadwal Kerja Saya</h3>
  </div>
  <div class="card-body table-responsive">
    <table class="table table-bordered">
      <tr>
        <th>No</th>
        <th>Tanggal</th>
        <th>Shift</th>
        <th>Jam</th>
        <th>Status</th>
      </tr>
      <?php foreach ($rows as $idx => $row): ?>
        <?php
        $shiftLabel = $row['status'] === 'Libur' ? 'Libur' : ($row['nama_shift'] ?? '-');
        $jamLabel = '-';
        if ($row['jam_mulai']) {
            $jamLabel = substr($row['jam_mulai'], 0, 5) . ' - ' . substr($row['jam_selesai'], 0, 5);
        }
        ?>
        <tr>
          <td><?= $idx + 1 ?></td>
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