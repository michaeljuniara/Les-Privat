<?php
session_start();

if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../auth/login.php");
    exit();
}

include '../../config/AdminConnection.php';

if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id_guru = $_GET['id'];

    // Hapus data relasi terlebih dahulu (opsional jika foreign key belum ON DELETE CASCADE)
    pg_query_params($conn, "DELETE FROM jenjangguru WHERE idguru = $1", array($id_guru));
    pg_query_params($conn, "DELETE FROM kompetensiguru WHERE idguru = $1", array($id_guru));

    // Hapus data utama di tabel users
    $queryHapus = pg_query_params($conn, "DELETE FROM users WHERE id = $1 AND role = 'guru'", array($id_guru));

    if ($queryHapus) {
        echo "<script>
                alert('Data guru berhasil dihapus!');
                window.location.href = 'dashboardAdmin.php';
              </script>";
        exit();
    } else {
        echo "<script>
                alert('Gagal menghapus data guru: " . pg_last_error($conn) . "');
                window.location.href = 'dashboardAdmin.php';
              </script>";
        exit();
    }
} else {
    header("Location: dashboardAdmin.php");
    exit();
}
?>