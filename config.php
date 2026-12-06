<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "sibel");
if (!$conn) die("Koneksi database gagal");

function wajib_login($role) {
    if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== $role) {
        header("Location: /sibel/login.php");
        exit;
    }
}
function e($s) { return htmlspecialchars($s ?? '', ENT_QUOTES); }
