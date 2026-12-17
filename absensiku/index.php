<?php
include 'config.php';
if (!isset($_SESSION['role'])) { header("Location: login.php"); exit; }

$jml_generus = $db->countWhere('generus', ['status_aktif' => 'Aktif']);
$pertemuan_bulan_ini = $db->sql("SELECT * FROM pertemuan WHERE MONTH(tanggal)=MONTH(CURRENT_DATE()) AND YEAR(tanggal)=YEAR(CURRENT_DATE())");
$jml_pertemuan = count($pertemuan_bulan_ini);

include 'layout/header.php';
include 'layout/sidebar.php';
?>

<h3>Dashboard Utama</h3>
<div class="row mt-3">
  <div class="col-md-6">
    <div class="small-box bg-info">
      <div class="inner">
        <h3><?= $jml_generus; ?></h3>
        <p>Total Generus Muda Aktif</p>
      </div>
      <div class="icon"><i class="fas fa-users"></i></div>
    </div>
  </div>
  <div class="col-md-6">
    <div class="small-box bg-success">
      <div class="inner">
        <h3><?= $jml_pertemuan; ?></h3>
        <p>Pertemuan Pengajian Bulan Ini</p>
      </div>
      <div class="icon"><i class="fas fa-calendar-check"></i></div>
    </div>
  </div>
</div>

<?php include 'layout/footer.php'; ?>
