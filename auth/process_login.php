<?php

session_start();

include '../config/AdminConnection.php';

// Pastikan data dikirim melalui metode POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Ambil semua data user berdasarkan email & password
    $query = pg_query_params(
        $conn,
        "SELECT * FROM users WHERE email = $1 AND password = $2",
        array($email, $password)
    );

    if (!$query) {
        die("Gagal mengeksekusi query login: " . pg_last_error($conn));
    }

    // Dibaca CUKUP SATU KALI agar kursor data tidak bergeser ke baris kosong
    $data = pg_fetch_assoc($query);

    if ($data) {
        $_SESSION['login'] = true;
        $_SESSION['id_user'] = $data['id']; // Mengambil kolom 'id' sebagai PK utama users
        $_SESSION['role'] = $data['role'];   // Mengambil role: murid / guru / admin
        $_SESSION['nama'] = $data['nama'];

        // Cek status kelengkapan profil ('f' berarti belum lengkap)
        if ($data['status_profil_lengkap'] === 'f' || empty($data['status_profil_lengkap'])) { 
            // Jika belum lengkap, paksa ke halaman pengisian onboarding jenjang/kelas
            header("Location: ../auth/setup_profile.php");
            exit();
        } else {
            // Jika sudah lengkap, langsung lempar ke dashboard masing-masing
            if ($data['role'] == 'admin') {
                header("Location: ../pages/admin/dashboardAdmin.php");
            } elseif ($data['role'] == 'guru') {
                header("Location: ../pages/guru/dashboardGuru.php");
            } elseif ($data['role'] == 'murid') {
                header("Location: ../pages/murid/dashboardMurid.php");
            } else {
                echo "Role tidak dikenali oleh sistem.";
            }
            exit();
        }
        
    } else {
        // Jika akun tidak ditemukan atau password salah
        echo "<script>
                alert('Email atau password salah!');
                window.location.href = '../auth/login.php';
              </script>";
        exit();
    }
} else {
    header("Location: ../auth/login.php");
    exit();
}
?>