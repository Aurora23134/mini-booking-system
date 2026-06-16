<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('/admin/dashboard.php');
}

if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
    flash('error', 'Invalid security token.');
    redirect('/admin/dashboard.php');
}

$id = (int)($_POST['id'] ?? 0);
if ($id > 0) {
    $stmt = $pdo->prepare('DELETE FROM bookings WHERE id = :id');
    $stmt->execute([':id' => $id]);
    flash('success', 'Booking deleted successfully.');
}

redirect('/admin/dashboard.php');
