<?php
session_start();

// 1. Hubungkan ke database menggunakan file koneksi yang sudah ada
include '../config/AdminConnection.php';

// 2. Pastikan request datang dari method POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // Ambil data dari formulir dan bersihkan dari whitespace
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $nama = trim($_POST['nama']);
    $repeat_password = $_POST['repeat_password'];
    $role = $_POST['role']; // Nilainya bisa 'student' atau 'teacher' dari signup.php

    // --- VALIDASI INPUT ---
    
    // Validasi 1: Pastikan semua field terisi
    if (empty($nama) || empty($email) || empty($password) || empty($repeat_password) || empty($role)) {
        die("Semua data wajib diisi!");
    }

    // Validasi 2: Pastikan format email benar
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Format email tidak valid!");
    }

    // Validasi 3: Pastikan password dan ulangi password cocok
    if ($password !== $repeat_password) {
        die("Password dan Konfirmasi Password tidak cocok!");
    }

    // Penyesuaian nama role agar sinkron dengan database (jika database menggunakan istilah 'murid'/'guru')
    // Berdasarkan file process_login.php milikmu, role yang dicek adalah 'admin', 'guru', dan 'murid'.
    if ($role === 'student') {
        $role_db = 'murid';
    } elseif ($role === 'teacher') {
        $role_db = 'guru';
    } else {
        die("Role tidak valid!");
    }

    // --- PENGECEKAN EMAIL DI DATABASE ---
    
    // Periksa apakah email sudah terdaftar sebelumnya
    $check_email_query = pg_query_params(
        $conn,
        "SELECT id FROM users WHERE email = $1",
        array($email)
    );

    if (!$check_email_query) {
        die("Gagal memeriksa email: " . pg_last_error($conn));
    }

    if (pg_num_rows($check_email_query) > 0) {
        die("Email sudah terdaftar! Silakan gunakan email lain atau login.");
    }

    // --- PROSES REGISTRASI ---

    // Mengamankan password menggunakan teknik hashing (Sangat direkomendasikan daripada plain text)
    // Catatan: Jika pada file process_login.php kamu masih menggunakan password biasa tanpa hash, 
    // kamu bisa menggunakan `$password_final = $password;`, namun disarankan menggunakan password_hash di masa depan.
    // Di bawah ini kita gunakan plain text agar sinkron dengan query SELECT * WHERE password = $2 di process_login.php kamu.
    $password_final = $password; 

    // Query untuk memasukkan pengguna baru ke tabel `users`
    // Menambahkan kolom status_profil_lengkap dengan nilai default 'f' (false/belum lengkap) sesuai rancangan onboarding
    $insert_query = pg_query_params(
        $conn,
        "INSERT INTO users (nama, email, password, role, status_profil_lengkap) VALUES ($1, $2, $3, $4, 'f')",
        array($nama, $email, $password_final, $role_db)
    );

    if ($insert_query) {
        // Registrasi berhasil, arahkan pengguna ke halaman login dengan pesan sukses
        echo "<script>
                alert('Akun berhasil dibuat! Silakan login untuk melengkapi profil Anda.');
                window.location.href = '../auth/login.php';
              </script>";
        exit();
    } else {
        die("Gagal melakukan registrasi: " . pg_last_error($conn));
    }

} else {
    // Jika mencoba mengakses file ini langsung tanpa POST form
    header("Location: ../auth/signup.php");
    exit();
}
?>