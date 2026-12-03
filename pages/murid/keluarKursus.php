<?php

session_start();

if (!isset($_SESSION['login'])) {
    header("Location: ../../auth/login.php");
    exit();
}

include '../../config/AdminConnection.php';

$idpendaftaran =
$_POST['idpendaftaran'] ?? 0;

$idsiswa =
$_SESSION['id_user'];

$query = pg_query_params(

    $conn,

    "UPDATE pendaftarankursus

     SET statusaktif = 'Nonaktif'

     WHERE
        idpendaftaran = $1
        AND
        idsiswa = $2",

    array(
        $idpendaftaran,
        $idsiswa
    )
);

if($query){

    echo "
    <script>
    alert('Berhasil keluar dari kursus');
    window.location='jadwalMurid.php';
    </script>";

}else{

    echo "
    <script>
    alert('Gagal keluar dari kursus');
    history.back();
    </script>";
}