<?php

session_start();

if (!isset($_SESSION['login']))
{
    header("Location: ../../auth/login.php");
    exit();
}

include '../../config/AdminConnection.php';

$idsiswa = $_SESSION['id_user'];
$nama    = $_SESSION['nama'] ?? 'Murid';


/*
|--------------------------------------------------------------------------
| Upcoming Class
|--------------------------------------------------------------------------
*/

$queryUpcoming = pg_query_params(
    $conn,

    "SELECT
        m.namamatapelajaran,
        w.jadwalhari,
        w.jammulai,
        w.jamselesai

     FROM pendaftarankursus pk

     JOIN jadwalkursus jk
        ON pk.idjadwalkursus =
           jk.idjadwalkursus

     JOIN matapelajaran m
        ON jk.idmatapelajaran =
           m.idmatapelajaran

     JOIN waktuslot w
        ON jk.idslot =
           w.idslot

     WHERE pk.idsiswa = $1

     ORDER BY w.jammulai

     LIMIT 1",

    array($idsiswa)
);

$upcoming = pg_fetch_assoc(
    $queryUpcoming
);


/*
|--------------------------------------------------------------------------
| Total Kursus
|--------------------------------------------------------------------------
*/

$queryTotal = pg_query_params(
    $conn,

    "SELECT COUNT(*) total

     FROM pendaftarankursus

     WHERE idsiswa = $1",

    array($idsiswa)
);

$totalKursus =
pg_fetch_assoc($queryTotal)['total'];


/*
|--------------------------------------------------------------------------
| Daftar Kursus Saya
|--------------------------------------------------------------------------
*/

$queryKursus = pg_query_params(
    $conn,

    "SELECT
        jk.idjadwalkursus,
        m.namamatapelajaran,
        w.jadwalhari,
        w.jammulai

     FROM pendaftarankursus pk

     JOIN jadwalkursus jk
        ON pk.idjadwalkursus =
           jk.idjadwalkursus

     JOIN matapelajaran m
        ON jk.idmatapelajaran =
           m.idmatapelajaran

     JOIN waktuslot w
        ON jk.idslot =
           w.idslot

     WHERE pk.idsiswa = $1

     ORDER BY w.jammulai

     LIMIT 3",

    array($idsiswa)
);

?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<title>Dashboard Murid</title>

<link rel="stylesheet"
href="../../assets/css/murid.css">

</head>

<body>

<div class="container">

    <!-- HEADER -->

    <div class="header">

        <div>

            <p class="page-subtitle">
                Hello,
            </p>

            <h1 class="page-title">
                Homepage
            </h1>

        </div>

        <a href="profilMurid.php">

            <div class="profile-icon">

                <?= strtoupper(
                    substr($nama,0,1)
                ) ?>

            </div>

        </a>

    </div>


    <!-- UPCOMING -->

    <div class="card card-blue mt-30">

        <?php if($upcoming): ?>

            <div class="card-title">

                <?= htmlspecialchars(
                    $upcoming['namamatapelajaran']
                ) ?>

            </div>

            <div class="card-subtitle">

                <?= htmlspecialchars(
                    $upcoming['jadwalhari']
                ) ?>

            </div>

            <br>

            <?= substr(
                $upcoming['jammulai'],
                0,
                5
            ) ?>

            -

            <?= substr(
                $upcoming['jamselesai'],
                0,
                5
            ) ?>

        <?php else: ?>

            <div class="card-title">

                Belum Ada Kursus

            </div>

        <?php endif; ?>

    </div>


    <!-- ACTION -->

    <div class="action-container">

        <div class="action-item">

            <a href="cariKursus.php">

                <button class="action-btn">
                    🔍
                </button>

            </a>

            <div class="action-label">
                Cari
            </div>

        </div>

        <div class="action-item">

            <a href="jadwalMurid.php">

                <button class="action-btn">
                    📅
                </button>

            </a>

            <div class="action-label">
                Jadwal
            </div>

        </div>

        <div class="action-item">

            <a href="profilMurid.php">

                <button class="action-btn">
                    👤
                </button>

            </a>

            <div class="action-label">
                Profil
            </div>

        </div>

    </div>


    <!-- STATISTIK -->

    <div class="card mt-30">

        <b>Total Kursus Saya</b>

        <br><br>

        <?= $totalKursus ?>

    </div>


    <!-- KURSUS SAYA -->

    <h3 class="mt-30">

        Kursus Saya

    </h3>

    <?php

    if(
        pg_num_rows($queryKursus)
        == 0
    ):
    ?>

        <div class="card">

            Belum mengikuti kursus.

        </div>

    <?php else: ?>

        <?php while(
            $kursus =
            pg_fetch_assoc(
                $queryKursus
            )
        ): ?>

            <div class="card mt-20">

                <div class="card-title">

                    <?= htmlspecialchars(
                        $kursus['namamatapelajaran']
                    ) ?>

                </div>

                <br>

                <?= htmlspecialchars(
                    $kursus['jadwalhari']
                ) ?>

                <br>

                <?= substr(
                    $kursus['jammulai'],
                    0,
                    5
                ) ?>

            </div>

        <?php endwhile; ?>

    <?php endif; ?>

</div>

<?php
include '../../components/footerMurid.php';
?>

</body>
</html>