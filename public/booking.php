<?php
session_start();
require_once '../includes/config.php';

// ✅ Ensure user is logged in
if (!isset($_SESSION['user'])) {
    header('Location: /public/login.php');
    exit;
}

$user_id = $_SESSION['user']['user_id'];

// ✅ Handle cancellation if requested
if (isset($_GET['cancel_id'])) {
    $cancel_id = (int)$_GET['cancel_id'];

    $stmt = $pdo->prepare("
        UPDATE bookings
        SET status = 'cancelled'
        WHERE booking_id = ? AND user_id = ? AND status NOT IN ('cancelled','completed')
    ");
    $stmt->execute([$cancel_id, $user_id]);

    header("Location: my_bookings.php?msg=cancelled");
    exit;
}

// ✅ Fetch all bookings for this user
$stmt = $pdo->prepare("
    SELECT 
        b.booking_id, b.status, b.booked_at,
        r.origin, r.destination,
        s.departure_time, s.arrival_time, s.price,
        sh.shuttle_name
    FROM bookings b
    JOIN routes r ON b.route_id = r.route_id
    JOIN schedules s ON b.schedule_id = s.schedule_id
    LEFT JOIN shuttles sh ON s.vehicle_id = sh.shuttle_id
    WHERE b.user_id = ?
    ORDER BY b.booked_at DESC
");
$stmt->execute([$user_id]);
$bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Bookings</title>
<style>
body { font-family:'Poppins', sans-serif; background:#f4f6f8; margin:0; padding:0; }
.container { max-width: 900px; margin:40px auto; background:#fff; border-radius:12px; padding:25px; box-shadow:0 5px 15px rgba(0,0,0,0.1); }
h2 { color:#2575fc; text-align:center; margin-bottom:20px; }
table { width:100%; border-collapse:collapse; }
th, td { border:1px solid #ddd; padding:12px; text-align:left; }
th { background:#2575fc; color:#fff; }
.status { padding:5px 10px; border-radius:6px; color:#fff; font-weight:600; text-transform:capitalize; }
.status.pending { background:#ffc107; color:#222; }
.status.confirmed { background:#28a745; }
.status.cancelled { background:#dc3545; }
.status.completed { background:#007bff; }
a.back { display:inline-block; margin-top:15px; text-decoration:none; color:#2575fc; font-weight:600; }
.cancel-btn { background:#e74c3c; color:#fff; padding:5px 10px; border-radius:6px; text-decoration:none; font-weight:600; transition:0.3s; }
.cancel-btn:hover { background:#c0392b; }
</style>
<script>
function confirmCancel(bookingId) {
    if (confirm("Are you sure you want to cancel this booking?")) {
        window.location.href = "my_bookings.php?cancel_id=" + bookingId;
    }
}
</script>
</head>
<body>
<div class="container">
    <h2>🚌 My Bookings</h2>

    <?php if(isset($_GET['msg']) && $_GET['msg'] === 'cancelled'): ?>
        <p style="color:#28a745; font-weight:bold;">Booking cancelled successfully!</p>
    <?php endif; ?>

    <?php if ($bookings): ?>
        <table>
            <tr>
                <th>#</th>
                <th>Route</th>
                <th>Shuttle</th>
                <th>Departure</th>
                <th>Price (KSh)</th>
                <th>Status</th>
                <th>Booked On</th>
                <th>Action</th>
            </tr>
            <?php foreach ($bookings as $i => $b): ?>
            <tr>
                <td><?= $i+1 ?></td>
                <td><?= htmlspecialchars($b['origin'] . " → " . $b['destination']) ?></td>
                <td><?= htmlspecialchars($b['shuttle_name'] ?? '—') ?></td>
                <td><?= date('D, M j Y g:i A', strtotime($b['departure_time'])) ?></td>
                <td><?= number_format($b['price'], 2) ?></td>
                <td><span class="status <?= strtolower($b['status']) ?>"><?= ucfirst($b['status']) ?></span></td>
                <td><?= date('M j, Y g:i A', strtotime($b['booked_at'])) ?></td>
                <td>
                    <?php if(!in_array($b['status'], ['cancelled','completed'])): ?>
                        <a href="javascript:void(0);" class="cancel-btn" onclick="confirmCancel(<?= $b['booking_id'] ?>)">Cancel</a>
                    <?php else: ?>
                        —
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    <?php else: ?>
        <p style="text-align:center; color:#555;">No bookings found.</p>
    <?php endif; ?>

    <a href="../users/users_dashboard.php" class="back">← Back to Dashboard</a>
</div>
</body>
</html>
