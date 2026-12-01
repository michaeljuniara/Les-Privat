<?php

session_start();

include '../../config/AdminConnection.php';

$id =
$_GET['id'];

$query =
pg_query_params(

    $conn,

    "SELECT *
    FROM matapelajaran
    WHERE idmatapelajaran = $1",

    array($id)

);

$data =
pg_fetch_assoc(
    $query
);

?>

<!DOCTYPE html>
<html>

<head>

<link rel="stylesheet"
href="../../assets/css/admin.css">

</head>

<body>

<div class="container">

<h1 class="page-title">
Edit Mata Pelajaran
</h1>

<form
action="prosesEditMapel.php"
method="POST">

<input
type="hidden"
name="idmapel"
value="<?= $data['idmatapelajaran'] ?>">

<div class="form-group">

<label>
Nama Mata Pelajaran
</label>

<input
type="text"
name="namamapel"
value="<?= htmlspecialchars($data['namamatapelajaran']) ?>"
required>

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