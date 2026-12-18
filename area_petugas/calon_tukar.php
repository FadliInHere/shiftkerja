<?php
require '../config/koneksi.php';
wajib_petugas();
header('Content-Type: application/json; charset=utf-8');

$userId = (int)$_SESSION['user_id'];
$jadwalId = (int)($_GET['jadwal_id'] ?? 0);

$stmt = $pdo->prepare("SELECT petugas_id, tanggal FROM jadwal WHERE id=? AND status='Terjadwal' AND tanggal>=CURDATE()");
$stmt->execute([$jadwalId]);
$jadwal = $stmt->fetch();

if (!$jadwal || (int)$jadwal['petugas_id'] !== $userId) {
    echo json_encode([]);
    exit;
}

$sqlCalon = "SELECT p.id, p.nama
             FROM petugas p
             WHERE p.status = 'Aktif'
               AND p.id <> ?
               AND NOT EXISTS (
                   SELECT 1
                   FROM jadwal x
                   WHERE x.petugas_id = p.id
                     AND x.tanggal = ?
                     AND x.status = 'Terjadwal'
               )
               AND NOT EXISTS (
                   SELECT 1
                   FROM tukar_shift t
                   JOIN jadwal y ON y.id = t.jadwal_id
                   WHERE t.petugas_pengganti_id = p.id
                     AND y.tanggal = ?
                     AND t.status = 'Menunggu'
               )
             ORDER BY p.nama";

$stmt = $pdo->prepare($sqlCalon);
$stmt->execute([$userId, $jadwal['tanggal'], $jadwal['tanggal']]);

echo json_encode($stmt->fetchAll());