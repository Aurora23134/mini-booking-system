<?php
require_once __DIR__ . '/includes/bootstrap.php';
$reference = trim($_GET['reference'] ?? '');
$email = trim($_GET['email'] ?? '');
$booking = null;
if ($reference !== '' && $email !== '') {
    $id = booking_id_from_reference($reference);
    $stmt = $pdo->prepare('SELECT * FROM bookings WHERE id = :id AND email = :email LIMIT 1');
    $stmt->execute([':id'=>$id, ':email'=>$email]);
    $booking = $stmt->fetch();
}
require_once __DIR__ . '/includes/header.php';
?>
<section class="container section narrow">
    <div class="section-title"><p class="eyebrow">Customer area</p><h1>Manage your booking</h1><p class="lead">Enter your reference number and email address to view your reservation.</p></div>
    <form class="card form" method="GET">
        <div class="form-row"><label for="reference">Booking reference</label><input id="reference" name="reference" placeholder="BK-<?= date('Y'); ?>-0001" value="<?= e($reference); ?>" required></div>
        <div class="form-row"><label for="email">Email address</label><input type="email" id="email" name="email" value="<?= e($email); ?>" required></div>
        <button class="button" type="submit">Find booking</button>
    </form>
    <?php if ($reference !== '' && $email !== '' && !$booking): ?><div class="alert alert-error">No booking found with those details.</div><?php endif; ?>
    <?php if ($booking): ?>
        <div class="card form booking-result">
            <h2><?= e(booking_reference((int)$booking['id'])); ?></h2>
            <div class="summary-list">
                <p><strong>Name:</strong> <?= e($booking['name']); ?></p>
                <p><strong>Date:</strong> <?= e(date('d M Y', strtotime($booking['booking_date']))); ?> at <?= e(substr($booking['booking_time'], 0, 5)); ?></p>
                <p><strong>Guests:</strong> <?= (int)$booking['guests']; ?></p>
                <p><strong>Location:</strong> <?= e($booking['location']); ?></p>
                <p><strong>Status:</strong> <span class="badge <?= e($booking['status']); ?>"><?= e($booking['status']); ?></span></p>
            </div>
            <?php if ($booking['status'] !== 'cancelled'): ?>
                <form action="<?= BASE_URL; ?>/actions/cancel_booking.php" method="POST" onsubmit="return confirm('Cancel this booking?');">
                    <input type="hidden" name="csrf_token" value="<?= csrf_token(); ?>">
                    <input type="hidden" name="id" value="<?= (int)$booking['id']; ?>">
                    <input type="hidden" name="token" value="<?= e($booking['cancellation_token']); ?>">
                    <button class="button danger-button" type="submit">Cancel booking</button>
                </form>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
