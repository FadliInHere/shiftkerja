<?php
require '../config/koneksi.php';
wajib_admin();
cek_csrf();

$jadwalId = (int)($_POST['id'] ?? 0);
$petugasId = (int)$_POST['petugas_id'];
$tanggal = $_POST['tanggal'];
$status = $_POST['status'];
$catatan = trim($_POST['catatan'] ?? '');

$isLiburOrEmpty = $status === 'Libur' || ($_POST['shift_id'] ?? '') === '';
$shiftId = $isLiburOrEmpty ? null : (int)$_POST['shift_id'];

if ($status === 'Terjadwal' && !$shiftId) {
    pesan('Pilih jenis shift.', 'danger');
    $targetUrl = $jadwalId ? 'edit.php?id=' . $jadwalId : 'tambah.php';
    redirect($targetUrl);
}

try {
    if ($jadwalId) {
        $sqlCek = "SELECT COUNT(*) FROM jadwal WHERE petugas_id = ? AND tanggal = ? AND id <> ?";
        $stmt = $pdo->prepare($sqlCek);
        $stmt->execute([$petugasId, $tanggal, $jadwalId]);
    } else {
        $sqlCek = "SELECT COUNT(*) FROM jadwal WHERE petugas_id = ? AND tanggal = ?";
        $stmt = $pdo->prepare($sqlCek);
        $stmt->execute([$petugasId, $tanggal]);
    }

    if ($stmt->fetchColumn()) {
        throw new Exception('Petugas sudah memiliki jadwal pada tanggal tersebut.');
    }

    if ($jadwalId) {
        $sqlUpdate = "UPDATE jadwal
                      SET petugas_id = ?, shift_id = ?, tanggal = ?, status = ?, catatan = ?
                      WHERE id = ?";
        $stmt = $pdo->prepare($sqlUpdate);
        $stmt->execute([$petugasId, $shiftId, $tanggal, $status, $catatan, $jadwalId]);
    } else {
        $sqlInsert = "INSERT INTO jadwal (petugas_id, shift_id, tanggal, status, catatan)
                      VALUES (?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sqlInsert);
        $stmt->execute([$petugasId, $shiftId, $tanggal, $status, $catatan]);
    }

    pesan('Jadwal berhasil disimpan.');
} catch (Throwable $e) {
    pesan($e->getMessage(), 'danger');
}

redirect('index.php');