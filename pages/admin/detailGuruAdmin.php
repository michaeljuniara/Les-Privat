<?php

session_start();

if (!isset($_SESSION['login'])) {
    header("Location: ../../auth/login.php");
    exit();
}

include '../../config/AdminConnection.php';

$idguru = $_GET['id'] ?? 0;

// Data Guru

$queryGuru = pg_query_params(
    $conn,

    "SELECT
        u.id,
        u.nama,
        u.email

    FROM guru g

    JOIN users u
        ON u.id = g.idguru

    WHERE g.idguru = $1",

    array($idguru)
);

$guru = pg_fetch_assoc($queryGuru);

if (!$guru) {
    die("Guru tidak ditemukan");
}

// Jenjang Mengajar

$queryJenjang = pg_query_params(
    $conn,

    "SELECT
        jp.namajenjangpendidikan

    FROM jenjangguru jg

    JOIN jenjangpendidikan jp
        ON jp.idjenjangpendidikan =
           jg.idjenjangpendidikan

    WHERE jg.idguru = $1

    ORDER BY jp.namajenjangpendidikan",

    array($idguru)
);

// Kompetensi Mapel

$queryMapel = pg_query_params(
    $conn,

    "SELECT
        mp.namamatapelajaran

    FROM kompetensiguru kg

    JOIN matapelajaran mp
        ON mp.idmatapelajaran =
           kg.idmatapelajaran

    WHERE kg.idguru = $1

    ORDER BY mp.namamatapelajaran",

    array($idguru)
);

// Jadwal Mengajar

$queryJadwal = pg_query_params(
    $conn,

    "SELECT
        jk.idjadwalkursus,
        jk.kuota,

        mp.namamatapelajaran,

        ws.idslot,
        ws.jadwalhari,
        ws.jammulai,
        ws.jamselesai

    FROM jadwalkursus jk

    JOIN matapelajaran mp
        ON mp.idmatapelajaran =
           jk.idmatapelajaran

    JOIN waktuslot ws
        ON ws.idslot =
           jk.idslot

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

<title>Detail Guru</title>

<link rel="stylesheet"
href="../../assets/css/admin.css">

</head>

<body>

<div class="container">

    <h1 class="page-title">
        Detail Guru
    </h1>

    <!-- DATA GURU -->

    <div class="card">

        <h2>

            <?= htmlspecialchars($guru['nama']) ?>

        </h2>

        <p>

            <?= htmlspecialchars($guru['email']) ?>

        </p>

    </div>

    <!-- JENJANG -->

    <div class="card mt-20">

        <h3>
            Jenjang Mengajar
        </h3>

        <ul>

        <?php while($j = pg_fetch_assoc($queryJenjang)): ?>

            <li>

                <?= htmlspecialchars(
                    $j['namajenjangpendidikan']
                ) ?>

            </li>

        <?php endwhile; ?>

        </ul>

    </div>

    <!-- KOMPETENSI -->

    <div class="card mt-20">

        <h3>
            Kompetensi Mata Pelajaran
        </h3>

        <ul>

        <?php while($m = pg_fetch_assoc($queryMapel)): ?>

            <li>

                <?= htmlspecialchars(
                    $m['namamatapelajaran']
                ) ?>

            </li>

        <?php endwhile; ?>

        </ul>

    </div>

    <!-- JADWAL -->

    <div class="card mt-20">

        <h3>
            Jadwal Mengajar
        </h3>

        <?php if(pg_num_rows($queryJadwal) == 0): ?>

            <p>
                Belum memiliki sesi mengajar.
            </p>

        <?php endif; ?>

        <?php while($s = pg_fetch_assoc($queryJadwal)): ?>

            <div class="session-card">

                <strong>

                    <?= htmlspecialchars(
                        $s['namamatapelajaran']
                    ) ?>

                </strong>

                <br><br>

                Hari :

                <?= htmlspecialchars(
                    $s['jadwalhari']
                ) ?>

                <br>

                Jam :

                <?= substr(
                    $s['jammulai'],
                    0,
                    5
                ) ?>

                -

                <?= substr(
                    $s['jamselesai'],
                    0,
                    5
                ) ?>

                <br>

                Kuota :

                <?= $s['kuota'] ?>

                <br><br>

                <a
                href="editJadwalGuru.php?id=<?= $s['idjadwalkursus'] ?>">

                    <button class="btn-primary">

                        Edit Jadwal

                    </button>

                </a>

                <a
                href="hapusJadwalGuru.php?id=<?= $s['idjadwalkursus'] ?>"
                onclick="return confirm('Hapus sesi ini?')">

                    <button class="btn-danger">

                        Hapus Jadwal

                    </button>

                </a>

            </div>

            <br>

        <?php endwhile; ?>

    </div>

    <!-- AKSI GURU -->

    <div class="card mt-20">

        <h3>
            Pengaturan Guru
        </h3>

        <br>

        <a
        href="editGuru.php?id=<?= $idguru ?>">

            <button class="btn-primary">

                Edit Guru

            </button>

        </a>

        <a
        href="hapusGuru.php?id=<?= $idguru ?>"
        onclick="return confirm('Hapus guru ini?')">

            <button class="btn-danger">

                Hapus Guru

            </button>

        </a>

    </div>

</div>

</body>

</html> 