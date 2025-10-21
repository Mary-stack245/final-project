<?php
require_once __DIR__ . '/../includes/config.php';
// placeholder endpoints for payment provider webhooks / calls
// For production integrate Daraja (M-Pesa) or Stripe/PayPal
header('Content-Type: application/json');
$action = $_GET['action'] ?? null;
if($action==='simulate_confirm'){
// simulate payment confirmation for booking_id
$booking_id = (int)($_POST['booking_id'] ?? 0);
if(!$booking_id) { echo json_encode(['success'=>false]); exit; }
$pdo->prepare('UPDATE payments SET status=? WHERE booking_id=?')->execute(['confirmed',$booking_id]);
$pdo->prepare('UPDATE bookings SET payment_status=?, status=? WHERE id=?')->execute(['paid','reserved',$booking_id]);
echo json_encode(['success'=>true]); exit;
}