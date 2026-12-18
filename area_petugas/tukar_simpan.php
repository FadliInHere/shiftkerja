<?php
require '../config/koneksi.php';wajib_petugas();cek_csrf();
$jid=(int)($_POST['jadwal_id']??0);$pid=(int)($_POST['petugas_pengganti_id']??0);$id=(int)$_SESSION['user_id'];$alasan=trim($_POST['alasan']??'');
$q=$pdo->prepare("SELECT petugas_id,tanggal FROM jadwal WHERE id=? AND status='Terjadwal' AND tanggal>=CURDATE()");$q->execute([$jid]);$j=$q->fetch();
if(!$j||(int)$j['petugas_id']!==$id||$pid===$id||$alasan===''){pesan('Data pengajuan tidak valid.','danger');redirect('tukar.php');}
$q=$pdo->prepare("SELECT COUNT(*) FROM petugas WHERE id=? AND status='Aktif'");$q->execute([$pid]);if(!$q->fetchColumn()){pesan('Petugas pengganti tidak valid.','danger');redirect('tukar.php');}
$q=$pdo->prepare("SELECT COUNT(*) FROM jadwal WHERE petugas_id=? AND tanggal=? AND status='Terjadwal'");$q->execute([$pid,$j['tanggal']]);if($q->fetchColumn()){pesan('Jadwal petugas tersebut baru saja terisi. Silakan pilih petugas lain.','danger');redirect('tukar.php');}
$q=$pdo->prepare("SELECT COUNT(*) FROM tukar_shift t JOIN jadwal x ON x.id=t.jadwal_id WHERE t.petugas_pengganti_id=? AND x.tanggal=? AND t.status='Menunggu'");$q->execute([$pid,$j['tanggal']]);if($q->fetchColumn()){pesan('Petugas tersebut sudah memiliki pengajuan pengganti yang menunggu pada tanggal itu.','danger');redirect('tukar.php');}
$pdo->prepare("INSERT INTO tukar_shift(jadwal_id,petugas_asal_id,petugas_pengganti_id,alasan) VALUES(?,?,?,?)")->execute([$jid,$id,$pid,$alasan]);pesan('Pengajuan berhasil dikirim dan menunggu persetujuan admin.');redirect('tukar.php');
