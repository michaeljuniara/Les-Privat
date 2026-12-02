<?php

include '../../config/AdminConnection.php';

$idjenjang = $_GET['idjenjang'];

$query = pg_query_params(
    $conn,
    "SELECT
        mp.idmatapelajaran,
        mp.namamatapelajaran
     FROM jenjangpendidikanmatapelajaran jpm
     JOIN matapelajaran mp
        ON mp.idmatapelajaran = jpm.idmatapelajaran
     WHERE jpm.idjenjangpendidikan = $1
     ORDER BY mp.namamatapelajaran",
    array($idjenjang)
);

echo '<option value="">Pilih Mata Pelajaran</option>';

while($row = pg_fetch_assoc($query))
{
    echo '<option value="'.$row['idmatapelajaran'].'">'
        .$row['namamatapelajaran'].
        '</option>';
}