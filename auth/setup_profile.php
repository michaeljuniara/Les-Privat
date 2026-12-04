<?php
session_start();
// Pastikan pengguna sudah login
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit();
}

// Ambil role dari session (diatur saat proses login berhasil)
$role = $_SESSION['role'] ?? 'murid'; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Complete Your Profile - EduKapi</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="logo">EduKapi</div>

<div class="container">
    <div class="login-card" style="width: 450px;">
        <h1>Lengkapi Profil Anda</h1>
        <p style="margin-bottom: 20px; color: #666;">Silakan tentukan jenjang pendidikan Anda sebagai <strong><?php echo ucfirst($role); ?></strong>.</p>

        <form action="process_setup_profile.php" method="POST">
            
            <?php if ($role === 'guru'): ?>
                <div class="form-group" style="text-align: left; margin-bottom: 20px;">
                    <label style="font-weight: bold; display: block; margin-bottom: 10px;">Pilih Jenjang Mengajar (Bisa pilih lebih dari satu):</label>
                    
                    <div style="margin-bottom: 8px;">
                        <input type="checkbox" name="jenjang[]" value="SD" id="sd">
                        <label Framework for="sd" style="display: inline; font-weight: normal; margin-left: 5px;">SD (Sekolah Dasar)</label>
                    </div>
                    <div style="margin-bottom: 8px;">
                        <input type="checkbox" name="jenjang[]" value="SMP" id="smp">
                        <label for="smp" style="display: inline; font-weight: normal; margin-left: 5px;">SMP (Sekolah Menengah Pertama)</label>
                    </div>
                    <div style="margin-bottom: 8px;">
                        <input type="checkbox" name="jenjang[]" value="SMA" id="sma">
                        <label for="sma" style="display: inline; font-weight: normal; margin-left: 5px;">SMA (Sekolah Menengah Atas)</label>
                    </div>
                </div>

            <?php else: ?>
                <div class="form-group" style="text-align: left; margin-bottom: 15px;">
                    <label style="font-weight: bold; display: block; margin-bottom: 10px;">Pilih Jenjang Pendidikan:</label>
                    
                    <div style="margin-bottom: 8px;">
                        <input type="radio" name="jenjang" value="SD" id="sd_m" onclick="showKelasOptions('SD')" required>
                        <label for="sd_m" style="display: inline; font-weight: normal; margin-left: 5px;">SD</label>
                    </div>
                    <div style="margin-bottom: 8px;">
                        <input type="radio" name="jenjang" value="SMP" id="smp_m" onclick="showKelasOptions('SMP')">
                        <label for="smp_m" style="display: inline; font-weight: normal; margin-left: 5px;">SMP</label>
                    </div>
                    <div style="margin-bottom: 8px;">
                        <input type="radio" name="jenjang" value="SMA" id="sma_m" onclick="showKelasOptions('SMA')">
                        <label for="sma_m" style="display: inline; font-weight: normal; margin-left: 5px;">SMA</label>
                    </div>
                </div>

                <div id="kelasContainer" class="student-fields" style="display: none; margin-bottom: 20px;">
                    <label for="kelasSelect">Pilih Kelas:</label>
                    <select name="kelas" id="kelasSelect">
                        <option value="" selected disabled>-- Pilih Kelas --</option>
                    </select>
                </div>
            <?php endif; ?>

            <button type="submit" style="width: 100%;">Simpan & Lanjutkan</button>
        </form>
    </div>
</div>

<script src="../assets/js/profile_script.js"></script>
</body>
</html>