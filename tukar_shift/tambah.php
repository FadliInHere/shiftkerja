<?php
require '../config/koneksi.php';
wajib_admin();

$judul_halaman = 'Tambah Pengajuan Tukar Shift';

$sqlJadwal = "SELECT
                j.id,
                j.tanggal,
                p.nama,
                s.nama_shift
              FROM jadwal j
              JOIN petugas p ON p.id = j.petugas_id
              LEFT JOIN shifts s ON s.id = j.shift_id
              WHERE j.status = 'Terjadwal' AND j.tanggal >= CURDATE()
              ORDER BY j.tanggal, j.id";
$jadwalList = $pdo->query($sqlJadwal)->fetchAll();

include '../includes/layout_top.php';
?>
<div class="card form-card">
  <form method="post" action="simpan.php">
    <div class="card-body">
      <?= csrf() ?>

      <div class="mb-3">
        <label class="form-label">Jadwal yang ditukar</label>
        <select name="jadwal_id" id="jadwal_id" class="form-select" required>
          <option value="">Pilih jadwal</option>
          <?php foreach ($jadwalList as $item): ?>
            <?php
            $jadwalId = (int)$item['id'];
            $labelJadwal = $item['tanggal'] . ' - ' . $item['nama'] . ' (' . $item['nama_shift'] . ')';
            ?>
            <option value="<?= $jadwalId ?>"><?= e($labelJadwal) ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="mb-3">
        <label class="form-label">Petugas pengganti yang sedang kosong/libur</label>
        <select name="petugas_pengganti_id" id="petugas_pengganti_id" class="form-select" required disabled>
          <option value="">Pilih jadwal terlebih dahulu</option>
        </select>
        <small class="text-muted">Daftar akan otomatis menampilkan petugas aktif yang belum memiliki jadwal pada tanggal tersebut.</small>
      </div>

      <div class="mb-3">
        <label class="form-label">Alasan</label>
        <textarea name="alasan" class="form-control" required></textarea>
      </div>

      <button class="btn btn-primary">Ajukan</button>
      <a href="index.php" class="btn btn-secondary">Kembali</a>
    </div>
  </form>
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
    const res = await fetch('calon.php?jadwal_id=' + encodeURIComponent(this.value));
    const data = await res.json();

    target.innerHTML = '';

    if (!data.length) {
      target.innerHTML = '<option value="">Tidak ada petugas yang sedang kosong</option>';
      return;
    }

    target.add(new Option('Pilih petugas pengganti', ''));
    data.forEach((p) => {
      target.add(new Option(p.nama + ' (Jadwal kosong)', p.id));
    });
    target.disabled = false;
  } catch (e) {
    target.innerHTML = '<option value="">Gagal memuat daftar petugas</option>';
  }
});
</script>
<?php include '../includes/footer.php'; ?>