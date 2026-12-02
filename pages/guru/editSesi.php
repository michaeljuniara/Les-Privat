<?php

session_start();

include '../../config/AdminConnection.php';

$idguru = $_SESSION['id_user'];

$idjadwal = $_GET['id'];

$query = pg_query_params(
    $conn,
    "SELECT
        jk.idjadwalkursus,
        jk.kuota,

        w.idslot,
        w.jadwalhari,
        w.jammulai,
        w.jamselesai

    FROM jadwalkursus jk

    JOIN waktuslot w
        ON jk.idslot = w.idslot

    WHERE
        jk.idjadwalkursus = $1
        AND jk.idguru = $2",
    array(
        $idjadwal,
        $idguru
    )
);

$data = pg_fetch_assoc($query);

if (!$data) {
    die("Data tidak ditemukan.");
}

?>

<!DOCTYPE html>
<html>

<head>

<link rel="stylesheet"
      href="../../assets/css/guru.css">

</head>

<body>

<div class="container">

<h1>Edit Sesi</h1>

<form
action="prosesEditSesi.php"
method="POST">

<input
type="hidden"
name="idjadwal"
value="<?= $data['idjadwalkursus'] ?>">

<input
type="hidden"
name="idslot"
value="<?= $data['idslot'] ?>">

<div class="form-group">

<label>Hari</label>

<select
name="hari"
class="form-control">

<option value="Senin">Senin</option>
<option value="Selasa">Selasa</option>
<option value="Rabu">Rabu</option>
<option value="Kamis">Kamis</option>
<option value="Jumat">Jumat</option>
<option value="Sabtu">Sabtu</option>
<option value="Minggu">Minggu</option>

</select>

</div>

<div class="form-group">

<label>Jam Mulai</label>

<input
type="time"
name="jammulai"
class="form-control"
value="<?= substr($data['jammulai'],0,5) ?>">

</div>

<div class="form-group">

<label>Jam Selesai</label>

<input
type="time"
name="jamselesai"
class="form-control"
value="<?= substr($data['jamselesai'],0,5) ?>">

</div>

<div class="form-group">

<label>Kuota</label>

<input
type="number"
name="kuota"
class="form-control"
value="<?= $data['kuota'] ?>">

</div>

<button
type="submit"
class="btn-primary">

Update

</button>

</form>

</div>

</body>
</html>