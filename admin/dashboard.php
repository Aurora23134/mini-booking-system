<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_admin();

$search = trim($_GET['search'] ?? '');
$status = $_GET['status'] ?? '';
$allowedStatuses = ['pending', 'confirmed', 'cancelled'];
$allowedSorts = [
    'reference' => 'id',
    'name' => 'name',
    'email' => 'email',
    'date' => 'booking_date',
    'guests' => 'guests',
    'location' => 'location',
    'status' => 'status',
];

$sort = $_GET['sort'] ?? 'date';
$direction = strtolower($_GET['direction'] ?? 'asc');
$sortColumn = $allowedSorts[$sort] ?? 'booking_date';
$direction = in_array($direction, ['asc', 'desc'], true) ? $direction : 'asc';

$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 8;
$offset = ($page - 1) * $perPage;

$where = 'WHERE 1=1';
$params = [];

if ($search !== '') {
    $where .= ' AND (name LIKE :search_name OR email LIKE :search_email OR location LIKE :search_location)';
    $params[':search_name'] = '%' . $search . '%';
    $params[':search_email'] = '%' . $search . '%';
    $params[':search_location'] = '%' . $search . '%';
}

if (in_array($status, $allowedStatuses, true)) {
    $where .= ' AND status = :status';
    $params[':status'] = $status;
}

$countStmt = $pdo->prepare("SELECT COUNT(*) FROM bookings {$where}");
$countStmt->execute($params);
$filteredTotal = (int)$countStmt->fetchColumn();
$totalPages = max(1, (int)ceil($filteredTotal / $perPage));
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

$sql = "SELECT * FROM bookings {$where} ORDER BY {$sortColumn} {$direction}, id DESC LIMIT :limit OFFSET :offset";
$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
    $stmt->bindValue($key, $value);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$bookings = $stmt->fetchAll();

$stats = [
    'total' => (int)$pdo->query('SELECT COUNT(*) FROM bookings')->fetchColumn(),
    'pending' => (int)$pdo->query("SELECT COUNT(*) FROM bookings WHERE status = 'pending'")->fetchColumn(),
    'confirmed' => (int)$pdo->query("SELECT COUNT(*) FROM bookings WHERE status = 'confirmed'")->fetchColumn(),
    'cancelled' => (int)$pdo->query("SELECT COUNT(*) FROM bookings WHERE status = 'cancelled'")->fetchColumn(),
];

require_once __DIR__ . '/../includes/header.php';
?>
<section class="container section">
    <div class="dashboard-header">
        <div>
            <p class="eyebrow">Admin dashboard</p>
            <h1>Bookings</h1>
            <p class="lead">Manage reservations, filter results, update statuses and review the booking calendar.</p>
        </div>
        <div class="hero-actions"><a class="button secondary" href="<?= BASE_URL; ?>/admin/calendar.php">Calendar view</a><a class="button" href="<?= BASE_URL; ?>/index.php#booking-form">New booking</a></div>
    </div>

    <div class="metrics metrics-four">
        <div class="metric"><span>Total</span><strong><?= $stats['total']; ?></strong></div>
        <div class="metric"><span>Pending</span><strong><?= $stats['pending']; ?></strong></div>
        <div class="metric"><span>Confirmed</span><strong><?= $stats['confirmed']; ?></strong></div>
        <div class="metric"><span>Cancelled</span><strong><?= $stats['cancelled']; ?></strong></div>
    </div>

    <form class="filters" method="GET">
        <input type="search" name="search" placeholder="Search name, email or location" value="<?= e($search); ?>">
        <select name="status">
            <option value="">All statuses</option>
            <?php foreach ($allowedStatuses as $option): ?>
                <option value="<?= $option; ?>" <?= $status === $option ? 'selected' : ''; ?>><?= ucfirst($option); ?></option>
            <?php endforeach; ?>
        </select>
        <button class="button" type="submit">Filter</button>
        <?php if ($search !== '' || $status !== ''): ?>
            <a class="button secondary" href="<?= BASE_URL; ?>/admin/dashboard.php">Reset</a>
        <?php endif; ?>
    </form>

    <div class="table-card">
        <table>
            <thead>
            <tr>
                <th><?= sort_link('Reference', 'reference', $sort, $direction); ?></th>
                <th><?= sort_link('Name', 'name', $sort, $direction); ?></th>
                <th><?= sort_link('Email', 'email', $sort, $direction); ?></th>
                <th><?= sort_link('Date', 'date', $sort, $direction); ?></th>
                <th>Time</th>
                <th><?= sort_link('Guests', 'guests', $sort, $direction); ?></th>
                <th><?= sort_link('Location', 'location', $sort, $direction); ?></th>
                <th><?= sort_link('Status', 'status', $sort, $direction); ?></th>
                <th>Actions</th>
            </tr>
            </thead>
            <tbody>
            <?php if (!$bookings): ?>
                <tr><td colspan="9" class="empty">No bookings found.</td></tr>
            <?php endif; ?>
            <?php foreach ($bookings as $booking): ?>
                <tr>
                    <td data-label="Reference"><strong><?= booking_reference((int)$booking['id']); ?></strong></td>
                    <td data-label="Name"><?= e($booking['name']); ?></td>
                    <td data-label="Email"><?= e($booking['email']); ?></td>
                    <td data-label="Date"><?= e(date('d M Y', strtotime($booking['booking_date']))); ?></td>
                    <td data-label="Time"><?= e(substr($booking['booking_time'], 0, 5)); ?></td>
                    <td data-label="Guests"><?= (int)$booking['guests']; ?></td>
                    <td data-label="Location"><?= e($booking['location']); ?></td>
                    <td data-label="Status"><span class="badge <?= e($booking['status']); ?>"><?= e($booking['status']); ?></span></td>
                    <td data-label="Actions" class="actions">
                        <a class="small-button" href="<?= BASE_URL; ?>/admin/edit.php?id=<?= (int)$booking['id']; ?>">Edit</a>
                        <form action="<?= BASE_URL; ?>/actions/delete_booking.php" method="POST" onsubmit="return confirm('Delete this booking?');">
                            <input type="hidden" name="csrf_token" value="<?= csrf_token(); ?>">
                            <input type="hidden" name="id" value="<?= (int)$booking['id']; ?>">
                            <button class="small-button danger" type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <?php if ($totalPages > 1): ?>
        <div class="pagination">
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <?php $params = array_merge($_GET, ['page' => $i]); ?>
                <a class="page-link <?= $i === $page ? 'active' : ''; ?>" href="?<?= e(http_build_query($params)); ?>"><?= $i; ?></a>
            <?php endfor; ?>
        </div>
    <?php endif; ?>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
