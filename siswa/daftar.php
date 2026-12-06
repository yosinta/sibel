<?php
include "../config.php"; wajib_login('siswa');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header("Location: dashboard.php"); exit; }
$uid = $_SESSION['user']['id'];
$iid = (int)$_POST['informasi_id'];
$cek = $conn->prepare("SELECT id FROM pendaftaran WHERE user_id=? AND informasi_id=?");
$cek->bind_param("ii", $uid, $iid); $cek->execute();
if ($cek->get_result()->num_rows > 0) {
    $_SESSION['pesan'] = "Kamu sudah mendaftar di program ini.";
} else {
    $st = $conn->prepare("INSERT INTO pendaftaran (user_id, informasi_id) VALUES (?,?)");
    $st->bind_param("ii", $uid, $iid); $st->execute();
    $_SESSION['pesan'] = "Pendaftaran berhasil!";
}
header("Location: riwayat.php");
