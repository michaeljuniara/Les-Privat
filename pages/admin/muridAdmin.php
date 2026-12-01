<?php

session_start();

if (!isset($_SESSION['login'])) {
    header("Location: ../../auth/login.php");
    exit();
}

include '../../config/AdminConnection.php';

$keyword = $_GET['cari'] ?? '';

$queryMurid = pg_query_params(

    $conn,

    "SELECT

        s.idsiswa,
        u.nama,
        u.email,

        s.kelas,

        jp.namajenjangpendidikan,

        COUNT(pk.idpendaftaran)
        AS jumlahkursus

    FROM siswa s

    JOIN users u
        ON u.id = s.idsiswa

    LEFT JOIN jenjangpendidikan jp
        ON jp.idjenjangpendidikan =
           s.idjenjangpendidikan

    LEFT JOIN pendaftarankursus pk
        ON pk.idsiswa = s.idsiswa

    WHERE LOWER(u.nama)
    LIKE LOWER($1)

    GROUP BY

        s.idsiswa,
        u.nama,
        u.email,
        s.kelas,
        jp.namajenjangpendidikan

    ORDER BY u.nama",

    array('%'.$keyword.'%')

);

?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<title>Kelola Murid</title>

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
                Data Murid
            </h1>

        </div>

    </div>

    <!-- SEARCH -->

    <form method="GET">

        <input
            type="text"
            name="cari"
            class="search-input"
            placeholder="Cari Murid..."
            value="<?= htmlspecialchars($keyword) ?>">

    </form>

    <br>

    <!-- LIST MURID -->

    <?php while($murid = pg_fetch_assoc($queryMurid)) : ?>

        <div class="card mt-20">

            <div class="card-title">

                <?= htmlspecialchars(
                    $murid['nama']
                ) ?>

            </div>

            <br>

            <?= htmlspecialchars(
                $murid['email']
            ) ?>

            <br><br>

            Jenjang:
            <?= htmlspecialchars(
                $murid['namajenjangpendidikan']
            ) ?>

            <br>

            Kelas:
            <?= htmlspecialchars(
                $murid['kelas']
            ) ?>

            <br><br>

            Kursus Diikuti:
            <?= $murid['jumlahkursus'] ?>

            <br><br>

            <a href="detailMuridAdmin.php?id=<?= $murid['idsiswa'] ?>">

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