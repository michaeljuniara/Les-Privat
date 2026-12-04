<?php

session_start();

include '../../config/AdminConnection.php';

$idjadwal = $_GET['id'];

$query = pg_query_params(
    $conn,

    "SELECT
        jk.idjadwalkursus,
        jk.kuota,

        ws.idslot,
        ws.jadwalhari,
        ws.jammulai,
        ws.jamselesai

    FROM jadwalkursus jk

    JOIN waktuslot ws
        ON jk.idslot = ws.idslot

    WHERE jk.idjadwalkursus = $1",

    array($idjadwal)
);

$data = pg_fetch_assoc($query);

if(!$data)
{
    die("Jadwal tidak ditemukan");
}

?>

<!DOCTYPE html>
<html>

<head>

<title>Edit Jadwal Guru</title>

<link rel="stylesheet"
href="../../assets/css/admin.css">

</head>

<body>

<div class="container">

<h1>Edit Jadwal Guru</h1>

<form
action="prosesEditJadwalGuru.php"
method="POST">

<input
type="hidden"
name="idjadwalkursus"
value="<?= $data['idjadwalkursus'] ?>">

<input
type="hidden"
name="idslot"
value="<?= $data['idslot'] ?>">

<div class="form-group">

<label>Hari</label>

<select name="hari">

<option value="Senin"
<?= $data['jadwalhari']=='Senin'?'selected':'' ?>>
Senin
</option>

<option value="Selasa"
<?= $data['jadwalhari']=='Selasa'?'selected':'' ?>>
Selasa
</option>

<option value="Rabu"
<?= $data['jadwalhari']=='Rabu'?'selected':'' ?>>
Rabu
</option>

<option value="Kamis"
<?= $data['jadwalhari']=='Kamis'?'selected':'' ?>>
Kamis
</option>

<option value="Jumat"
<?= $data['jadwalhari']=='Jumat'?'selected':'' ?>>
Jumat
</option>

<option value="Sabtu"
<?= $data['jadwalhari']=='Sabtu'?'selected':'' ?>>
Sabtu
</option>

<option value="Minggu"
<?= $data['jadwalhari']=='Minggu'?'selected':'' ?>>
Minggu
</option>

</select>

</div>

<div class="form-group">

<label>Jam Mulai</label>

<input
type="time"
name="jammulai"
value="<?= substr($data['jammulai'],0,5) ?>">

</div>

<div class="form-group">

<label>Jam Selesai</label>

<input
type="time"
name="jamselesai"
value="<?= substr($data['jamselesai'],0,5) ?>">

</div>

<div class="form-group">

<label>Kuota</label>

<input
type="number"
name="kuota"
value="<?= $data['kuota'] ?>">

</div>

<button
type="submit"
class="btn-primary">

Simpan Perubahan

</button>

</form>

</div>

</body>

</html>