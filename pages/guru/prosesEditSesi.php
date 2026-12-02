<?php

session_start();

include '../../config/AdminConnection.php';

$idjadwal = $_POST['idjadwal'];
$idslot = $_POST['idslot'];

$hari = $_POST['hari'];
$jammulai = $_POST['jammulai'];
$jamselesai = $_POST['jamselesai'];

$kuota = $_POST['kuota'];

pg_query($conn,"BEGIN");

try
{

    pg_query_params(
        $conn,

        "UPDATE waktuslot

        SET
            jadwalhari = $1,
            jammulai = $2,
            jamselesai = $3

        WHERE idslot = $4",

        array(
            $hari,
            $jammulai,
            $jamselesai,
            $idslot
        )
    );

    pg_query_params(
        $conn,

        "UPDATE jadwalkursus

        SET kuota = $1

        WHERE idjadwalkursus = $2",

        array(
            $kuota,
            $idjadwal
        )
    );

    pg_query($conn,"COMMIT");

    header(
        "Location: detailSesi.php?id="
        .$idjadwal
    );

}
catch(Exception $e)
{
    pg_query($conn,"ROLLBACK");

    die($e->getMessage());
}