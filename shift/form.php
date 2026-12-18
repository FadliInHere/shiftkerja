<?php
require '../config/koneksi.php';
wajib_admin();
cek_csrf();

$shiftId = (int)($_POST['id'] ?? 0);
$namaShift = trim($_POST['nama_shift'] ?? '');
$jamMulai = $_POST['jam_mulai'] ?? '';
$jamSelesai = $_POST['jam_selesai'] ?? '';
$kuota = max(1, (int)($_POST['kuota'] ?? 1));
$keterangan = trim($_POST['keterangan'] ?? '');

$data = [$namaShift, $jamMulai, $jamSelesai, $kuota, $keterangan];

if ($shiftId > 0) {
    $data[] = $shiftId;
    $sqlUpdate = 'UPDATE shifts
                  SET nama_shift = ?, jam_mulai = ?, jam_selesai = ?, kuota = ?, keterangan = ?
                  WHERE id = ?';
    $stmt = $pdo->prepare($sqlUpdate);
    $stmt->execute($data);
} else {
    $sqlInsert = 'INSERT INTO shifts (nama_shift, jam_mulai, jam_selesai, kuota, keterangan)
                  VALUES (?, ?, ?, ?, ?)';
    $stmt = $pdo->prepare($sqlInsert);
    $stmt->execute($data);
}

pesan('Data shift disimpan.');
redirect('index.php');