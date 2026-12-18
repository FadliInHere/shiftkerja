<?php
require '../config/koneksi.php';
wajib_admin();

$judul_halaman = 'Jadwal & Generator';
$awal = $_GET['awal'] ?? date('Y-m-01');
$akhir = $_GET['akhir'] ?? date('Y-m-t');

$sqlJadwal = "SELECT j.*, p.nama, s.nama_shift, s.jam_mulai, s.jam_selesai
              FROM jadwal j
              JOIN petugas p ON p.id = j.petugas_id
              LEFT JOIN shifts s ON s.id = j.shift_id
              WHERE j.tanggal BETWEEN ? AND ?
              ORDER BY j.tanggal, p.nama";
$stmt = $pdo->prepare($sqlJadwal);
$stmt->execute([$awal, $akhir]);
$rows = $stmt->fetchAll();

$tanggalAwalDefault = date('Y-m-d');
$tanggalAkhirDefault = date('Y-m-d', strtotime('+6 days'));

include '../includes/layout_top.php';
?>
<div class="row">
  <div class="col-lg-4">
    <div class="card card-primary card-outline">
      <div class="card-header">
        <h3 class="card-title">Generate Jadwal Otomatis</h3>
      </div>
      <form method="post" action="generate.php">
        <div class="card-body">
          <?= csrf() ?>
          <p class="text-muted">
            Sistem membaca kuota setiap shift dan aturan kerja dari pengaturan admin. Jumlah minimal petugas dihitung otomatis berdasarkan kebutuhan harian, batas kerja berturut-turut, dan jatah libur mingguan. Generator juga mengusahakan rotasi serta pemerataan shift.
          </p>
          <label>Tanggal Mulai</label>
          <input
            type="date"
            name="awal"
            class="form-control mb-2"
            required
            value="<?= e($tanggalAwalDefault) ?>"
          >
          <label>Tanggal Selesai</label>
          <input
            type="date"
            name="akhir"
            class="form-control mb-3"
            required
            value="<?= e($tanggalAkhirDefault) ?>"
          >
          <button class="btn btn-primary" onclick="return confirm('Generate jadwal?')">
            <i class="bi bi-magic"></i> Generate
          </button>
        </div>
      </form>
    </div>

    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Tambah Jadwal Manual</h3>
      </div>
      <div class="card-body">
        <a href="tambah.php" class="btn btn-success">Tambah Jadwal</a>
      </div>
    </div>
  </div>

  <div class="col-lg-8">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Daftar Jadwal</h3>
      </div>
      <div class="card-body">
        <form class="row g-2 mb-3">
          <input type="hidden" name="x" value="1">
          <div class="col">
            <input type="date" name="awal" class="form-control" value="<?= e($awal) ?>">
          </div>
          <div class="col">
            <input type="date" name="akhir" class="form-control" value="<?= e($akhir) ?>">
          </div>
          <div class="col-auto">
            <button class="btn btn-secondary">Filter</button>
          </div>
        </form>

        <div class="table-responsive">
          <table class="table table-bordered table-sm">
            <tr>
              <th>Tanggal</th>
              <th>Petugas</th>
              <th>Shift</th>
              <th>Jam</th>
              <th>Aksi</th>
            </tr>
            <?php foreach ($rows as $row): ?>
              <?php
              $shiftLabel = $row['status'] === 'Libur' ? 'Libur' : $row['nama_shift'];
              $jamLabel = '-';
              if ($row['jam_mulai']) {
                  $jamLabel = substr($row['jam_mulai'], 0, 5) . ' - ' . substr($row['jam_selesai'], 0, 5);
              }
              $jadwalId = (int)$row['id'];
              ?>
              <tr>
                <td><?= e($row['tanggal']) ?></td>
                <td><?= e($row['nama']) ?></td>
                <td><?= e($shiftLabel) ?></td>
                <td><?= e($jamLabel) ?></td>
                <td>
                  <a href="edit.php?id=<?= $jadwalId ?>" class="btn btn-warning btn-sm">Edit</a>
                  <a href="hapus.php?id=<?= $jadwalId ?>" onclick="return confirm('Hapus jadwal?')" class="btn btn-danger btn-sm">Hapus</a>
                </td>
              </tr>
            <?php endforeach; ?>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
<?php include '../includes/footer.php'; ?>