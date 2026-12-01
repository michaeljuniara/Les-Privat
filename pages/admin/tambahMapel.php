<?php
session_start();
?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<title>Tambah Mata Pelajaran</title>

<link rel="stylesheet"
href="../../assets/css/admin.css">

</head>

<body>

<div class="container">

<h1 class="page-title">
Tambah Mata Pelajaran
</h1>

<form
action="prosesTambahMapel.php"
method="POST">

<div class="form-group">

<label>
Nama Mata Pelajaran
</label>

<input
type="text"
name="namamapel"
required>

</div>

<button
type="submit"
class="btn-primary">

Simpan

</button>

</form>

</div>

</body>

</html>