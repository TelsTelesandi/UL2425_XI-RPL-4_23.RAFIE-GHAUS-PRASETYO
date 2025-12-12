<?php
require_once '../config/db.php';

// Jika status diterima via GET
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['id']) && $_GET['status'] === 'disetujui') {
    $id = intval($_GET['id']);

    // Update status jadi diterima dan kosongkan catatan_admin
    $query = "UPDATE pengajuan_kartu SET status = 'disetujui', catatan_admin = NULL WHERE pengajuan_id = $id";
    mysqli_query($conn, $query);

    header("Location: pengajuan.php");
    exit;
}

// Jika status ditolak via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'], $_POST['status'], $_POST['catatan'])) {
    $id = intval($_POST['id']);
    $status = $_POST['status'];
    $catatan = mysqli_real_escape_string($conn, $_POST['catatan']);

    if ($status === 'ditolak') {
        $query = "UPDATE pengajuan_kartu SET status = 'ditolak', catatan_admin = '$catatan' WHERE pengajuan_id = $id";
        mysqli_query($conn, $query);

        header("Location: pengajuan.php");
        exit;
    }
}

// Jika parameter tidak valid
echo "Permintaan tidak valid.";
?>
