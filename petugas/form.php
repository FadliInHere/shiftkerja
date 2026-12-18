<?php
require '../config/koneksi.php';
wajib_admin();
cek_csrf();

$petugasId = (int)($_POST['id'] ?? 0);
$nama = trim($_POST['nama'] ?? '');
$noHp = trim($_POST['no_hp'] ?? '');
$alamat = trim($_POST['alamat'] ?? '');
$status = ($_POST['status'] ?? 'Aktif') === 'Nonaktif' ? 'Nonaktif' : 'Aktif';

if ($nama === '') {
    pesan('Nama petugas wajib diisi.', 'danger');
    $targetUrl = $petugasId ? 'edit.php?id=' . $petugasId : 'tambah.php';
    redirect($targetUrl);
}

if ($petugasId > 0) {
    $sqlUpdate = 'UPDATE petugas
                  SET nama = ?, no_hp = ?, alamat = ?, status = ?
                  WHERE id = ?';
    $stmt = $pdo->prepare($sqlUpdate);
    $stmt->execute([$nama, $noHp, $alamat, $status, $petugasId]);

    pesan('Data petugas berhasil diperbarui.');
    redirect('index.php');
}

// Penambahan petugas baru sekaligus membuat akun login dengan role petugas.
$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';
$konfirmasi = $_POST['konfirmasi_password'] ?? '';

if ($username === '' || strlen($username) < 4) {
    pesan('Username wajib diisi dan minimal 4 karakter.', 'danger');
    redirect('tambah.php');
}

if (strlen($password) < 6) {
    pesan('Password minimal 6 karakter.', 'danger');
    redirect('tambah.php');
}

if ($password !== $konfirmasi) {
    pesan('Konfirmasi password tidak sama.', 'danger');
    redirect('tambah.php');
}

$stmtPetugas = $pdo->prepare('SELECT COUNT(*) FROM petugas WHERE username = ?');
$stmtPetugas->execute([$username]);
$jumlah = (int)$stmtPetugas->fetchColumn();

$stmtAdmin = $pdo->prepare('SELECT COUNT(*) FROM admins WHERE username = ?');
$stmtAdmin->execute([$username]);
$jumlah += (int)$stmtAdmin->fetchColumn();

if ($jumlah > 0) {
    pesan('Username sudah digunakan. Silakan gunakan username lain.', 'danger');
    redirect('tambah.php');
}

try {
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $sqlInsert = 'INSERT INTO petugas (nama, no_hp, alamat, status, username, password)
                  VALUES (?, ?, ?, ?, ?, ?)';
    $stmt = $pdo->prepare($sqlInsert);
    $stmt->execute([$nama, $noHp, $alamat, $status, $username, $hash]);

    pesan('Petugas dan akun login berhasil dibuat. Berikan username dan password kepada petugas.');
    redirect('index.php');
} catch (PDOException $e) {
    pesan('Gagal menyimpan petugas. Periksa kembali data dan koneksi database.', 'danger');
    redirect('tambah.php');
}