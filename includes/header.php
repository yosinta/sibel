<?php $base = "/sibel"; $u = $_SESSION['user'] ?? null; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($judul ?? 'SIBEL') ?> - SIBEL</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="<?= $base ?>/assets/css/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-hijau shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold" href="#"><i class="bi bi-mortarboard-fill"></i> SIBEL</a>
    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#menu"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="menu">
      <ul class="navbar-nav me-auto">
      <?php if ($u && $u['role'] === 'admin'): ?>
        <li class="nav-item"><a class="nav-link" href="<?= $base ?>/admin/dashboard.php">Dashboard</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= $base ?>/admin/informasi.php">Kelola Info</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= $base ?>/admin/pendaftar.php">Pendaftar</a></li>
      <?php elseif ($u): ?>
        <li class="nav-item"><a class="nav-link" href="<?= $base ?>/siswa/dashboard.php">Beranda</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= $base ?>/siswa/riwayat.php">Riwayat Saya</a></li>
      <?php endif; ?>
      </ul>
      <?php if ($u): ?>
        <span class="navbar-text text-white me-3"><i class="bi bi-person-circle"></i> <?= e($u['nama']) ?> (<?= $u['role'] ?>)</span>
        <a class="btn btn-light btn-sm" href="<?= $base ?>/logout.php">Logout</a>
      <?php endif; ?>
    </div>
  </div>
</nav>
<div class="container py-4">
<?php if (!empty($_SESSION['pesan'])): ?>
  <div class="alert alert-success alert-dismissible fade show">
    <?= e($_SESSION['pesan']) ?><button class="btn-close" data-bs-dismiss="alert"></button>
  </div>
<?php unset($_SESSION['pesan']); endif; ?>
