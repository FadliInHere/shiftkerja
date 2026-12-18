<?php
require '../config/koneksi.php';
wajib_admin();

$jadwalId = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("DELETE FROM jadwal WHERE id = ?");
$stmt->execute([$jadwalId]);

pesan('Jadwal dihapus.');
redirect('index.php');