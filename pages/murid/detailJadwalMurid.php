<?php

session_start();

if (!isset($_SESSION['login'])) {
    header("Location: ../../auth/login.php");
    exit();
}

include '../../config/AdminConnection.php';

$idsiswa = $_SESSION['id_user'];

$idpendaftaran =
$_GET['id'] ?? 0;

$query = pg_query_params(
    $conn,

    "SELECT
        pk.idpendaftaran,
        pk.tanggaldaftar,
        pk.statusaktif,

        m.namamatapelajaran,

        u.nama AS namaguru,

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

    JOIN guru g
        ON jk.idguru =
           g.idguru

    JOIN users u
        ON g.idguru =
           u.id

    JOIN waktuslot w
        ON jk.idslot =
           w.idslot

    WHERE
        pk.idpendaftaran = $1
        AND
        pk.idsiswa = $2",

    array(
        $idpendaftaran,
        $idsiswa
    )
);

$data = pg_fetch_assoc($query);

if (!$data) {
    die("Data tidak ditemukan");
}

?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<title>Detail Jadwal</title>

<link rel="stylesheet"
href="../../assets/css/murid.css">

</head>

<body>

<div class="container">

<div class="header">

<div>

<p class="page-subtitle">
Kursus Saya
</p>

<h1 class="page-title">
Detail Jadwal
</h1>

</div>

</div>

<div class="card mt-20">

<div class="card-title">

<?= htmlspecialchars(
$data['namamatapelajaran']
) ?>

</div>

<br>

<b>Guru :</b>

<?= htmlspecialchars(
$data['namaguru']
) ?>

<br><br>

<b>Hari :</b>

<?= htmlspecialchars(
$data['jadwalhari']
) ?>

<br><br>

<b>Jam :</b>

<?= substr(
$data['jammulai'],
0,
5
) ?>

-

<?= substr(
$data['jamselesai'],
0,
5
) ?>

<br><br>

<b>Status :</b>

<?= htmlspecialchars(
$data['statusaktif']
) ?>

<br><br>

<b>Tanggal Daftar :</b>

<?= htmlspecialchars(
$data['tanggaldaftar']
) ?>

</div>

<?php if($data['statusaktif'] == 'Aktif'): ?>

<form
action="keluarKursus.php"
method="POST">

<input
type="hidden"
name="idpendaftaran"
value="<?= $data['idpendaftaran'] ?>">

<button
type="submit"
class="btn-danger mt-20">

Keluar Kursus

</button>

</form>

<?php endif; ?>

</div>

<?php
include '../../components/footerMurid.php';
?>

</body>
</html>