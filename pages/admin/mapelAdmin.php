<?php

session_start();

if (!isset($_SESSION['login'])) {
    header("Location: ../../auth/login.php");
    exit();
}

include '../../config/AdminConnection.php';

$queryMapel = pg_query(
    $conn,

    "SELECT
        idmatapelajaran,
        namamatapelajaran
    FROM matapelajaran
    ORDER BY namamatapelajaran"
);

?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<title>Kelola Mata Pelajaran</title>

<link rel="stylesheet"
href="../../assets/css/admin.css">

</head>

<body>

<div class="container">

    <div class="header">

        <div>

            <p class="page-subtitle">
                Admin Panel
            </p>

            <h1 class="page-title">
                Mata Pelajaran
            </h1>

        </div>

    </div>

    <a href="tambahMapel.php">

        <button class="btn-primary">

            + Tambah Mata Pelajaran

        </button>

    </a>

    <?php while($mapel = pg_fetch_assoc($queryMapel)) : ?>

        <div class="card mt-20">

            <div class="card-title">

                <?= htmlspecialchars(
                    $mapel['namamatapelajaran']
                ) ?>

            </div>

            <br>

            <a href="editMapel.php?id=<?= $mapel['idmatapelajaran'] ?>">

                <button class="btn-primary">

                    Edit

                </button>

            </a>

            <a href="hapusMapel.php?id=<?= $mapel['idmatapelajaran'] ?>"
               onclick="return confirm('Hapus mata pelajaran ini?')">

                <button class="btn-danger">

                    Hapus

                </button>

            </a>

        </div>

    <?php endwhile; ?>

</div>

<?php
include '../../components/footerAdmin.php';
?>

</body>

</html>