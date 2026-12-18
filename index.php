<?php
require 'config/koneksi.php';

if (!empty($_SESSION['user_id'])) {
    $role = $_SESSION['role'] ?? '';
    $targetUrl = $role === 'admin' ? 'dashboard/index.php' : 'area_petugas/index.php';
    header('Location: ' . $targetUrl);
    exit;
}

header('Location: auth/login.php');
exit;