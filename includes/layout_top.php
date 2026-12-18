<?php
include __DIR__ . '/header.php';
include __DIR__ . '/navbar.php';
include __DIR__ . '/sidebar.php';

$roleLabel = ucfirst($_SESSION['role'] ?? '');
?>
<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <h3><?= e($judul_halaman) ?></h3>
      <small class="text-secondary">Jasa Cuci Kendaraan • Panel <?= e($roleLabel) ?></small>
    </div>
  </div>
  <div class="app-content">
    <div class="container-fluid">
      <?php if ($pesan_flash): ?>
        <div class="alert alert-<?= e($pesan_flash['type']) ?> alert-dismissible">
          <button class="btn-close" data-bs-dismiss="alert"></button>
          <?= e($pesan_flash['msg']) ?>
        </div>
      <?php endif; ?>