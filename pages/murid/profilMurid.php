<?php

session_start();

if (!isset($_SESSION['login'])) {
    header("Location: ../../auth/login.php");
    exit();
}

include '../../config/AdminConnection.php';

$idsiswa = $_SESSION['id_user'];

$query = pg_query_params(
    $conn,

    "SELECT
        u.nama,
        u.email,
        u.role,

        s.kelas,

        jp.namajenjangpendidikan

    FROM users u

    JOIN siswa s
        ON u.id = s.idsiswa

    LEFT JOIN jenjangpendidikan jp
        ON s.idjenjangpendidikan =
           jp.idjenjangpendidikan

    WHERE u.id = $1",

    array($idsiswa)
);

$data = pg_fetch_assoc($query);

?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<title>Profil Murid</title>

<link rel="stylesheet"
href="../../assets/css/murid.css">

</head>

<body>

<div class="container">

<div class="header">

<div>

<p class="page-subtitle">
Profil
</p>

<h1 class="page-title">
Akun Saya
</h1>

</div>

<div class="profile-icon">

<?= strtoupper(substr($data['nama'],0,1)) ?>

</div>

</div>

<div class="card mt-20">

<div class="card-title">

<?= htmlspecialchars(
$data['nama']
) ?>

</div>

<br>

<b>Email</b>

<br>

<?= htmlspecialchars(
$data['email']
) ?>

<br><br>

<b>Role</b>

<br>

<?= htmlspecialchars(
$data['role']
) ?>

<br><br>

<b>Jenjang Pendidikan</b>

<br>

<?= htmlspecialchars(
$data['namajenjangpendidikan']
) ?>

<br><br>

<b>Kelas</b>

<br>

<?= htmlspecialchars(
$data['kelas']
) ?>

</div>

<div class="action-container mt-20">

<a href="editProfilMurid.php">
    <button class="btn-primary">
        Edit Profil
    </button>
</a>

<a href="../../auth/logout.php">
    <button class="btn-danger">
        Logout
    </button>
</a>

</div>
</div>

<?php
include '../../components/footerMurid.php';
?>

</body>
</html>