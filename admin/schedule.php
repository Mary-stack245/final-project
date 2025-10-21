<?php
session_start();
require_once __DIR__ . '/../includes/config.php';

// ✅ Ensure admin is logged in
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

// ✅ Fetch routes, shuttles, and drivers (from users table)
$routes = $pdo->query("SELECT * FROM routes")->fetchAll(PDO::FETCH_ASSOC);
$shuttles = $pdo->query("SELECT * FROM shuttles")->fetchAll(PDO::FETCH_ASSOC);
$drivers = $pdo->query("SELECT * FROM users WHERE role='driver'")->fetchAll(PDO::FETCH_ASSOC);

$error = '';
$message = '';

// ✅ Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $route_id = $_POST['route_id'] ?? '';
    $vehicle_id = $_POST['vehicle_id'] ?? '';
    $driver_id = $_POST['driver_id'] ?? '';
    $departure_time = $_POST['departure_time'] ?? '';
    $arrival_time = $_POST['arrival_time'] ?? '';
    $price = $_POST['price'] ?? '';
    $status = $_POST['status'] ?? 'active';

    // Validate inputs
    if ($route_id && $vehicle_id && $driver_id && $departure_time && $arrival_time && $price) {
        try {
            $insert = $pdo->prepare("
                INSERT INTO schedules (route_id, vehicle_id, driver_id, departure_time, arrival_time, price, status)
                VALUES (?, ?, ?, ?, ?, ?, ?)
            ");
            $insert->execute([$route_id, $vehicle_id, $driver_id, $departure_time, $arrival_time, $price, $status]);
            $message = "✅ Schedule added successfully!";
        } catch (PDOException $e) {
            $error = "⚠ Error adding schedule: " . $e->getMessage();
        }
    } else {
        $error = "⚠ Please fill in all required fields.";
    }
}

// ✅ Fetch all schedules for display
$schedules = $pdo->query("
    SELECT s.schedule_id, r.route_name, v.shuttle_name, u.name AS driver_name, s.departure_time, s.arrival_time, s.price, s.status
    FROM schedules s
    LEFT JOIN routes r ON s.route_id = r.route_id
    LEFT JOIN shuttles v ON s.vehicle_id = v.shuttle_id
    LEFT JOIN users u ON s.driver_id = u.user_id
    ORDER BY s.departure_time
")->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin - Schedules</title>
<link rel="stylesheet" href="../assets/css/admin.css">
<style>
body { font-family: Arial,sans-serif; background:#f4f6f9; padding:20px; }
.container { max-width: 900px; margin:auto; }
h2 { color:#1e3c72; }
form { background:#fff; padding:20px; border-radius:12px; box-shadow:0 6px 15px rgba(0,0,0,0.1); margin-bottom:30px; }
form label { display:block; margin-top:15px; font-weight:600; }
form input, form select { width:100%; padding:10px; margin-top:5px; border-radius:8px; border:1px solid #ccc; transition:all 0.3s; }
form input:focus, form select:focus { border-color:#1e3c72; box-shadow:0 0 8px rgba(30,60,114,0.3); outline:none; }
button { margin-top:20px; padding:12px 20px; border:none; border-radius:8px; background:#1e3c72; color:#fff; font-weight:600; cursor:pointer; transition:all 0.3s; }
button:hover { background:#2563eb; transform:scale(1.05); }
.message { margin-top:15px; padding:10px; border-radius:8px; }
.success { background:#d4edda; color:#155724; }
.error { background:#f8d7da; color:#721c24; }
table { width:100%; border-collapse:collapse; background:#fff; box-shadow:0 4px 12px rgba(0,0,0,0.1); border-radius:8px; overflow:hidden; }
table th, table td { padding:12px; text-align:left; border-bottom:1px solid #eee; }
table th { background:#1e3c72; color:#fff; }
table tr:hover { background:#f1f5f9; }
a.action { margin-right:10px; font-weight:bold; text-decoration:none; }
a.action.edit { color:#1d4ed8; }
a.action.delete { color:#e74c3c; }
a.action:hover { text-decoration:underline; }
</style>
</head>
<body>
<div class="container">
    <h2>🚌 Add New Schedule</h2>
    <?php if($message): ?><div class="message success"><?= htmlspecialchars($message) ?></div><?php endif; ?>
    <?php if($error): ?><div class="message error"><?= htmlspecialchars($error) ?></div><?php endif; ?>

    <form method="POST">
        <label>Route</label>
        <select name="route_id" required>
            <option value="">-- Select Route --</option>
            <?php foreach($routes as $r): ?>
                <option value="<?= $r['route_id'] ?>"><?= htmlspecialchars($r['route_name']) ?></option>
            <?php endforeach; ?>
        </select>

        <label>Shuttle</label>
        <select name="vehicle_id" required>
            <option value="">-- Select Shuttle --</option>
            <?php foreach($shuttles as $v): ?>
                <option value="<?= $v['shuttle_id'] ?>"><?= htmlspecialchars($v['shuttle_name']) ?></option>
            <?php endforeach; ?>
        </select>

        <label>Driver</label>
        <select name="driver_id" required>
            <option value="">-- Select Driver --</option>
            <?php foreach($drivers as $d): ?>
                <option value="<?= $d['user_id'] ?>"><?= htmlspecialchars($d['name']) ?></option>
            <?php endforeach; ?>
        </select>

        <label>Departure Time</label>
        <input type="datetime-local" name="departure_time" required>

        <label>Arrival Time</label>
        <input type="datetime-local" name="arrival_time" required>

        <label>Price (Ksh)</label>
        <input type="number" name="price" step="0.01" required>

        <label>Status</label>
        <select name="status">
            <option value="active">Active</option>
            <option value="cancelled">Cancelled</option>
        </select>

        <button type="submit">Add Schedule</button>
    </form>

    <h2>🚌 Existing Schedules</h2>
    <?php if(empty($schedules)): ?>
        <p>No schedules found.</p>
    <?php else: ?>
    <table>
        <thead>
            <tr>
                <th>Route</th>
                <th>Shuttle</th>
                <th>Driver</th>
                <th>Departure</th>
                <th>Arrival</th>
                <th>Price</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($schedules as $sc): ?>
            <tr>
                <td><?= htmlspecialchars($sc['route_name']) ?></td>
                <td><?= htmlspecialchars($sc['shuttle_name'] ?? '—') ?></td>
                <td><?= htmlspecialchars($sc['driver_name'] ?? '—') ?></td>
                <td><?= htmlspecialchars($sc['departure_time']) ?></td>
                <td><?= htmlspecialchars($sc['arrival_time']) ?></td>
                <td><?= htmlspecialchars($sc['price']) ?></td>
                <td><?= htmlspecialchars($sc['status']) ?></td>
                <td>
                    <a class="action edit" href="schedule_edit.php?id=<?= $sc['schedule_id'] ?>">Edit</a>
                    <a class="action delete" href="schedule_delete.php?id=<?= $sc['schedule_id'] ?>" onclick="return confirm('Are you sure?')">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</div>
</body>
</html>


