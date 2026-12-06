<?php
include "../config.php"; wajib_login('admin');
$id = $_GET['id'] ?? null;
$row = ['judul'=>'','jenis'=>'beasiswa','penyelenggara'=>'','deskripsi'=>'','deadline'=>''];
if ($id) {
    $st = $conn->prepare("SELECT * FROM informasi WHERE id=?");
    $st->bind_param("i", $id); $st->execute();
    $row = $st->get_result()->fetch_assoc() ?? $row;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($id) {
        $st = $conn->prepare("UPDATE informasi SET judul=?, jenis=?, penyelenggara=?, deskripsi=?, deadline=? WHERE id=?");
        $st->bind_param("sssssi", $_POST['judul'], $_POST['jenis'], $_POST['penyelenggara'], $_POST['deskripsi'], $_POST['deadline'], $id);
        $_SESSION['pesan'] = "Data berhasil diubah.";
    } else {
        $st = $conn->prepare("INSERT INTO informasi (judul,jenis,penyelenggara,deskripsi,deadline) VALUES (?,?,?,?,?)");
        $st->bind_param("sssss", $_POST['judul'], $_POST['jenis'], $_POST['penyelenggara'], $_POST['deskripsi'], $_POST['deadline']);
        $_SESSION['pesan'] = "Data berhasil ditambahkan.";
    }
    $st->execute();
    header("Location: informasi.php"); exit;
}
$judul = $id ? "Edit Informasi" : "Tambah Informasi";
include "../includes/header.php";
?>
<div class="card p-4" style="max-width:700px">
  <h4 class="text-success mb-3"><?= $judul ?></h4>
  <form method="post">
    <div class="mb-3"><label class="form-label">Judul</label><input name="judul" class="form-control" value="<?= e($row['judul']) ?>" required></div>
    <div class="mb-3"><label class="form-label">Jenis</label>
      <select name="jenis" class="form-select">
        <option value="beasiswa" <?= $row['jenis']=='beasiswa'?'selected':'' ?>>Beasiswa</option>
        <option value="lomba" <?= $row['jenis']=='lomba'?'selected':'' ?>>Lomba</option>
      </select></div>
    <div class="mb-3"><label class="form-label">Penyelenggara</label><input name="penyelenggara" class="form-control" value="<?= e($row['penyelenggara']) ?>" required></div>
    <div class="mb-3"><label class="form-label">Deskripsi</label><textarea name="deskripsi" rows="4" class="form-control"><?= e($row['deskripsi']) ?></textarea></div>
    <div class="mb-3"><label class="form-label">Deadline</label><input type="date" name="deadline" class="form-control" value="<?= e($row['deadline']) ?>" required></div>
    <button class="btn btn-success">Simpan</button>
    <a href="informasi.php" class="btn btn-secondary">Batal</a>
  </form>
</div>
<?php include "../includes/footer.php"; ?>
