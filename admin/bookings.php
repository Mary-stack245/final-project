<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/helpers.php';
session_start();

// ✅ Ensure admin is logged in
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('Location: ../public/login.php');
    exit;
}

// ✅ Fetch all bookings with user, route, schedule, and shuttle info
try {
    $sql = "
        SELECT 
            b.booking_id,
            u.name AS user_name,
            u.email AS user_email,
            CONCAT(r.origin, ' → ', r.destination) AS route_name,
            s.departure_time,
            s.arrival_time,
            s.price,
            s.shuttle_name,
            sh.seats_available,
            b.booked_at,
            b.status
        FROM bookings b
        JOIN users u ON b.user_id = u.user_id
        JOIN schedules s ON b.schedule_id = s.schedule_id
        LEFT JOIN shuttles sh ON s.vehicle_id = sh.shuttle_id
        JOIN routes r ON s.route_id = r.route_id
        ORDER BY b.booked_at DESC
    ";
    $stmt = $pdo->query($sql);
    $bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    die("Error fetching bookings: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin | Bookings</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
body { font-family:'Poppins',sans-serif; background:#f5f8fc; margin:0; padding:0; }
header { background:#ff6b00; color:white; text-align:center; padding:20px; }
header h1 { margin:0; font-size:28px; }
.container { max-width:1200px; margin:30px auto; padding:0 20px; }
table { width:100%; border-collapse:collapse; background:white; border-radius:8px; overflow:hidden; box-shadow:0 5px 15px rgba(0,0,0,0.1); }
th, td { padding:12px 10px; text-align:center; border-bottom:1px solid #eee; font-size:14px; }
th { background:#ff6b00; color:white; }
tr:nth-child(even){background:#f9f9f9;}
tr:hover { background:#ffe6cc; }
.status-pending { color:#ff6b00; font-weight:bold; }
.status-confirmed { color:#28a745; font-weight:bold; }
.status-cancelled { color:#dc3545; font-weight:bold; }
</style>
</head>
<body>

<header>
<h1><i class="fas fa-ticket-alt"></i> All Bookings</h1>
</header>

<div class="container">
<?php if ($bookings): ?>
<table>
<tr>
<th>#</th>
<th>User</th>
<th>Email</th>
<th>Route</th>
<th>Departure</th>
<th>Arrival</th>
<th>Shuttle</th>
<th>Seats</th>
<th>Price</th>
<th>Booked At</th>
<th>Status</th>
</tr>
<?php foreach ($bookings as $i => $b): ?>
<tr>
<td><?= $i+1 ?></td>
<td><?= htmlspecialchars($b['user_name']) ?></td>
<td><?= htmlspecialchars($b['user_email']) ?></td>
<td><?= htmlspecialchars($b['route_name']) ?></td>
<td><?= date('D, M j Y H:i', strtotime($b['departure_time'])) ?></td>
<td><?= date('D, M j Y H:i', strtotime($b['arrival_time'])) ?></td>
<td><?= htmlspecialchars($b['shuttle_name'] ?? '—') ?></td>
<td><?= htmlspecialchars($b['seats_available'] ?? '—') ?></td>
<td><?= number_format($b['price'],2) ?></td>
<td><?= date('D, M j Y H:i', strtotime($b['booked_at'])) ?></td>
<td class="status-<?= strtolower($b['status']) ?>"><?= htmlspecialchars($b['status']) ?></td>
</tr>
<?php endforeach; ?>
</table>
<?php else: ?>
<p style="text-align:center; padding:40px; color:#777;">No bookings found.</p>
<?php endif; ?>
</div>

</body>
</html>
