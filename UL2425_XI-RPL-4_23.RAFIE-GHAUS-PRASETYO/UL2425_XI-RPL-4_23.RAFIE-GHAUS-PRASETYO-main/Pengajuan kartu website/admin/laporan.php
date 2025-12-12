<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$status_filter = isset($_GET['status']) ? $_GET['status'] : 'semua';
$where = ($status_filter !== 'semua') ? "WHERE pk.status = '$status_filter'" : '';
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Pengajuan</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background-color: #f4f4f4;
        }

        .admin-container {
            display: flex;
        }

        .main-content {
            margin-left: 240px;
            padding: 30px;
            flex: 1;
        }

        .admin-header {
            background-color: #1abc9c;
            padding: 20px 30px;
            color: white;
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .filter-buttons {
            margin-bottom: 20px;
        }

        .filter-buttons a {
            display: inline-block;
            margin-right: 10px;
            padding: 8px 15px;
            background-color: #2c3e50;
            color: white;
            border-radius: 5px;
            text-decoration: none;
        }

        .filter-buttons a.active {
            background-color: #1abc9c;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.05);
            font-size: 14px;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
            vertical-align: middle;
        }

        th {
            background-color: #2c3e50;
            color: white;
        }

        td img {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 6px;
        }

        .btn-print {
            margin-top: 20px;
            padding: 8px 16px;
            background-color: #3498db;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        @media print {

            .admin-header,
            .filter-buttons,
            .btn-print,
            .sidebar {
                display: none;
            }

            .main-content {
                margin: 0;
                padding: 0;
            }

            th {
                background: #2c3e50 !important;
                color: white !important;
            }

            td img {
                width: 50px;
                height: 50px;
            }
        }
    </style>
</head>

<body>

    <div class="admin-container">
        <?php include 'sidebar_admin.php'; ?>

        <main class="main-content">
            <div class="admin-header">Laporan Pengajuan Kartu Pelajar</div>

            <div class="filter-buttons">
                <a href="laporan.php?status=semua" class="<?= $status_filter == 'semua' ? 'active' : '' ?>">Semua</a>
                <a href="laporan.php?status=menunggu"
                    class="<?= $status_filter == 'menunggu' ? 'active' : '' ?>">Menunggu</a>
                <a href="laporan.php?status=disetujui"
                    class="<?= $status_filter == 'disetujui' ? 'active' : '' ?>">Disetujui</a>
                <a href="laporan.php?status=ditolak"
                    class="<?= $status_filter == 'ditolak' ? 'active' : '' ?>">Ditolak</a>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NIS</th>
                        <th>Nama</th>
                        <th>Kelas</th>
                        <th>Alamat</th>
                        <th>Foto</th>
                        <th>Catatan Penolakan</th> <!-- dipindah -->
                        <th>Status</th> <!-- dipindah ke paling akhir -->
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = "SELECT pk.*, u.nis, u.nama_lengkap, u.kelas 
            FROM pengajuan_kartu pk 
            JOIN users u ON pk.user_id = u.user_id 
            $where 
            ORDER BY pk.pengajuan_id DESC";
                    $result = mysqli_query($conn, $query);
                    $no = 1;
                    while ($row = mysqli_fetch_assoc($result)):
                        ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= $row['nis'] ?></td>
                            <td><?= htmlspecialchars($row['nama_lengkap']) ?></td>
                            <td><?= $row['kelas'] ?></td>
                            <td><?= htmlspecialchars($row['alamat']) ?></td>
                            <td>
                                <?php if (!empty($row['foto']) && file_exists("../uploads/" . $row['foto'])): ?>
                                    <img src="../uploads/<?= $row['foto'] ?>" alt="Foto">
                                <?php else: ?>
                                    <span>-</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?= $row['status'] === 'ditolak' ? htmlspecialchars($row['catatan_admin'] ?? '-') : '-' ?>
                            </td>
                            <td><?= ucfirst($row['status']) ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>

            <button class="btn-print" onclick="window.print()"><i class="fas fa-print"></i> Cetak</button>
        </main>
    </div>

</body>

</html>