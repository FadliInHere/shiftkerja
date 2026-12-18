<?php
$isAdmin = ($_SESSION['role'] ?? '') === 'admin';
$homeUrl = $isAdmin ? '../dashboard/index.php' : '../area_petugas/index.php';
?>
<aside class="app-sidebar bg-dark shadow" data-bs-theme="dark">
  <div class="sidebar-brand">
    <a href="<?= e($homeUrl) ?>" class="brand-link">
      <span class="brand-text fw-light">ShiftWash</span>
    </a>
  </div>
  <div class="sidebar-wrapper">
    <nav class="mt-2">
      <ul class="nav sidebar-menu flex-column" role="menu">
        <li class="nav-item">
          <a href="<?= e($homeUrl) ?>" class="nav-link">
            <i class="nav-icon bi bi-speedometer2"></i>
            <p>Dashboard</p>
          </a>
        </li>

        <?php if ($isAdmin): ?>
          <li class="nav-header">DATA MASTER</li>
          <li class="nav-item">
            <a href="../petugas/index.php" class="nav-link">
              <i class="nav-icon bi bi-people"></i>
              <p>Data Petugas</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="../shift/index.php" class="nav-link">
              <i class="nav-icon bi bi-clock"></i>
              <p>Jenis Shift</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="../aturan/index.php" class="nav-link">
              <i class="nav-icon bi bi-sliders"></i>
              <p>Aturan Kerja</p>
            </a>
          </li>

          <li class="nav-header">OPERASIONAL</li>
          <li class="nav-item">
            <a href="../jadwal/index.php" class="nav-link">
              <i class="nav-icon bi bi-calendar-week"></i>
              <p>Jadwal & Generator</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="../tukar_shift/index.php" class="nav-link">
              <i class="nav-icon bi bi-arrow-left-right"></i>
              <p>Persetujuan Tukar Shift</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="../laporan/index.php" class="nav-link">
              <i class="nav-icon bi bi-file-earmark-bar-graph"></i>
              <p>Laporan</p>
            </a>
          </li>
        <?php else: ?>
          <li class="nav-header">MENU PETUGAS</li>
          <li class="nav-item">
            <a href="../area_petugas/jadwal.php" class="nav-link">
              <i class="nav-icon bi bi-calendar-week"></i>
              <p>Jadwal Saya</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="../area_petugas/tukar.php" class="nav-link">
              <i class="nav-icon bi bi-arrow-left-right"></i>
              <p>Pengajuan Tukar Shift</p>
            </a>
          </li>
        <?php endif; ?>
      </ul>
    </nav>
  </div>
</aside>