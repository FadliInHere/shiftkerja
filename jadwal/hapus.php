<?php
require '../config/koneksi.php';wajib_admin();$pdo->prepare("DELETE FROM jadwal WHERE id=?")->execute([(int)($_GET['id']??0)]);pesan('Jadwal dihapus.');redirect('index.php');
