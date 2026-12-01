<?php
session_start();
?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<title>Tambah Jenjang</title>

<link rel="stylesheet"
href="../../assets/css/admin.css">

</head>

<body>

<div class="container">

<h1 class="page-title">
Tambah Jenjang
</h1>

<form
action="prosesTambahJenjang.php"
method="POST">

<div class="form-group">

<label>
Nama Jenjang
</label>

<input
type="text"
name="namajenjang"
placeholder="SD / SMP / SMA"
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