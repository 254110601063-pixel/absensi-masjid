<?php
include 'config.php';

if (isset($_POST['login'])) {
    $where = [
        'username' => $_POST['username'],
        'password' => md5($_POST['password'])
    ];

    if ($db->countWhere('users', $where) > 0) {
        $data = $db->get('users', $where);
        $_SESSION['id_user'] = $data['id_user'];
        $_SESSION['nama']    = $data['nama'];
        $_SESSION['role']    = $data['role'];
        header("Location: index.php");
        exit;
    } else {
        $error = "Username atau Password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Login - Absensi Masjid</title>
  <link rel="stylesheet" href="https://jsdelivr.net">
</head>
<body class="hold-transition login-page">
<div class="login-box">
  <div class="card card-outline card-primary">
    <div class="card-header text-center"><b>Sistem Absensi</b> Masjid</div>
    <div class="card-body">
      <?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
      <form method="POST">
        <div class="input-group mb-3">
          <input type="text" name="username" class="form-control" placeholder="Username" required>
        </div>
        <div class="input-group mb-3">
          <input type="password" name="password" class="form-control" placeholder="Password" required>
        </div>
        <button type="submit" name="login" class="btn btn-primary btn-block">Masuk</button>
      </form>
      <small class="text-muted d-block mt-3">Akun: <b>sekretaris</b> / <b>pengurus</b> (Pass: <b>admin123</b>)</small>
    </div>
  </div>
</div>
</body>
</html>
