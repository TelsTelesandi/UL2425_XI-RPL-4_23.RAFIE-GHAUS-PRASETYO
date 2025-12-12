<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
  header("Location: ../login.php");
  exit;
}

$error = '';
$sukses = '';

// Proses form
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $mode = $_POST['mode'];
  $nis = $_POST['nis'];
  $nama = $_POST['nama_lengkap'];
  $kelas = $_POST['kelas'];
  $password = $_POST['password'];
  $username = $nis; // jika field username diperlukan

  if ($mode === 'tambah') {
    $cek = mysqli_query($conn, "SELECT * FROM users WHERE nis = '$nis'");
    if (mysqli_num_rows($cek) > 0) {
      $error = "NIS sudah terdaftar.";
    } else {
      mysqli_query($conn, "INSERT INTO users (username, nis, nama_lengkap, kelas, password, role) 
                           VALUES ('$username', '$nis', '$nama', '$kelas', '$password', 'siswa')");
      $sukses = "Siswa berhasil ditambahkan.";
    }
  } elseif ($mode === 'edit') {
    $id = $_POST['user_id'];
    mysqli_query($conn, "UPDATE users SET nama_lengkap='$nama', kelas='$kelas', password='$password' WHERE user_id=$id");
    $sukses = "Data siswa berhasil diupdate.";
  }
}

// Ambil data
$result = mysqli_query($conn, "SELECT * FROM users WHERE role='siswa'");
if (!$result) {
  die("Gagal mengambil data siswa: " . mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Kelola Siswa</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: #f4f4f4;
      margin: 0;
    }

    .admin-container { display: flex; }
    .main-content { margin-left: 240px; padding: 30px; flex: 1; }

    table { width: 100%; border-collapse: collapse; background: white; margin-top: 20px; }
    th, td { padding: 10px; border: 1px solid #ddd; text-align: center; }
    th { background-color: #2c3e50; color: white; }

    .btn { padding: 6px 10px; border-radius: 4px; font-size: 14px; text-decoration: none; margin: 2px; }
    .btn-tambah { background: #2c3e50; color: white; margin-bottom: 10px; display: inline-block; }
    .btn-edit { background: #ffc107; color: black; }
    .btn-hapus { background: #dc3545; color: white; }

    .alert { padding: 10px; border-radius: 5px; margin-bottom: 15px; }
    .alert-success { background: #d4edda; color: #155724; }
    .alert-error { background: #f8d7da; color: #721c24; }

    .modal {
      display: none;
      position: fixed;
      z-index: 9999;
      left: 0; top: 0;
      width: 100%;
      height: 100%;
      background-color: rgba(0,0,0,0.4);
      justify-content: center;
      align-items: center;
    }

    .modal-content {
      background: white;
      border-radius: 10px;
      padding: 25px 30px;
      width: 400px;
      position: relative;
    }

    .modal-content input {
      width: 100%;
      padding: 10px;
      margin-top: 10px;
      border: 1px solid #ccc;
      border-radius: 6px;
    }

    .modal-content button {
      margin-top: 15px;
      width: 100%;
      padding: 12px;
      background-color: #2c3e50;
      color: white;
      border: none;
      border-radius: 6px;
      cursor: pointer;
    }

    .close {
      position: absolute;
      top: 10px;
      right: 15px;
      font-size: 22px;
      cursor: pointer;
      color: #888;
    }

    .close:hover {
      color: red;
    }
  </style>
</head>
<body>

<?php include 'sidebar_admin.php'; ?>

<div class="admin-container">
  <div class="main-content">
    <h2>Kelola Data Siswa</h2>

    <?php if ($error): ?><div class="alert alert-error"><?= $error ?></div><?php endif; ?>
    <?php if ($sukses): ?><div class="alert alert-success"><?= $sukses ?></div><?php endif; ?>

    <a href="#" class="btn btn-tambah" onclick="openTambah()">+ Tambah Siswa</a>

    <table>
      <thead>
        <tr>
          <th>No</th>
          <th>NIS</th>
          <th>Nama</th>
          <th>Kelas</th>
          <th>Password</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php $no=1; while($row = mysqli_fetch_assoc($result)): ?>
          <tr>
            <td><?= $no++ ?></td>
            <td><?= $row['nis'] ?></td>
            <td><?= $row['nama_lengkap'] ?></td>
            <td><?= $row['kelas'] ?></td>
            <td></td>
            <td>
              <a href="#" class="btn btn-edit" onclick='openEdit(<?= json_encode($row) ?>)'>Edit</a>
              <a href="siswa_hapus.php?id=<?= $row['user_id'] ?>" class="btn btn-hapus" onclick="return confirm('Hapus data ini?')">Hapus</a>
            </td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Modal -->
<div id="formModal" class="modal">
  <div class="modal-content">
    <span class="close" onclick="closeModal()">&times;</span>
    <h3 id="modalTitle">Tambah Siswa</h3>
    <form method="POST">
      <input type="hidden" name="mode" id="mode" value="tambah">
      <input type="hidden" name="user_id" id="user_id">

      <label>NIS</label>
      <input type="text" name="nis" id="nis" required>

      <label>Nama Lengkap</label>
      <input type="text" name="nama_lengkap" id="nama_lengkap" required>

      <label>Kelas</label>
      <input type="text" name="kelas" id="kelas" required>

      <label>Password</label>
      <input type="text" name="password" id="password" required>

      <button type="submit">Simpan</button>
    </form>
  </div>
</div>

<script>
  function openTambah() {
    document.getElementById('modalTitle').innerText = "Tambah Siswa";
    document.getElementById('mode').value = 'tambah';
    document.getElementById('user_id').value = '';
    document.getElementById('nis').disabled = false;
    document.getElementById('nis').value = '';
    document.getElementById('nama_lengkap').value = '';
    document.getElementById('kelas').value = '';
    document.getElementById('password').value = '';
    document.getElementById('formModal').style.display = 'flex';
  }

  function openEdit(data) {
    document.getElementById('modalTitle').innerText = "Edit Siswa";
    document.getElementById('mode').value = 'edit';
    document.getElementById('user_id').value = data.user_id;
    document.getElementById('nis').value = data.nis;
    document.getElementById('nis').disabled = true;
    document.getElementById('nama_lengkap').value = data.nama_lengkap;
    document.getElementById('kelas').value = data.kelas;
    document.getElementById('password').value = data.password;
    document.getElementById('formModal').style.display = 'flex';
  }

  function closeModal() {
    document.getElementById('formModal').style.display = 'none';
  }
</script>
</body>
</html>