<?php
require '../config/koneksi.php';
wajib_admin();
header('Content-Type: application/json; charset=utf-8');
$jadwalId=(int)($_GET['jadwal_id']??0);
$q=$pdo->prepare("SELECT petugas_id,tanggal FROM jadwal WHERE id=? AND status='Terjadwal'");
$q->execute([$jadwalId]);
$j=$q->fetch();
if(!$j){echo json_encode([]);exit;}
$q=$pdo->prepare("SELECT p.id,p.nama FROM petugas p
 WHERE p.status='Aktif' AND p.id<>?
 AND NOT EXISTS (SELECT 1 FROM jadwal x WHERE x.petugas_id=p.id AND x.tanggal=? AND x.status='Terjadwal')
 AND NOT EXISTS (SELECT 1 FROM tukar_shift t JOIN jadwal y ON y.id=t.jadwal_id WHERE t.petugas_pengganti_id=p.id AND y.tanggal=? AND t.status='Menunggu')
 ORDER BY p.nama");
$q->execute([(int)$j['petugas_id'],$j['tanggal'],$j['tanggal']]);
echo json_encode($q->fetchAll());
