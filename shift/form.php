<?php
require '../config/koneksi.php';wajib_admin();cek_csrf();$id=(int)($_POST['id']??0);$data=[trim($_POST['nama_shift']),$_POST['jam_mulai'],$_POST['jam_selesai'],max(1,(int)$_POST['kuota']),trim($_POST['keterangan'])];
if($id){$data[]=$id;$pdo->prepare("UPDATE shifts SET nama_shift=?,jam_mulai=?,jam_selesai=?,kuota=?,keterangan=? WHERE id=?")->execute($data);}else{$pdo->prepare("INSERT INTO shifts(nama_shift,jam_mulai,jam_selesai,kuota,keterangan) VALUES(?,?,?,?,?)")->execute($data);}
pesan('Data shift disimpan.');redirect('index.php');
