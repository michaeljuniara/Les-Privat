<?php

session_start();

if (!isset($_SESSION['login'])) {
    header("Location: ../../auth/login.php");
    exit();
}

include '../../config/AdminConnection.php';

$idjadwal = $_GET['id'] ?? 0;

$query = pg_query_params(
    $conn,
    "SELECT
        jk.idjadwalkursus,
        jk.kuota,

        m.namamatapelajaran,

        u.nama AS namaguru,

        jp.namajenjangpendidikan,

        w.jadwalhari,
        w.jammulai,
        w.jamselesai

     FROM jadwalkursus jk

     JOIN matapelajaran m
        ON jk.idmatapelajaran =
           m.idmatapelajaran

     JOIN guru g
        ON jk.idguru =
           g.idguru

     JOIN users u
        ON g.idguru =
           u.id

     JOIN waktuslot w
        ON jk.idslot =
           w.idslot

     LEFT JOIN jenjangpendidikanmatapelajaran jpm
        ON m.idmatapelajaran =
           jpm.idmatapelajaran

     LEFT JOIN jenjangpendidikan jp
        ON jp.idjenjangpendidikan =
           jpm.idjenjangpendidikan

     WHERE jk.idjadwalkursus = $1",
    array($idjadwal)
);

$kursus = pg_fetch_assoc($query);

if (!$kursus) {
    die("Kursus tidak ditemukan");
}
?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<title>Detail Kursus</title>

<link rel="stylesheet"
href="../../assets/css/murid.css">

</head>

<body>

<div class="container">

<div class="header">

<div>

<p class="page-subtitle">
Detail
</p>

<h1 class="page-title">
Kursus
</h1>

</div>

</div>

<div class="card mt-20">

<div class="card-title">

<?= htmlspecialchars(
$kursus['namamatapelajaran']
) ?>

</div>

<br>

<b>Guru :</b>

<?= htmlspecialchars(
$kursus['namaguru']
) ?>

<br><br>

<b>Jenjang :</b>

<?= htmlspecialchars(
$kursus['namajenjangpendidikan']
) ?>

<br><br>

<b>Hari :</b>

<?= htmlspecialchars(
$kursus['jadwalhari']
) ?>

<br><br>

<b>Jam :</b>

<?= substr(
$kursus['jammulai'],
0,
5
) ?>

-

<?= substr(
$kursus['jamselesai'],
0,
5
) ?>

<br><br>

<b>Kuota :</b>

<?= $kursus['kuota'] ?>

</div>

<form
action="daftarKursus.php"
method="POST">

<input
type="hidden"
name="idjadwalkursus"
value="<?= $kursus['idjadwalkursus'] ?>">

<button
type="submit"
class="btn-primary mt-20">

Daftar Kursus

</button>

</form>

</div>

<?php
include '../../components/footerMurid.php';
?>

</body>
</html>