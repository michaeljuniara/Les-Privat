<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: ../../auth/login.php");
    exit();
}

include '../../config/AdminConnection.php';

$idmurid = $_SESSION['id_user'];
$nama = $_SESSION['nama'];

/*
|--------------------------------------------------------------------------
| Ambil jenjang murid
|--------------------------------------------------------------------------
*/

$queryJenjang = pg_query_params(
    $conn,
    "SELECT idjenjangpendidikan
     FROM siswa
     WHERE idsiswa = $1",
    array($idmurid)
);

$dataJenjang = pg_fetch_assoc($queryJenjang);

$idjenjang = $dataJenjang['idjenjangpendidikan'] ?? 0;

/*
|--------------------------------------------------------------------------
| Ambil mapel sesuai jenjang murid
|--------------------------------------------------------------------------
*/

$queryMapel = pg_query_params(
    $conn,
    "SELECT
        m.idmatapelajaran,
        m.namamatapelajaran

     FROM jenjangpendidikanmatapelajaran jpm

     JOIN matapelajaran m
        ON m.idmatapelajaran =
           jpm.idmatapelajaran

     WHERE jpm.idjenjangpendidikan = $1

     ORDER BY m.namamatapelajaran",
    array($idjenjang)
);

$idmapel = $_GET['mapel'] ?? '';

/*
|--------------------------------------------------------------------------
| Ambil sesi berdasarkan mapel
|--------------------------------------------------------------------------
*/

$querySesi = null;

if (!empty($idmapel)) {

    $querySesi = pg_query_params(
        $conn,
        "SELECT
            jk.idjadwalkursus,
            jk.kuota,

            u.nama AS namaguru,

            w.jadwalhari,
            w.jammulai,
            w.jamselesai

         FROM jadwalkursus jk

         JOIN guru g
            ON g.idguru = jk.idguru

         JOIN users u
            ON u.id = g.idguru

         JOIN waktuslot w
            ON w.idslot = jk.idslot

         WHERE jk.idmatapelajaran = $1

         ORDER BY
            w.jadwalhari,
            w.jammulai",
        array($idmapel)
    );
}
?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<title>Cari Kursus</title>

<link rel="stylesheet"
      href="../../assets/css/murid.css">

</head>

<body>

<div class="container">

    <!-- HEADER -->

    <div class="header">

        <div>

            <p class="page-subtitle">

                Hello,
                <?= htmlspecialchars($nama) ?>

            </p>

            <h1 class="page-title">
                Cari Kursus
            </h1>

        </div>

        <div class="profile-icon">

            <?= strtoupper(substr($nama,0,1)) ?>

        </div>

    </div>

    <!-- PILIH MAPEL -->

    <div class="card mt-20">

        <form method="GET">

            <label>
                Mata Pelajaran
            </label>

            <br><br>

            <select
                name="mapel"
                class="search-input"
                onchange="this.form.submit()"
                required>

                <option value="">
                    Pilih Mata Pelajaran
                </option>

                <?php while($mapel = pg_fetch_assoc($queryMapel)): ?>

                    <option
                        value="<?= $mapel['idmatapelajaran'] ?>"

                        <?= ($idmapel == $mapel['idmatapelajaran'])
                            ? 'selected'
                            : '' ?>>

                        <?= htmlspecialchars(
                            $mapel['namamatapelajaran']
                        ) ?>

                    </option>

                <?php endwhile; ?>

            </select>

        </form>

    </div>

    <!-- LIST SESI -->

    <?php if($querySesi): ?>

        <?php if(pg_num_rows($querySesi) == 0): ?>

            <div class="card mt-20">

                Belum ada sesi tersedia.

            </div>

        <?php endif; ?>

        <?php while($sesi = pg_fetch_assoc($querySesi)): ?>

            <div class="card mt-20">

                <div class="card-title">

                    <?= htmlspecialchars(
                        $sesi['namaguru']
                    ) ?>

                </div>

                <div class="card-subtitle">

                    Guru Pengajar

                </div>

                <br>

                <strong>Hari:</strong>

                <?= htmlspecialchars(
                    $sesi['jadwalhari']
                ) ?>

                <br><br>

                <strong>Jam:</strong>

                <?= substr(
                    $sesi['jammulai'],
                    0,
                    5
                ) ?>

                -

                <?= substr(
                    $sesi['jamselesai'],
                    0,
                    5
                ) ?>

                <br><br>

                <strong>Kuota:</strong>

                <?= $sesi['kuota'] ?>

                <br><br>

                <a href="detailKursus.php?id=<?= $sesi['idjadwalkursus'] ?>">

                    <button
                        class="btn-primary">

                        Lihat Detail

                    </button>

                </a>

            </div>

        <?php endwhile; ?>

    <?php endif; ?>

</div>

<?php
include '../../components/footerMurid.php';
?>

</body>
</html>