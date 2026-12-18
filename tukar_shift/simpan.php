<?php
require '../config/koneksi.php';wajib_admin();cek_csrf();
$jid=(int)($_POST['jadwal_id']??0);$pid=(int)($_POST['petugas_pengganti_id']??0);$alasan=trim($_POST['alasan']??'');
$q=$pdo->prepare("SELECT petugas_id,tanggal FROM jadwal WHERE id=? AND status='Terjadwal' AND tanggal>=CURDATE()");$q->execute([$jid]);$j=$q->fetch();
if(!$j||$pid===(int)$j['petugas_id']||$alasan===''){pesan('Data pengajuan tidak valid.','danger');redirect('tambah.php');}
$q=$pdo->prepare("SELECT COUNT(*) FROM petugas WHERE id=? AND status='Aktif'");$q->execute([$pid]);if(!$q->fetchColumn()){pesan('Petugas pengganti tidak valid.','danger');redirect('tambah.php');}
$q=$pdo->prepare("SELECT COUNT(*) FROM jadwal WHERE petugas_id=? AND tanggal=? AND status='Terjadwal'");$q->execute([$pid,$j['tanggal']]);if($q->fetchColumn()){pesan('Petugas pengganti sudah memiliki jadwal pada tanggal tersebut.','danger');redirect('tambah.php');}
$q=$pdo->prepare("SELECT COUNT(*) FROM tukar_shift t JOIN jadwal x ON x.id=t.jadwal_id WHERE t.petugas_pengganti_id=? AND x.tanggal=? AND t.status='Menunggu'");$q->execute([$pid,$j['tanggal']]);if($q->fetchColumn()){pesan('Petugas tersebut sudah memiliki pengajuan pengganti yang menunggu.','danger');redirect('tambah.php');}
$pdo->prepare("INSERT INTO tukar_shift(jadwal_id,petugas_asal_id,petugas_pengganti_id,alasan) VALUES(?,?,?,?)")->execute([$jid,(int)$j['petugas_id'],$pid,$alasan]);pesan('Pengajuan berhasil dibuat.');redirect('index.php');
