<?php
session_start();
date_default_timezone_set('Asia/Jakarta');
$host='localhost'; $dbname='shift_cuci_kendaraan'; $username='root'; $password='';
try {
 $pdo=new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4",$username,$password,[
  PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,
  PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC
 ]);
} catch(PDOException $e) { die("Koneksi database gagal: ".htmlspecialchars($e->getMessage())); }
function e($v){return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');}
function redirect($url){header("Location: $url");exit;}
function pesan($msg,$type='success'){$_SESSION['pesan']=['msg'=>$msg,'type'=>$type];}
function csrf(){if(empty($_SESSION['csrf']))$_SESSION['csrf']=bin2hex(random_bytes(32));return '<input type="hidden" name="csrf" value="'.e($_SESSION['csrf']).'">';}
function cek_csrf(){if($_SERVER['REQUEST_METHOD']==='POST'&&(!isset($_POST['csrf'])||!hash_equals($_SESSION['csrf']??'',$_POST['csrf']))){http_response_code(419);exit('Token tidak valid.');}}
function wajib_login(){if(empty($_SESSION['user_id']) || empty($_SESSION['role']))redirect('../auth/login.php');}
function wajib_admin(){wajib_login();if($_SESSION['role']!=='admin'){http_response_code(403);exit('Akses ditolak. Halaman ini khusus administrator.');}}
function wajib_petugas(){wajib_login();if($_SESSION['role']!=='petugas'){redirect('../dashboard/index.php');}}
