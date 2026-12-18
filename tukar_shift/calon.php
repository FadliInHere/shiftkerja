<?php
require '../config/koneksi.php';
wajib_admin();

header('Content-Type: application/json; charset=utf-8');

$jadwalId = (int)($_GET['jadwal_id'] ?? 0);

$sqlJadwal = "SELECT petugas_id, tanggal
              FROM jadwal
              WHERE id = ? AND status = 'Terjadwal'";
$stmtJadwal = $pdo->prepare($sqlJadwal);
$stmtJadwal->execute([$jadwalId]);
$jadwal = $stmtJadwal->fetch();

if (!$jadwal) {
    echo json_encode([]);
    exit;
}

$sqlKandidat = "SELECT p.id, p.nama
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
$stmtKandidat = $pdo->prepare($sqlKandidat);
$stmtKandidat->execute([
    (int)$jadwal['petugas_id'],
    $jadwal['tanggal'],
    $jadwal['tanggal'],
]);

$kandidat = $stmtKandidat->fetchAll();

echo json_encode($kandidat);