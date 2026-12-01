<?php

session_start();

if (!isset($_SESSION['login'])) {
    header("Location: ../../auth/login.php");
    exit();
}

include '../../config/AdminConnection.php';

$queryJenjang = pg_query(
    $conn,

    "SELECT
        idjenjangpendidikan,
        namajenjangpendidikan
    FROM jenjangpendidikan
    ORDER BY idjenjangpendidikan"
);

?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<title>Kelola Jenjang</title>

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
                Jenjang Pendidikan
            </h1>

        </div>

    </div>

    <a href="tambahJenjang.php">

        <button class="btn-primary">

            + Tambah Jenjang

        </button>

    </a>

    <?php while($jenjang = pg_fetch_assoc($queryJenjang)) : ?>

        <div class="card mt-20">

            <div class="card-title">

                <?= htmlspecialchars(
                    $jenjang['namajenjangpendidikan']
                ) ?>

            </div>

            <br>

            <a href="editJenjang.php?id=<?= $jenjang['idjenjangpendidikan'] ?>">

                <button class="btn-primary">
                    Edit
                </button>

            </a>

            <a href="hapusJenjang.php?id=<?= $jenjang['idjenjangpendidikan'] ?>"
               onclick="return confirm('Hapus jenjang ini?')">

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