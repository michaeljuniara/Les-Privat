<?php

session_start();

if (!isset($_SESSION['login'])) {
    header("Location: ../../auth/login.php");
    exit();
}

include '../../config/AdminConnection.php';

$keyword = $_GET['cari'] ?? '';

$queryGuru = pg_query_params(
    $conn,

    "SELECT
        g.idguru,
        u.nama,
        u.email,

        COUNT(DISTINCT jk.idjadwalkursus)
        AS jumlahsesi

    FROM guru g

    JOIN users u
        ON u.id = g.idguru

    LEFT JOIN jadwalkursus jk
        ON jk.idguru = g.idguru

    WHERE
        LOWER(u.nama)
        LIKE LOWER($1)

    GROUP BY
        g.idguru,
        u.nama,
        u.email

    ORDER BY u.nama",

    array('%'.$keyword.'%')
);

?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<title>Kelola Guru</title>

<link rel="stylesheet"
href="../../assets/css/admin.css">

</head>

<body>

<div class="container">

    <!-- HEADER -->

    <div class="header">

        <div>

            <p class="page-subtitle">
                Admin Panel
            </p>

            <h1 class="page-title">
                Data Guru
            </h1>

        </div>

    </div>

    <!-- SEARCH -->

    <form method="GET">

        <input
            type="text"
            name="cari"
            class="search-input"
            placeholder="Cari Guru..."
            value="<?= htmlspecialchars($keyword) ?>">

    </form>

    <br>

    <!-- LIST GURU -->

    <?php while($guru = pg_fetch_assoc($queryGuru)) : ?>

        <div class="card mt-20">

            <div class="card-title">

                <?= htmlspecialchars(
                    $guru['nama']
                ) ?>

            </div>

            <br>

            <?= htmlspecialchars(
                $guru['email']
            ) ?>

            <br><br>

            Jumlah Sesi:
            <?= $guru['jumlahsesi'] ?>

            <br><br>

            <a href="detailGuruAdmin.php?id=<?= $guru['idguru'] ?>">

                <button class="btn-primary">

                    Detail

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