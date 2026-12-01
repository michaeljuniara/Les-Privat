<?php

session_start();

include '../../config/AdminConnection.php';

$namaMapel = trim(
    $_POST['namamapel']
);

pg_query_params(

    $conn,

    "INSERT INTO matapelajaran
    (
        namamatapelajaran
    )
    VALUES
    (
        $1
    )",

    array(
        $namaMapel
    )

);

header(
    "Location: mapelAdmin.php"
);

exit();