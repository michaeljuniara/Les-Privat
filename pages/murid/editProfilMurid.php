<?php

session_start();

if (!isset($_SESSION['login'])) {
    header("Location: ../../auth/login.php");
    exit();
}

include '../../config/AdminConnection.php';

$idsiswa = $_SESSION['id_user'];

$query = pg_query_params(
    $conn,

    "SELECT
        u.nama,
        u.email,

        s.kelas,
        s.idjenjangpendidikan,

        jp.namajenjangpendidikan

    FROM users u

    JOIN siswa s
        ON s.idsiswa = u.id

    LEFT JOIN jenjangpendidikan jp
        ON jp.idjenjangpendidikan =
           s.idjenjangpendidikan

    WHERE u.id = $1",

    array($idsiswa)
);

$data = pg_fetch_assoc($query);

$queryJenjang = pg_query(
    $conn,

    "SELECT *
     FROM jenjangpendidikan
     ORDER BY idjenjangpendidikan"
);

?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<title>Edit Profil Murid</title>

<link rel="stylesheet"
href="../../assets/css/murid.css">

</head>

<body>

<div class="container">

    <div class="header">

        <div>

            <p class="page-subtitle">
                Murid
            </p>

            <h1 class="page-title">
                Edit Profil
            </h1>

        </div>

    </div>

    <form
    action="prosesEditProfilMurid.php"
    method="POST">

        <div class="form-group">

            <label>Nama</label>

            <input
            type="text"
            name="nama"
            value="<?= htmlspecialchars($data['nama']) ?>"
            required>

        </div>

        <div class="form-group">

            <label>Email</label>

            <input
            type="email"
            name="email"
            value="<?= htmlspecialchars($data['email']) ?>"
            required>

        </div>

        <div class="form-group">

            <label>Jenjang Pendidikan</label>

            <select
            name="jenjang"
            id="jenjang"
            required>

                <?php while($jp = pg_fetch_assoc($queryJenjang)): ?>

                    <option
                    value="<?= $jp['idjenjangpendidikan'] ?>"
                    <?= ($jp['idjenjangpendidikan'] == $data['idjenjangpendidikan']) ? 'selected' : '' ?>>

                        <?= htmlspecialchars(
                            $jp['namajenjangpendidikan']
                        ) ?>

                    </option>

                <?php endwhile; ?>

            </select>

        </div>

        <div class="form-group">

            <label>Kelas</label>

            <select
            name="kelas"
            id="kelasSelect"
            data-kelas="<?= htmlspecialchars($data['kelas']) ?>"
            required>

            </select>

        </div>

        <button
        type="submit"
        class="btn-primary">

            Simpan Perubahan

        </button>

    </form>

</div>

<?php
include '../../components/footerMurid.php';
?>

<script src="../../assets/js/editProfilMurid.js"></script>

</body>
</html> 