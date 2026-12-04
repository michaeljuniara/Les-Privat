<?php
session_start();

if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../auth/login.php");
    exit();
}

include '../../config/AdminConnection.php';

// Ambil ID murid dari parameter URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: dashboardAdmin.php"); // Sesuaikan dengan halaman daftar murid Anda
    exit();
}

$id_murid = $_GET['id'];

// Ambil data murid beserta data kelas & jenjangnya
$queryGet = pg_query_params(
    $conn,
    "SELECT u.nama, u.email, s.kelas, s.idjenjangpendidikan 
     FROM users u 
     JOIN siswa s ON u.id = s.idsiswa 
     WHERE u.id = $1 AND u.role = 'murid'",
    array($id_murid)
);
$murid = pg_fetch_assoc($queryGet);

if (!$murid) {
    echo "<script>alert('Data murid tidak ditemukan!'); window.location.href='dashboardAdmin.php';</script>";
    exit();
}

// Ambil daftar jenjang pendidikan untuk pilihan dropdown
$queryJenjang = pg_query($conn, "SELECT idjenjangpendidikan, namajenjangpendidikan FROM jenjangpendidikan ORDER BY namajenjangpendidikan");

// Proses jika form disubmit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = trim($_POST['nama']);
    $email = trim($_POST['email']);
    $kelas = trim($_POST['kelas']);
    $idjenjangpendidikan = $_POST['idjenjangpendidikan'];

    // Update tabel users
    $updateUser = pg_query_params(
        $conn,
        "UPDATE users SET nama = $1, email = $2 WHERE id = $3",
        array($nama, $email, $id_murid)
    );

    // Update tabel siswa
    $updateSiswa = pg_query_params(
        $conn,
        "UPDATE siswa SET kelas = $1, idjenjangpendidikan = $2 WHERE idsiswa = $3",
        array($kelas, $idjenjangpendidikan, $id_murid)
    );

    if ($updateUser && $updateSiswa) {
        echo "<script>
                alert('Data murid berhasil diperbarui!');
                window.location.href = 'dashboardAdmin.php';
              </script>";
        exit();
    } else {
        $error = "Gagal memperbarui data murid.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Edit Data Murid</title>
    <link rel="stylesheet" href="../../assets/css/murid.css"> <!-- Sesuaikan CSS Anda -->
</head>
<body>
<div class="container">
    <h1 class="page-title">Edit Data Murid</h1>
    
    <?php if (isset($error)) { echo "<p style='color:red;'>$error</p>"; } ?>

    <form action="" method="POST" class="card mt-20">
        <div style="margin-bottom: 15px;">
            <label><b>Nama Lengkap</b></label><br>
            <input type="text" name="nama" value="<?= htmlspecialchars($murid['nama']) ?>" required style="width: 100%; padding: 8px; margin-top: 5px;">
        </div>

        <div style="margin-bottom: 15px;">
            <label><b>Email</b></label><br>
            <input type="email" name="email" value="<?= htmlspecialchars($murid['email']) ?>" required style="width: 100%; padding: 8px; margin-top: 5px;">
        </div>

        <div style="margin-bottom: 15px;">
            <label><b>Jenjang Pendidikan</b></label><br>
            <select name="idjenjangpendidikan" required style="width: 100%; padding: 8px; margin-top: 5px;">
                <option value="">-- Pilih Jenjang --</option>
                <?php while ($j = pg_fetch_assoc($queryJenjang)) : ?>
                    <option value="<?= $j['idjenjangpendidikan'] ?>" <?= ($j['idjenjangpendidikan'] == $murid['idjenjangpendidikan']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($j['namajenjangpendidikan']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div style="margin-bottom: 15px;">
            <label><b>Kelas</b></label><br>
            <input type="text" name="kelas" value="<?= htmlspecialchars($murid['kelas']) ?>" required style="width: 100%; padding: 8px; margin-top: 5px;">
        </div>

        <div class="mt-20">
            <button type="submit" class="btn-primary">Simpan Perubahan</button>
            <a href="dashboardAdmin.php" style="margin-left: 10px; text-decoration: none;">Kembali</a>
        </div>
    </form>
</div>
</body>
</html>