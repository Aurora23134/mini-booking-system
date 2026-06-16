<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_admin();

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM bookings WHERE id = :id LIMIT 1');
$stmt->execute([':id' => $id]);
$booking = $stmt->fetch();

if (!$booking) {
    flash('error', 'Booking not found.');
    redirect('/admin/dashboard.php');
}

require_once __DIR__ . '/../includes/header.php';
?>
<section class="container section narrow">
    <div class="section-title">
        <p class="eyebrow">Admin</p>
        <h1>Edit booking</h1>
    </div>

    <form class="card form" action="<?= BASE_URL; ?>/actions/update_booking.php" method="POST">
        <input type="hidden" name="csrf_token" value="<?= csrf_token(); ?>">
        <input type="hidden" name="id" value="<?= (int)$booking['id']; ?>">

        <div class="form-row">
            <label for="name">Full name</label>
            <input type="text" id="name" name="name" value="<?= e($booking['name']); ?>" minlength="2" maxlength="100" required>
        </div>

        <div class="form-row">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?= e($booking['email']); ?>" maxlength="150" required>
        </div>

        <div class="form-grid">
            <div class="form-row">
                <label for="booking_date">Date</label>
                <input type="date" id="booking_date" name="booking_date" value="<?= e($booking['booking_date']); ?>" required>
            </div>
            <div class="form-row">
                <label for="booking_time">Time</label>
                <select id="booking_time" name="booking_time" required>
                    <?php foreach (allowed_times() as $time): ?>
                        <option value="<?= e($time); ?>" <?= substr($booking['booking_time'], 0, 5) === $time ? 'selected' : ''; ?>><?= e($time); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <div class="form-grid">
            <div class="form-row">
                <label for="guests">Guests</label>
                <input type="number" id="guests" name="guests" value="<?= (int)$booking['guests']; ?>" min="1" max="20" required>
            </div>
            <div class="form-row">
                <label for="location">Location</label>
                <select id="location" name="location" required>
                    <?php foreach (allowed_locations() as $location): ?>
                        <option value="<?= e($location); ?>" <?= $booking['location'] === $location ? 'selected' : ''; ?>><?= e($location); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="form-row">
            <label for="status">Status</label>
            <select id="status" name="status" required>
                <?php foreach (['pending', 'confirmed', 'cancelled'] as $status): ?>
                    <option value="<?= $status; ?>" <?= $booking['status'] === $status ? 'selected' : ''; ?>><?= ucfirst($status); ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-row">
            <label for="message">Message</label>
            <textarea id="message" name="message" maxlength="500" rows="4"><?= e($booking['message'] ?? ''); ?></textarea>
        </div>

        <div class="form-actions">
            <button class="button" type="submit">Save changes</button>
            <a class="button secondary" href="<?= BASE_URL; ?>/admin/dashboard.php">Cancel</a>
        </div>
    </form>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
