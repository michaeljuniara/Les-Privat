<?php

session_start();

if (!isset($_SESSION['login'])) {
    header("Location: ../../auth/login.php");
    exit();
}

include '../../config/AdminConnection.php';

$idAdmin = $_SESSION['id_user'];

$query = pg_query_params(

    $conn,

    "SELECT
        nama,
        email,
        role
    FROM users
    WHERE id = $1",

    array($idAdmin)

);

$data = pg_fetch_assoc($query);

?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<title>Profil Admin</title>

<link rel="stylesheet"
href="../../assets/css/admin.css">

</head>

<body>

<div class="container">

    <div class="profile-section">

        <div class="profile-big-icon">

            <?= strtoupper(
                substr(
                    $data['nama'],
                    0,
                    1
                )
            ) ?>

        </div>

        <h2>

            <?= htmlspecialchars(
                $data['nama']
            ) ?>

        </h2>

        <p>

            <?= htmlspecialchars(
                $data['email']
            ) ?>

        </p>

        <span class="role-badge">

            <?= strtoupper(
                $data['role']
            ) ?>

        </span>

    </div>

    <div class="card mt-30">

        <a href="editProfilAdmin.php">

            <button class="btn-primary">

                Edit Profil

            </button>

        </a>

        <br><br>

        <a href="../../auth/logout.php">

            <button class="btn-danger">

                Logout

            </button>

        </a>

    </div>

</div>

<?php
include '../../components/footerAdmin.php';
?>

</body>

</html>