<?php

session_start();

if (!isset($_SESSION['login'])) {
    header("Location: ../../auth/login.php");
    exit();
}

include '../../config/AdminConnection.php';

$idguru = $_SESSION['id_user'];

$queryJenjang = pg_query_params(
    $conn,
    "SELECT
        jp.idjenjangpendidikan,
        jp.namajenjangpendidikan
     FROM jenjangguru jg
     JOIN jenjangpendidikan jp
        ON jp.idjenjangpendidikan = jg.idjenjangpendidikan
     WHERE jg.idguru = $1
     ORDER BY jp.namajenjangpendidikan",
    array($idguru)
);

?>

<!DOCTYPE html>
<html>

<head>

    <title>Tambah Sesi</title>

    <link rel="stylesheet"
          href="../../assets/css/guru.css">

</head>

<body>

<div class="container">

    <h1 class="page-title">
        Tambah Sesi
    </h1>

    <form
        action="prosesTambahSesi.php"
        method="POST">

        <div class="form-group">

            <label>Jenjang Pendidikan</label>

            <select
                name="idjenjang"
                id="idjenjang"
                required>

                <option value="">
                    Pilih Jenjang
                </option>

                <?php while($j = pg_fetch_assoc($queryJenjang)): ?>

                    <option
                        value="<?= $j['idjenjangpendidikan'] ?>">

                        <?= htmlspecialchars($j['namajenjangpendidikan']) ?>

                    </option>

                <?php endwhile; ?>

            </select>

        </div>

        <div class="form-group">

            <label>Mata Pelajaran</label>

            <select
                name="idmatapelajaran"
                id="idmatapelajaran"
                required>

                <option value="">
                    Pilih Jenjang Dulu
                </option>

            </select>

        </div>

        <div class="form-group">

            <label>Hari Mengajar</label>

            <div style="display:flex;flex-wrap:wrap;gap:12px;">

                <?php
                $hariList = [
                    'Senin',
                    'Selasa',
                    'Rabu',
                    'Kamis',
                    'Jumat',
                    'Sabtu',
                    'Minggu'
                ];

                foreach($hariList as $hari):
                ?>

                    <label>

                        <input
                            type="checkbox"
                            name="hari[]"
                            value="<?= $hari ?>">

                        <?= $hari ?>

                    </label>

                <?php endforeach; ?>

            </div>

        </div>

        <div class="form-group">

            <label>Jam Mulai</label>

            <input
                type="time"
                name="jammulai"
                required>

        </div>

        <div class="form-group">

            <label>Jam Selesai</label>

            <input
                type="time"
                name="jamselesai"
                required>

        </div>

        <div class="form-group">

            <label>Kuota</label>

            <input
                type="number"
                name="kuota"
                min="1"
                value="10"
                required>

        </div>

        <div class="form-group">

            <label>Pengulangan</label>

            <select name="pengulangan">

                <option value="mingguan">
                    Setiap Minggu
                </option>

            </select>

        </div>

        <button
            type="submit"
            class="btn-primary">

            Simpan Sesi

        </button>

    </form>

</div>

<script>

document
.getElementById('idjenjang')
.addEventListener('change', function(){

    let idjenjang = this.value;

    fetch(
        'loadMapel.php?idjenjang=' + idjenjang
    )
    .then(response => response.text())
    .then(data => {

        document
        .getElementById('idmatapelajaran')
        .innerHTML = data;

    });

});

</script>

</body>
</html>