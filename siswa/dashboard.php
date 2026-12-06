<?php
include "../config.php"; wajib_login('siswa');
$judul = "Beranda Siswa";
$data = $conn->query("SELECT * FROM informasi ORDER BY deadline ASC");
include "../includes/header.php";
?>
<h3 class="text-success mb-3">Beasiswa & Lomba Terbaru</h3>
<input id="cari" class="form-control mb-4" placeholder="Cari beasiswa atau lomba...">
<div class="row g-3">
<?php while ($r = $data->fetch_assoc()): ?>
  <div class="col-md-6 col-lg-4 item-cari">
    <div class="card h-100 p-3 card-hover">
      <span class="badge bg-<?= $r['jenis']=='beasiswa' ? 'success' : 'warning text-dark' ?> mb-2 align-self-start"><?= $r['jenis'] ?></span>
      <h5><?= e($r['judul']) ?></h5>
      <p class="text-muted small mb-1"><i class="bi bi-building"></i> <?= e($r['penyelenggara']) ?></p>
      <p class="small"><?= e($r['deskripsi']) ?></p>
      <p class="small text-danger"><i class="bi bi-calendar-event"></i> Deadline: <?= date('d M Y', strtotime($r['deadline'])) ?></p>
      <form method="post" action="daftar.php" class="mt-auto">
        <input type="hidden" name="informasi_id" value="<?= $r['id'] ?>">
        <button class="btn btn-success w-100">Daftar</button>
      </form>
    </div>
  </div>
<?php endwhile; ?>
</div>
<?php include "../includes/footer.php"; ?>
