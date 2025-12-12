<?php
require_once '../config/db.php';

// Ambil data jumlah total
$totalSiswa = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM users WHERE role = 'siswa'"))['total'];
$totalPengajuan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM pengajuan_kartu"))['total'];
$kartuSelesai = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM pengajuan_kartu WHERE status = 'disetujui'"))['total'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Admin</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: #f4f4f4;
      margin: 0;
    }

    .admin-container {
      display: flex;
    }

    .sidebar {
      width: 240px;
      height: 100vh;
      background-color: #2c3e50;
      color: white;
      position: fixed;
      top: 0;
      left: 0;
      padding: 20px 0;
    }

    .sidebar-header {
      text-align: center;
      padding: 0 20px 20px;
      margin-bottom: 20px;
    }

    .sidebar-header img.logo {
      width: 80px;
      height: 80px;
      object-fit: contain;
      margin-bottom: 10px;
    }

    .sidebar-header h2 {
      font-size: 18px;
      margin: 0;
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

    .main-wrapper {
      margin-left: 240px;
      width: calc(100% - 240px);
      min-height: 100vh;
    }

    .admin-header {
      background-color: #1abc9c;
      padding: 15px 25px;
      color: white;
      box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    .admin-header h1 {
      margin: 0;
      font-size: 20px;
    }

    .main-content {
      padding: 30px;
    }

    .judul-section {
      margin: 0 0 20px 0;
      color: #333;
    }

    .dashboard-cards {
      display: flex;
      gap: 20px;
      margin-top: 10px;
      flex-wrap: wrap;
    }

    .card {
      background-color: #fff;
      border-radius: 12px;
      padding: 25px;
      flex: 1;
      min-width: 220px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.06);
      text-align: center;
      transition: transform 0.2s ease;
    }

    .card:hover {
      transform: translateY(-5px);
    }

    .card-icon {
      font-size: 2.5rem;
      color: #3498db;
      margin-bottom: 10px;
    }

    .card h3 {
      font-size: 24px;
      margin: 10px 0 5px;
      color: #333;
    }

    .card p {
      font-size: 14px;
      color: #777;
    }

    @media (max-width: 768px) {
      .main-wrapper {
        margin-left: 0;
        width: 100%;
      }

      .sidebar {
        display: none;
      }

      .dashboard-cards {
        flex-direction: column;
      }
    }
  </style>
</head>
<body>

<div class="admin-container">
<?php include 'sidebar_admin.php'; ?>
  <!-- Konten -->
  <div class="main-wrapper">
    <header class="admin-header">
      <h1>Selamat Datang, Admin</h1>
    </header>

    <div class="main-content">
      <h2 class="judul-section">Dashboard Admin</h2>

      <div class="dashboard-cards">
        <div class="card">
          <i class="fas fa-users card-icon"></i>
          <h3><?= $totalSiswa ?></h3>
          <p>Total Siswa</p>
        </div>
        <div class="card">
          <i class="fas fa-id-card card-icon"></i>
          <h3><?= $totalPengajuan ?></h3>
          <p>Pengajuan Kartu</p>
        </div>
        <div class="card">
          <i class="fas fa-check-circle card-icon"></i>
          <h3><?= $kartuSelesai ?></h3>
          <p>Kartu Selesai</p>
        </div>
      </div>
    </div>
  </div>
</div>

</body>
</html>
