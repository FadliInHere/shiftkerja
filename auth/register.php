<?php
require_once __DIR__ . '/../config/koneksi.php';

if (!empty($_SESSION['user_id'])) {
    $homeUrl = $_SESSION['role'] === 'admin' ? '../dashboard/index.php' : '../area_petugas/index.php';
    redirect($homeUrl);
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();

    $nama = trim($_POST['nama'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $noHp = trim($_POST['no_hp'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');
    $password = $_POST['password'] ?? '';
    $konfirmasi = $_POST['konfirmasi'] ?? '';

    if ($nama === '' || $username === '' || $password === '') {
        $error = 'Nama, username, dan password wajib diisi.';
    } elseif (strlen($username) < 4) {
        $error = 'Username minimal 4 karakter.';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter.';
    } elseif ($password !== $konfirmasi) {
        $error = 'Konfirmasi password tidak sama.';
    } else {
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM petugas WHERE username = ?');
        $stmt->execute([$username]);
        $ada = (int)$stmt->fetchColumn();

        $stmt = $pdo->prepare('SELECT COUNT(*) FROM admins WHERE username = ?');
        $stmt->execute([$username]);
        $ada += (int)$stmt->fetchColumn();

        if ($ada) {
            $error = 'Username sudah digunakan.';
        } else {
            $sqlInsert = "INSERT INTO petugas (nama, no_hp, alamat, status, username, password)
                          VALUES (?, ?, ?, 'Aktif', ?, ?)";
            $stmt = $pdo->prepare($sqlInsert);
            $stmt->execute([$nama, $noHp, $alamat, $username, password_hash($password, PASSWORD_DEFAULT)]);

            pesan('Pendaftaran berhasil. Silakan login.');
            redirect('login.php');
        }
    }
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Daftar Petugas - ShiftWash</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.0.12/index.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@4.0.0/dist/css/adminlte.min.css">
</head>
<body class="login-page bg-body-secondary">
  <div class="login-box">
    <div class="card card-outline card-success">
      <div class="card-header text-center">
        <h2><b>Daftar</b> Petugas</h2>
        <p class="text-muted">Buat akun petugas ShiftWash</p>
      </div>
      <div class="card-body">
        <?php if ($error): ?>
          <div class="alert alert-danger"><?= e($error) ?></div>
        <?php endif; ?>
        <form method="post">
          <?= csrf() ?>
          <div class="mb-2">
            <input name="nama" class="form-control" placeholder="Nama lengkap" required>
          </div>
          <div class="mb-2">
            <input name="username" class="form-control" placeholder="Username (minimal 4 karakter)" required>
          </div>
          <div class="mb-2">
            <input name="no_hp" class="form-control" placeholder="Nomor HP">
          </div>
          <div class="mb-2">
            <textarea name="alamat" class="form-control" placeholder="Alamat"></textarea>
          </div>
          <div class="mb-2">
            <input type="password" name="password" class="form-control" placeholder="Password (minimal 6 karakter)" required>
          </div>
          <div class="mb-3">
            <input type="password" name="konfirmasi" class="form-control" placeholder="Ulangi password" required>
          </div>
          <button class="btn btn-success w-100">Daftar sebagai Petugas</button>
        </form>
        <div class="text-center mt-3">
          <a href="login.php">Kembali ke halaman login</a>
        </div>
      </div>
    </div>
  </div>
</body>
</html>