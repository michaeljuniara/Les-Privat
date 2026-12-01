<?php

session_start();

if (!isset($_SESSION['login'])) {
    header("Location: ../../auth/login.php");
    exit();
}

include '../../config/AdminConnection.php';

$idsiswa = $_GET['id'] ?? 0;

// Data Murid

$queryMurid = pg_query_params(
    $conn,

    "SELECT
        u.id,
        u.nama,
        u.email,

        s.kelas,

        jp.namajenjangpendidikan

    FROM siswa s

    JOIN users u
        ON u.id = s.idsiswa

    LEFT JOIN jenjangpendidikan jp
        ON jp.idjenjangpendidikan =
           s.idjenjangpendidikan

    WHERE s.idsiswa = $1",

    array($idsiswa)
);

$murid = pg_fetch_assoc($queryMurid);

if (!$murid) {
    die('Murid tidak ditemukan');
}

// Kursus yang diikuti

$queryKursus = pg_query_params(
    $conn,

    "SELECT
        pk.idpendaftaran,
        pk.statusaktif,

        mp.namamatapelajaran,

        u.nama AS namaguru,

        ws.jadwalhari,
        ws.jammulai,
        ws.jamselesai

    FROM pendaftarankursus pk

    JOIN jadwalkursus jk
        ON jk.idjadwalkursus =
           pk.idjadwalkursus

    JOIN guru g
        ON g.idguru =
           jk.idguru

    JOIN users u
        ON u.id =
           g.idguru

    JOIN matapelajaran mp
        ON mp.idmatapelajaran =
           jk.idmatapelajaran

    JOIN waktuslot ws
        ON ws.idslot =
           jk.idslot

    WHERE pk.idsiswa = $1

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

    array($idsiswa)
);

?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<title>Detail Murid</title>

<link rel="stylesheet"
href="../../assets/css/admin.css">

</head>

<body>

<div class="container">

    <h1 class="page-title">
        Detail Murid
    </h1>

    <!-- DATA MURID -->

    <div class="card">

        <h2>

            <?= htmlspecialchars(
                $murid['nama']
            ) ?>

        </h2>

        <p>

            <?= htmlspecialchars(
                $murid['email']
            ) ?>

        </p>

        <br>

        <strong>Kelas :</strong>

        <?= htmlspecialchars(
            $murid['kelas']
        ) ?>

        <br>

        <strong>Jenjang :</strong>

        <?= htmlspecialchars(
            $murid['namajenjangpendidikan']
        ) ?>

    </div>

    <!-- KURSUS -->

    <div class="card mt-20">

        <h3>
            Kursus Yang Diikuti
        </h3>

        <br>

        <?php if(pg_num_rows($queryKursus) == 0): ?>

            <p>
                Belum mengikuti kursus.
            </p>

        <?php endif; ?>

        <?php while($k = pg_fetch_assoc($queryKursus)): ?>

            <div class="session-card">

                <strong>

                    <?= htmlspecialchars(
                        $k['namamatapelajaran']
                    ) ?>

                </strong>

                <br><br>

                Guru :

                <?= htmlspecialchars(
                    $k['namaguru']
                ) ?>

                <br>

                Hari :

                <?= htmlspecialchars(
                    $k['jadwalhari']
                ) ?>

                <br>

                Jam :

                <?= substr(
                    $k['jammulai'],
                    0,
                    5
                ) ?>

                -

                <?= substr(
                    $k['jamselesai'],
                    0,
                    5
                ) ?>

                <br>

                Status :

                <?= htmlspecialchars(
                    $k['statusaktif']
                ) ?>

            </div>

            <br>

        <?php endwhile; ?>

    </div>

    <!-- AKSI -->

    <div class="card mt-20">

        <h3>
            Pengaturan Murid
        </h3>

        <br>

        <a
        href="editMurid.php?id=<?= $idsiswa ?>">

            <button class="btn-primary">

                Edit Murid

            </button>

        </a>

        <a
        href="hapusMurid.php?id=<?= $idsiswa ?>"
        onclick="return confirm('Hapus murid ini?')">

            <button class="btn-danger">

                Hapus Murid

            </button>

        </a>

    </div>

</div>

</body>

</html>