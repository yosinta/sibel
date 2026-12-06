<?php
include "config.php";
$error = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $role = $_POST['role'];
    $st = $conn->prepare("SELECT * FROM users WHERE username=? AND role=?");
    $st->bind_param("ss", $username, $role);
    $st->execute();
    $user = $st->get_result()->fetch_assoc();
    if ($user && password_verify($_POST['password'], $user['password'])) {
        $_SESSION['user'] = ['id'=>$user['id'], 'nama'=>$user['nama'], 'role'=>$user['role']];
        header("Location: " . ($role === 'admin' ? "admin/dashboard.php" : "siswa/dashboard.php"));
        exit;
    }
    $error = "Username, password, atau peran salah!";
}
$judul = "Login";
include "includes/header.php";
?>
<div class="login-box">
  <div class="card p-4">
    <div class="text-center mb-3">
      <i class="bi bi-mortarboard-fill text-success" style="font-size:3rem"></i>
      <h4 class="fw-bold text-success">SIBEL</h4>
      <small class="text-muted">Sistem Informasi Beasiswa dan Lomba</small>
    </div>
    <?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
    <form method="post">
      <div class="btn-group w-100 mb-3">
        <input type="radio" class="btn-check" name="role" id="r1" value="siswa" checked>
        <label class="btn btn-outline-success" for="r1">Siswa</label>
        <input type="radio" class="btn-check" name="role" id="r2" value="admin">
        <label class="btn btn-outline-success" for="r2">Admin</label>
      </div>
      <div class="mb-3"><label class="form-label">Username</label><input name="username" class="form-control" required></div>
      <div class="mb-3"><label class="form-label">Password</label><input type="password" name="password" class="form-control" required></div>
      <button class="btn btn-success w-100">Masuk</button>
    </form>
    <p class="text-center mt-3 mb-0">Belum punya akun? <a href="register.php">Daftar siswa</a></p>
  </div>
</div>
<?php include "includes/footer.php"; ?>
