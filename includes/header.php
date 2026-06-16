<?php $flash = get_flash(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="A secure PHP and MySQL booking application with CRUD functionality.">
    <title><?= e(APP_NAME); ?></title>
    <link rel="stylesheet" href="<?= BASE_URL; ?>/assets/css/style.css">
</head>
<body>
<header class="site-header">
    <nav class="nav container">
        <a class="logo" href="<?= BASE_URL; ?>/index.php">MiniBooking</a>
        <div class="nav-links">
            <a href="<?= BASE_URL; ?>/index.php">Book</a>
            <a href="<?= BASE_URL; ?>/manage_booking.php">Manage</a>
            <?php if (is_admin_logged_in()): ?>
                <a href="<?= BASE_URL; ?>/admin/dashboard.php">Dashboard</a>
                <a href="<?= BASE_URL; ?>/admin/calendar.php">Calendar</a>
                <a href="<?= BASE_URL; ?>/actions/logout.php">Logout</a>
            <?php else: ?>
                <a href="<?= BASE_URL; ?>/admin/login.php">Admin</a>
            <?php endif; ?>
        </div>
    </nav>
</header>
<main>
<?php if ($flash): ?>
    <section class="container">
        <div class="alert alert-<?= e($flash['type']); ?>"><?= e($flash['message']); ?></div>
    </section>
<?php endif; ?>
