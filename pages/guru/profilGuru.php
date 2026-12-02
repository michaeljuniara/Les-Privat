<?php

session_start();

if (!isset($_SESSION['login'])) {
    header("Location: ../../auth/login.php");
    exit();
}

include '../../config/AdminConnection.php';

$idguru = $_SESSION['id_user'];

$queryGuru = pg_query_params(
    $conn,
    "SELECT
        id,
        nama,
        email,
        role
    FROM users
    WHERE id = $1",
    array($idguru)
);

$guru = pg_fetch_assoc($queryGuru);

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

?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<title>Profil Guru</title>

<link rel="stylesheet"
href="../../assets/css/guru.css">

</head>

<body>

<div class="container">

<div class="header">

<div>

<p class="page-subtitle">
My Account
</p>

<h1 class="page-title">
Profile
</h1>

</div>

<div class="profile-icon">

<?= strtoupper(substr($guru['nama'],0,1)) ?>

</div>

</div>

<div class="card mt-20">

<div class="card-title">
Informasi Akun
</div>

<br>

<b>Nama</b>
<br>
<?= htmlspecialchars($guru['nama']) ?>

<br><br>

<b>Email</b>
<br>
<?= htmlspecialchars($guru['email']) ?>

<br><br>

<b>Role</b>
<br>
<?= ucfirst($guru['role']) ?>

</div>

<div class="card mt-20">

<div class="card-title">
Jenjang Mengajar
</div>

<br>

<?php

if(pg_num_rows($queryJenjang) > 0){

    while($jenjang = pg_fetch_assoc($queryJenjang)){

        echo "
        <div class='badge-jenjang'>
            {$jenjang['namajenjangpendidikan']}
        </div>
        <br><br>";
    }

}else{

    echo "Belum ada jenjang.";

}

?>

</div>

<div class="card mt-20">

<div class="card-title">
Kompetensi Mata Pelajaran
</div>

<br>

<?php

if(pg_num_rows($queryMapel) > 0){

    while($mapel = pg_fetch_assoc($queryMapel)){

        echo "
        <div class='badge-jenjang'>
            {$mapel['namamatapelajaran']}
        </div>
        <br><br>";
    }

}else{

    echo "Belum ada kompetensi.";

}

?>

</div>

<div class="mt-30">

<a href="editProfilGuru.php">

<button class="btn-primary">

Edit Profil

</button>

</a>

</div>

<div class="mt-20">

<a href="../../auth/logout.php">

<button class="btn-danger">

Logout

</button>

</a>

</div>

</div>

<?php
include '../../components/footerGuru.php';
?>

</body>
</html>