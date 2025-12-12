<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'siswa') {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$nama = $_SESSION['nama_lengkap'];

$query = "SELECT * FROM pengajuan_kartu WHERE user_id = $user_id ORDER BY tanggal_pengajuan DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Riwayat Pengajuan</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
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
            background-color: #2c3e50;
            color: white;
            position: fixed;
            height: 100vh;
            padding-top: 30px;
        }

        .sidebar-header {
            text-align: center;
            padding: 0 20px 20px;
            border-bottom: 1px solid #444;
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
        }

        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            background-color: #34495e;
        }

        .main-content {
            margin-left: 240px;
            padding: 30px;
            width: calc(100% - 240px);
        }

        .header {
            background-color: #1abc9c;
            color: white;
            padding: 20px 30px;
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 25px;
            border-radius: 8px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 6px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        th,
        td {
            padding: 12px 15px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #2c3e50;
            color: white;
        }

        .btn-download {
            background-color: #3498db;
            color: white;
            padding: 6px 10px;
            border-radius: 4px;
            text-decoration: none;
            font-size: 14px;
        }

        .status-menunggu {
            color: #f39c12;
            font-weight: bold;
        }

        .status-ditolak {
            color: #e74c3c;
            font-weight: bold;
        }

        .status-disetujui {
            color: #2ecc71;
            font-weight: bold;
        }

        .status-selesai {
            color:rgb(117, 31, 210);
            font-weight: bold;
        }

        .btn-selesai {
            background-color: #28a745;
            color: white;
            padding: 8px 12px;
            border: none;
            border-radius: 5px;
            font-size: 14px;
            cursor: pointer;
        }

        .btn-selesai:hover {
            background-color: #218838;
        }
    </style>
</head>

<body>

    <div class="admin-container">
        <aside class="sidebar">
            <div class="sidebar-header">
                <h2>Siswa Panel</h2>
            </div>
            <ul class="sidebar-menu">
                <li><a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a></li>
                <li><a href="profil.php"><i class="fas fa-user"></i> Profil</a></li>
                <li><a href="ajukan_kartu.php"><i class="fas fa-id-card"></i> Pengajuan Kartu</a></li>
                <li><a href="riwayat.php" class="active"><i class="fas fa-history"></i> Riwayat</a></li>
                <li><a href="../logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </aside>

        <div class="main-content">
            <div class="header">Riwayat Pengajuan Kartu</div>

            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Alasan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    while ($row = mysqli_fetch_assoc($result)):
                        ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= date('d-m-Y', strtotime($row['tanggal_pengajuan'])) ?></td>
                            <td class="status-<?= $row['status'] ?>">
                                <?= ucfirst($row['status']) ?>
                            </td>
                            <td>
                                <?= ($row['status'] == 'ditolak') ? htmlspecialchars($row['alasan_penolakan'] ?? '-') : '-' ?>
                            </td>
                            <td>
                                <?php if ($row['status'] == 'disetujui'): ?>
                                    <form action="tutup_pengajuan.php" method="POST" style="display:inline;">
                                        <input type="hidden" name="pengajuan_id" value="<?= $row['pengajuan_id'] ?>">
                                        <button type="submit" class="btn btn-selesai"
                                            onclick="return confirm('Yakin ingin menutup pengajuan ini?')">
                                            Tutup Pengajuan
                                        </button>
                                    </form>
                                <?php endif; ?>

                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>

</html>