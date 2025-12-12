<?php
session_start();
require_once '../config/db.php';

// Validasi admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Pengajuan Kartu Pelajar</title>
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
      margin-bottom: 30px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      background: white;
      box-shadow: 0 0 10px rgba(0,0,0,0.05);
    }

    th, td {
      border: 1px solid #ddd;
      padding: 10px;
      text-align: center;
    }

    th {
      background-color: #2c3e50;
      color: white;
    }

    td img {
      max-width: 60px;
      border-radius: 5px;
    }

    .btn-aksi {
      padding: 6px 10px;
      border-radius: 5px;
      font-size: 14px;
      margin: 2px;
      text-decoration: none;
      display: inline-block;
      cursor: pointer;
    }

    .btn-terima {
      background-color: #28a745;
      color: white;
    }

    .btn-tolak {
      background-color: #dc3545;
      color: white;
    }

    /* Modal */
    .modal {
      display: none;
      position: fixed;
      z-index: 9999;
      left: 0;
      top: 0;
      width: 100%;
      height: 100%;
      background-color: rgba(0,0,0,0.6);
    }

    .modal-content {
      background: white;
      width: 400px;
      padding: 20px;
      border-radius: 8px;
      position: relative;
      margin: 10% auto;
    }

    .modal-content h3 {
      margin-top: 0;
    }

    .modal-content textarea {
      width: 100%;
      height: 100px;
      margin-top: 10px;
      padding: 10px;
      font-size: 14px;
    }

    .modal-content .close {
      position: absolute;
      top: 10px;
      right: 15px;
      font-size: 20px;
      cursor: pointer;
      color: #999;
    }

    .modal-content .close:hover {
      color: red;
    }

    .modal-content button {
      margin-top: 15px;
      padding: 8px 16px;
      background: #dc3545;
      color: white;
      border: none;
      border-radius: 5px;
    }
  </style>
</head>
<body>

<div class="admin-container">
  <?php include 'sidebar_admin.php'; ?>

  <main class="main-content">
    <div class="admin-header">Pengajuan Kartu Pelajar (Menunggu)</div>

    <table>
      <thead>
        <tr>
          <th>No</th>
          <th>NIS</th>
          <th>Nama</th>
          <th>Kelas</th>
          <th>Alamat</th>
          <th>Foto</th>
          <th>Status</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $query = "SELECT pk.*, u.nis, u.nama_lengkap, u.kelas 
                  FROM pengajuan_kartu pk 
                  JOIN users u ON pk.user_id = u.user_id 
                  WHERE pk.status = 'menunggu'
                  ORDER BY pk.pengajuan_id DESC";
        $result = mysqli_query($conn, $query);
        $no = 1;
        while ($row = mysqli_fetch_assoc($result)) :
        ?>
          <tr>
            <td><?= $no++ ?></td>
            <td><?= $row['nis'] ?></td>
            <td><?= htmlspecialchars($row['nama_lengkap']) ?></td>
            <td><?= $row['kelas'] ?></td>
            <td><?= htmlspecialchars($row['alamat']) ?></td>
            <td>
              <?php if (!empty($row['foto']) && file_exists("../uploads/" . $row['foto'])): ?>
                <img src="../uploads/<?= $row['foto'] ?>" alt="Foto" width="60">
              <?php else: ?>
                <span>-</span>
              <?php endif; ?>
            </td>
            <td><strong style="color: orange;">Menunggu</strong></td>
            <td>
              <a href="verifikasi.php?id=<?= $row['pengajuan_id'] ?>&status=disetujui" class="btn-aksi btn-terima">Setujui</a>
              <button class="btn-aksi btn-tolak" onclick="openTolakModal(<?= $row['pengajuan_id'] ?>)">Tolak</button>
            </td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </main>
</div>

<!-- Modal Penolakan -->
<div id="tolakModal" class="modal">
  <div class="modal-content">
    <span class="close" onclick="closeTolakModal()">&times;</span>
    <h3>Alasan Penolakan</h3>
    <form action="verifikasi.php" method="post">
      <input type="hidden" name="id" id="tolakId">
      <textarea name="catatan" placeholder="Masukkan alasan penolakan..." required></textarea>
      <input type="hidden" name="status" value="ditolak">
      <button type="submit">Kirim Penolakan</button>
    </form>
  </div>
</div>

<script>
  function openTolakModal(id) {
    document.getElementById('tolakId').value = id;
    document.getElementById('tolakModal').style.display = 'block';
  }

  function closeTolakModal() {
    document.getElementById('tolakModal').style.display = 'none';
  }
</script>

</body>
</html>
