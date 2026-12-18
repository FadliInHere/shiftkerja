<?php
require '../config/koneksi.php';
wajib_admin();
cek_csrf();

$id = (int)($_POST['id'] ?? 0);
$status = $_POST['status'] ?? '';
if (!in_array($status, ['Disetujui', 'Ditolak'], true) || $id < 1) {
    pesan('Permintaan tidak valid.', 'danger');
    redirect('index.php');
}

try {
    $pdo->beginTransaction();
    $q = $pdo->prepare("SELECT t.id,t.jadwal_id,t.petugas_asal_id,t.petugas_pengganti_id,t.status,j.petugas_id,j.tanggal,j.status AS status_jadwal
        FROM tukar_shift t JOIN jadwal j ON j.id=t.jadwal_id WHERE t.id=? FOR UPDATE");
    $q->execute([$id]);
    $t = $q->fetch();
    if (!$t || $t['status'] !== 'Menunggu' || $t['status_jadwal'] !== 'Terjadwal' || (int)$t['petugas_id'] !== (int)$t['petugas_asal_id']) {
        throw new RuntimeException('Pengajuan tidak ditemukan, sudah diproses, atau jadwal asal sudah berubah.');
    }

    if ($status === 'Disetujui') {
        $asal = (int)$t['petugas_asal_id'];
        $pengganti = (int)$t['petugas_pengganti_id'];
        $tanggal = $t['tanggal'];
        if ($asal === $pengganti) throw new RuntimeException('Petugas asal dan pengganti tidak boleh sama.');

        $q = $pdo->prepare("SELECT id,status FROM jadwal WHERE petugas_id=? AND tanggal=? FOR UPDATE");
        $q->execute([$pengganti, $tanggal]);
        $jadwalPengganti = $q->fetch();
        if ($jadwalPengganti && $jadwalPengganti['status'] !== 'Libur') {
            throw new RuntimeException('Petugas pengganti sudah memiliki jadwal kerja pada tanggal tersebut.');
        }
        $q = $pdo->prepare("SELECT COUNT(*) FROM tukar_shift t JOIN jadwal j ON j.id=t.jadwal_id
            WHERE t.id<>? AND t.petugas_pengganti_id=? AND j.tanggal=? AND t.status='Menunggu'");
        $q->execute([$id, $pengganti, $tanggal]);
        if ((int)$q->fetchColumn() > 0) throw new RuntimeException('Petugas pengganti sedang digunakan dalam pengajuan lain yang masih menunggu.');

        if ($jadwalPengganti) {
            // Hapus baris Libur pengganti dahulu agar UNIQUE(petugas_id,tanggal) tidak bentrok.
            // Seluruh langkah berada dalam transaksi, jadi data dipulihkan jika salah satu langkah gagal.
            $pdo->prepare('DELETE FROM jadwal WHERE id=?')->execute([(int)$jadwalPengganti['id']]);
        }
        $pdo->prepare('UPDATE jadwal SET petugas_id=? WHERE id=?')->execute([$pengganti, (int)$t['jadwal_id']]);
        // Petugas asal menerima status Libur pada tanggal yang sama.
        $pdo->prepare("INSERT INTO jadwal(petugas_id,shift_id,tanggal,status,catatan) VALUES(?,NULL,?,'Libur','Libur karena pertukaran shift disetujui')")->execute([$asal, $tanggal]);
    }

    $pdo->prepare('UPDATE tukar_shift SET status=? WHERE id=?')->execute([$status, $id]);
    $pdo->commit();
    pesan($status === 'Disetujui' ? 'Pengajuan disetujui. Jadwal kerja dan jadwal libur kedua petugas berhasil ditukar.' : 'Pengajuan berhasil ditolak.');
} catch (Throwable $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    pesan('Pengajuan gagal diproses: '.$e->getMessage(), 'danger');
}
redirect('index.php');
