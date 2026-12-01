<?php

session_start();

include '../../config/AdminConnection.php';

$id =
$_POST['idmapel'];

$nama =
trim(
$_POST['namamapel']
);

pg_query_params(

    $conn,

    "UPDATE matapelajaran
    SET namamatapelajaran = $1
    WHERE idmatapelajaran = $2",

    array(
        $nama,
        $id
    )

);

header(
"Location: mapelAdmin.php"
);

exit();