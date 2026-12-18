<?php
require '../config/koneksi.php';
wajib_admin();

$shiftId = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('DELETE FROM shifts WHERE id = ?');
$stmt->execute([$shiftId]);

pesan('Shift dihapus.');
redirect('index.php');