<?php
session_start();
require_once '../includes/config.php';
require_once '../includes/helpers.php';

// ✅ Ensure user is logged in
if (!isset($_SESSION['user'])) {
    header('Location: ../public/login.php');
    exit;
}

$user_id = $_SESSION['user']['user_id'];
$message = '';

// ✅ Fetch all routes
$routes = $pdo->query("SELECT * FROM routes ORDER BY route_id DESC")->fetchAll(PDO::FETCH_ASSOC);

// ✅ Handle booking submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $route_id    = $_POST['route_id'] ?? null;
    $schedule_id = $_POST['schedule_id'] ?? null;

    if ($route_id && $schedule_id) {
        // ✅ Fetch selected schedule with shuttle info
        $stmt = $pdo->prepare("
            SELECT sc.*, sh.seats_available
            FROM schedules sc
            LEFT JOIN shuttles sh ON sc.vehicle_id = sh.shuttle_id
            WHERE sc.schedule_id = ? AND sc.route_id = ?
        ");
        $stmt->execute([$schedule_id, $route_id]);
        $schedule = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($schedule) {
            if ($schedule['seats_available'] > 0) {
                // ✅ Insert booking
                $stmt = $pdo->prepare("
                    INSERT INTO bookings (user_id, route_id, schedule_id, booked_at, status) 
                    VALUES (?, ?, ?, NOW(), 'Pending')
                ");
                if ($stmt->execute([$user_id, $route_id, $schedule_id])) {
                    $message = "✅ Booking successful!";
                } else {
                    $message = "❌ Booking failed. Please try again.";
                }
            } else {
                $message = "⚠ No seats available for this schedule.";
            }
        } else {
            $message = "⚠ Invalid schedule for the selected route.";
        }
    } else {
        $message = "⚠ Please select both route and schedule.";
    }
}

// ✅ Preselect route/schedule if coming from schedules page
$preselect_route_id    = $_GET['route_id'] ?? '';
$preselect_schedule_id = $_GET['schedule_id'] ?? '';

// ✅ Fetch all schedules with shuttle info for dropdown
$schedules = $pdo->query("
    SELECT sc.schedule_id, sc.route_id, sc.departure_time, sc.arrival_time, sc.price, sc.shuttle_name, sh.seats_available
    FROM schedules sc
    LEFT JOIN shuttles sh ON sc.vehicle_id = sh.shuttle_id
    ORDER BY sc.departure_time ASC
")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Book Shuttle</title>
<style>
body { font-family:'Segoe UI',sans-serif; background:#f4f6f8; margin:0; padding:0; }
.container { width:90%; max-width:600px; margin:50px auto; background:#fff; border-radius:12px; box-shadow:0 4px 10px rgba(0,0,0,0.1); padding:30px; }
h2 { text-align:center; color:#ff6b00; }
form label { display:block; margin-top:15px; font-weight:bold; }
select { width:100%; padding:10px; border-radius:6px; border:1px solid #ccc; }
button { display:block; width:100%; margin-top:20px; background:#ff6b00; color:#fff; border:none; padding:12px; border-radius:6px; cursor:pointer; font-size:16px; transition: background 0.3s; }
button:hover { background:#e65c00; }
.message { text-align:center; padding:10px; border-radius:6px; font-weight:bold; margin-bottom:20px; }
.message.success { background:#d4edda; color:#155724; }
.message.error   { background:#f8d7da; color:#721c24; }
a.back { display:block; text-align:center; margin-top:15px; text-decoration:none; color:#555; }
</style>
</head>
<body>
<div class="container">
<h2>🚐 Book a Shuttle</h2>

<?php if ($message): ?>
  <div class="message <?= strpos($message,'✅')!==false?'success':'error' ?>"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>

<form method="POST">
    <label>Choose Route:</label>
    <select name="route_id" id="route_id" required>
        <option value="">-- Select Route --</option>
        <?php foreach ($routes as $r): ?>
            <option value="<?= $r['route_id'] ?>" <?= $r['route_id']==$preselect_route_id?'selected':'' ?>>
                <?= htmlspecialchars($r['origin']) ?> → <?= htmlspecialchars($r['destination']) ?> (<?= htmlspecialchars($r['route_name']) ?>)
            </option>
        <?php endforeach; ?>
    </select>

    <label>Choose Schedule:</label>
    <select name="schedule_id" id="schedule_id" required>
        <option value="">-- Select Schedule --</option>
        <?php foreach ($schedules as $s): ?>
            <?php if (!$preselect_route_id || $s['route_id'] == $preselect_route_id): ?>
                <option value="<?= $s['schedule_id'] ?>" <?= $s['schedule_id']==$preselect_schedule_id?'selected':'' ?>>
                    <?= date('d M Y H:i', strtotime($s['departure_time'])) ?> → <?= date('H:i', strtotime($s['arrival_time'])) ?>
                    | Shuttle: <?= htmlspecialchars($s['shuttle_name']) ?>
                    | Seats: <?= $s['seats_available'] ?>
                    | KSh <?= number_format($s['price'],2) ?>
                </option>
            <?php endif; ?>
        <?php endforeach; ?>
    </select>

    <button type="submit">Confirm Booking</button>
</form>
<a href="users/user_dashboard.php" class="back">⬅ Back to Dashboard</a>
</div>
</body>
</html>
