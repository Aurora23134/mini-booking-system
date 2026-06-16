<?php
require_once __DIR__ . '/../includes/bootstrap.php';
if (is_admin_logged_in()) {
    redirect('/admin/dashboard.php');
}
require_once __DIR__ . '/../includes/header.php';
?>
<section class="container section narrow">
    <div class="section-title">
        <p class="eyebrow">Admin</p>
        <h1>Login</h1>
        <p>Demo login: admin@example.com / admin123</p>
    </div>

    <form class="card form" action="<?= BASE_URL; ?>/actions/login.php" method="POST">
        <input type="hidden" name="csrf_token" value="<?= csrf_token(); ?>">
        <div class="form-row">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" required>
        </div>
        <div class="form-row">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
        </div>
        <button class="button" type="submit">Login</button>
    </form>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
