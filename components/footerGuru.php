<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<div class="footer-nav">

    <a class="nav-item <?= ($currentPage=='dashboardGuru.php') ? 'active':'' ?>"
       href="dashboardGuru.php">
        Home
    </a>

    <a class="nav-item <?= ($currentPage=='scheduleGuru.php') ? 'active':'' ?>"
       href="scheduleGuru.php">
        Schedule
    </a>

</div>