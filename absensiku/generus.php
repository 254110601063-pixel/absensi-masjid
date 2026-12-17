<?php
include 'config.php';
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'sekretaris') { header("Location: login.php"); exit; }

// Proses Tambah Data
if (isset($_POST['tambah'])) {
    $db->insert('generus', [
        'nama_lengkap'  => $_POST['nama_lengkap'],
        'jenis_kelamin' => $_POST['jenis_kelamin'],
        'usia'          => $_POST['usia'],
        'status_aktif'  => 'Aktif'
    ]);
    header("Location: generus.php");
    exit;
}

// Proses Hapus Data
if (isset($_GET['hapus'])) {
    $db->del('generus', ['id_generus' => $_GET['hapus']]);
    header("Location: generus.php");
    exit;
}

$data_generus = $db->show('generus');

include 'layout/header.php';
include 'layout/sidebar.php';
?>

<h3>Kelola Data Generus Muda</h3>

<div class="card card-primary mt-3">
  <div class="card-header"><h3 class="card-title">Tambah Anggota Baru</h3></div>
  <form method="POST">
    <div class="card-body row">
      <div class="col-md-5 mb-2">
        <input type="text" name="nama_lengkap" class="form-control" placeholder="Nama Lengkap Generus" required>
      </div>
      <div class="col-md-3 mb-2">
        <select name="jenis_kelamin" class="form-control" required>
          <option value="L">Laki-laki</option>
          <option value="P">Perempuan</option>
        </select>
      </div>
      <div class="col-md-2 mb-2">
        <input type="number" name="usia" class="form-control" placeholder="Usia" required>
      </div>
      <div class="col-md-2 mb-2">
        <button type="submit" name="tambah" class="btn btn-primary btn-block">Simpan</button>
      </div>
    </div>
  </form>
</div>

<div class="card">
  <div class="card-body table-responsive">
    <table class="table table-bordered table-striped">
      <thead>
        <tr>
          <th>No</th>
          <th>Nama Lengkap</th>
          <th>L/P</th>
          <th>Usia</th>
          <th>Status</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php $no = 1; foreach ($data_generus as $row): ?>
        <tr>
          <td><?= $no++; ?></td>
          <td><?= htmlspecialchars($row['nama_lengkap']); ?></td>
          <td><?= $row['jenis_kelamin']; ?></td>
          <td><?= $row['usia']; ?> Thn</td>
          <td><span class="badge badge-success"><?= $row['status_aktif']; ?></span></td>
          <td>
            <a href="generus.php?hapus=<?= $row['id_generus']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus data ini?')">Hapus</a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include 'layout/footer.php'; ?>

