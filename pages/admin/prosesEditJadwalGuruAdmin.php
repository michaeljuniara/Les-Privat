<?php

session_start();

include '../../config/AdminConnection.php';

$idjadwal = $_POST['idjadwalkursus'];
$idslot = $_POST['idslot'];

$hari = $_POST['hari'];
$jammulai = $_POST['jammulai'];
$jamselesai = $_POST['jamselesai'];
$kuota = $_POST['kuota'];

pg_query($conn,"BEGIN");

$updateSlot = pg_query_params(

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

$updateJadwal = pg_query_params(

    $conn,

    "UPDATE jadwalkursus

     SET kuota = $1

     WHERE idjadwalkursus = $2",

    array(
        $kuota,
        $idjadwal
    )
);

if($updateSlot && $updateJadwal)
{
    pg_query($conn,"COMMIT");

    echo "
    <script>

    alert('Jadwal berhasil diperbarui');

    window.location='kelolaGuru.php';

    </script>
    ";
}
else
{
    pg_query($conn,"ROLLBACK");

    echo "
    <script>

    alert('Gagal memperbarui jadwal');

    history.back();

    </script>
    ";
}