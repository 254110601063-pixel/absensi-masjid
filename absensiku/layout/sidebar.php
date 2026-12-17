  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="index.php" class="brand-link text-center">
      <span class="brand-text font-weight-bold">ABSENSI MASJID</span>
    </a>
    <div class="sidebar">
      <nav class="mt-3">
        <ul class="nav nav-pills nav-sidebar flex-column">
          <li class="nav-item">
            <a href="index.php" class="nav-link"><i class="nav-icon fas fa-tachometer-alt"></i><p>Dashboard</p></a>
          </li>
          <?php if($_SESSION['role'] == 'sekretaris'): ?>
          <li class="nav-item">
            <a href="generus.php" class="nav-link"><i class="nav-icon fas fa-users"></i><p>Data Generus</p></a>
          </li>
          <li class="nav-item">
            <a href="absensi.php" class="nav-link"><i class="nav-icon fas fa-check-square"></i><p>Input Absensi</p></a>
          </li>
          <?php endif; ?>
          <li class="nav-item">
            <a href="laporan.php" class="nav-link"><i class="nav-icon fas fa-file-alt"></i><p>Laporan Bulanan</p></a>
          </li>
        </ul>
      </nav>
    </div>
  </aside>
  <div class="content-wrapper p-4">
