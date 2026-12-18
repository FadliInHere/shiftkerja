<?php
require '../config/koneksi.php';
wajib_petugas();

$judul_halaman = 'Pengajuan Tukar Shift';
$userId = (int)$_SESSION['user_id'];

$sqlRiwayat = "SELECT t.*, j.tanggal, s.nama_shift, p.nama AS pengganti
               FROM tukar_shift t
               JOIN jadwal j ON j.id = t.jadwal_id
               LEFT JOIN shifts s ON s.id = j.shift_id
               JOIN petugas p ON p.id = t.petugas_pengganti_id
               WHERE t.petugas_asal_id = ?
               ORDER BY t.id DESC";
$stmt = $pdo->prepare($sqlRiwayat);
$stmt->execute([$userId]);
$rows = $stmt->fetchAll();

$sqlJadwal = "SELECT j.id, j.tanggal, s.nama_shift
              FROM jadwal j
              LEFT JOIN shifts s ON s.id = j.shift_id
              WHERE j.petugas_id = ? AND j.status = 'Terjadwal' AND j.tanggal >= CURDATE()
              ORDER BY j.tanggal";
$stmt = $pdo->prepare($sqlJadwal);
$stmt->execute([$userId]);
$jadwal = $stmt->fetchAll();

include '../includes/layout_top.php';
?>
<div class="card">
  <div class="card-header">
    <h3 class="card-title">Buat Pengajuan</h3>
  </div>
  <div class="card-body">
    <form method="post" action="tukar_simpan.php">
      <?= csrf() ?>
      <div class="mb-3">
        <label class="form-label">Jadwal saya</label>
        <select name="jadwal_id" id="jadwal_id" class="form-select" required>
          <option value="">Pilih jadwal</option>
          <?php foreach ($jadwal as $item): ?>
            <?php $label = $item['tanggal'] . ' - ' . ($item['nama_shift'] ?? 'Shift'); ?>
            <option value="<?= $item['id'] ?>"><?= e($label) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="mb-3">
        <label class="form-label">Petugas pengganti yang sedang kosong/libur</label>
        <select name="petugas_pengganti_id" id="petugas_pengganti_id" class="form-select" required disabled>
          <option value="">Pilih jadwal terlebih dahulu</option>
        </select>
        <small class="text-muted">Sistem otomatis mencari petugas aktif yang belum memiliki jadwal pada tanggal pilihanmu.</small>
      </div>
      <div class="mb-3">
        <label class="form-label">Alasan</label>
        <textarea name="alasan" class="form-control" required></textarea>
      </div>
      <button class="btn btn-primary">Kirim Pengajuan</button>
    </form>
  </div>
</div>

<div class="card">
  <div class="card-header">
    <h3 class="card-title">Riwayat Pengajuan Saya</h3>
  </div>
  <div class="card-body table-responsive">
    <table class="table table-bordered">
      <tr>
        <th>Tanggal</th>
        <th>Shift</th>
        <th>Petugas Pengganti</th>
        <th>Alasan</th>
        <th>Status</th>
      </tr>
      <?php foreach ($rows as $row): ?>
        <tr>
          <td><?= e($row['tanggal']) ?></td>
          <td><?= e($row['nama_shift'] ?? '-') ?></td>
          <td><?= e($row['pengganti']) ?></td>
          <td><?= e($row['alasan']) ?></td>
          <td><?= e($row['status']) ?></td>
        </tr>
      <?php endforeach; ?>
    </table>
  </div>
</div>

<script>
document.getElementById('jadwal_id').addEventListener('change', async function () {
  const target = document.getElementById('petugas_pengganti_id');
  target.innerHTML = '<option value="">Memeriksa jadwal petugas...</option>';
  target.disabled = true;

  if (!this.value) {
    target.innerHTML = '<option value="">Pilih jadwal terlebih dahulu</option>';
    return;
  }

  try {
    const res = await fetch('calon_tukar.php?jadwal_id=' + encodeURIComponent(this.value));
    const data = await res.json();
    target.innerHTML = '';

    if (!data.length) {
      target.innerHTML = '<option value="">Tidak ada petugas yang sedang kosong</option>';
      return;
    }

    target.add(new Option('Pilih petugas pengganti', ''));
    data.forEach((petugas) => {
      target.add(new Option(petugas.nama + ' (Jadwal kosong)', petugas.id));
    });
    target.disabled = false;
  } catch (err) {
    target.innerHTML = '<option value="">Gagal memuat daftar petugas</option>';
  }
});
</script>
<?php include '../includes/footer.php'; ?>