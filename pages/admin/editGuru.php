<?php
session_start();

if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../auth/login.php");
    exit();
}

include '../../config/AdminConnection.php';

// Ambil ID guru dari parameter URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: dashboardAdmin.php"); // Sesuaikan dengan halaman daftar guru Anda
    exit();
}

$id_guru = $_GET['id'];

// Ambil data guru yang akan diedit dari database
$queryGet = pg_query_params($conn, "SELECT id, nama, email, role FROM users WHERE id = $1 AND role = 'guru'", array($id_guru));
$guru = pg_fetch_assoc($queryGet);

if (!$guru) {
    echo "<script>alert('Data guru tidak ditemukan!'); window.location.href='dashboardAdmin.php';</script>";
    exit();
}

// Proses jika form disubmit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = trim($_POST['nama']);
    $email = trim($_POST['email']);
    
    // Query update data guru di tabel users
    $queryUpdate = pg_query_params(
        $conn,
        "UPDATE users SET nama = $1, email = $2 WHERE id = $3",
        array($nama, $email, $id_guru)
    );

    if ($queryUpdate) {
        echo "<script>
                alert('Data guru berhasil diperbarui!');
                window.location.href = 'dashboardAdmin.php';
              </script>";
        exit();
    } else {
        $error = "Gagal memperbarui data: " . pg_last_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Edit Data Guru</title>
    <link rel="stylesheet" href="../../assets/css/guru.css"> <!-- Sesuaikan CSS Anda -->
</head>
<body>
<div class="container">
    <h1 class="page-title">Edit Data Guru</h1>
    
    <?php if (isset($error)) { echo "<p style='color:red;'>$error</p>"; } ?>

    <form action="" method="POST" class="card mt-20">
        <div style="margin-bottom: 15px;">
            <label><b>Nama Lengkap</b></label><br>
            <input type="text" name="nama" value="<?= htmlspecialchars($guru['nama']) ?>" required style="width: 100%; padding: 8px; margin-top: 5px;">
        </div>

        <div style="margin-bottom: 15px;">
            <label><b>Email</b></label><br>
            <input type="email" name="email" value="<?= htmlspecialchars($guru['email']) ?>" required style="width: 100%; padding: 8px; margin-top: 5px;">
        </div>

        <div class="mt-20">
            <button type="submit" class="btn-primary">Simpan Perubahan</button>
            <a href="dashboardAdmin.php" style="margin-left: 10px; text-decoration: none;">Kembali</a>
        </div>
    </form>
</div>
</body>
</html>