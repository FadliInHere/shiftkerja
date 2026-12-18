<?php
require '../config/koneksi.php';wajib_admin();$id=(int)($_GET['id']??0);$pdo->prepare("DELETE FROM petugas WHERE id=?")->execute([$id]);pesan('Data petugas dihapus.');redirect('index.php');
