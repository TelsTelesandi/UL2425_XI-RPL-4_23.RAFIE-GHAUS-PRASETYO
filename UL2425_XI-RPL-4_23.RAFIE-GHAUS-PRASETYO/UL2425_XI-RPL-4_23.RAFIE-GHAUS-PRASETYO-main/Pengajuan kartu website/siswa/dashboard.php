<?php
session_start();
require_once '../config/db.php';

// Validasi login & role
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'siswa') {
  header("Location: ../login.php");
  exit;
}

$nama = $_SESSION['nama_lengkap'];
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>Dashboard Siswa</title>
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
  position: fixed;
  background-color: #2c3e50;
  color: white;
  padding-top: 30px;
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

/* Main Content */
.main-content {
  margin-left: 240px;
  padding: 30px;
  width: calc(100% - 240px);
  background: #f4f4f4;
  min-height: 100vh;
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

.dashboard-buttons {
  display: flex;
  gap: 20px;
  flex-wrap: wrap;
}

.dashboard-buttons a {
  background-color: #2c3e50;
  color: white;
  padding: 20px 30px;
  border-radius: 10px;
  text-decoration: none;
  font-size: 18px;
  font-weight: 500;
  flex: 1;
  min-width: 200px;
  text-align: center;
  transition: background 0.3s ease, transform 0.2s;
  box-shadow: 0 4px 8px rgba(0, 0, 0, 0.05);
}

.dashboard-buttons a:hover {
  background-color: #1a252f;
  transform: translateY(-3px);
}

.dashboard-buttons i {
  margin-right: 8px;
  font-size: 20px;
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
        <li><a href="dashboard.php" class="active"><i class="fas fa-home"></i> Dashboard</a></li>
        <li><a href="profil.php"><i class="fas fa-user"></i> Profil</a></li>
        <li><a href="ajukan_kartu.php"><i class="fas fa-id-card"></i> Pengajuan Kartu</a></li>
        <li><a href="riwayat.php"><i class="fas fa-history"></i> Riwayat</a></li>
        <li><a href="../logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
      </ul>
    </aside>

    <!-- Konten utama -->
    <div class="main-content">
      <header class="user-header">
        <h2>Halo, <?= htmlspecialchars($nama) ?></h2>
      </header>

      <div class="dashboard-buttons">
        <a href="profil.php"><i class="fas fa-user-edit"></i> Edit Profil</a>
        <a href="ajukan_kartu.php"><i class="fas fa-plus-circle"></i> Buat Pengajuan</a>
        <a href="riwayat.php"><i class="fas fa-history"></i> Riwayat</a>
      </div>
    </div>
  </div>
</body>


</html>