<?php

session_start();

if (!isset($_SESSION['login'])) {
    header("Location: ../../auth/login.php");
    exit();
}

include '../../config/AdminConnection.php';

$idsiswa = $_SESSION['id_user'];
$nama = $_SESSION['nama'];

$status = $_GET['status'] ?? '';

if ($status == '') {

    $query = pg_query_params(
        $conn,
        "SELECT
            pk.idpendaftaran,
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

         WHERE pk.idsiswa = $1

         ORDER BY
            w.jadwalhari,
            w.jammulai",
        array($idsiswa)
    );

} else {

    $query = pg_query_params(
        $conn,
        "SELECT
            pk.idpendaftaran,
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
            pk.idsiswa = $1
            AND
            pk.statusaktif = $2

         ORDER BY
            w.jadwalhari,
            w.jammulai",
        array(
            $idsiswa,
            $status
        )
    );
}

?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<title>Jadwal Saya</title>

<link rel="stylesheet"
href="../../assets/css/murid.css">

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

Jadwal Saya

</h1>

</div>

<div class="profile-icon">

<?= strtoupper(substr($nama,0,1)) ?>

</div>

</div>

<!-- FILTER -->

<div class="action-container">

<a href="jadwalMurid.php">

<button class="btn-primary">

Semua

</button>

</a>

<a href="jadwalMurid.php?status=Aktif">

<button class="btn-primary">

Aktif

</button>

</a>

</div>

<?php if(pg_num_rows($query) == 0): ?>

<div class="card mt-20">

Belum ada kursus yang diikuti.

</div>

<?php endif; ?>

<?php while($jadwal = pg_fetch_assoc($query)): ?>

<a
href="detailJadwalMurid.php?id=<?= $jadwal['idpendaftaran'] ?>"
class="card-link">

<div class="card mt-20">

<div class="card-title">

<?= htmlspecialchars(
$jadwal['namamatapelajaran']
) ?>

</div>

<div class="card-subtitle">

Guru :
<?= htmlspecialchars(
$jadwal['namaguru']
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

Status :

<?= htmlspecialchars(
$jadwal['statusaktif']
) ?>

</div>

</a>

<?php endwhile; ?>

</div>

<?php
include '../../components/footerMurid.php';
?>

</body>
</html>