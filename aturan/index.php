<?php
require '../config/koneksi.php';
wajib_admin();

$judul_halaman = 'Aturan Kerja';
$aturan = $pdo->query("SELECT * FROM aturan LIMIT 1")->fetch();

include '../includes/layout_top.php';
?>
<div class="card form-card">
  <div class="card-header">
    <h3 class="card-title">Pengaturan Aturan Penjadwalan</h3>
  </div>
  <form method="post" action="simpan.php">
    <div class="card-body">
      <?= csrf() ?>
      <div class="mb-3">
        <label>Maksimal hari kerja berturut-turut</label>
        <input
          type="number"
          min="1"
          max="14"
          name="maksimal_berturut"
          class="form-control"
          value="<?= e($aturan['maksimal_berturut']) ?>"
          required
        >
      </div>
      <div class="mb-3">
        <label>Target libur per minggu (hari)</label>
        <input
          type="number"
          min="1"
          max="7"
          name="libur_mingguan"
          class="form-control"
          value="<?= e($aturan['libur_mingguan']) ?>"
          required
        >
      </div>
      <div class="alert alert-info">
        Rekomendasi ShiftWash: maksimal 6 hari kerja berturut-turut dan minimal 1 hari libur dalam setiap periode 7 hari. Nilai libur mingguan tidak boleh 0.
      </div>
      <button class="btn btn-primary">Simpan Aturan</button>
    </div>
  </form>
</div>
<?php include '../includes/footer.php'; ?>