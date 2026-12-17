<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Sistem Absensi Generus Masjid</title>
  <link rel="stylesheet" href= "https://use.fontawesome.com/releases/v5.15.4/css/all.css">
<link rel="stylesheet" href= "https://unpkg.com/admin-lte@3.2.0/dist/css/adminlte.min.css">
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <ul class="navbar-nav">
      <li class="nav-item"><a class="nav-link" data-widget="pushmenu" href="#"><i class="fas fa-bars"></i></a></li>
    </ul>
    <ul class="navbar-nav ml-auto">
      <li class="nav-item mr-3 mt-1 text-muted">Halo, <b><?= $_SESSION['nama']; ?></b> (<?= ucfirst($_SESSION['role']); ?>)</li>
      <li class="nav-item"><a href="logout.php" class="btn btn-danger btn-sm"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
    </ul>
  </nav>
