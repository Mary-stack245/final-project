<?php
require_once __DIR__ . '/../includes/config.php';

// M-Pesa will send POST JSON
$body = file_get_contents('php://input');
$data = json_decode($body, true);

if (!$data) {
    http_response_code(400);
    exit;
}

// Extract result info
$resultCode = $data['Body']['stkCallback']['ResultCode'] ?? null;
$resultDesc = $data['Body']['stkCallback']['ResultDesc'] ?? null;
$checkoutRequestID = $data['Body']['stkCallback']['CheckoutRequestID'] ?? null;

// Optional: payment metadata
$amount = 0;
$phone  = '';
if(isset($data['Body']['stkCallback']['CallbackMetadata']['Item'])) {
    foreach($data['Body']['stkCallback']['CallbackMetadata']['Item'] as $item) {
        if($item['Name']=='Amount') $amount = $item['Value'];
        if($item['Name']=='PhoneNumber') $phone = $item['Value'];
    }
}

// Update your database if payment successful
if ($resultCode === 0) {
    // Update booking/payment table
    $stmt = $pdo->prepare("UPDATE bookings SET status='Paid' WHERE booking_id=(SELECT booking_id FROM bookings WHERE phone=? ORDER BY booked_at DESC LIMIT 1)");
    $stmt->execute([$phone]);

    $stmt = $pdo->prepare("INSERT INTO payments (passenger_id, amount, method, date) VALUES (?, ?, 'M-Pesa', NOW())");
    $passenger_id = 1; // fetch real passenger from booking
    $stmt->execute([$passenger_id, $amount]);
}

http_response_code(200); // tell M-Pesa we received the callback
