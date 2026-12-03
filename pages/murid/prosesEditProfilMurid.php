<?php

session_start();

if (!isset($_SESSION['login'])) {
    header("Location: ../../auth/login.php");
    exit();
}

include '../../config/AdminConnection.php';

$idsiswa = $_SESSION['id_user'];

$nama =
trim($_POST['nama'] ?? '');

$email =
trim($_POST['email'] ?? '');

$kelas =
trim($_POST['kelas'] ?? '');

if (
    empty($nama) ||
    empty($email) ||
    empty($kelas)
) {

    echo "
    <script>
    alert('Semua data wajib diisi');
    history.back();
    </script>";
    exit();
}

pg_query($conn, "BEGIN");

/*
|--------------------------------------------------------------------------
| UPDATE USERS
|--------------------------------------------------------------------------
*/

$updateUser = pg_query_params(

    $conn,

    "UPDATE users

     SET
        nama = $1,
        email = $2

     WHERE id = $3",

    array(
        $nama,
        $email,
        $idsiswa
    )
);

if (!$updateUser) {

    pg_query($conn,"ROLLBACK");

    die(
        "Gagal update users: "
        . pg_last_error($conn)
    );
}

/*
|--------------------------------------------------------------------------
| UPDATE SISWA
|--------------------------------------------------------------------------
*/

$updateSiswa = pg_query_params(

    $conn,

    "UPDATE siswa

     SET kelas = $1

     WHERE idsiswa = $2",

    array(
        $kelas,
        $idsiswa
    )
);

if (!$updateSiswa) {

    pg_query($conn,"ROLLBACK");

    die(
        "Gagal update siswa: "
        . pg_last_error($conn)
    );
}

pg_query($conn,"COMMIT");

/*
|--------------------------------------------------------------------------
| UPDATE SESSION
|--------------------------------------------------------------------------
*/

$_SESSION['nama'] = $nama;

echo "
<script>
alert('Profil berhasil diperbarui');
window.location='profilMurid.php';
</script>";