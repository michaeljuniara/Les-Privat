<?php
session_start();

if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../auth/login.php");
    exit();
}

include '../../config/AdminConnection.php';

if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id_murid = $_GET['id'];

    // Hapus dari tabel siswa terlebih dahulu
    pg_query_params($conn, "DELETE FROM siswa WHERE idsiswa = $1", array($id_murid));

    // Hapus dari tabel users
    $queryHapus = pg_query_params($conn, "DELETE FROM users WHERE id = $1 AND role = 'murid'", array($id_murid));

    if ($queryHapus) {
        echo "<script>
                alert('Data murid berhasil dihapus!');
                window.location.href = 'dashboardAdmin.php';
              </script>";
        exit();
    } else {
        echo "<script>
                alert('Gagal menghapus data murid: " . pg_last_error($conn) . "');
                window.location.href = 'dashboardAdmin.php';
              </script>";
        exit();
    }
} else {
    header("Location: dashboardAdmin.php");
    exit();
}
?>