<?php
include "config.php";
$error = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pw = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $st = $conn->prepare("INSERT INTO users (nama,username,password,role) VALUES (?,?,?, 'siswa')");
    $st->bind_param("sss", $_POST['nama'], $_POST['username'], $pw);
    try {
        $st->execute();
        $_SESSION['pesan'] = "Pendaftaran berhasil, silakan login.";
        header("Location: login.php"); exit;
    } catch (mysqli_sql_exception $ex) { $error = "Username sudah dipakai!"; }
}
$judul = "Daftar";
include "includes/header.php";
?>
<div class="login-box">
  <div class="card p-4">
    <h4 class="text-success fw-bold text-center mb-3">Daftar Akun Siswa</h4>
    <?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
    <form method="post">
      <div class="mb-3"><label class="form-label">Nama Lengkap</label><input name="nama" class="form-control" required></div>
      <div class="mb-3"><label class="form-label">Username</label><input name="username" class="form-control" required></div>
      <div class="mb-3"><label class="form-label">Password</label><input type="password" name="password" class="form-control" minlength="6" required></div>
      <button class="btn btn-success w-100">Daftar</button>
    </form>
    <p class="text-center mt-3 mb-0"><a href="login.php">Kembali ke login</a></p>
  </div>
</div>
<?php include "includes/footer.php"; ?>
