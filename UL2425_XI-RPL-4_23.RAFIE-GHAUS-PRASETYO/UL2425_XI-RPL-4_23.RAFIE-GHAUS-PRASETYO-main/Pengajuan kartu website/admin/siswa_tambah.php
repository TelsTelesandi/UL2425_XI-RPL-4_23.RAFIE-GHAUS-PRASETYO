<?php
session_start();
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nis = $_POST['nis'];
  $nama = $_POST['nama_lengkap'];
  $kelas = $_POST['kelas'];
  $password = $_POST['password'];

  $cek = mysqli_query($conn, "SELECT * FROM users WHERE nis = '$nis'");
  if (mysqli_num_rows($cek) > 0) {
    header("Location: manage_users.php?error=nis");
    exit;
  }

  mysqli_query($conn, "INSERT INTO users (nis, nama_lengkap, kelas, password, role)
                       VALUES ('$nis', '$nama', '$kelas', '$password', 'siswa')");
  header("Location: manage_users.php?sukses=tambah");
  exit;
}
?>

<form method="POST">
  <h3>Tambah Siswa</h3>
  <input type="text" name="nis" placeholder="NIS" required><br>
  <input type="text" name="nama_lengkap" placeholder="Nama Lengkap" required><br>
  <input type="text" name="kelas" placeholder="Kelas" required><br>
  <input type="text" name="password" placeholder="Password" required><br>
  <button type="submit">Simpan</button>
</form>
