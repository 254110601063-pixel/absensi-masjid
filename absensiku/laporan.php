<?php
include 'config.php';
if (!isset($_SESSION['role'])) { header("Location: login.php"); exit; }

$bulan = isset($_GET['bulan']) ? $_GET['bulan'] : date('m');
$tahun = isset($_GET['tahun']) ? $_GET['tahun'] : date('Y');

// Hitung total pertemuan pada bulan & tahun terpilih
$data_pertemuan = $db->sql("SELECT * FROM pertemuan WHERE MONTH(tanggal) = '$bulan' AND YEAR(tanggal) = '$tahun'");
$total_pertemuan = count($data_pertemuan);

// Ambil rekap kehadiran setiap generus
$laporan = $db->sql("
    SELECT 
        g.id_generus,
        g.nama_lengkap,
        COUNT(CASE WHEN a.status = 'Hadir' THEN 1 END) AS hadir,
        COUNT(CASE WHEN a.status = 'Izin' THEN 1 END) AS izin,
        COUNT(CASE WHEN a.status = 'Sakit' THEN 1 END) AS sakit,
        COUNT(CASE WHEN a.status = 'Alpa' THEN 1 END) AS alpa
    FROM generus g
    LEFT JOIN absensi a ON g.id_generus = a.id_generus
    LEFT JOIN pertemuan p ON a.id_pertemuan = p.id_pertemuan 
        AND MONTH(p.tanggal) = '$bulan' 
        AND YEAR(p.tanggal) = '$tahun'
    WHERE g.status_aktif = 'Aktif'
    GROUP BY g.id_generus, g.nama_lengkap
    ORDER BY g.nama_lengkap ASC
");

include 'layout/header.php';
include 'layout/sidebar.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h3>Laporan Kehadiran & Persentase Bulanan</h3>
  <button onclick="window.print()" class="btn btn-secondary"><i class="fas fa-print"></i> Cetak Laporan</button>
</div>

<div class="card card-primary">
  <div class="card-body">
    <form method="GET" class="row">
      <div class="col-md-4 mb-2">
        <select name="bulan" class="form-control">
          <?php
          $nama_bulan = [
              '01'=>'Januari', '02'=>'Februari', '03'=>'Maret', '04'=>'April',
              '05'=>'Mei', '06'=>'Juni', '07'=>'Juli', '08'=>'Agustus',
              '09'=>'September', '10'=>'Oktober', '11'=>'November', '12'=>'Desember'
          ];
          foreach ($nama_bulan as $kode => $nama) {
              $selected = ($bulan == $kode) ? 'selected' : '';
              echo "<option value='$kode' $selected>$nama</option>";
          }
          ?>
        </select>
      </div>
      <div class="col-md-4 mb-2">
        <select name="tahun" class="form-control">
          <?php for ($y = 2025; $y <= 2027; $y++): ?>
            <option value="<?= $y; ?>" <?= ($tahun == $y) ? 'selected' : ''; ?>><?= $y; ?></option>
          <?php endfor; ?>
        </select>
      </div>
      <div class="col-md-4 mb-2">
        <button type="submit" class="btn btn-primary btn-block">Tampilkan Laporan</button>
      </div>
    </form>
  </div>
</div>

<div class="card">
  <div class="card-header">
    <h3 class="card-title">Periode: <b><?= $nama_bulan[$bulan] . " " . $tahun; ?></b> | Total Pertemuan: <b><?= $total_pertemuan; ?> Kali</b></h3>
  </div>
  <div class="card-body table-responsive">
    <table class="table table-bordered table-striped">
      <thead>
        <tr>
          <th>No</th>
          <th>Nama Lengkap</th>
          <th>Hadir</th>
          <th>Izin</th>
          <th>Sakit</th>
          <th>Alpa</th>
          <th>Persentase Kehadiran</th>
        </tr>
      </thead>
      <tbody>
        <?php $no = 1; foreach ($laporan as $row): 
          $persentase = ($total_pertemuan > 0) ? round(($row['hadir'] / $total_pertemuan) * 100, 1) : 0;
        ?>
        <tr>
          <td><?= $no++; ?></td>
          <td><?= htmlspecialchars($row['nama_lengkap']); ?></td>
          <td><?= $row['hadir']; ?></td>
          <td><?= $row['izin']; ?></td>
          <td><?= $row['sakit']; ?></td>
          <td><?= $row['alpa']; ?></td>
          <td>
            <b><?= $persentase; ?>%</b>
            <div class="progress progress-xs mt-1">
              <div class="progress-bar bg-success" style="width: <?= $persentase; ?>%"></div>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include 'layout/footer.php'; ?>
