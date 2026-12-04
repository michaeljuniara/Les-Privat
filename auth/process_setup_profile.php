<?php
session_start();

// 1. Pastikan pengguna sudah login
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit();
}

// 2. Hubungkan ke database PostgreSQL
include '../config/AdminConnection.php';

// Ambil ID User dan Role dari Session
$id_user = $_SESSION['id_user'] ?? null;
$role = $_SESSION['role'] ?? null;

// VALIDASI TINGKAT TINGGI: Mencegah query berjalan jika ID User bernilai NULL
if (empty($id_user)) {
    die("Error fatal: Sesi pengguna tidak valid atau ID User kosong. Silakan logout lalu login kembali.");
}

// 3. Pastikan data dikirim via metode POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // Mulai Transaction SQL demi menjaga integritas data Tugas Besar MIBD
    pg_query($conn, "BEGIN");

    if ($role === 'murid') {
        // --- PROSES UNTUK ENTIAS MURID ---
        $jenjang_nama = $_POST['jenjang'] ?? null; // Menangkap 'SD', 'SMP', atau 'SMA'
        $kelas = $_POST['kelas'] ?? null;

        if (empty($jenjang_nama) || empty($kelas)) {
            pg_query($conn, "ROLLBACK");
            die("Murid wajib memilih jenjang pendidikan dan kelas!");
        }

        // Simpan data murid langsung ke tabel users (atau sesuaikan ke tabel Murid jika kamu memisahnya)
        $nama_siswa = $_SESSION['nama'];

        $query_murid = pg_query_params(
            $conn,
            "INSERT INTO siswa (
                idsiswa,
                idjenjangpendidikan,
                kelas
            )
            VALUES (
                $1,
                (
                    SELECT idjenjangpendidikan
                    FROM jenjangpendidikan
                    WHERE namajenjangpendidikan = $2
                    LIMIT 1
                ),
                $3
            )",
            array(
                $id_user,
                $jenjang_nama,
                $kelas
            )
        );

        if (!$query_murid) {
            pg_query($conn, "ROLLBACK");
            die("Gagal menyimpan profil murid: " . pg_last_error($conn));
        }

    } elseif ($role === 'guru') {
        // --- PROSES UNTUK ENTIAS GURU ---
        
        // A. Daftarkan ID Guru ke tabel Guru (idGuru menduplikasi id dari tabel users)
        // Gunakan ON CONFLICT DO NOTHING agar jika data guru sudah terdaftar tidak memicu error PK buntu
        $nama_guru_aman = !empty($_SESSION['nama']) ? $_SESSION['nama'] : 'Guru EduKapi';
        
        $query_register_guru = pg_query_params(
            $conn,
            "INSERT INTO Guru (idGuru)
            VALUES ($1)
            ON CONFLICT (idGuru) DO NOTHING",
            array($id_user)
        );

        if (!$query_register_guru) {
            pg_query($conn, "ROLLBACK");
            die("Gagal mendaftarkan entitas Guru: " . pg_last_error($conn));
        }

        // B. Ambil data pilihan checkbox dari form (berupa array, contoh: ['SD', 'SMP'])
        $jenjang_array = $_POST['jenjang'] ?? [];

        if (empty($jenjang_array)) {
            pg_query($conn, "ROLLBACK");
            die("Guru wajib memilih minimal satu jenjang mengajar!");
        }

        // C. Bersihkan relasi lama di JenjangGuru agar tidak bentrok duplikat data saat update ulang
        $query_clear_jenjang = pg_query_params(
            $conn,
            "DELETE FROM JenjangGuru WHERE idGuru = $1",
            array($id_user)
        );
        
        if (!$query_clear_jenjang) {
            pg_query($conn, "ROLLBACK");
            die("Gagal membersihkan data jenjang mengajar lama: " . pg_last_error($conn));
        }

        // D. Masukkan data ke tabel jembatan JenjangGuru baris demi baris menggunakan SUBQUERY
        foreach ($jenjang_array as $jenjang_nama) {
            $query_jenjang_guru = pg_query_params(
                $conn,
                "INSERT INTO JenjangGuru (idGuru, idJenjangPendidikan) 
                 VALUES ($1, (SELECT idJenjangPendidikan FROM JenjangPendidikan WHERE namaJenjangPendidikan = $2 LIMIT 1))",
                array($id_user, $jenjang_nama)
            );

            if (!$query_jenjang_guru) {
                pg_query($conn, "ROLLBACK");
                die("Gagal menyimpan relasi JenjangGuru (" . $jenjang_nama . "): " . pg_last_error($conn));
            }
        }
    }

    // 4. UPDATE FLAG KELENGKAPAN PROFIL AKUN UTAMA
    $query_update_status = pg_query_params(
        $conn,
        "UPDATE users SET status_profil_lengkap = 't' WHERE id = $1",
        array($id_user)
    );

    if (!$query_update_status) {
        pg_query($conn, "ROLLBACK");
        die("Gagal memperbarui status kelengkapan profil: " . pg_last_error($conn));
    }

    // Jika semua proses SQL tanpa kendala, simpan permanen ke PostgreSQL
    pg_query($conn, "COMMIT");

    // 5. SELESAI & LEPAR KE DASHBOARD UTAMA
    echo "<script>
            alert('Profil berhasil dilengkapi!');
            window.location.href = '" . ($role === 'guru' ? '../pages/guru/dashboardGuru.php' : '../pages/murid/dashboardMurid.php') . "';
          </script>";
    exit();

} else {
    header("Location: setup_profile.php");
    exit();
}
?>