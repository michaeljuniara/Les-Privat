<?php
session_start();

if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../auth/login.php");
    exit();
}

include '../../config/AdminConnection.php';

if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id_jadwalkursus = $_GET['id'];

    $queryHapus = pg_query_params(
        $conn,
        "DELETE FROM jadwalkursus WHERE idjadwalkursus = $1", 
        array($id_jadwalkursus)
    );

    if ($queryHapus) {
        echo "<script>
                alert('Jadwal kursus berhasil dihapus!');
                window.location.href = 'dashboardAdmin.php';
              </script>";
        exit();
    } else {
        echo "<script>
                alert('Gagal menghapus jadwal kursus: " . pg_last_error($conn) . "');
                window.location.href = 'dashboardAdmin.php';
              </script>";
        exit();
    }
} else {
    header("Location: dashboardAdmin.php");
    exit();
}
?>