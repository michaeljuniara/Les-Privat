<?php

session_start();

if (!isset($_SESSION['login'])) {
    header("Location: ../../auth/login.php");
    exit();
}

include '../../config/AdminConnection.php';

$idguru          = $_SESSION['id_user'];

$idjenjang       = $_POST['idjenjang'] ?? '';
$idmatapelajaran = $_POST['idmatapelajaran'] ?? '';

$hariArray       = $_POST['hari'] ?? [];

$jammulai        = $_POST['jammulai'] ?? '';
$jamselesai      = $_POST['jamselesai'] ?? '';

$kuota           = $_POST['kuota'] ?? 10;

if (
    empty($idjenjang) ||
    empty($idmatapelajaran) ||
    empty($hariArray) ||
    empty($jammulai) ||
    empty($jamselesai)
)
{
    die("Semua data wajib diisi.");
}

if(strtotime($jammulai) >= strtotime($jamselesai))
{
    die("Jam selesai harus lebih besar dari jam mulai.");
}

pg_query($conn, "BEGIN");

try
{

    foreach($hariArray as $hari)
    {

        $querySlot = pg_query_params(
            $conn,

            "INSERT INTO waktuslot
            (
                jadwalhari,
                jammulai,
                jamselesai
            )
            VALUES
            (
                $1,
                $2,
                $3
            )
            RETURNING idslot",

            array(
                $hari,
                $jammulai,
                $jamselesai
            )
        );

        if(!$querySlot)
        {
            throw new Exception(
                pg_last_error($conn)
            );
        }

        $slot = pg_fetch_assoc(
            $querySlot
        );

        $idslot = $slot['idslot'];

        $queryJadwal = pg_query_params(
            $conn,

            "INSERT INTO jadwalkursus
            (
                idguru,
                idmatapelajaran,
                idjenjangpendidikan,
                kuota,
                idslot
            )
            VALUES
            (
                $1,
                $2,
                $3,
                $4,
                $5
            )",

            array(
                $idguru,
                $idmatapelajaran,
                $idjenjang,
                $kuota,
                $idslot
            )
        );

        if(!$queryJadwal)
        {
            throw new Exception(
                pg_last_error($conn)
            );
        }
    }

    pg_query($conn, "COMMIT");

    header(
        "Location: scheduleGuru.php?success=1"
    );

    exit();

}
catch(Exception $e)
{

    pg_query($conn, "ROLLBACK");

    die(
        "Gagal menyimpan sesi: "
        . $e->getMessage()
    );

}