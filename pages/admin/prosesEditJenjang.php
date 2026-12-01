<?php

session_start();

include '../../config/AdminConnection.php';

$id =
$_POST['idjenjang'];

$nama =
trim(
$_POST['namajenjang']
);

pg_query_params(

    $conn,

    "UPDATE jenjangpendidikan
    SET namajenjangpendidikan = $1
    WHERE idjenjangpendidikan = $2",

    array(
        $nama,
        $id
    )

);

header(
"Location: jenjangAdmin.php"
);

exit();