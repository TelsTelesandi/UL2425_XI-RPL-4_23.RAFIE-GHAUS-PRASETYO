<?php
session_start();
require_once '../config/db.php';

$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE user_id = $id AND role = 'siswa'"));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nama = $_POST['nama_lengkap'];
  $kelas = $_POST['kelas'];
  $password = $_POST['password'];

  mysqli_query($conn, "UPDATE users SET nama_lengkap = '$nama', kelas = '$kelas', password = '$password' WHERE user_id = $id");
  header("Location: manage_users.php?sukses=edit");
  exit;
}
?>

<form method="POST">
  <h3>Edit Siswa</h3>
  <input type="text" name="nama_lengkap" value="<?= $data['nama_lengkap'] ?>" required><br>
  <input type="text" name="kelas" value="<?= $data['kelas'] ?>" required><br>
  <input type="text" name="password" value="<?= $data['password'] ?>" required><br>
  <button type="submit">Simpan Perubahan</button>
</form>
