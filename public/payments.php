<?php
require_once __DIR__ . '/../includes/config.php';
session_start();

// ✅ Ensure user is logged in
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

$message = '';

// Fetch latest 50 payments with passenger info
$payments = $pdo->query("
    SELECT 
        p.payment_id,
        p.amount,
        p.method,
        p.status,
        p.transaction_code,
        p.paid_at,
        u.name AS passenger
    FROM payments p
    JOIN bookings b ON p.booking_id = b.booking_id
    JOIN users u ON b.user_id = u.user_id
    ORDER BY p.paid_at DESC
    LIMIT 50
")->fetchAll(PDO::FETCH_ASSOC);

// Handle M-Pesa payment simulation
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $amount = $_POST['amount'] ?? 0;
    $booking_id = $_POST['booking_id'] ?? 0;

    if ($amount > 0 && $booking_id > 0) {
        $stmt = $pdo->prepare("
            INSERT INTO payments (booking_id, amount, method, status, paid_at)
            VALUES (?, ?, 'mpesa', 'success', NOW())
        ");
        if ($stmt->execute([$booking_id, $amount])) {
            $message = "✅ Payment of KSh " . number_format($amount, 2) . " successful!";
            $payments = $pdo->query("
                SELECT 
                    p.payment_id,
                    p.amount,
                    p.method,
                    p.status,
                    p.transaction_code,
                    p.paid_at,
                    u.name AS passenger
                FROM payments p
                JOIN bookings b ON p.booking_id = b.booking_id
                JOIN users u ON b.user_id = u.user_id
                ORDER BY p.paid_at DESC
                LIMIT 50
            ")->fetchAll(PDO::FETCH_ASSOC);
        } else {
            $message = "❌ Payment failed. Try again.";
        }
    } else {
        $message = "⚠ Please enter a valid amount and select a booking.";
    }
}

// Fetch user's bookings for payment selection
$user_id = $_SESSION['user']['user_id'];
$bookings = $pdo->prepare("SELECT booking_id, route_id, schedule_id FROM bookings WHERE user_id = ? AND status='Pending'");
$bookings->execute([$user_id]);
$bookings = $bookings->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Payments & Revenue</title>
<style>
body { font-family:'Poppins',sans-serif; background:#f4f6f9; margin:0; padding:20px; color:#333; }
.container { max-width:1000px; margin:0 auto; background:#fff; padding:30px; border-radius:15px; box-shadow:0 8px 25px rgba(0,0,0,0.12); transition: all 0.3s ease; }
.container:hover { transform: translateY(-2px); box-shadow:0 12px 30px rgba(0,0,0,0.18); }
h1 { color:#ff6b00; text-align:center; margin-bottom:25px; font-size:2.5rem; letter-spacing:1px; }
.message { text-align:center; padding:14px; margin-bottom:25px; border-radius:8px; font-weight:bold; font-size:1rem; }
.message.success { background:#d4edda; color:#155724; }
.message.error { background:#f8d7da; color:#721c24; }
form { text-align:center; margin-bottom:30px; transition: all 0.3s ease; }
select, input[type=number] { padding:10px 12px; border-radius:8px; border:1px solid #ccc; margin-right:12px; font-size:1rem; transition: all 0.3s ease; outline:none; }
select:focus, input[type=number]:focus { border-color:#ff6b00; box-shadow:0 0 8px rgba(255,107,0,0.4); }
button { padding:10px 20px; border:none; border-radius:8px; background:#ff6b00; color:white; cursor:pointer; font-weight:600; transition: all 0.3s ease; }
button:hover { background:#e65c00; transform: translateY(-2px); box-shadow:0 4px 12px rgba(0,0,0,0.2); }
table { width:100%; border-collapse:collapse; border-radius:10px; overflow:hidden; box-shadow:0 6px 15px rgba(0,0,0,0.08); transition: all 0.3s ease; }
th, td { padding:14px 18px; text-align:center; border-bottom:1px solid #eee; font-size:0.95rem; transition: all 0.3s ease; }
th { background:#ff6b00; color:#fff; letter-spacing:0.5px; }
tr:hover td { background:#fff4e6; transform: scale(1.01); box-shadow:0 2px 10px rgba(0,0,0,0.05); }
td { transition: all 0.2s ease; }
</style>
</head>
<body>

<div class="container">
<h1>💳 Payments & Revenue</h1>

<?php if ($message): ?>
    <div class="message <?= strpos($message,'✅')!==false?'success':'error' ?>">
        <?= htmlspecialchars($message) ?>
    </div>
<?php endif; ?>

<?php if ($bookings): ?>
<form method="POST">
    <select name="booking_id" required>
        <option value="">-- Select Booking --</option>
        <?php foreach($bookings as $b): ?>
            <option value="<?= $b['booking_id'] ?>">Booking #<?= $b['booking_id'] ?> (Route ID: <?= $b['route_id'] ?>)</option>
        <?php endforeach; ?>
    </select>
    <input type="number" name="amount" placeholder="Amount (KSh)" required>
    <button type="submit">Pay with M-Pesa</button>
</form>
<?php else: ?>
<p style="text-align:center;color:#777;">No pending bookings for payment.</p>
<?php endif; ?>

<?php if ($payments): ?>
<table>
    <thead>
        <tr>
            <th>Date</th>
            <th>Passenger</th>
            <th>Amount (KSh)</th>
            <th>Method</th>
            <th>Status</th>
            <th>Transaction Code</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($payments as $p): ?>
        <tr>
            <td><?= date('D, M j, Y g:i A', strtotime($p['paid_at'])) ?></td>
            <td><?= htmlspecialchars($p['passenger']) ?></td>
            <td><?= number_format($p['amount'],2) ?></td>
            <td><?= htmlspecialchars($p['method']) ?></td>
            <td><?= htmlspecialchars($p['status']) ?></td>
            <td><?= htmlspecialchars($p['transaction_code'] ?? '-') ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php else: ?>
<p style="text-align:center;color:#777;margin-top:20px;">No payments found.</p>
<?php endif; ?>
</div>

</body>
</html>
