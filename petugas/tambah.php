<?php
require '../config/koneksi.php';
wajib_admin();
$judul_halaman='Tambah Petugas';
include '../includes/layout_top.php';
?>
<div class="card form-card">
  <form method="post" action="form.php">
    <div class="card-body">
      <?=csrf()?>
      <h5 class="mb-3">Data Petugas</h5>
      <div class="mb-3"><label class="form-label">Nama Petugas</label><input name="nama" class="form-control" required maxlength="100"></div>
      <div class="mb-3"><label class="form-label">No. HP</label><input name="no_hp" class="form-control" maxlength="20"></div>
      <div class="mb-3"><label class="form-label">Alamat</label><textarea name="alamat" class="form-control" rows="2"></textarea></div>
      <div class="mb-4"><label class="form-label">Status</label><select name="status" class="form-select"><option value="Aktif">Aktif</option><option value="Nonaktif">Nonaktif</option></select></div>
      <hr>
      <h5 class="mb-3">Akun Login Petugas</h5>
      <div class="alert alert-info"><i class="bi bi-info-circle me-1"></i> Buat username dan password untuk petugas ini. Setelah disimpan, berikan informasi login tersebut kepada petugas agar bisa masuk ke menu Petugas.</div>
      <div class="mb-3"><label class="form-label">Username</label><input name="username" class="form-control" required minlength="4" maxlength="50" autocomplete="off"><small class="text-muted">Minimal 4 karakter dan belum digunakan akun lain.</small></div>
      <div class="row">
        <div class="col-md-6 mb-3"><label class="form-label">Password</label><input type="password" name="password" class="form-control" required minlength="6" autocomplete="new-password"><small class="text-muted">Minimal 6 karakter.</small></div>
        <div class="col-md-6 mb-3"><label class="form-label">Konfirmasi Password</label><input type="password" name="konfirmasi_password" class="form-control" required minlength="6" autocomplete="new-password"></div>
      </div>
      <input type="hidden" name="aksi" value="tambah">
      <button type="submit" class="btn btn-primary"><i class="bi bi-person-plus me-1"></i> Simpan Petugas & Akun</button>
      <a href="index.php" class="btn btn-secondary">Kembali</a>
    </div>
  </form>
</div>
<?php include '../includes/footer.php'; ?>
