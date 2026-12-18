<?php
require '../config/koneksi.php';
wajib_admin();

$petugasId = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('DELETE FROM petugas WHERE id = ?');
$stmt->execute([$petugasId]);

pesan('Data petugas dihapus.');
redirect('index.php');