<?php
session_start();
require_once '../config/db.php';

$id = $_GET['id'];
$cek = mysqli_query($conn, "SELECT * FROM pengajuan_kartu WHERE user_id = $id");

if (mysqli_num_rows($cek) > 0) {
  header("Location: manage_users.php?error=pengajuan_ada");
  exit;
}

mysqli_query($conn, "DELETE FROM users WHERE user_id = $id AND role = 'siswa'");
header("Location: manage_users.php?sukses=hapus");
exit;
?>
