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
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$bookingDate = trim($_POST['booking_date'] ?? '');
$bookingTime = trim($_POST['booking_time'] ?? '');
$guests = (int)($_POST['guests'] ?? 0);
$location = trim($_POST['location'] ?? '');
$status = $_POST['status'] ?? 'pending';
$message = trim($_POST['message'] ?? '');
$allowedStatuses = ['pending', 'confirmed', 'cancelled'];
$date = DateTime::createFromFormat('Y-m-d', $bookingDate);

if (
    $id < 1 || strlen($name) < 2 || strlen($name) > 100 ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150 ||
    !$date || $date->format('Y-m-d') !== $bookingDate ||
    $guests < 1 || $guests > 20 || strlen($message) > 500 ||
    !in_array($bookingTime, allowed_times(), true) ||
    !in_array($location, allowed_locations(), true) ||
    !in_array($status, $allowedStatuses, true)
) {
    flash('error', 'Please check the booking details.');
    redirect('/admin/edit.php?id=' . $id);
}

$stmt = $pdo->prepare('UPDATE bookings SET name = :name, email = :email, booking_date = :booking_date, booking_time = :booking_time, guests = :guests, location = :location, message = :message, status = :status, updated_at = NOW() WHERE id = :id');
$stmt->execute([
    ':name' => $name,
    ':email' => $email,
    ':booking_date' => $bookingDate,
    ':booking_time' => $bookingTime . ':00',
    ':guests' => $guests,
    ':location' => $location,
    ':message' => $message ?: null,
    ':status' => $status,
    ':id' => $id,
]);

flash('success', 'Booking updated successfully.');
redirect('/admin/dashboard.php');
