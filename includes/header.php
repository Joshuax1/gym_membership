<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Gym Membership</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <!-- Font Awesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="wrapper">
        <!-- Sidebar -->
        <nav id="sidebar">
            <div class="sidebar-header">
                <h3>GYM MASTER</h3>
            </div>
            <ul class="list-unstyled components">
                <li class="<?= basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : '' ?>">
                    <a href="<?= BASE_URL ?>dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                </li>
                <li class="<?= (strpos($_SERVER['PHP_SELF'], 'modules/members') !== false) ? 'active' : '' ?>">
                    <a href="<?= BASE_URL ?>modules/members/index.php"><i class="fas fa-users"></i> Data Member</a>
                </li>
                <li class="<?= (strpos($_SERVER['PHP_SELF'], 'modules/packages') !== false) ? 'active' : '' ?>">
                    <a href="<?= BASE_URL ?>modules/packages/index.php"><i class="fas fa-dumbbell"></i> Paket Gym</a>
                </li>
                <li class="<?= (strpos($_SERVER['PHP_SELF'], 'modules/payments') !== false) ? 'active' : '' ?>">
                    <a href="<?= BASE_URL ?>modules/payments/index.php"><i class="fas fa-money-bill-wave"></i> Transaksi</a>
                </li>
                <li class="<?= (strpos($_SERVER['PHP_SELF'], 'modules/reports') !== false) ? 'active' : '' ?>">
                    <a href="<?= BASE_URL ?>modules/reports/index.php"><i class="fas fa-file-alt"></i> Laporan</a>
                </li>
            </ul>
            <div class="sidebar-footer">
                <a href="<?= BASE_URL ?>auth/logout.php" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </nav>

        <!-- Page Content -->
        <div id="content">
            <nav class="navbar">
                <div class="container-fluid">
                    <button type="button" id="sidebarCollapse" class="btn-toggle">
                        <i class="fas fa-bars"></i>
                    </button>
                    <span class="navbar-text">
                        Selamat Datang, <strong><?= htmlspecialchars($_SESSION['nama_lengkap']); ?></strong>
                    </span>
                </div>
            </nav>
            <div class="main-content">
