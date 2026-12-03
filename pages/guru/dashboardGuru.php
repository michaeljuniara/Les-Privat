<?php

session_start();

if(!isset($_SESSION['login'])){
    header("Location: ../../auth/login.php");
    exit();
}

include '../../config/AdminConnection.php';

$idguru = $_SESSION['id_user'];
$nama   = $_SESSION['nama'];

$hariIndonesia = [
    "Sunday"=>"Minggu",
    "Monday"=>"Senin",
    "Tuesday"=>"Selasa",
    "Wednesday"=>"Rabu",
    "Thursday"=>"Kamis",
    "Friday"=>"Jumat",
    "Saturday"=>"Sabtu"
];

$hariIni = $hariIndonesia[date("l")];

$queryHariIni = pg_query_params(
$conn,
"
SELECT
    jk.idjadwalkursus,
    m.namamatapelajaran,
    w.jammulai,
    w.jamselesai,
    COUNT(pk.idsiswa) AS jumlahsiswa

FROM jadwalkursus jk

JOIN matapelajaran m
ON jk.idmatapelajaran = m.idmatapelajaran

JOIN waktuslot w
ON jk.idslot = w.idslot

LEFT JOIN pendaftarankursus pk
ON pk.idjadwalkursus = jk.idjadwalkursus

WHERE
    jk.idguru = $1
    AND w.jadwalhari = $2

GROUP BY
    jk.idjadwalkursus,
    m.namamatapelajaran,
    w.jammulai,
    w.jamselesai

ORDER BY w.jammulai
",
array(
$idguru,
$hariIni
)
);

$queryTotalSiswa = pg_query_params(
$conn,
"
SELECT COUNT(DISTINCT idsiswa)
FROM pendaftarankursus pk

JOIN jadwalkursus jk
ON pk.idjadwalkursus = jk.idjadwalkursus

WHERE jk.idguru = $1
",
array($idguru)
);

$totalSiswa =
pg_fetch_result(
$queryTotalSiswa,
0,
0
);

$queryTotalSesi = pg_query_params(
$conn,
"
SELECT COUNT(*)
FROM jadwalkursus
WHERE idguru = $1
",
array($idguru)
);

$totalSesi =
pg_fetch_result(
$queryTotalSesi,
0,
0
);

$queryJenjang = pg_query_params(
$conn,
"
SELECT COUNT(*)
FROM jenjangguru
WHERE idguru = $1
",
array($idguru)
);

$totalJenjang =
pg_fetch_result(
$queryJenjang,
0,
0
);

?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<title>Dashboard Guru</title>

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
Dashboard
</h1>

</div>

<a href="profilGuru.php">

<div class="profile-icon">
<?= strtoupper(substr($nama,0,1)) ?>
</div>

</a>

</div>

<div class="section-title mt-20">
Jadwal Hari Ini
</div>

<?php if(pg_num_rows($queryHariIni) == 0): ?>

<div class="card mt-20">

Tidak ada sesi hari ini.

</div>

<?php endif; ?>

<?php while($hari = pg_fetch_assoc($queryHariIni)): ?>

<a
href="detailSesi.php?id=<?= $hari['idjadwalkursus'] ?>"
class="card-link">

<div class="card mt-20">

<div class="card-title">

<?= htmlspecialchars(
$hari['namamatapelajaran']
) ?>

</div>

<br>

<?= substr(
$hari['jammulai'],
0,
5
) ?>

-

<?= substr(
$hari['jamselesai'],
0,
5
) ?>

<br><br>

<?= $hari['jumlahsiswa'] ?>
Siswa

</div>

</a>

<?php endwhile; ?>

<div class="section-title mt-30">
Statistik
</div>

<div class="stats-container">

<div class="stat-card">

<div class="stat-number">
<?= $totalSiswa ?>
</div>

<div class="stat-label">
Siswa
</div>

</div>

<div class="stat-card">

<div class="stat-number">
<?= $totalSesi ?>
</div>

<div class="stat-label">
Sesi
</div>

</div>

<div class="stat-card">

<div class="stat-number">
<?= $totalJenjang ?>
</div>

<div class="stat-label">
Jenjang
</div>

</div>

</div>

<div class="section-title mt-30">
Quick Action
</div>

<div class="action-container">

<a href="tambahSesi.php">

<div class="action-item">

<div class="action-btn">
+
</div>

<div class="action-label">
Tambah Sesi
</div>

</div>

</a>

<a href="scheduleGuru.php">

<div class="action-item">

<div class="action-btn">
📅
</div>

<div class="action-label">
Schedule
</div>

</div>

</a>

</div>

</div>

<?php
include '../../components/footerGuru.php';
?>

</body>
</html>