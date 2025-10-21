<?php
session_start();
require_once __DIR__ . '/../includes/config.php';

// ✅ Only allow passengers to cancel
if (!isset($_SESSION['user']) || strtolower($_SESSION['user']['role']) !== 'passenger') {
    // If not passenger, just redirect to bookings page with error
    header("Location: my_bookings.php?cancel=0");
    exit;
}

$user_id = $_SESSION['user']['user_id'];
$booking_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($booking_id <= 0) {
    header("Location: my_bookings.php?cancel=0");
    exit;
}

try {
    $stmt = $pdo->prepare("
        UPDATE bookings
        SET status = 'cancelled'
        WHERE booking_id = :booking_id AND user_id = :user_id AND status != 'cancelled'
    ");
    $stmt->execute([
        ':booking_id' => $booking_id,
        ':user_id' => $user_id
    ]);

    if ($stmt->rowCount() > 0) {
        // Booking successfully cancelled
        header("Location: my_bookings.php?cancel=1");
    } else {
        // Either already cancelled or not found
        header("Location: my_bookings.php?cancel=0");
    }
    exit;

} catch (PDOException $e) {
    error_log("Cancel booking error: " . $e->getMessage());
    header("Location: my_bookings.php?cancel=0");
    exit;
}
