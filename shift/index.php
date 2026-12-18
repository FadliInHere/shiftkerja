<?php
require '../config/koneksi.php';
wajib_admin();

$judul_halaman = 'Jenis Shift';
$rows = $pdo->query('SELECT * FROM shifts ORDER BY id')->fetchAll();

include '../includes/layout_top.php';
?>
<div class="card">
  <div class="card-header">
    <h3 class="card-title">Daftar Shift</h3>
    <a href="tambah.php" class="btn btn-primary btn-sm float-end">Tambah Shift</a>
  </div>
  <div class="card-body table-responsive">
    <table class="table table-bordered">
      <tr>
        <th>Nama Shift</th>
        <th>Jam</th>
        <th>Kuota</th>
        <th>Keterangan</th>
        <th>Aksi</th>
      </tr>
      <?php foreach ($rows as $row): ?>
        <?php
        $shiftId = (int)$row['id'];
        $jamLabel = substr($row['jam_mulai'], 0, 5) . ' - ' . substr($row['jam_selesai'], 0, 5);
        ?>
        <tr>
          <td><?= e($row['nama_shift']) ?></td>
          <td><?= e($jamLabel) ?></td>
          <td><?= (int)$row['kuota'] ?></td>
          <td><?= e($row['keterangan']) ?></td>
          <td>
            <a class="btn btn-warning btn-sm" href="edit.php?id=<?= $shiftId ?>">Edit</a>
            <a class="btn btn-danger btn-sm" onclick="return confirm('Hapus shift?')" href="hapus.php?id=<?= $shiftId ?>">Hapus</a>
          </td>
        </tr>
      <?php endforeach; ?>
    </table>
  </div>
</div>
<?php include '../includes/footer.php'; ?>