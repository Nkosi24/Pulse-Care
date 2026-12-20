<?php $flash = getFlash(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? 'PulseCare Clinic Booking') ?></title>
    <link rel="stylesheet" href="public/css/style.css">
</head>
<body>
<header class="navbar">
    <div class="container nav-inner">
        <a href="index.php" class="brand">
            <img src="public/images/pulsecare-logo.svg" alt="PulseCare Logo" width="24" height="24" style="vertical-align:middle;margin-right:6px;">
            PulseCare <span>MVC</span>
        </a>
        <nav class="nav-links" aria-label="Main Navigation">
            <?php if (isLoggedIn()): ?>
                <span class="nav-user">Signed in as <strong><?= e($_SESSION['full_name']) ?></strong> (<?= e($_SESSION['role']) ?>)</span>
                <?php if (isAdmin()): ?>
                    <a href="index.php?page=admin_dashboard">Admin Console</a>
                <?php else: ?>
                    <a href="index.php?page=patient_dashboard">My Appointments</a>
                <?php endif; ?>
                <a href="index.php?page=logout" class="btn btn-outline btn-sm">Sign Out</a>
            <?php else: ?>
                <a href="index.php?page=login">Sign In</a>
                <a href="index.php?page=register" class="btn btn-primary btn-sm">Register</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main class="container main-content">
    <?php if ($flash): ?>
        <div class="alert alert-<?= e($flash['type']) ?>" role="alert">
            <?= e($flash['message']) ?>
        </div>
    <?php endif; ?>
