<?php
include "../config.php"; wajib_login('siswa');
$uid = $_SESSION['user']['id'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $st = $conn->prepare("DELETE FROM pendaftaran WHERE id=? AND user_id=?");
    $st->bind_param("ii", $_POST['id'], $uid); $st->execute();
    $_SESSION['pesan'] = "Pendaftaran dibatalkan.";
    header("Location: riwayat.php"); exit;
}
$judul = "Riwayat Pendaftaran";
$st = $conn->prepare("SELECT p.*, i.judul, i.jenis FROM pendaftaran p JOIN informasi i ON i.id=p.informasi_id WHERE p.user_id=? ORDER BY p.id DESC");
$st->bind_param("i", $uid); $st->execute();
$data = $st->get_result();
include "../includes/header.php";
?>
<h3 class="text-success mb-3">Riwayat Pendaftaran Saya</h3>
<div class="card p-2 table-responsive">
<table class="table align-middle mb-0">
  <thead><tr><th>Program</th><th>Jenis</th><th>Tanggal</th><th>Status</th><th>Aksi</th></tr></thead>
  <tbody>
  <?php while ($r = $data->fetch_assoc()): ?>
    <tr>
      <td><?= e($r['judul']) ?></td><td><?= $r['jenis'] ?></td>
      <td><?= date('d M Y', strtotime($r['tanggal'])) ?></td>
      <td><span class="badge bg-<?= ['menunggu'=>'secondary','diterima'=>'success','ditolak'=>'danger'][$r['status']] ?>"><?= $r['status'] ?></span></td>
      <td>
        <?php if ($r['status'] == 'menunggu'): ?>
        <form method="post" class="form-hapus">
          <input type="hidden" name="id" value="<?= $r['id'] ?>">
          <button class="btn btn-sm btn-danger">Batalkan</button>
        </form>
        <?php endif; ?>
      </td>
    </tr>
  <?php endwhile; ?>
  </tbody>
</table>
</div>
<?php include "../includes/footer.php"; ?>
