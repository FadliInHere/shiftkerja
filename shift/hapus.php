<?php
require '../config/koneksi.php';wajib_admin();$pdo->prepare("DELETE FROM shifts WHERE id=?")->execute([(int)($_GET['id']??0)]);pesan('Shift dihapus.');redirect('index.php');
