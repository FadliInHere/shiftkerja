<?php
require '../config/koneksi.php';
wajib_admin();

$judul_halaman = 'Data Petugas';
$rows = $pdo->query('SELECT * FROM petugas ORDER BY id DESC')->fetchAll();

include '../includes/layout_top.php';
?>
<div class="card">
  <div class="card-header">
    <h3 class="card-title">Daftar Petugas</h3>
    <a href="tambah.php" class="btn btn-primary btn-sm float-end">
      <i class="bi bi-plus"></i> Tambah Petugas
    </a>
  </div>
  <div class="card-body table-responsive">
    <table class="table table-bordered table-hover">
      <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Username</th>
        <th>No HP</th>
        <th>Alamat</th>
        <th>Status</th>
        <th>Aksi</th>
      </tr>
      <?php foreach ($rows as $index => $row): ?>
        <?php
        $petugasId = (int)$row['id'];
        $usernameLabel = $row['username'] ?: 'Belum ada akun';
        ?>
        <tr>
          <td><?= $index + 1 ?></td>
          <td><?= e($row['nama']) ?></td>
          <td><?= e($usernameLabel) ?></td>
          <td><?= e($row['no_hp']) ?></td>
          <td><?= e($row['alamat']) ?></td>
          <td><?= e($row['status']) ?></td>
          <td>
            <a class="btn btn-warning btn-sm" href="edit.php?id=<?= $petugasId ?>">Edit</a>
            <a class="btn btn-danger btn-sm" onclick="return confirm('Hapus petugas?')" href="hapus.php?id=<?= $petugasId ?>">Hapus</a>
          </td>
        </tr>
      <?php endforeach; ?>
    </table>
  </div>
</div>
<?php include '../includes/footer.php'; ?>