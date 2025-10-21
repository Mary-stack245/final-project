<?php
session_start();
require_once '../includes/config.php';

// Optional: check if user is logged in for booking buttons
$user_logged_in = isset($_SESSION['user']);

// Get route filter from query string
$route_id = isset($_GET['route_id']) && is_numeric($_GET['route_id']) ? (int)$_GET['route_id'] : 0;

// Fetch all routes for sidebar / filter
$routes = $pdo->query("SELECT * FROM routes ORDER BY origin, destination")->fetchAll(PDO::FETCH_ASSOC);

// Fetch schedules
if ($route_id) {
    $stmt = $pdo->prepare("
        SELECT s.schedule_id, s.departure_time, s.arrival_time, s.price, s.status,
               r.origin, r.destination,
               sh.shuttle_name,
               u.name AS driver_name
        FROM schedules s
        JOIN routes r ON s.route_id = r.route_id
        JOIN shuttles sh ON s.vehicle_id = sh.shuttle_id
        JOIN users u ON s.driver_id = u.user_id
        WHERE s.route_id = ? AND s.status = 'active'
        ORDER BY s.departure_time ASC
    ");
    $stmt->execute([$route_id]);
    $schedules = $stmt->fetchAll(PDO::FETCH_ASSOC);
} else {
    $stmt = $pdo->prepare("
        SELECT s.schedule_id, s.departure_time, s.arrival_time, s.price, s.status,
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
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Available Schedules</title>
<style>
body { font-family: Arial, sans-serif; background: #f4f6f9; margin:0; padding:20px; }
h1, h2 { color: #1e3c72; text-align: center; }
.routes { max-width: 900px; margin: 0 auto 20px; text-align:center; }
.routes a { display:inline-block; margin:5px 10px; padding:8px 15px; background:#2563eb; color:#fff; border-radius:6px; text-decoration:none; }
.routes a:hover { background:#1e40af; }
.schedule-container { max-width: 900px; margin: 0 auto; }
.schedule-card { background:#fff; padding:20px; margin-bottom:15px; border-radius:10px; box-shadow:0 5px 15px rgba(0,0,0,0.1); }
.schedule-card h3 { margin:0 0 10px; }
.schedule-card p { margin:5px 0; }
.btn { display:inline-block; background:#1e3c72; color:#fff; padding:8px 12px; border-radius:6px; text-decoration:none; transition:0.3s; }
.btn:hover { background:#2563eb; }
</style>
</head>
<body>

<h1>🚌 Shuttle Schedules</h1>

<div class="routes">
<h2>Filter by Route</h2>
<a href="schedules_list.php">All Routes</a>
<?php foreach($routes as $route): ?>
    <a href="schedules_list.php?route_id=<?= $route['route_id'] ?>">
        <?= htmlspecialchars($route['origin'].' → '.$route['destination']) ?>
    </a>
<?php endforeach; ?>
</div>

<div class="schedule-container">
<?php if($schedules): ?>
    <?php foreach($schedules as $s): ?>
        <div class="schedule-card">
            <h3><?= htmlspecialchars($s['origin'].' → '.$s['destination']) ?></h3>
            <p><strong>Shuttle:</strong> <?= htmlspecialchars($s['shuttle_name']) ?></p>
            <p><strong>Driver:</strong> <?= htmlspecialchars($s['driver_name']) ?></p>
            <p><strong>Departure:</strong> <?= date('D, M j Y g:i A', strtotime($s['departure_time'])) ?></p>
            <p><strong>Arrival:</strong> <?= date('D, M j Y g:i A', strtotime($s['arrival_time'])) ?></p>
            <p><strong>Price:</strong> Ksh <?= number_format($s['price'],2) ?></p>
            <?php if($user_logged_in): ?>
                <a href="book_shuttle.php?schedule_id=<?= $s['schedule_id'] ?>" class="btn">Book Now</a>
            <?php else: ?>
                <a href="../public/login.php" class="btn">Login to Book</a>
            <?php endif; ?><?php
session_start();
require_once __DIR__ . '/../includes/config.php';

// Optional: check if user is logged in
$user_logged_in = isset($_SESSION['user']);

// Get selected route if any
$route_id = isset($_GET['route_id']) && is_numeric($_GET['route_id']) ? (int)$_GET['route_id'] : 0;

// Fetch all routes for the filter dropdown
$routes = $pdo->query("SELECT route_id, origin, destination FROM routes ORDER BY origin, destination")->fetchAll(PDO::FETCH_ASSOC);

// Fetch active schedules, optionally filtered by route
if ($route_id) {
    $stmt = $pdo->prepare("
        SELECT s.schedule_id, s.departure_time, s.arrival_time, s.price,
               r.origin, r.destination,
               sh.shuttle_name,
               u.name AS driver_name
        FROM schedules s
        JOIN routes r ON s.route_id = r.route_id
        JOIN shuttles sh ON s.vehicle_id = sh.shuttle_id
        JOIN users u ON s.driver_id = u.user_id
        WHERE s.status = 'active' AND s.route_id = ?
        ORDER BY s.departure_time ASC
        LIMIT 20
    ");
    $stmt->execute([$route_id]);
} else {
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
        LIMIT 20
    ");
    $stmt->execute();
}

$schedules = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Shuttle Schedules</title>
<style>
body { font-family: Arial, sans-serif; background: #f4f6f9; margin: 0; padding: 20px; }
h1 { text-align:center; color: #1e3c72; }
.filter { text-align:center; margin-bottom:20px; }
select { padding:8px 12px; border-radius:6px; border:1px solid #ccc; }
button { padding:8px 12px; border:none; border-radius:6px; background:#1e3c72; color:#fff; cursor:pointer; transition:0.3s; }
button:hover { background:#2563eb; }
.schedule-container { max-width: 900px; margin: 20px auto; display: flex; flex-direction: column; gap: 15px; }
.schedule-card { background: #fff; padding: 20px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
.schedule-card h3 { margin: 0 0 10px; }
.schedule-card p { margin: 5px 0; }
.btn { display: inline-block; background: #1e3c72; color: #fff; padding: 8px 12px; border-radius: 6px; text-decoration: none; transition: 0.3s; }
.btn:hover { background: #2563eb; }
</style>
</head>
<body>

<h1>🚌 Shuttle Schedules</h1>

<!-- Filter by Route -->
<div class="filter">
    <form method="GET">
        <select name="route_id">
            <option value="0">-- All Routes --</option>
            <?php foreach($routes as $r): ?>
                <option value="<?= $r['route_id'] ?>" <?= $route_id == $r['route_id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($r['origin'] . " → " . $r['destination']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit">Filter</button>
    </form>
</div>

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
    <p style="text-align:center; color:#555;">No schedules available for this route.</p>
<?php endif; ?>
</div>

</body>
</html>

        </div>
    <?php endforeach; ?>
<?php else: ?>
    <p style="text-align:center; color:#555;">No schedules found.</p>
<?php endif; ?>
</div>

</body>
</html>
