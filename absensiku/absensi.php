<?php
include 'config.php';
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'sekretaris') { header("Location: login.php"); exit; }

if (isset($_POST['simpan_absensi'])) {
    $db->insert('pertemuan', [
        'tanggal'          => $_POST['tanggal'],
        'materi_pengajian' => $_POST['materi_pengajian']
    ]);
    $last = $db->sql("SELECT MAX(id_pertemuan) AS id FROM pertemuan");
    $id_pertemuan = $last[0]['id'];

    if (isset($_POST['status'])) {
        foreach ($_POST['status'] as $id_generus => $status) {
            $db->insert('absensi', [
                'id_pertemuan' => $id_pertemuan,
                'id_generus'   => $id_generus,
                'status'       => $status
            ]);
        }
    }
    echo "<script>alert('Absensi berhasil disimpan!'); window.location='laporan.php';</script>"; exit;
}

$generus_aktif = $db->getWhere('generus', ['status_aktif' => 'Aktif']);
include 'layout/header.php';
include 'layout/sidebar.php';
?>
<h3>Input Absensi Pengajian</h3>
<form method="POST">
  <div class="card card-success mt-3">
    <div class="card-header"><h3 class="card-title">Detail Pertemuan</h3></div>
    <div class="card-body row">
      <div class="col-md-4 mb-2">
        <label>Tanggal Pengajian</label>
        <input type="date" name="tanggal" class="form-control" value="<?= date('Y-m-d'); ?>" required>
      </div>
      <div class="col-md-8 mb-2">
        <label>Materi Pengajian</label>
        <input type="text" name="materi_pengajian" class="form-control" placeholder="Contoh: Kajian Kitab / Al-Qur'an" required>
      </div>
    </div>
  </div>

  <div class="card">
    <div class="card-body table-responsive">
      <table class="table table-bordered">
        <thead><tr><th>No</th><th>Nama Generus</th><th>Status Kehadiran</th></tr></thead>
        <tbody>
          <?php $no = 1; foreach ($generus_aktif as $g): ?>
          <tr>
            <td><?= $no++; ?></td>
            <td><?= htmlspecialchars($g['nama_lengkap']); ?></td>
            <td>
              <label class="mr-3"><input type="radio" name="status[<?= $g['id_generus']; ?>]" value="Hadir" checked> Hadir</label>
              <label class="mr-3"><input type="radio" name="status[<?= $g['id_generus']; ?>]" value="Izin"> Izin</label>
              <label class="mr-3"><input type="radio" name="status[<?= $g['id_generus']; ?>]" value="Sakit"> Sakit</label>
              <label><input type="radio" name="status[<?= $g['id_generus']; ?>]" value="Alpa"> Alpa</label>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
      <button type="submit" name="simpan_absensi" class="btn btn-success mt-3">Simpan Semua Absensi</button>
    </div>
  </div>
</form>
<?php include 'layout/footer.php'; ?>
