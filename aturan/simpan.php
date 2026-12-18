<?php
require '../config/koneksi.php';wajib_admin();cek_csrf();$pdo->prepare("UPDATE aturan SET maksimal_berturut=?,libur_mingguan=? WHERE id=1")->execute([max(1,(int)$_POST['maksimal_berturut']),max(1,min(7,(int)$_POST['libur_mingguan']))]);pesan('Aturan kerja diperbarui.');redirect('index.php');
