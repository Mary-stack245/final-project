<?php
session_start();
require_once '../includes/config.php';

// ✅ Ensure user is logged in (optional if you want schedules to be public)
$user_logged_in = isset($_SESSION['user']);

// ✅ Fetch all active schedules from DB
$stmt = $pdo->prepare("
    SELECT s.schedule_id, s.departure_time, s.arrival_time, s.price,
           r.origin, r.destination,
           sh.shuttle_name,
           u.name AS driver_name
    FROM schedules s
    JOIN routes r ON s.route_id = r.route_id
    JOIN shuttles sh ON s.vehicle_id = sh.shuttle_id
    JOIN users u ON s.driver_id = u.user_id
    WHERE s.status = 'active'
    ORDER BY s.departure_time ASC
");
$stmt->execute();
$schedules = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Available Schedules</title>
<style>
body { font-family: Arial, sans-serif; background: #f4f6f9; margin: 0; padding: 20px; }
h1 { color: #1e3c72; text-align: center; }
.schedule-container { max-width: 900px; margin: 20px auto; }
.schedule-card { background: #fff; padding: 20px; margin-bottom: 15px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
.schedule-card h3 { margin: 0 0 10px; }
.schedule-card p { margin: 5px 0; }
.btn { display: inline-block; background: #1e3c72; color: #fff; padding: 8px 12px; border-radius: 6px; text-decoration: none; transition: 0.3s; }
.btn:hover { background: #2563eb; }
</style>
</head>
<body>

<h1>🚌 Available Schedules</h1>
<div class="schedule-container">
<?php if($schedules): ?>
    <?php foreach($schedules as $s): ?>
    <div class="schedule-card">
        <h3><?= htmlspecialchars($s['origin'] . " → " . $s['destination']) ?></h3>
        <p><strong>Shuttle:</strong> <?= htmlspecialchars($s['shuttle_name']) ?></p>
        <p><strong>Driver:</strong> <?= htmlspecialchars($s['driver_name']) ?></p>
        <p><strong>Departure:</strong> <?= date('D, M j Y g:i A', strtotime($s['departure_time'])) ?></p>
        <p><strong>Arrival:</strong> <?= date('D, M j Y g:i A', strtotime($s['arrival_time'])) ?></p>
        <p><strong>Price:</strong> Ksh <?= number_format($s['price'], 2) ?></p>
        <?php if($user_logged_in): ?>
        <a href="book_shuttle.php?schedule_id=<?= $s['schedule_id'] ?>" class="btn">Book Now</a>
        <?php else: ?>
        <a href="../public/login.php" class="btn">Login to Book</a>
        <?php endif; ?>
    </div>
    <?php endforeach; ?>
<?php else: ?>
    <p style="text-align:center; color:#555;">No schedules available at the moment.</p>
<?php endif; ?>
</div>

</body>
</html>
