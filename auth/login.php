<?php
require_once __DIR__ . '/../config/koneksi.php';

if (!empty($_SESSION['user_id'])) {
    $homeUrl = $_SESSION['role'] === 'admin' ? '../dashboard/index.php' : '../area_petugas/index.php';
    redirect($homeUrl);
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare("SELECT id, nama, username, password FROM admins WHERE username = ?");
    $stmt->execute([$username]);
    $admin = $stmt->fetch();

    if ($admin && password_verify($password, $admin['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $admin['id'];
        $_SESSION['user_nama'] = $admin['nama'];
        $_SESSION['role'] = 'admin';
        redirect('../dashboard/index.php');
    }

    $stmt = $pdo->prepare("SELECT id, nama, username, password, status FROM petugas WHERE username = ? LIMIT 1");
    $stmt->execute([$username]);
    $petugas = $stmt->fetch();

    if ($petugas && $petugas['status'] === 'Aktif' && !empty($petugas['password']) && password_verify($password, $petugas['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $petugas['id'];
        $_SESSION['user_nama'] = $petugas['nama'];
        $_SESSION['role'] = 'petugas';
        redirect('../area_petugas/index.php');
    }

    $error = 'Username atau password salah, atau akun tidak aktif.';
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login ShiftWash</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.0.12/index.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@4.0.0/dist/css/adminlte.min.css">
</head>
<body class="login-page bg-body-secondary">
  <div class="login-box">
    <div class="card card-outline card-primary">
      <div class="card-header text-center">
        <h2><b>Shift</b>Wash</h2>
        <p class="text-muted">Sistem Penjadwalan Petugas</p>
      </div>
      <div class="card-body">
        <p class="login-box-msg">Masuk ke akun Anda</p>
        <?php if ($error): ?>
          <div class="alert alert-danger"><?= e($error) ?></div>
        <?php endif; ?>
        <form method="post">
          <?= csrf() ?>
          <div class="input-group mb-3">
            <input name="username" class="form-control" placeholder="Username" required>
            <div class="input-group-text"><i class="bi bi-person"></i></div>
          </div>
          <div class="input-group mb-3">
            <input type="password" name="password" class="form-control" placeholder="Password" required>
            <div class="input-group-text"><i class="bi bi-lock"></i></div>
          </div>
          <button class="btn btn-primary w-100">Masuk</button>
        </form>
        <div class="text-center mt-3">
          <a href="register.php">Belum punya akun? Daftar sebagai petugas</a>
        </div>
        <small class="text-muted d-block mt-3">Admin awal: admin / password</small>
      </div>
    </div>
  </div>
</body>
</html>