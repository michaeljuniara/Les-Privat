<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<div class="bottom-nav">

    <a href="dashboardMurid.php"
       style="text-decoration:none">

        <div class="<?= ($currentPage == 'dashboardMurid.php') ? 'nav-active' : 'nav-inactive' ?>">

            🏠<br>
            Home

        </div>

    </a>

    <a href="cariKursus.php"
       style="text-decoration:none">

        <div class="<?= ($currentPage == 'cariKursus.php' || $currentPage == 'detailKursus.php') ? 'nav-active' : 'nav-inactive' ?>">

            🔍<br>
            Kursus

        </div>

    </a>

    <a href="jadwalMurid.php"
       style="text-decoration:none">

        <div class="<?= ($currentPage == 'jadwalMurid.php' || $currentPage == 'detailJadwalMurid.php') ? 'nav-active' : 'nav-inactive' ?>">

            📅<br>
            Jadwal

        </div>

    </a>

    <a href="profilMurid.php"
       style="text-decoration:none">

        <div class="<?= ($currentPage == 'profilMurid.php') ? 'nav-active' : 'nav-inactive' ?>">

            👤<br>
            Profil

        </div>

    </a>

</div>