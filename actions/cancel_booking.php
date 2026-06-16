<?php
require_once __DIR__ . '/../includes/bootstrap.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('/manage_booking.php');
if (!verify_csrf_token($_POST['csrf_token'] ?? null)) { flash('error','Invalid security token.'); redirect('/manage_booking.php'); }
$id = (int)($_POST['id'] ?? 0);
$token = $_POST['token'] ?? '';
$stmt = $pdo->prepare("UPDATE bookings SET status = 'cancelled', updated_at = NOW() WHERE id = :id AND cancellation_token = :token AND status != 'cancelled'");
$stmt->execute([':id'=>$id, ':token'=>$token]);
flash('success', $stmt->rowCount() ? 'Booking cancelled successfully.' : 'Booking could not be cancelled.');
redirect('/manage_booking.php');
