<?php
$userName = $_SESSION['user_nama'] ?? 'Pengguna';
$roleLabel = ucfirst($_SESSION['role'] ?? '');
?>
<nav class="app-header navbar navbar-expand bg-body">
  <div class="container-fluid">
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-lte-toggle="sidebar" href="#">
          <i class="bi bi-list"></i>
        </a>
      </li>
      <li class="nav-item">
        <span class="nav-link">Sistem Penjadwalan Shift Petugas</span>
      </li>
    </ul>
    <ul class="navbar-nav ms-auto">
      <li class="nav-item">
        <span class="nav-link">
          <i class="bi bi-person-circle"></i>
          <?= e($userName) ?> (<?= e($roleLabel) ?>)
        </span>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="../auth/logout.php">
          <i class="bi bi-box-arrow-right"></i> Keluar
        </a>
      </li>
    </ul>
  </div>
</nav>