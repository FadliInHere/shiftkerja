<?php
require '../config/koneksi.php';
wajib_admin();
cek_csrf();

$awal = trim($_POST['awal'] ?? '');
$akhir = trim($_POST['akhir'] ?? '');

$mulai = DateTime::createFromFormat('!Y-m-d', $awal);
$selesai = DateTime::createFromFormat('!Y-m-d', $akhir);
$tanggalValid = $mulai
    && $selesai
    && $mulai <= $selesai
    && $mulai->format('Y-m-d') === $awal
    && $selesai->format('Y-m-d') === $akhir;

if (!$tanggalValid) {
    pesan('Rentang tanggal tidak valid.', 'danger');
    redirect('index.php');
}

$petugas = $pdo->query("SELECT id, nama FROM petugas WHERE status = 'Aktif' ORDER BY id")->fetchAll();
$shifts = $pdo->query("SELECT id, nama_shift, kuota FROM shifts ORDER BY jam_mulai, id")->fetchAll();
$aturan = $pdo->query("SELECT maksimal_berturut, libur_mingguan FROM aturan ORDER BY id LIMIT 1")->fetch();

if (!$petugas || !$shifts || !$aturan) {
    pesan('Data petugas aktif, shift, atau aturan kerja belum lengkap.', 'danger');
    redirect('index.php');
}

$ids = array_map(static fn($p) => (int)$p['id'], $petugas);
$jumlahPetugas = count($ids);
$maksimalBerturut = max(1, (int)$aturan['maksimal_berturut']);

// Aturan sistem menetapkan minimal satu hari libur per minggu.
$targetLibur = max(1, min(7, (int)$aturan['libur_mingguan']));

$kebutuhanHarian = 0;
foreach ($shifts as $shift) {
    $kuota = (int)$shift['kuota'];
    if ($kuota < 1) {
        pesan('Kuota shift "' . e($shift['nama_shift']) . '" harus minimal 1 petugas.', 'danger');
        redirect('index.php');
    }
    $kebutuhanHarian += $kuota;
}

if ($kebutuhanHarian < 1) {
    pesan('Belum ada kebutuhan petugas pada shift.', 'danger');
    redirect('index.php');
}

// Batas kerja mingguan dipengaruhi oleh jatah libur dan batas hari kerja berurutan.
// Maksimum hari kerja dalam 7 hari tanpa melampaui streak: 7 - floor(7/(maksimal+1)).
$kapasitasKarenaStreak = (7 * $maksimalBerturut) / ($maksimalBerturut + 1);
$kapasitasKerjaMingguan = min(7 - $targetLibur, $kapasitasKarenaStreak);

if ($kapasitasKerjaMingguan < 1) {
    pesan('Kombinasi aturan maksimal kerja dan libur mingguan tidak memungkinkan jadwal kerja.', 'danger');
    redirect('index.php');
}

$minimalPetugas = (int)ceil(($kebutuhanHarian * 7) / $kapasitasKerjaMingguan);
if ($jumlahPetugas < $minimalPetugas) {
    $selisih = $minimalPetugas - $jumlahPetugas;
    $pesanKurang = 'Petugas aktif belum mencukupi. Kebutuhan shift ' . $kebutuhanHarian
        . ' orang per hari, aturan maksimal kerja ' . $maksimalBerturut
        . ' hari dan libur ' . $targetLibur . ' hari per minggu membutuhkan minimal '
        . $minimalPetugas . ' petugas aktif. Saat ini tersedia ' . $jumlahPetugas
        . '. Tambahkan ' . $selisih . ' petugas atau sesuaikan kuota/aturan.';
    pesan($pesanKurang, 'danger');
    redirect('index.php');
}

try {
    $stmtCek = $pdo->prepare('SELECT COUNT(*) FROM jadwal WHERE tanggal BETWEEN ? AND ?');
    $stmtCek->execute([$awal, $akhir]);
    if ((int)$stmtCek->fetchColumn() > 0) {
        pesan('Rentang tanggal tersebut sudah memiliki jadwal. Hapus jadwal lama terlebih dahulu jika ingin generate ulang.', 'warning');
        redirect('index.php');
    }

    $marks = implode(',', array_fill(0, count($ids), '?'));
    $sqlHist = "SELECT petugas_id, tanggal, shift_id, status
                FROM jadwal
                WHERE petugas_id IN ($marks) AND tanggal < ?
                ORDER BY tanggal DESC, id DESC";
    $histStmt = $pdo->prepare($sqlHist);
    $histStmt->execute(array_merge($ids, [$awal]));

    $history = [];
    foreach ($histStmt->fetchAll() as $row) {
        $history[(int)$row['petugas_id']][] = $row;
    }

    $streak = [];
    $lastShift = [];
    $totalKerja = [];
    $perShift = [];
    $liburTerakhir = [];

    $hariSebelum = (clone $mulai)->modify('-1 day')->format('Y-m-d');
    foreach ($ids as $pid) {
        $streak[$pid] = 0;
        $lastShift[$pid] = null;
        $totalKerja[$pid] = 0;
        $perShift[$pid] = [];
        $liburTerakhir[$pid] = 99;

        $expected = $hariSebelum;
        foreach (($history[$pid] ?? []) as $row) {
            if ($row['tanggal'] !== $expected || $row['status'] !== 'Terjadwal') {
                break;
            }
            $streak[$pid]++;
            $expected = (new DateTime($expected))->modify('-1 day')->format('Y-m-d');
        }

        foreach (($history[$pid] ?? []) as $row) {
            if ($row['status'] === 'Terjadwal' && $row['shift_id'] !== null) {
                $lastShift[$pid] = (int)$row['shift_id'];
                break;
            }
        }

        foreach (($history[$pid] ?? []) as $row) {
            if ($row['status'] === 'Libur') {
                $diffDays = (new DateTime($row['tanggal']))->diff($mulai)->days - 1;
                $liburTerakhir[$pid] = max(0, (int)$diffDays);
                break;
            }
        }
    }

    $jumlahHari = (int)$mulai->diff($selesai)->days + 1;
    $jumlahBaris = 0;
    $cursorLibur = 0;
    $cursorPetugas = 0;

    $pdo->beginTransaction();
    $insert = $pdo->prepare('INSERT INTO jadwal (petugas_id, shift_id, tanggal, status) VALUES (?, ?, ?, ?)');

    // Periode dibagi menjadi blok 7 hari dari tanggal awal generate.
    for ($blokAwal = 0; $blokAwal < $jumlahHari; $blokAwal += 7) {
        $panjangBlok = min(7, $jumlahHari - $blokAwal);
        $liburBlok = array_fill_keys($ids, 0);

        for ($d = 0; $d < $panjangBlok; $d++) {
            $tanggal = (clone $mulai)->modify('+' . ($blokAwal + $d) . ' days')->format('Y-m-d');
            $hariTersisa = $panjangBlok - $d;
            $slotLibur = $jumlahPetugas - $kebutuhanHarian;

            if ($slotLibur < 1) {
                throw new RuntimeException('Tidak ada slot libur harian. Tambahkan petugas aktif atau kurangi kuota shift.');
            }

            $wajib = [];
            foreach ($ids as $pid) {
                $defisitLibur = max(0, $targetLibur - $liburBlok[$pid]);
                $wajibLibur = $streak[$pid] >= $maksimalBerturut
                    || ($defisitLibur > 0 && $defisitLibur >= $hariTersisa);
                if ($wajibLibur) {
                    $wajib[] = $pid;
                }
            }

            if (count($wajib) > $slotLibur) {
                throw new RuntimeException('Aturan libur mingguan dan maksimal kerja tidak dapat dipenuhi pada ' . $tanggal . '. Tambah petugas aktif atau ubah kuota/aturan kerja.');
            }

            $kandidatLibur = $ids;
            usort($kandidatLibur, static function ($a, $b) use (&$wajib, $liburBlok, $targetLibur, $streak, $liburTerakhir, $ids, &$cursorLibur) {
                $wa = in_array($a, $wajib, true) ? 1 : 0;
                $wb = in_array($b, $wajib, true) ? 1 : 0;
                if ($wa !== $wb) {
                    return $wb <=> $wa;
                }

                $da = max(0, $targetLibur - $liburBlok[$a]);
                $db = max(0, $targetLibur - $liburBlok[$b]);
                if ($da !== $db) {
                    return $db <=> $da;
                }

                if ($streak[$a] !== $streak[$b]) {
                    return $streak[$b] <=> $streak[$a];
                }

                if ($liburTerakhir[$a] !== $liburTerakhir[$b]) {
                    return $liburTerakhir[$b] <=> $liburTerakhir[$a];
                }

                $totalIds = count($ids);
                $ia = array_search($a, $ids, true);
                $ib = array_search($b, $ids, true);
                $jarakA = ($ia - $cursorLibur + $totalIds) % $totalIds;
                $jarakB = ($ib - $cursorLibur + $totalIds) % $totalIds;

                return $jarakA <=> $jarakB;
            });

            $petugasLibur = array_slice($kandidatLibur, 0, $slotLibur);
            foreach ($petugasLibur as $pid) {
                $insert->execute([$pid, null, $tanggal, 'Libur']);
                $jumlahBaris++;
                $liburBlok[$pid]++;
                $streak[$pid] = 0;
                $liburTerakhir[$pid] = 0;
            }

            $lastOff = end($petugasLibur);
            if ($lastOff !== false) {
                $cursorLibur = (array_search($lastOff, $ids, true) + 1) % $jumlahPetugas;
            }

            $bekerja = array_values(array_diff($ids, $petugasLibur));
            foreach ($shifts as $shift) {
                $sid = (int)$shift['id'];
                $kuota = (int)$shift['kuota'];

                for ($slot = 0; $slot < $kuota; $slot++) {
                    if (!$bekerja) {
                        throw new RuntimeException('Petugas tidak cukup untuk memenuhi kuota shift pada ' . $tanggal . '.');
                    }

                    usort($bekerja, static function ($a, $b) use ($sid, $lastShift, $perShift, $totalKerja, $ids, &$cursorPetugas) {
                        $ulangA = ($lastShift[$a] === $sid) ? 1 : 0;
                        $ulangB = ($lastShift[$b] === $sid) ? 1 : 0;
                        if ($ulangA !== $ulangB) {
                            return $ulangA <=> $ulangB;
                        }

                        $ca = $perShift[$a][$sid] ?? 0;
                        $cb = $perShift[$b][$sid] ?? 0;
                        if ($ca !== $cb) {
                            return $ca <=> $cb;
                        }

                        if ($totalKerja[$a] !== $totalKerja[$b]) {
                            return $totalKerja[$a] <=> $totalKerja[$b];
                        }

                        $totalIds = count($ids);
                        $ia = array_search($a, $ids, true);
                        $ib = array_search($b, $ids, true);
                        $jarakA = ($ia - $cursorPetugas + $totalIds) % $totalIds;
                        $jarakB = ($ib - $cursorPetugas + $totalIds) % $totalIds;

                        return $jarakA <=> $jarakB;
                    });

                    $pid = array_shift($bekerja);
                    $insert->execute([$pid, $sid, $tanggal, 'Terjadwal']);
                    $jumlahBaris++;
                    $streak[$pid]++;
                    $liburTerakhir[$pid]++;
                    $lastShift[$pid] = $sid;
                    $totalKerja[$pid]++;
                    $perShift[$pid][$sid] = ($perShift[$pid][$sid] ?? 0) + 1;
                    $cursorPetugas = (array_search($pid, $ids, true) + 1) % $jumlahPetugas;
                }
            }

            foreach ($bekerja as $pid) {
                // Tidak seharusnya tersisa karena kuota harian dihitung sebelum penempatan.
                throw new RuntimeException('Terdapat petugas yang belum mendapatkan penempatan pada ' . $tanggal . '.');
            }
        }

        if ($panjangBlok === 7) {
            foreach ($ids as $pid) {
                if ($liburBlok[$pid] < $targetLibur) {
                    throw new RuntimeException('Jatah libur mingguan petugas ID ' . $pid . ' belum terpenuhi.');
                }
            }
        }
    }

    $pdo->commit();

    $catatanBlok = ($jumlahHari % 7 !== 0)
        ? ' Catatan: blok terakhir kurang dari 7 hari, jadi pemeriksaan jatah libur penuh berlaku setelah periode 7 hari lengkap.'
        : '';
    $pesanSukses = 'Generate berhasil. ' . $jumlahBaris . ' baris jadwal dibuat. Kebutuhan harian '
        . $kebutuhanHarian . ' petugas, minimal petugas berdasarkan aturan ' . $minimalPetugas
        . '. Rotasi dan pemerataan shift diterapkan, batas kerja ' . $maksimalBerturut
        . ' hari, serta libur mingguan minimal ' . $targetLibur . ' hari.' . $catatanBlok;

    pesan($pesanSukses);
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    pesan('Generate gagal: ' . $e->getMessage(), 'danger');
}

redirect('index.php');