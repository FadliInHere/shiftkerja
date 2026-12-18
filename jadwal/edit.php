<?php
require '../config/koneksi.php';
wajib_admin();

$jadwalId = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM jadwal WHERE id = ?");
$stmt->execute([$jadwalId]);
$jadwal = $stmt->fetch();

if (!$jadwal) {
    redirect('index.php');
}

$petugasList = $pdo->query("SELECT id, nama FROM petugas WHERE status = 'Aktif' ORDER BY nama")->fetchAll();
$shifts = $pdo->query("SELECT * FROM shifts ORDER BY id")->fetchAll();

$judul_halaman = 'Edit Jadwal';
$selectedPetugasId = (int)($jadwal['petugas_id'] ?? 0);
$selectedStatus = $jadwal['status'] ?? 'Terjadwal';
$selectedShiftId = (int)($jadwal['shift_id'] ?? 0);

include '../includes/layout_top.php';
?>
<div class="card form-card">
  <form method="post" action="form.php">
    <div class="card-body">
      <?= csrf() ?>
      <input type="hidden" name="id" value="<?= (int)$jadwal['id'] ?>">

      <div class="mb-3">
        <label>Petugas</label>
        <select name="petugas_id" class="form-select" required>
          <?php foreach ($petugasList as $petugas): ?>
            <?php $selected = $selectedPetugasId === (int)$petugas['id'] ? 'selected' : ''; ?>
            <option value="<?= (int)$petugas['id'] ?>" <?= $selected ?>><?= e($petugas['nama']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="mb-3">
        <label>Tanggal</label>
        <input
          type="date"
          name="tanggal"
          class="form-control"
          required
          value="<?= e($jadwal['tanggal'] ?? date('Y-m-d')) ?>"
        >
      </div>

      <div class="mb-3">
        <label>Status</label>
        <select name="status" class="form-select">
          <option value="Terjadwal" <?= $selectedStatus === 'Terjadwal' ? 'selected' : '' ?>>Terjadwal</option>
          <option value="Libur" <?= $selectedStatus === 'Libur' ? 'selected' : '' ?>>Libur</option>
        </select>
      </div>

      <div class="mb-3">
        <label>Shift</label>
        <select name="shift_id" class="form-select">
          <option value="">-- Pilih Shift --</option>
          <?php foreach ($shifts as $shift): ?>
            <?php
            $selected = $selectedShiftId === (int)$shift['id'] ? 'selected' : '';
            $jam = substr($shift['jam_mulai'], 0, 5) . '-' . substr($shift['jam_selesai'], 0, 5);
            $label = $shift['nama_shift'] . ' (' . $jam . ')';
            ?>
            <option value="<?= (int)$shift['id'] ?>" <?= $selected ?>><?= e($label) ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="mb-3">
        <label>Catatan</label>
        <input name="catatan" class="form-control" value="<?= e($jadwal['catatan'] ?? '') ?>">
      </div>

      <button class="btn btn-primary">Simpan</button>
      <a href="index.php" class="btn btn-secondary">Kembali</a>
    </div>
  </form>
</div>
<?php include '../includes/footer.php'; ?>