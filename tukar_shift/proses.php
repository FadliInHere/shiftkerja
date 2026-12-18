<?php
require '../config/koneksi.php';
wajib_admin();
cek_csrf();

$pengajuanId = (int)($_POST['id'] ?? 0);
$status = $_POST['status'] ?? '';

if (!in_array($status, ['Disetujui', 'Ditolak'], true) || $pengajuanId < 1) {
    pesan('Permintaan tidak valid.', 'danger');
    redirect('index.php');
}

try {
    $pdo->beginTransaction();

    $sqlPengajuan = "SELECT
                       t.id,
                       t.jadwal_id,
                       t.petugas_asal_id,
                       t.petugas_pengganti_id,
                       t.status,
                       j.petugas_id,
                       j.tanggal,
                       j.status AS status_jadwal
                     FROM tukar_shift t
                     JOIN jadwal j ON j.id = t.jadwal_id
                     WHERE t.id = ?
                     FOR UPDATE";
    $stmtPengajuan = $pdo->prepare($sqlPengajuan);
    $stmtPengajuan->execute([$pengajuanId]);
    $pengajuan = $stmtPengajuan->fetch();

    $isValidPengajuan = $pengajuan
        && $pengajuan['status'] === 'Menunggu'
        && $pengajuan['status_jadwal'] === 'Terjadwal'
        && (int)$pengajuan['petugas_id'] === (int)$pengajuan['petugas_asal_id'];

    if (!$isValidPengajuan) {
        throw new RuntimeException('Pengajuan tidak ditemukan, sudah diproses, atau jadwal asal sudah berubah.');
    }

    if ($status === 'Disetujui') {
        $asalId = (int)$pengajuan['petugas_asal_id'];
        $penggantiId = (int)$pengajuan['petugas_pengganti_id'];
        $tanggal = $pengajuan['tanggal'];

        if ($asalId === $penggantiId) {
            throw new RuntimeException('Petugas asal dan pengganti tidak boleh sama.');
        }

        $sqlJadwalPengganti = 'SELECT id, status
                              FROM jadwal
                              WHERE petugas_id = ? AND tanggal = ?
                              FOR UPDATE';
        $stmtJadwalPengganti = $pdo->prepare($sqlJadwalPengganti);
        $stmtJadwalPengganti->execute([$penggantiId, $tanggal]);
        $jadwalPengganti = $stmtJadwalPengganti->fetch();

        if ($jadwalPengganti && $jadwalPengganti['status'] !== 'Libur') {
            throw new RuntimeException('Petugas pengganti sudah memiliki jadwal kerja pada tanggal tersebut.');
        }

        $sqlKonflik = "SELECT COUNT(*)
                       FROM tukar_shift t
                       JOIN jadwal j ON j.id = t.jadwal_id
                       WHERE t.id <> ?
                         AND t.petugas_pengganti_id = ?
                         AND j.tanggal = ?
                         AND t.status = 'Menunggu'";
        $stmtKonflik = $pdo->prepare($sqlKonflik);
        $stmtKonflik->execute([$pengajuanId, $penggantiId, $tanggal]);

        if ((int)$stmtKonflik->fetchColumn() > 0) {
            throw new RuntimeException('Petugas pengganti sedang digunakan dalam pengajuan lain yang masih menunggu.');
        }

        if ($jadwalPengganti) {
            // Hapus baris Libur pengganti dahulu agar UNIQUE(petugas_id,tanggal) tidak bentrok.
            // Seluruh langkah berada dalam transaksi, jadi data dipulihkan jika salah satu langkah gagal.
            $stmtHapusLibur = $pdo->prepare('DELETE FROM jadwal WHERE id = ?');
            $stmtHapusLibur->execute([(int)$jadwalPengganti['id']]);
        }

        $stmtUpdateJadwal = $pdo->prepare('UPDATE jadwal SET petugas_id = ? WHERE id = ?');
        $stmtUpdateJadwal->execute([$penggantiId, (int)$pengajuan['jadwal_id']]);

        // Petugas asal menerima status Libur pada tanggal yang sama.
        $sqlInsertLibur = "INSERT INTO jadwal (petugas_id, shift_id, tanggal, status, catatan)
                           VALUES (?, NULL, ?, 'Libur', 'Libur karena pertukaran shift disetujui')";
        $stmtInsertLibur = $pdo->prepare($sqlInsertLibur);
        $stmtInsertLibur->execute([$asalId, $tanggal]);
    }

    $stmtUpdateStatus = $pdo->prepare('UPDATE tukar_shift SET status = ? WHERE id = ?');
    $stmtUpdateStatus->execute([$status, $pengajuanId]);

    $pdo->commit();

    $pesanSukses = $status === 'Disetujui'
        ? 'Pengajuan disetujui. Jadwal kerja dan jadwal libur kedua petugas berhasil ditukar.'
        : 'Pengajuan berhasil ditolak.';
    pesan($pesanSukses);
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    pesan('Pengajuan gagal diproses: ' . $e->getMessage(), 'danger');
}

redirect('index.php');