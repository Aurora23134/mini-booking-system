<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_admin();
$month = $_GET['month'] ?? date('Y-m');
if (!preg_match('/^\d{4}-\d{2}$/', $month)) $month = date('Y-m');
$start = new DateTime($month . '-01');
$end = (clone $start)->modify('last day of this month');
$stmt = $pdo->prepare('SELECT * FROM bookings WHERE booking_date BETWEEN :start AND :end ORDER BY booking_date ASC, booking_time ASC');
$stmt->execute([':start'=>$start->format('Y-m-d'), ':end'=>$end->format('Y-m-d')]);
$rows = $stmt->fetchAll();
$byDate = [];
foreach ($rows as $row) $byDate[$row['booking_date']][] = $row;
$prev = (clone $start)->modify('-1 month')->format('Y-m');
$next = (clone $start)->modify('+1 month')->format('Y-m');
require_once __DIR__ . '/../includes/header.php';
?>
<section class="container section">
    <div class="dashboard-header">
        <div><p class="eyebrow">Admin calendar</p><h1><?= e($start->format('F Y')); ?></h1><p class="lead">Quick monthly overview of upcoming reservations.</p></div>
        <div class="hero-actions"><a class="button secondary" href="?month=<?= e($prev); ?>">Previous</a><a class="button secondary" href="?month=<?= e(date('Y-m')); ?>">This month</a><a class="button secondary" href="?month=<?= e($next); ?>">Next</a></div>
    </div>
    <div class="calendar-grid">
        <?php for ($day = 1; $day <= (int)$end->format('j'); $day++): $date = $start->format('Y-m-') . str_pad((string)$day, 2, '0', STR_PAD_LEFT); ?>
            <div class="calendar-day">
                <strong><?= $day; ?></strong>
                <?php foreach (($byDate[$date] ?? []) as $booking): ?>
                    <a class="calendar-booking <?= e($booking['status']); ?>" href="<?= BASE_URL; ?>/admin/edit.php?id=<?= (int)$booking['id']; ?>">
                        <?= e(substr($booking['booking_time'], 0, 5)); ?> · <?= e($booking['name']); ?> · <?= e($booking['location']); ?>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endfor; ?>
    </div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
