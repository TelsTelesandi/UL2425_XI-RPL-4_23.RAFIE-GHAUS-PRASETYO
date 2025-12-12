<?php
session_start();
require_once '../config/db.php';

// Validasi siswa
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'siswa') {
  header("Location: ../login.php");
  exit;
}

$user_id = $_SESSION['user_id'];
$query = mysqli_query($conn, "SELECT * FROM users WHERE user_id = $user_id");
$data = mysqli_fetch_assoc($query);

// Proses update
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $nama = mysqli_real_escape_string($conn, $_POST['nama_lengkap']);
  $kelas = mysqli_real_escape_string($conn, $_POST['kelas']);

  $update = mysqli_query($conn, "UPDATE users SET nama_lengkap='$nama', kelas='$kelas' WHERE user_id = $user_id");

  if ($update) {
    $_SESSION['nama_lengkap'] = $nama;
    header("Location: profil.php?update=sukses");
    exit;
  }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Profil Siswa</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    * { box-sizing: border-box; }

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

    .main-content {
      margin-left: 240px;
      padding: 30px;
      background: #f4f4f4;
      min-height: 100vh;
      width: calc(100% - 240px);
    }

    .user-header {
      background-color: #1abc9c;
      padding: 25px 40px;
      color: white;
      font-size: 22px;
      font-weight: bold;
      box-shadow: 0 2px 4px rgba(0,0,0,0.1);
      margin-bottom: 25px;
    }

    .form-box {
      background: white;
      padding: 30px;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      width: 100%;
      max-width: 600px;
    }

    label {
      display: block;
      margin-top: 15px;
      font-weight: bold;
      color: #333;
    }

    input {
      width: 100%;
      padding: 10px;
      margin-top: 5px;
      border: 1px solid #ccc;
      border-radius: 5px;
    }

    input[disabled] {
      background-color: #e9ecef;
      color: #495057;
    }

    .form-actions {
      margin-top: 20px;
    }

    .form-actions button {
      padding: 10px 20px;
      background: #2c3e50;
      color: white;
      border: none;
      border-radius: 5px;
      cursor: pointer;
    }

    .form-actions button:hover {
      background: #1a252f;
    }

    .alert-success {
      background-color: #d4edda;
      color: #155724;
      padding: 10px;
      border: 1px solid #c3e6cb;
      margin-bottom: 15px;
      border-radius: 5px;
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
      <li><a href="profil.php" class="active"><i class="fas fa-user"></i> Profil</a></li>
      <li><a href="ajukan_kartu.php"><i class="fas fa-id-card"></i> Pengajuan Kartu</a></li>
      <li><a href="riwayat.php"><i class="fas fa-history"></i> Riwayat</a></li>
      <li><a href="../logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
    </ul>
  </aside>

  <!-- Konten -->
  <div class="main-content">
    <div class="user-header">Profil Siswa</div>

    <div class="form-box">
      <?php if (isset($_GET['update']) && $_GET['update'] == 'sukses'): ?>
        <div class="alert-success">Data berhasil diperbarui.</div>
      <?php endif; ?>

      <form method="post">
        <label>NIS</label>
        <input type="text" value="<?= htmlspecialchars($data['nis']) ?>" disabled>

        <label>Nama Lengkap</label>
        <input type="text" name="nama_lengkap" value="<?= htmlspecialchars($data['nama_lengkap']) ?>" required>

        <label>Kelas</label>
        <input type="text" name="kelas" value="<?= htmlspecialchars($data['kelas']) ?>" required>

        <label>Password</label>
        <input type="text" value="<?= htmlspecialchars($data['password']) ?>" disabled>

        <div class="form-actions">
          <button type="submit">Simpan Perubahan</button>
        </div>
      </form>
    </div>
  </div>
</div>
</body>
</html>
