<?php
include "../config.php"; wajib_login('admin');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $st = $conn->prepare("DELETE FROM informasi WHERE id=?");
    $st->bind_param("i", $_POST['id']);
    $st->execute();
    $_SESSION['pesan'] = "Data berhasil dihapus.";
    header("Location: informasi.php"); exit;
}
$judul = "Kelola Informasi";
$data = $conn->query("SELECT * FROM informasi ORDER BY id DESC");
include "../includes/header.php";
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h3 class="text-success">Kelola Beasiswa & Lomba</h3>
  <a href="informasi_form.php" class="btn btn-success"><i class="bi bi-plus-lg"></i> Tambah</a>
</div>
<input id="cari" class="form-control mb-3" placeholder="Cari data...">
<div class="card p-2 table-responsive">
<table class="table table-hover align-middle mb-0">
  <thead><tr><th>#</th><th>Judul</th><th>Jenis</th><th>Penyelenggara</th><th>Deadline</th><th>Aksi</th></tr></thead>
  <tbody>
  <?php $no=1; while ($r = $data->fetch_assoc()): ?>
    <tr class="item-cari">
      <td><?= $no++ ?></td>
      <td><?= e($r['judul']) ?></td>
      <td><span class="badge bg-<?= $r['jenis']=='beasiswa' ? 'success' : 'warning text-dark' ?>"><?= $r['jenis'] ?></span></td>
      <td><?= e($r['penyelenggara']) ?></td>
      <td><?= date('d M Y', strtotime($r['deadline'])) ?></td>
      <td class="d-flex gap-1">
        <a href="informasi_form.php?id=<?= $r['id'] ?>" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i></a>
        <form method="post" class="form-hapus">
          <input type="hidden" name="id" value="<?= $r['id'] ?>">
          <button class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
        </form>
      </td>
    </tr>
  <?php endwhile; ?>
  </tbody>
</table>
</div>
<?php include "../includes/footer.php"; ?>
