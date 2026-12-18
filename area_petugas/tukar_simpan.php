<?php
require '../config/koneksi.php';
wajib_petugas();
cek_csrf();

$jadwalId = (int)($_POST['jadwal_id'] ?? 0);
$penggantiId = (int)($_POST['petugas_pengganti_id'] ?? 0);
$userId = (int)$_SESSION['user_id'];
$alasan = trim($_POST['alasan'] ?? '');

$stmt = $pdo->prepare("SELECT petugas_id, tanggal FROM jadwal WHERE id=? AND status='Terjadwal' AND tanggal>=CURDATE()");
$stmt->execute([$jadwalId]);
$jadwal = $stmt->fetch();

if (!$jadwal || (int)$jadwal['petugas_id'] !== $userId || $penggantiId === $userId || $alasan === '') {
    pesan('Data pengajuan tidak valid.', 'danger');
    redirect('tukar.php');
}

$stmt = $pdo->prepare("SELECT COUNT(*) FROM petugas WHERE id=? AND status='Aktif'");
$stmt->execute([$penggantiId]);
if (!$stmt->fetchColumn()) {
    pesan('Petugas pengganti tidak valid.', 'danger');
    redirect('tukar.php');
}

$stmt = $pdo->prepare("SELECT COUNT(*) FROM jadwal WHERE petugas_id=? AND tanggal=? AND status='Terjadwal'");
$stmt->execute([$penggantiId, $jadwal['tanggal']]);
if ($stmt->fetchColumn()) {
    pesan('Jadwal petugas tersebut baru saja terisi. Silakan pilih petugas lain.', 'danger');
    redirect('tukar.php');
}

$sqlCekPending = "SELECT COUNT(*)
                  FROM tukar_shift t
                  JOIN jadwal x ON x.id = t.jadwal_id
                  WHERE t.petugas_pengganti_id = ? AND x.tanggal = ? AND t.status = 'Menunggu'";
$stmt = $pdo->prepare($sqlCekPending);
$stmt->execute([$penggantiId, $jadwal['tanggal']]);
if ($stmt->fetchColumn()) {
    pesan('Petugas tersebut sudah memiliki pengajuan pengganti yang menunggu pada tanggal itu.', 'danger');
    redirect('tukar.php');
}

$stmt = $pdo->prepare("INSERT INTO tukar_shift (jadwal_id, petugas_asal_id, petugas_pengganti_id, alasan) VALUES (?, ?, ?, ?)");
$stmt->execute([$jadwalId, $userId, $penggantiId, $alasan]);

pesan('Pengajuan berhasil dikirim dan menunggu persetujuan admin.');
redirect('tukar.php');