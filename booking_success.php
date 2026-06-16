<?php
require_once __DIR__ . '/includes/bootstrap.php';
$id = (int)($_GET['id'] ?? 0);
$token = $_GET['token'] ?? '';
$stmt = $pdo->prepare('SELECT * FROM bookings WHERE id = :id AND cancellation_token = :token LIMIT 1');
$stmt->execute([':id'=>$id, ':token'=>$token]);
$booking = $stmt->fetch();
if (!$booking) { flash('error', 'Booking not found.'); redirect('/index.php'); }
require_once __DIR__ . '/includes/header.php';
?>
<section class="container section narrow">
    <div class="card form success-card">
        <p class="eyebrow">Booking submitted</p>
        <h1>Thank you, <?= e($booking['name']); ?></h1>
        <p class="lead">Your booking request has been received. Save this reference number so you can look up or cancel your booking later.</p>
        <div class="reference-box"><?= booking_reference((int)$booking['id']); ?></div>
        <div class="summary-list">
            <p><strong>Date:</strong> <?= e(date('d M Y', strtotime($booking['booking_date']))); ?> at <?= e(substr($booking['booking_time'], 0, 5)); ?></p>
            <p><strong>Guests:</strong> <?= (int)$booking['guests']; ?></p>
            <p><strong>Location:</strong> <?= e($booking['location']); ?></p>
            <p><strong>Status:</strong> <span class="badge <?= e($booking['status']); ?>"><?= e($booking['status']); ?></span></p>
        </div>
        <div class="form-actions"><a class="button" href="<?= BASE_URL; ?>/manage_booking.php?reference=<?= e(booking_reference((int)$booking['id'])); ?>&email=<?= urlencode($booking['email']); ?>">Manage booking</a><a class="button secondary" href="<?= BASE_URL; ?>/index.php">Back home</a></div>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
