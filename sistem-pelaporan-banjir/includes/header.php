<?php
require_once __DIR__ . '/config.php';

$userRole = $_SESSION['user_role'] ?? null;
$homeUrl = 'index.php';

if (!empty($_SESSION['user_id'])) {
    if ($userRole === 'admin') {
        $homeUrl = BASE_URL . '/pages/admin/dashboard.php';
    } elseif ($userRole === 'pemerintah') {
        $homeUrl = BASE_URL . '/pages/pemerintah/home.php';
    } elseif ($userRole === 'masyarakat') {
        $homeUrl = BASE_URL . '/pages/masyarakat/home.php';
    }
}

$pageTitle = $pageTitle ?? 'Beranda';
$currentUser = currentUser();
$safeBase = htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Sistem Pelaporan Banjir - <?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link rel="stylesheet" href="<?= $safeBase; ?>/assets/css/style.css">

    <?php if (!empty($pageSpecificCSS) && preg_match('/^[a-zA-Z0-9_\-\.]+$/', $pageSpecificCSS)): ?>
        <link rel="stylesheet" href="<?= $safeBase; ?>/assets/css/<?= htmlspecialchars($pageSpecificCSS); ?>">
    <?php endif; ?>
</head>

<body>
<nav class="navbar navbar-expand-lg navbar-dark sticky-top shadow-sm main-navbar">
    <div class="container-fluid px-3">

        <a class="navbar-brand d-flex align-items-center"
           href="<?= htmlspecialchars($homeUrl, ENT_QUOTES, 'UTF-8'); ?>">
            <img src="<?= $safeBase; ?>/assets/images/LogoRPL.jpg" width="40" class="me-2">
            LaporceAir
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#mainNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse nav-mobile-solid" id="mainNavbar">

            <?php if (!empty($_SESSION['user_id'])): ?>

                <ul class="navbar-nav me-auto">

                    <?php if ($userRole === 'masyarakat'): ?>
                        <li class="nav-item"><a class="nav-link" href="<?= $safeBase; ?>/pages/masyarakat/home.php">Home</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?= $safeBase; ?>/pages/masyarakat/lapor.php">Lapor</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?= $safeBase; ?>/pages/masyarakat/informasi.php">Informasi</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?= $safeBase; ?>/pages/masyarakat/faq.php">FAQ</a></li>

                    <?php elseif ($userRole === 'pemerintah'): ?>
                        <li class="nav-item"><a class="nav-link" href="<?= $safeBase; ?>/pages/pemerintah/home.php">Home</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?= $safeBase; ?>/pages/pemerintah/informasi.php">Informasi</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?= $safeBase; ?>/pages/pemerintah/kelola_faq.php">Kelola FAQ</a></li>

                    <?php elseif ($userRole === 'admin'): ?>
                        <li class="nav-item"><a class="nav-link" href="<?= $safeBase; ?>/pages/admin/dashboard.php">Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?= $safeBase; ?>/pages/admin/manage-users.php">Kelola Pengguna</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?= $safeBase; ?>/pages/admin/manage-komentar.php">Kelola Komentar</a></li>
                    <?php endif; ?>

                </ul>

                <ul class="navbar-nav ms-auto">

                    <li class="nav-item dropdown">

                        <?php
                        $fotoFile = $currentUser['foto_profil'] ?? null;

                        if ($fotoFile && preg_match('/^[a-zA-Z0-9_\-\.]+$/', $fotoFile)) {
                            $fotoPath = UPLOAD_PROFILE . $fotoFile;
                        } else {
                            $fotoPath = 'assets/images/profil/default.png';
                        }
                        ?>

                        <a class="nav-link dropdown-toggle d-flex align-items-center"
                           href="#"
                           id="dropdownUser"
                           data-bs-toggle="dropdown">

                            <img src="<?= $safeBase . '/' . $fotoPath; ?>"
                                 class="rounded-circle me-2"
                                 width="32" height="32">

                            <span><?= htmlspecialchars($currentUser['nama_lengkap'], ENT_QUOTES, 'UTF-8'); ?></span>
                        </a>

                        <ul class="dropdown-menu dropdown-menu-end dropdown-solid" aria-labelledby="dropdownUser">
                            <li><a class="dropdown-item" href="<?= $safeBase; ?>/profile.php">Profil</a></li>
                            <li><a class="dropdown-item text-danger" href="<?= $safeBase; ?>/logout.php">Logout</a></li>
                        </ul>

                    </li>
                </ul>

            <?php else: ?>

                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="<?= $safeBase; ?>/login.php">Login</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= $safeBase; ?>/register.php">Daftar</a></li>
                </ul>

            <?php endif; ?>

        </div>
    </div>
</nav>

<main class="flex-grow-1">
