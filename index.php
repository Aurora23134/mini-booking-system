<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/header.php';
?>
<section class="hero">
    <div class="container hero-grid">
        <div>
            <p class="eyebrow">Portfolio project</p>
            <h1>Booking system built with PHP and MySQL</h1>
            <p class="hero-text">A responsive reservation application with CRUD, admin authentication, booking management, validation, prepared SQL statements and CSRF protection.</p>
            <div class="hero-actions">
                <a class="button" href="#booking-form">Make a booking</a>
                <a class="button secondary" href="<?= BASE_URL; ?>/manage_booking.php">Manage your booking</a>
                <a class="button secondary" href="<?= BASE_URL; ?>/admin/login.php">Admin dashboard</a>
            </div>
        </div>
        <div class="showcase-card">
            <span class="showcase-label">Demo project</span>
            <h2>Restaurant reservations</h2>
            <p>Created to demonstrate database-driven development, secure forms and a clean admin workflow.</p>
            <div class="tech-list"><span>PHP</span><span>MySQL</span><span>CRUD</span><span>Security</span><span>Responsive</span></div>
        </div>
    </div>
</section>

<section class="container section features-grid">
    <article class="feature-card"><h3>Customer flow</h3><p>Customers receive a reference number and can look up or cancel their own booking.</p></article>
    <article class="feature-card"><h3>Admin workflow</h3><p>Admins can search, filter, sort, edit, delete and review reservations in a calendar view.</p></article>
    <article class="feature-card"><h3>Security basics</h3><p>CSRF tokens, password hashing, server-side validation and prepared statements are included.</p></article>
</section>

<section class="container section booking-section">
    <div class="section-title">
        <p class="eyebrow">Reservation</p>
        <h2>Create a booking</h2>
        <p class="lead">Submit a reservation request. New bookings are automatically added to the admin dashboard.</p>
    </div>

    <form id="booking-form" class="card form" action="<?= BASE_URL; ?>/actions/create_booking.php" method="POST" novalidate>
        <input type="hidden" name="csrf_token" value="<?= csrf_token(); ?>">
        <div class="form-row"><label for="name">Full name</label><input type="text" id="name" name="name" value="<?= old('name'); ?>" minlength="2" maxlength="100" required></div>
        <div class="form-row"><label for="email">Email address</label><input type="email" id="email" name="email" value="<?= old('email'); ?>" maxlength="150" required></div>
        <div class="form-grid">
            <div class="form-row"><label for="booking_date">Booking date</label><input type="date" id="booking_date" name="booking_date" value="<?= old('booking_date'); ?>" min="<?= date('Y-m-d'); ?>" required></div>
            <div class="form-row"><label for="booking_time">Booking time</label><select id="booking_time" name="booking_time" required><?php foreach (allowed_times() as $time): ?><option value="<?= e($time); ?>" <?= old('booking_time', '18:30') === e($time) ? 'selected' : ''; ?>><?= e($time); ?></option><?php endforeach; ?></select></div>
        </div>
        <div class="form-grid">
            <div class="form-row"><label for="guests">Guests</label><input type="number" id="guests" name="guests" value="<?= old('guests', '2'); ?>" min="1" max="20" required></div>
            <div class="form-row"><label for="location">Preferred location</label><select id="location" name="location" required><?php foreach (allowed_locations() as $location): ?><option value="<?= e($location); ?>" <?= old('location', 'Main room') === e($location) ? 'selected' : ''; ?>><?= e($location); ?></option><?php endforeach; ?></select></div>
        </div>
        <div class="form-row"><label for="message">Message <span>(optional)</span></label><textarea id="message" name="message" maxlength="500" rows="4"><?= old('message'); ?></textarea></div>
        <button class="button" type="submit">Submit booking</button>
    </form>
</section>
<?php clear_old_input(); require_once __DIR__ . '/includes/footer.php'; ?>
