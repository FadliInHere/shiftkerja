<?php
require '../config/koneksi.php';
wajib_admin();
cek_csrf();

$jadwalId = (int)($_POST['jadwal_id'] ?? 0);
$penggantiId = (int)($_POST['petugas_pengganti_id'] ?? 0);
$alasan = trim($_POST['alasan'] ?? '');

$sqlJadwal = "SELECT petugas_id, tanggal
              FROM jadwal
              WHERE id = ? AND status = 'Terjadwal' AND tanggal >= CURDATE()";
$stmtJadwal = $pdo->prepare($sqlJadwal);
$stmtJadwal->execute([$jadwalId]);
$jadwal = $stmtJadwal->fetch();

$isInputValid = $jadwal
    && $penggantiId !== (int)$jadwal['petugas_id']
    && $alasan !== '';

if (!$isInputValid) {
    pesan('Data pengajuan tidak valid.', 'danger');
    redirect('tambah.php');
}

$sqlPetugasAktif = "SELECT COUNT(*)
                    FROM petugas
                    WHERE id = ? AND status = 'Aktif'";
$stmtPetugasAktif = $pdo->prepare($sqlPetugasAktif);
$stmtPetugasAktif->execute([$penggantiId]);

if (!$stmtPetugasAktif->fetchColumn()) {
    pesan('Petugas pengganti tidak valid.', 'danger');
    redirect('tambah.php');
}

$sqlBentrokJadwal = "SELECT COUNT(*)
                     FROM jadwal
                     WHERE petugas_id = ? AND tanggal = ? AND status = 'Terjadwal'";
$stmtBentrokJadwal = $pdo->prepare($sqlBentrokJadwal);
$stmtBentrokJadwal->execute([$penggantiId, $jadwal['tanggal']]);

if ($stmtBentrokJadwal->fetchColumn()) {
    pesan('Petugas pengganti sudah memiliki jadwal pada tanggal tersebut.', 'danger');
    redirect('tambah.php');
}

$sqlBentrokPengajuan = "SELECT COUNT(*)
                        FROM tukar_shift t
                        JOIN jadwal x ON x.id = t.jadwal_id
                        WHERE t.petugas_pengganti_id = ?
                          AND x.tanggal = ?
                          AND t.status = 'Menunggu'";
$stmtBentrokPengajuan = $pdo->prepare($sqlBentrokPengajuan);
$stmtBentrokPengajuan->execute([$penggantiId, $jadwal['tanggal']]);

if ($stmtBentrokPengajuan->fetchColumn()) {
    pesan('Petugas tersebut sudah memiliki pengajuan pengganti yang menunggu.', 'danger');
    redirect('tambah.php');
}

$sqlInsert = 'INSERT INTO tukar_shift (jadwal_id, petugas_asal_id, petugas_pengganti_id, alasan)
              VALUES (?, ?, ?, ?)';
$stmtInsert = $pdo->prepare($sqlInsert);
$stmtInsert->execute([
    $jadwalId,
    (int)$jadwal['petugas_id'],
    $penggantiId,
    $alasan,
]);

pesan('Pengajuan berhasil dibuat.');
redirect('index.php');