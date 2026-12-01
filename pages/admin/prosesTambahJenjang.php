<?php

session_start();

include '../../config/AdminConnection.php';

$namaJenjang =
trim($_POST['namajenjang']);

pg_query_params(

    $conn,

    "INSERT INTO jenjangpendidikan
    (
        namajenjangpendidikan
    )
    VALUES
    (
        $1
    )",

    array(
        $namaJenjang
    )

);

header(
    "Location: jenjangAdmin.php"
);

exit();