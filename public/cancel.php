<?php
session_start();
require_once __DIR__ . '/../includes/config.php';

// ✅ Ensure passenger is logged in
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'passenger') {
    header("Location: ../public/login.php");
    exit;
}

$user_id = $_SESSION['user']['user_id'];
$booking_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($booking_id <= 0) {
    die("Invalid booking ID.");
}

try {
    // ✅ Check if the booking exists and belongs to this user
    $stmt = $pdo->prepare("SELECT * FROM bookings WHERE booking_id = ? AND user_id = ?");
    $stmt->execute([$booking_id, $user_id]);
    $booking = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$booking) {
        die("Booking not found or does not belong to you.");
    }

    if ($booking['status'] === 'cancelled') {
        die("This booking is already cancelled.");
    }

    // ✅ Update status to cancelled
    $update = $pdo->prepare("UPDATE bookings SET status = 'cancelled' WHERE booking_id = ?");
    $update->execute([$booking_id]);

    // ✅ Redirect with success message
    header("Location: my_bookings.php?cancel=1");
    exit;

} catch (PDOException $e) {
    die("Error cancelling booking: " . $e->getMessage());
}
