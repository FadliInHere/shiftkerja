<?php
require '../config/koneksi.php';
wajib_admin();

$petugasId = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM petugas WHERE id = ?");
$stmt->execute([$petugasId]);
$petugas = $stmt->fetch();

if (!$petugas) {
    pesan('Petugas tidak ditemukan.', 'danger');
    redirect('index.php');
}

$judul_halaman = 'Edit Petugas';
$selectedAktif = ($petugas['status'] ?? '') === 'Aktif' ? 'selected' : '';
$selectedNonaktif = ($petugas['status'] ?? '') === 'Nonaktif' ? 'selected' : '';

include '../includes/layout_top.php';
?>
<div class="card form-card">
  <form method="post" action="form.php">
    <div class="card-body">
      <?= csrf() ?>
      <input type="hidden" name="id" value="<?= (int)$petugas['id'] ?>">

      <div class="mb-3">
        <label>Nama Petugas</label>
        <input name="nama" class="form-control" required value="<?= e($petugas['nama']) ?>">
      </div>

      <div class="mb-3">
        <label>No. HP</label>
        <input name="no_hp" class="form-control" value="<?= e($petugas['no_hp']) ?>">
      </div>

      <div class="mb-3">
        <label>Alamat</label>
        <textarea name="alamat" class="form-control"><?= e($petugas['alamat']) ?></textarea>
      </div>

      <div class="mb-3">
        <label>Status</label>
        <select name="status" class="form-select">
          <option value="Aktif" <?= $selectedAktif ?>>Aktif</option>
          <option value="Nonaktif" <?= $selectedNonaktif ?>>Nonaktif</option>
        </select>
      </div>

      <button class="btn btn-primary">Update</button>
      <a href="index.php" class="btn btn-secondary">Kembali</a>
    </div>
  </form>
</div>
<?php include '../includes/footer.php'; ?>