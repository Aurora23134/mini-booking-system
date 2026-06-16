<?php
require_once __DIR__ . '/../includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('/index.php');
if (!verify_csrf_token($_POST['csrf_token'] ?? null)) { flash('error', 'Invalid security token. Please try again.'); redirect('/index.php'); }

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$bookingDate = trim($_POST['booking_date'] ?? '');
$bookingTime = trim($_POST['booking_time'] ?? '');
$guests = (int)($_POST['guests'] ?? 0);
$location = trim($_POST['location'] ?? '');
$message = trim($_POST['message'] ?? '');
$_SESSION['old'] = compact('name','email','bookingDate','bookingTime','location','message') + ['booking_date'=>$bookingDate,'booking_time'=>$bookingTime,'guests'=>(string)$guests];

$errors = [];
if (strlen($name) < 2 || strlen($name) > 100) $errors[] = 'Name must be between 2 and 100 characters.';
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150) $errors[] = 'Please enter a valid email address.';
$date = DateTime::createFromFormat('Y-m-d', $bookingDate);
$today = new DateTime('today');
if (!$date || $date->format('Y-m-d') !== $bookingDate || $date < $today) $errors[] = 'Booking date cannot be in the past.';
if (!in_array($bookingTime, allowed_times(), true)) $errors[] = 'Please select a valid time.';
if (!in_array($location, allowed_locations(), true)) $errors[] = 'Please select a valid location.';
if ($guests < 1 || $guests > 20) $errors[] = 'Guests must be between 1 and 20.';
if (strlen($message) > 500) $errors[] = 'Message cannot be longer than 500 characters.';

if ($errors) { flash('error', implode(' ', $errors)); redirect('/index.php#booking-form'); }
$token = bin2hex(random_bytes(32));
$stmt = $pdo->prepare('INSERT INTO bookings (name, email, booking_date, booking_time, guests, location, message, status, cancellation_token, created_at) VALUES (:name, :email, :booking_date, :booking_time, :guests, :location, :message, :status, :token, NOW())');
$stmt->execute([':name'=>$name, ':email'=>$email, ':booking_date'=>$bookingDate, ':booking_time'=>$bookingTime . ':00', ':guests'=>$guests, ':location'=>$location, ':message'=>$message ?: null, ':status'=>'pending', ':token'=>$token]);
$bookingId = (int)$pdo->lastInsertId();
unset($_SESSION['old']);
redirect('/booking_success.php?id=' . $bookingId . '&token=' . urlencode($token));
