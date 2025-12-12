<aside class="sidebar">
  <div class="sidebar-header">
    <h2>Admin Panel</h2>
  </div>
  <ul class="sidebar-menu">
    <li><a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a></li>
    <li><a href="manage_users.php"><i class="fas fa-users"></i> Kelola Siswa</a></li>
    <li><a href="pengajuan.php"><i class="fas fa-id-card"></i> Pengajuan Kartu</a></li>
    <li><a href="laporan.php"><i class="fas fa-file-alt"></i> Laporan</a></li>
    <li><a href="../logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
  </ul>
</aside>
<style>
    .sidebar {
  width: 240px;
  height: 100vh;
  background-color: #2c3e50;
  color: white;
  position: fixed;
  top: 0;
  left: 0;
  padding: 20px 0;
  box-shadow: 2px 0 5px rgba(0,0,0,0.1);
  z-index: 1000;
}

.sidebar-header {
  text-align: center;
  padding: 0 20px 20px;
  border-bottom: 1px solid #444;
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
  margin: 30px 20px 0;
}

.sidebar-menu li {
  margin-bottom: 15px;
}

.sidebar-menu li a {
  display: block;
  color: #ecf0f1;
  padding: 12px 20px;
  text-decoration: none;
  border-radius: 6px;
  transition: all 0.3s ease;
}

.sidebar-menu li a:hover {
  background-color: #1abc9c;
  transform: translateX(5px);
}

.sidebar-menu li a.active {
  background-color: #34495e;
}

</style>