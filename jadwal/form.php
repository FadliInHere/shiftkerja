<?php
require '../config/koneksi.php';wajib_admin();cek_csrf();$id=(int)($_POST['id']??0);$pid=(int)$_POST['petugas_id'];$tanggal=$_POST['tanggal'];$status=$_POST['status'];$sid=($status==='Libur'||($_POST['shift_id']??'')==='')?null:(int)$_POST['shift_id'];
if($status==='Terjadwal'&&!$sid){pesan('Pilih jenis shift.','danger');redirect($id?'edit.php?id='.$id:'tambah.php');}
try{
 if($id){$q=$pdo->prepare("SELECT COUNT(*) FROM jadwal WHERE petugas_id=? AND tanggal=? AND id<>?");$q->execute([$pid,$tanggal,$id]);}
 else{$q=$pdo->prepare("SELECT COUNT(*) FROM jadwal WHERE petugas_id=? AND tanggal=?");$q->execute([$pid,$tanggal]);}
 if($q->fetchColumn())throw new Exception('Petugas sudah memiliki jadwal pada tanggal tersebut.');
 if($id)$pdo->prepare("UPDATE jadwal SET petugas_id=?,shift_id=?,tanggal=?,status=?,catatan=? WHERE id=?")->execute([$pid,$sid,$tanggal,$status,trim($_POST['catatan']),$id]);
 else $pdo->prepare("INSERT INTO jadwal(petugas_id,shift_id,tanggal,status,catatan) VALUES(?,?,?,?,?)")->execute([$pid,$sid,$tanggal,$status,trim($_POST['catatan'])]);
 pesan('Jadwal berhasil disimpan.');
}catch(Throwable $e){pesan($e->getMessage(),'danger');}
redirect('index.php');
