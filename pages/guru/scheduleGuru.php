<?php

session_start();

if (!isset($_SESSION['login'])) {
    header("Location: ../../auth/login.php");
    exit();
}

include '../../config/AdminConnection.php';

$idguru = $_SESSION['id_user'];
$nama   = $_SESSION['nama'];

$queryJadwal = pg_query_params(
    $conn,
    "SELECT
        jk.idjadwalkursus,
        jk.kuota,

        mp.namamatapelajaran,

        ws.jadwalhari,
        ws.jammulai,
        ws.jamselesai

    FROM jadwalkursus jk

    JOIN matapelajaran mp
        ON jk.idmatapelajaran = mp.idmatapelajaran

    JOIN waktuslot ws
        ON jk.idslot = ws.idslot

    WHERE jk.idguru = $1

    ORDER BY
        CASE ws.jadwalhari
            WHEN 'Senin' THEN 1
            WHEN 'Selasa' THEN 2
            WHEN 'Rabu' THEN 3
            WHEN 'Kamis' THEN 4
            WHEN 'Jumat' THEN 5
            WHEN 'Sabtu' THEN 6
            WHEN 'Minggu' THEN 7
        END,
        ws.jammulai",
    array($idguru)
);

?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<title>Schedule Guru</title>

<link rel="stylesheet"
href="../../assets/css/guru.css">

</head>

<body>

<div class="container">

    <div class="header">

        <div>

            <p class="page-subtitle">
                Hello,
                <?= htmlspecialchars($nama) ?>
            </p>

            <h1 class="page-title">
                Schedule
            </h1>

        </div>

        <a href="profilGuru.php">

            <div class="profile-icon">

                <?= strtoupper(substr($nama,0,1)) ?>

            </div>

        </a>

    </div>

    <!-- KALENDER -->

    <div class="card mt-20">

        <div class="card-title">

            <?= date('F Y') ?>

        </div>

        <br>

        <table class="calendar-table">

            <tr>
                <th>Min</th>
                <th>Sen</th>
                <th>Sel</th>
                <th>Rab</th>
                <th>Kam</th>
                <th>Jum</th>
                <th>Sab</th>
            </tr>

            <?php

            $year  = date('Y');
            $month = date('m');

            $firstDay =
                date(
                    'w',
                    strtotime("$year-$month-01")
                );

            $totalDay =
                date(
                    't',
                    strtotime("$year-$month-01")
                );

            echo "<tr>";

            for($i=0;$i<$firstDay;$i++){
                echo "<td></td>";
            }

            $counter = $firstDay;

            for($day=1;$day<=$totalDay;$day++){

                echo "<td>$day</td>";

                $counter++;

                if($counter % 7 == 0){
                    echo "</tr><tr>";
                }
            }

            echo "</tr>";

            ?>

        </table>

    </div>

    <!-- LIST JADWAL -->

    <div class="section-title mt-30">

        My Schedule

    </div>

    <?php if(pg_num_rows($queryJadwal) == 0): ?>

        <div class="card mt-20">

            Belum ada sesi mengajar.

        </div>

    <?php endif; ?>

    <?php while($jadwal = pg_fetch_assoc($queryJadwal)): ?>

        <a
            href="detailSesi.php?id=<?= $jadwal['idjadwalkursus'] ?>"
            class="card-link">

            <div class="card mt-20">

                <div class="card-title">

                    <?= htmlspecialchars(
                        $jadwal['namamatapelajaran']
                    ) ?>

                </div>

                <br>

                <?= htmlspecialchars(
                    $jadwal['jadwalhari']
                ) ?>

                <br><br>

                <?= substr(
                    $jadwal['jammulai'],
                    0,
                    5
                ) ?>

                -

                <?= substr(
                    $jadwal['jamselesai'],
                    0,
                    5
                ) ?>

                <br><br>

                Kuota:
                <?= $jadwal['kuota'] ?>

            </div>

        </a>

    <?php endwhile; ?>

</div>

<a
href="tambahSesi.php"
class="fab">

+

</a>

<?php
include '../../components/footerGuru.php';
?>

</body>
</html>