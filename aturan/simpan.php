<?php
require '../config/koneksi.php';
wajib_admin();
cek_csrf();

$maksBerturut = max(1, (int)($_POST['maksimal_berturut'] ?? 0));
$liburMingguan = max(1, min(7, (int)($_POST['libur_mingguan'] ?? 0)));

$stmt = $pdo->prepare("UPDATE aturan SET maksimal_berturut = ?, libur_mingguan = ? WHERE id = 1");
$stmt->execute([$maksBerturut, $liburMingguan]);

pesan('Aturan kerja diperbarui.');
redirect('index.php');