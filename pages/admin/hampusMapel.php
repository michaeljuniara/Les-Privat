<?php

session_start();

include '../../config/AdminConnection.php';

$id =
$_GET['id'];

pg_query_params(

    $conn,

    "DELETE FROM matapelajaran
    WHERE idmatapelajaran = $1",

    array($id)

);

header(
"Location: mapelAdmin.php"
);

exit();