<?php
include "../config.php"; wajib_login('admin');
$judul = "Dashboard Admin";
$beasiswa = $conn->query("SELECT COUNT(*) c FROM informasi WHERE jenis='beasiswa'")->fetch_assoc()['c'];
$lomba    = $conn->query("SELECT COUNT(*) c FROM informasi WHERE jenis='lomba'")->fetch_assoc()['c'];
$siswa    = $conn->query("SELECT COUNT(*) c FROM users WHERE role='siswa'")->fetch_assoc()['c'];
$daftar   = $conn->query("SELECT COUNT(*) c FROM pendaftaran")->fetch_assoc()['c'];
include "../includes/header.php";
?>
<h3 class="text-success mb-4">Dashboard Admin</h3>
<div class="row g-3">
  <?php foreach ([['Beasiswa',$beasiswa,'bi-award'],['Lomba',$lomba,'bi-trophy'],['Siswa',$siswa,'bi-people'],['Pendaftaran',$daftar,'bi-clipboard-check']] as $k): ?>
  <div class="col-6 col-md-3">
    <div class="card p-3 text-center card-hover">
      <i class="bi <?= $k[2] ?> text-success fs-1"></i>
      <h2><?= $k[1] ?></h2><span class="text-muted"><?= $k[0] ?></span>
    </div>
  </div>
  <?php endforeach; ?>
</div>
<?php include "../includes/footer.php"; ?>
