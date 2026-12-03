<?php

session_start();

if (!isset($_SESSION['login'])) {
    header("Location: ../../auth/login.php");
    exit();
}

include '../../config/AdminConnection.php';

$idsiswa = $_SESSION['id_user'];

$idjadwal =
$_POST['idjadwalkursus'] ?? 0;

/*
|--------------------------------------------------------------------------
| Cek sudah daftar?
|--------------------------------------------------------------------------
*/

$cek = pg_query_params(
    $conn,
    "SELECT *
     FROM pendaftarankursus
     WHERE idsiswa = $1
     AND idjadwalkursus = $2",
    array(
        $idsiswa,
        $idjadwal
    )
);

if (pg_num_rows($cek) > 0) {

    echo "
    <script>
    alert('Anda sudah terdaftar pada kursus ini');
    history.back();
    </script>";
    exit();
}

/*
|--------------------------------------------------------------------------
| Simpan
|--------------------------------------------------------------------------
*/

$simpan = pg_query_params(
    $conn,
    "INSERT INTO
     pendaftarankursus
     (
        idsiswa,
        idjadwalkursus,
        tanggaldaftar,
        statusaktif
     )
     VALUES
     (
        $1,
        $2,
        CURRENT_DATE,
        'Aktif'
     )",
    array(
        $idsiswa,
        $idjadwal
     )
);

if ($simpan) {

    echo "
    <script>
    alert('Berhasil mendaftar kursus');
    window.location='jadwalMurid.php';
    </script>";

} else {

    echo "
    <script>
    alert('Gagal mendaftar');
    history.back();
    </script>";
}   