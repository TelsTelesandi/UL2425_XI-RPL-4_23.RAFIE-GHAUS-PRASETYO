<?php
$host     = "localhost";     // Ganti jika server bukan localhost
$user     = "root";          // Ganti sesuai user database kamu
$password = "";              // Ganti sesuai password MySQL
$database = "rkp_rafie"; // Ganti dengan nama database kamu

$conn = mysqli_connect($host, $user, $password, $database);

// Cek koneksi
if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>
