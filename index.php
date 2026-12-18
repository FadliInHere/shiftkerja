<?php
require 'config/koneksi.php';
if(!empty($_SESSION['user_id'])){header('Location: '.($_SESSION['role']==='admin'?'dashboard/index.php':'area_petugas/index.php'));exit;}
header('Location: auth/login.php');exit;
