<?php
include "../config.php"; wajib_login('admin');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $st = $conn->prepare("UPDATE pendaftaran SET status=? WHERE id=?");
    $st->bind_param("si", $_POST['status'], $_POST['id']);
    $st->execute();
    $_SESSION['pesan'] = "Status berhasil diperbarui.";
    header("Location: pendaftar.php"); exit;
}
$judul = "Data Pendaftar";
$data = $conn->query("SELECT p.*, u.nama, i.judul FROM pendaftaran p
        JOIN users u ON u.id=p.user_id JOIN informasi i ON i.id=p.informasi_id ORDER BY p.id DESC");
include "../includes/header.php";
?>
<h3 class="text-success mb-3">Data Pendaftar</h3>
<div class="card p-2 table-responsive">
<table class="table align-middle mb-0">
  <thead><tr><th>Siswa</th><th>Program</th><th>Tanggal</th><th>Status</th><th>Ubah Status</th></tr></thead>
  <tbody>
  <?php while ($r = $data->fetch_assoc()): ?>
    <tr>
      <td><?= e($r['nama']) ?></td><td><?= e($r['judul']) ?></td>
      <td><?= date('d M Y', strtotime($r['tanggal'])) ?></td>
      <td><span class="badge bg-<?= ['menunggu'=>'secondary','diterima'=>'success','ditolak'=>'danger'][$r['status']] ?>"><?= $r['status'] ?></span></td>
      <td>
        <form method="post" class="d-flex gap-1">
          <input type="hidden" name="id" value="<?= $r['id'] ?>">
          <select name="status" class="form-select form-select-sm">
            <?php foreach (['menunggu','diterima','ditolak'] as $s): ?>
              <option <?= $r['status']==$s?'selected':'' ?>><?= $s ?></option>
            <?php endforeach; ?>
          </select>
          <button class="btn btn-sm btn-success">Simpan</button>
        </form>
      </td>
    </tr>
  <?php endwhile; ?>
  </tbody>
</table>
</div>
<?php include "../includes/footer.php"; ?>
