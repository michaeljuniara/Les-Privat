<?php

session_start();

include '../../config/AdminConnection.php';

$id =
$_GET['id'];

pg_query_params(

    $conn,

    "DELETE FROM jenjangpendidikan
    WHERE idjenjangpendidikan = $1",

    array($id)

);

header(
"Location: jenjangAdmin.php"
);

exit(); 