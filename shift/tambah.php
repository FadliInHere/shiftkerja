<?php
require '../config/koneksi.php';
wajib_admin();

$shift = null;
$judul_halaman = 'Tambah Shift';

$namaShift = $shift['nama_shift'] ?? '';
$jamMulai = isset($shift['jam_mulai']) ? substr($shift['jam_mulai'], 0, 5) : '07:00';
$jamSelesai = isset($shift['jam_selesai']) ? substr($shift['jam_selesai'], 0, 5) : '15:00';
$kuota = $shift['kuota'] ?? 1;
$keterangan = $shift['keterangan'] ?? '';

include '../includes/layout_top.php';
?>
<div class="card form-card">
  <form method="post" action="form.php">
    <div class="card-body">
      <?= csrf() ?>

      <div class="mb-3">
        <label>Nama Shift</label>
        <input name="nama_shift" class="form-control" required value="<?= e($namaShift) ?>">
      </div>

      <div class="mb-3">
        <label>Jam Mulai</label>
        <input type="time" name="jam_mulai" class="form-control" required value="<?= e($jamMulai) ?>">
      </div>

      <div class="mb-3">
        <label>Jam Selesai</label>
        <input type="time" name="jam_selesai" class="form-control" required value="<?= e($jamSelesai) ?>">
      </div>

      <div class="mb-3">
        <label>Kuota Petugas</label>
        <input type="number" min="1" name="kuota" class="form-control" required value="<?= e((string)$kuota) ?>">
      </div>

      <div class="mb-3">
        <label>Keterangan</label>
        <input name="keterangan" class="form-control" value="<?= e($keterangan) ?>">
      </div>

      <button class="btn btn-primary">Simpan</button>
      <a href="index.php" class="btn btn-secondary">Kembali</a>
    </div>
  </form>
</div>
<?php include '../includes/footer.php'; ?>