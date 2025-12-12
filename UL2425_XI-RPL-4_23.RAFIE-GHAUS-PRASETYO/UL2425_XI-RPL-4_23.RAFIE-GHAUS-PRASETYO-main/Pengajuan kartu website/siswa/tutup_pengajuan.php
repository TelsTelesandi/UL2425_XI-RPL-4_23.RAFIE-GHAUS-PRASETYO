<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'siswa') {
  header("Location: ../login.php");
  exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $pengajuan_id = intval($_POST['pengajuan_id']);
  $user_id = $_SESSION['user_id'];

  $cek = mysqli_query($conn, "SELECT * FROM pengajuan_kartu 
    WHERE pengajuan_id = $pengajuan_id 
    AND user_id = $user_id 
    AND status = 'disetujui'");

  if (mysqli_num_rows($cek) > 0) {
    mysqli_query($conn, "UPDATE pengajuan_kartu SET status = 'selesai' WHERE pengajuan_id = $pengajuan_id");
    header("Location: riwayat.php?sukses=tutup");
    exit;
  } else {
    header("Location: riwayat.php?error=invalid");
    exit;
  }
}
?>
