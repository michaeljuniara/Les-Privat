<?php

session_start();

if (!isset($_SESSION['login'])) {
    header("Location: ../../auth/login.php");
    exit();
}

include '../../config/AdminConnection.php';

$nama = $_SESSION['nama'];

$totalGuru = pg_fetch_result(
    pg_query(
        $conn,
        "SELECT COUNT(*) FROM guru"
    ),
    0,
    0
);

$totalMurid = pg_fetch_result(
    pg_query(
        $conn,
        "SELECT COUNT(*) FROM siswa"
    ),
    0,
    0
);

$totalKursus = pg_fetch_result(
    pg_query(
        $conn,
        "SELECT COUNT(*) FROM jadwalkursus"
    ),
    0,
    0
);

$totalPendaftaran = pg_fetch_result(
    pg_query(
        $conn,
        "SELECT COUNT(*) FROM pendaftarankursus"
    ),
    0,
    0
);

?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<title>Dashboard Admin</title>

<link rel="stylesheet" href="../../assets/css/admin.css">

</head>

<body>

<div class="container">

    <!-- HEADER -->

    <div class="header">

        <div>

            <p class="page-subtitle">
                Hello,
                <?= htmlspecialchars($nama) ?>
            </p>

            <h1 class="page-title">
                Dashboard Admin
            </h1>

        </div>

        <a href="profilAdmin.php">

            <div class="profile-icon">

                <?= strtoupper(substr($nama,0,1)) ?>

            </div>

        </a>

    </div>

    <!-- SUMMARY -->

    <div class="summary-grid">

        <div class="summary-card">

            <h3>
                <?= $totalGuru ?>
            </h3>

            <p>
                Guru
            </p>

        </div>

        <div class="summary-card">

            <h3>
                <?= $totalMurid ?>
            </h3>

            <p>
                Murid
            </p>

        </div>

        <div class="summary-card">

            <h3>
                <?= $totalKursus ?>
            </h3>

            <p>
                Kursus
            </p>

        </div>

        <div class="summary-card">

            <h3>
                <?= $totalPendaftaran ?>
            </h3>

            <p>
                Pendaftaran
            </p>

        </div>

    </div>

    <!-- QUICK ACTION -->

    <h3 class="section-title">
        Quick Action
    </h3>

    <div class="action-container">

        <a href="mapelAdmin.php"
           class="action-item">

            <div class="action-btn">
                📚
            </div>

            <div class="action-label">
                Mapel
            </div>

        </a>

        <a href="jenjangAdmin.php"
           class="action-item">

            <div class="action-btn">
                🎓
            </div>

            <div class="action-label">
                Jenjang
            </div>

        </a>

        <a href="guruAdmin.php"
           class="action-item">

            <div class="action-btn">
                👨‍🏫
            </div>

            <div class="action-label">
                Guru
            </div>

        </a>

        <a href="muridAdmin.php"
           class="action-item">

            <div class="action-btn">
                👨‍🎓
            </div>

            <div class="action-label">
                Murid
            </div>

        </a>

    </div>

    <!-- INFORMASI SISTEM -->

    <div class="card mt-30">

        <div class="card-title">

            Informasi Sistem

        </div>

        <br>

        <p>
            Total Guru :
            <?= $totalGuru ?>
        </p>

        <br>

        <p>
            Total Murid :
            <?= $totalMurid ?>
        </p>

        <br>

        <p>
            Total Kursus :
            <?= $totalKursus ?>
        </p>

        <br>

        <p>
            Total Pendaftaran :
            <?= $totalPendaftaran ?>
        </p>

    </div>

</div>

<?php
include '../../components/footerAdmin.php';
?>

</body>

</html>