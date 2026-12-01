<?php

session_start();

include '../../config/AdminConnection.php';

$id =
$_GET['id'];

$query =
pg_query_params(

    $conn,

    "SELECT *
    FROM jenjangpendidikan
    WHERE idjenjangpendidikan = $1",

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
Edit Jenjang
</h1>

<form
action="prosesEditJenjang.php"
method="POST">

<input
type="hidden"
name="idjenjang"
value="<?= $data['idjenjangpendidikan'] ?>">

<div class="form-group">

<label>
Nama Jenjang
</label>

<input
type="text"
name="namajenjang"
value="<?= htmlspecialchars($data['namajenjangpendidikan']) ?>"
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