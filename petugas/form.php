<?php
require '../config/koneksi.php';
wajib_admin();
cek_csrf();

$id = (int)($_POST['id'] ?? 0);
$nama = trim($_POST['nama'] ?? '');
$no_hp = trim($_POST['no_hp'] ?? '');
$alamat = trim($_POST['alamat'] ?? '');
$status = ($_POST['status'] ?? 'Aktif') === 'Nonaktif' ? 'Nonaktif' : 'Aktif';

if ($nama === '') {
    pesan('Nama petugas wajib diisi.', 'danger');
    redirect($id ? 'edit.php?id=' . $id : 'tambah.php');
}

if ($id > 0) {
    $q = $pdo->prepare('UPDATE petugas SET nama=?, no_hp=?, alamat=?, status=? WHERE id=?');
    $q->execute([$nama, $no_hp, $alamat, $status, $id]);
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

$q = $pdo->prepare('SELECT COUNT(*) FROM petugas WHERE username = ?');
$q->execute([$username]);
$jumlah = (int)$q->fetchColumn();
$q = $pdo->prepare('SELECT COUNT(*) FROM admins WHERE username = ?');
$q->execute([$username]);
$jumlah += (int)$q->fetchColumn();
if ($jumlah > 0) {
    pesan('Username sudah digunakan. Silakan gunakan username lain.', 'danger');
    redirect('tambah.php');
}

try {
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $q = $pdo->prepare("INSERT INTO petugas (nama, no_hp, alamat, status, username, password) VALUES (?, ?, ?, ?, ?, ?)");
    $q->execute([$nama, $no_hp, $alamat, $status, $username, $hash]);
    pesan('Petugas dan akun login berhasil dibuat. Berikan username dan password kepada petugas.');
    redirect('index.php');
} catch (PDOException $e) {
    pesan('Gagal menyimpan petugas. Periksa kembali data dan koneksi database.', 'danger');
    redirect('tambah.php');
}
