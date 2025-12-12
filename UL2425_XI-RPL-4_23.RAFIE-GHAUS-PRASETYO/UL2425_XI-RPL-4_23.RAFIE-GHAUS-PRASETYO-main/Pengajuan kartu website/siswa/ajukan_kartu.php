<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'siswa') {
  header("Location: ../login.php");
  exit;
}


$user_id = $_SESSION['user_id'];
$nama = $_SESSION['nama_lengkap'];
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>Pengajuan Kartu Pelajar</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    * {
      box-sizing: border-box;
    }

    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      background: #f4f4f4;
    }

    .admin-container {
      display: flex;
    }

    .sidebar {
      width: 240px;
      height: 100vh;
      background-color: #2c3e50;
      color: white;
      padding-top: 30px;
      position: fixed;
    }

    .sidebar-header {
      text-align: center;
      padding: 0 20px 20px;
      border-bottom: 1px solid #444;
      margin-bottom: 20px;
    }

    .sidebar-header .logo {
      width: 80px;
      height: 80px;
      object-fit: contain;
      margin-bottom: 10px;
    }

    .sidebar-header h2 {
      font-size: 18px;
      margin: 0;
      color: #fff;
    }

    .sidebar-menu {
      list-style: none;
      padding: 0;
      margin: 0 20px;
    }

    .sidebar-menu li {
      margin-bottom: 15px;
    }

    .sidebar-menu a {
      display: block;
      color: #ecf0f1;
      text-decoration: none;
      padding: 10px 15px;
      border-radius: 6px;
      transition: background 0.3s;
      font-size: 15px;
    }

    .sidebar-menu a:hover,
    .sidebar-menu a.active {
      background-color: #34495e;
    }

    .main-content {
      margin-left: 240px;
      padding: 30px;
      flex: 1;
      min-height: 100vh;
    }

    .header {
      background-color: #1abc9c;
      padding: 20px 30px;
      color: white;
      font-size: 22px;
      font-weight: bold;
      margin-bottom: 25px;
      border-radius: 8px;
    }

    .user-header {
      background-color: #1abc9c;
      padding: 25px 40px;
      color: white;
      font-size: 22px;
      font-weight: bold;
      box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
      margin-bottom: 25px;
    }

    .form-container {
      background: #fff;
      padding: 30px;
      border-radius: 10px;
      max-width: 800px;
      margin: auto;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    }

    .form-container label {
      display: block;
      margin-top: 15px;
      font-weight: 600;
    }

    .form-container textarea,
    .form-container input[type="file"] {
      width: 100%;
      padding: 10px;
      margin-top: 6px;
      border: 1px solid #ccc;
      border-radius: 6px;
    }

    .form-container textarea {
      resize: vertical;
      height: 100px;
    }

    .form-container button {
      margin-top: 25px;
      background-color: #2c3e50;
      color: white;
      padding: 12px 20px;
      border: none;
      border-radius: 6px;
      font-size: 15px;
      cursor: pointer;
    }

    .form-container button:hover {
      background-color: #1a252f;
    }

    .alert-success {
      background-color: #d4edda;
      color: #155724;
      border: 1px solid #c3e6cb;
      padding: 10px;
      border-radius: 5px;
      margin-bottom: 15px;
    }

    .alert-error {
      background-color: #f8d7da;
      color: #721c24;
      border: 1px solid #f5c6cb;
      padding: 10px;
      border-radius: 5px;
      margin-bottom: 15px;
    }
  </style>
</head>

<body>

  <div class="admin-container">
    <!-- Sidebar -->
    <aside class="sidebar">
      <div class="sidebar-header">
        <h2>Siswa Panel</h2>
      </div>
      <ul class="sidebar-menu">
        <li><a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a></li>
        <li><a href="profil.php"><i class="fas fa-user"></i> Profil</a></li>
        <li><a href="ajukan_kartu.php" class="active"><i class="fas fa-id-card"></i> Pengajuan Kartu</a></li>
        <li><a href="riwayat.php"><i class="fas fa-history"></i> Riwayat</a></li>
        <li><a href="../logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
      </ul>
    </aside>

    <!-- Konten -->
    <div class="main-content">
      <div class="user-header">Form Pengajuan Kartu Pelajar</div>

      <?php if (isset($_GET['error']) && $_GET['error'] == 'masih_berjalan'): ?>
        <div class="alert-error">Anda masih memiliki pengajuan yang belum selesai (menunggu atau disetujui).</div>
      <?php elseif (isset($_GET['error']) && $_GET['error'] == 'belum_boleh'): ?>
        <div class="alert-error">Anda hanya dapat mengajukan ulang 1 hari setelah pengajuan terakhir selesai.</div>
      <?php endif; ?>




      <div class="form-container">
        <form action="proses_pengajuan.php" method="POST" enctype="multipart/form-data">
          <label>Alamat</label>
          <textarea name="alamat" required placeholder="Masukkan alamat lengkap Anda..."></textarea>

          <label>Upload Foto</label>
          <input type="file" name="foto_kartu" accept="image/*" required>

          <button type="submit">Ajukan</button>
        </form>
      </div>
    </div>
  </div>

</body>

</html>