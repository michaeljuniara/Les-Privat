<?php

session_start();

include '../../config/AdminConnection.php';

$idjadwal = $_GET['id'];

$query = pg_query_params(
    $conn,
    "SELECT idslot
     FROM jadwalkursus
     WHERE idjadwalkursus = $1",
    array($idjadwal)
);

$data = pg_fetch_assoc($query);

if(!$data)
{
    header("Location: scheduleGuru.php");
    exit();
}

$idslot = $data['idslot'];

pg_query($conn,"BEGIN");

pg_query_params(
    $conn,
    "DELETE FROM jadwalkursus
     WHERE idjadwalkursus=$1",
    array($idjadwal)
);

pg_query_params(
    $conn,
    "DELETE FROM waktuslot
     WHERE idslot=$1",
    array($idslot)
);

pg_query($conn,"COMMIT");

header("Location: scheduleGuru.php");
exit();