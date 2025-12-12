<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'siswa') {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
$tanggal_hari_ini = date('Y-m-d');

// Ambil pengajuan terakhir user
$cek = mysqli_query($conn, "SELECT * FROM pengajuan_kartu 
    WHERE user_id = $user_id 
    ORDER BY pengajuan_id DESC LIMIT 1");

if ($row = mysqli_fetch_assoc($cek)) {
    $status_terakhir = $row['status'];
    $tanggal_terakhir = $row['tanggal_pengajuan'];

    // Masih aktif jika menunggu atau disetujui
    if ($status_terakhir == 'menunggu' || $status_terakhir == 'disetujui') {
        header("Location: ajukan_kartu.php?error=masih_berjalan");
        exit;
    }

    // Jika selesai, cek apakah sudah 1 hari
    if ($status_terakhir == 'selesai') {
        $selisih = (strtotime($tanggal_hari_ini) - strtotime($tanggal_terakhir)) / (60 * 60 * 24);
        if ($selisih < 1) {
            header("Location: ajukan_kartu.php?error=belum_boleh");
            exit;
        }
    }

    // Jika status terakhir ditolak → lanjut tanpa syarat
}

// Proses upload foto
$foto = $_FILES['foto_kartu'];
$ext = pathinfo($foto['name'], PATHINFO_EXTENSION);
$nama_foto = 'foto_kartu_' . $user_id . '_' . time() . '.' . $ext;
$lokasi_foto = '../uploads/' . $nama_foto;

// Buat folder jika belum ada
if (!is_dir('../uploads')) {
    mkdir('../uploads', 0755, true);
}

if (move_uploaded_file($foto['tmp_name'], $lokasi_foto)) {
    $query = "INSERT INTO pengajuan_kartu (user_id, alamat, foto, tanggal_pengajuan, status) 
              VALUES ($user_id, '$alamat', '$nama_foto', '$tanggal_hari_ini', 'menunggu')";
    mysqli_query($conn, $query);

    header("Location: ajukan_kartu.php?sukses=1");
    exit;
} else {
    echo "Gagal upload foto.";
}
?>
