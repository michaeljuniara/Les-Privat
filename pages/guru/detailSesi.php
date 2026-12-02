<?php

session_start();

if (!isset($_SESSION['login'])) {
    header("Location: ../../auth/login.php");
    exit();
}

include '../../config/AdminConnection.php';

$idguru = $_SESSION['id_user'];

$idjadwal = $_GET['id'] ?? 0;

if(empty($idjadwal))
{
    die("ID sesi tidak ditemukan.");
}

/*
|--------------------------------------------------------------------------
| Detail Sesi
|--------------------------------------------------------------------------
*/

$queryDetail = pg_query_params(
    $conn,

    "SELECT
        jk.idjadwalkursus,
        jk.kuota,

        m.namamatapelajaran,

        jp.namajenjangpendidikan,

        w.jadwalhari,
        w.jammulai,
        w.jamselesai

    FROM jadwalkursus jk

    JOIN matapelajaran m
        ON jk.idmatapelajaran = m.idmatapelajaran

    JOIN waktuslot w
        ON jk.idslot = w.idslot

    LEFT JOIN jenjangpendidikanmatapelajaran jpm
        ON jpm.idmatapelajaran =
           m.idmatapelajaran

    LEFT JOIN jenjangpendidikan jp
        ON jp.idjenjangpendidikan =
           jpm.idjenjangpendidikan

    WHERE
        jk.idjadwalkursus = $1
        AND
        jk.idguru = $2

    LIMIT 1",

    array(
        $idjadwal,
        $idguru
    )
);

$detail = pg_fetch_assoc($queryDetail);

if(!$detail)
{
    die("Sesi tidak ditemukan.");
}

/*
|--------------------------------------------------------------------------
| Jumlah Siswa
|--------------------------------------------------------------------------
*/

$queryJumlah = pg_query_params(
    $conn,

    "SELECT COUNT(*) total
     FROM pendaftarankursus
     WHERE idjadwalkursus = $1",

    array($idjadwal)
);

$jumlah =
pg_fetch_assoc($queryJumlah)['total'];

$sisaKuota =
$detail['kuota'] - $jumlah;

/*
|--------------------------------------------------------------------------
| Daftar Siswa
|--------------------------------------------------------------------------
*/

$querySiswa = pg_query_params(
    $conn,

    "SELECT
        u.nama,
        s.kelas

     FROM pendaftarankursus pk

     JOIN siswa s
        ON pk.idsiswa = s.idsiswa

     JOIN users u
        ON u.id = s.idsiswa

     WHERE pk.idjadwalkursus = $1

     ORDER BY u.nama",

    array($idjadwal)
);

?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<title>Detail Sesi</title>

<link rel="stylesheet"
href="../../assets/css/guru.css">

</head>

<body>

<div class="container">

<h1 class="page-title">
Detail Sesi
</h1>

<div class="card">

    <div class="card-title">

        <?= htmlspecialchars(
            $detail['namamatapelajaran']
        ) ?>

    </div>

    <div class="card-subtitle">

        <?= htmlspecialchars(
            $detail['namajenjangpendidikan']
        ) ?>

    </div>

    <br>

    <?= htmlspecialchars(
        $detail['jadwalhari']
    ) ?>

    <br><br>

    <?= substr(
        $detail['jammulai'],
        0,
        5
    ) ?>

    -

    <?= substr(
        $detail['jamselesai'],
        0,
        5
    ) ?>

</div>

<div class="card mt-20">

    <b>
    Terdaftar :
    </b>

    <?= $jumlah ?>

    siswa

    <br><br>

    <b>
    Sisa Kuota :
    </b>

    <?= $sisaKuota ?>

</div>

<div class="action-container">

    <div class="action-item">

        <a href="editSesi.php?id=<?= $idjadwal ?>">

            <button class="action-btn">
                ✏️
            </button>

        </a>

        <div class="action-label">
            Edit
        </div>

    </div>

    <div class="action-item">

        <a
        href="hapusSesi.php?id=<?= $idjadwal ?>"
        onclick="return confirm('Hapus sesi ini?')">

            <button class="action-btn">
                🗑
            </button>

        </a>

        <div class="action-label">
            Hapus
        </div>

    </div>

</div>

<h2 class="mt-30">
Peserta Kursus
</h2>

<?php if(pg_num_rows($querySiswa)==0): ?>

<div class="card">

Belum ada siswa terdaftar.

</div>

<?php else: ?>

<?php while($siswa = pg_fetch_assoc($querySiswa)): ?>

<div class="card mt-20">

    <b>

    <?= htmlspecialchars(
        $siswa['nama']
    ) ?>

    </b>

    <br>

    Kelas

    <?= htmlspecialchars(
        $siswa['kelas']
    ) ?>

</div>

<?php endwhile; ?>

<?php endif; ?>

</div>

<?php
include '../../components/footerGuru.php';
?>

</body>
</html>