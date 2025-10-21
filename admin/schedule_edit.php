<?php
session_start();
require_once __DIR__ . '/../includes/config.php';

// ✅ Check admin access
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

// ✅ Get schedule ID
$schedule_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($schedule_id <= 0) {
    die("Invalid Schedule ID.");
}

// ✅ Fetch schedule details
$stmt = $pdo->prepare("
    SELECT s.*, r.route_name, d.name AS driver_name
    FROM schedules s
    LEFT JOIN routes r ON s.route_id = r.route_id
    LEFT JOIN drivers d ON s.driver_id = d.id
    WHERE s.schedule_id = ?
");
$stmt->execute([$schedule_id]);
$schedule = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$schedule) {
    die("Schedule not found.");
}

// ✅ Fetch routes and drivers for dropdowns
$routes = $pdo->query("SELECT * FROM routes")->fetchAll(PDO::FETCH_ASSOC);
$drivers = $pdo->query("SELECT * FROM drivers")->fetchAll(PDO::FETCH_ASSOC);

// ✅ Update schedule when form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $route_id = $_POST['route_id'];
    $driver_id = $_POST['driver_id'];
    $departure_time = $_POST['departure_time'];
    $arrival_time = $_POST['arrival_time'];
    $price = $_POST['price'];
    $status = $_POST['status'];

    $update = $pdo->prepare("
        UPDATE schedules 
        SET route_id = ?, driver_id = ?, departure_time = ?, arrival_time = ?, price = ?, status = ?
        WHERE schedule_id = ?
    ");
    $update->execute([$route_id, $driver_id, $departure_time, $arrival_time, $price, $status, $schedule_id]);

    header("Location: schedules.php?updated=1");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Schedule</title>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap">
  <style>
    /* Container */
    body {
        background: #f4f6f9;
        font-family: 'Poppins', sans-serif;
        margin: 0;
        padding: 0;
    }
    .container {
        max-width: 600px;
        margin: 50px auto;
        background: #fff;
        border-radius: 15px;
        padding: 30px 40px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        transition: all 0.3s ease;
    }
    .container h2 {
        text-align: center;
        margin-bottom: 25px;
        color: #2575fc;
        font-size: 28px;
    }

    /* Form fields */
    form label {
        display: block;
        margin-top: 15px;
        font-weight: 600;
        color: #333;
    }
    form input, form select {
        width: 100%;
        padding: 12px 15px;
        border-radius: 8px;
        border: 1px solid #ccc;
        margin-top: 5px;
        font-size: 15px;
        transition: all 0.3s ease;
    }
    form input:focus, form select:focus {
        border-color: #2575fc;
        box-shadow: 0 0 8px rgba(37, 117, 252, 0.3);
        outline: none;
    }

    /* Buttons */
    button, .btn-secondary {
        display: inline-block;
        width: 100%;
        padding: 12px;
        margin-top: 20px;
        font-weight: 600;
        font-size: 16px;
        text-align: center;
        border-radius: 25px;
        cursor: pointer;
        border: none;
        transition: all 0.3s ease;
        text-decoration: none;
    }
    button {
        background: linear-gradient(135deg, #2575fc, #6a11cb);
        color: #fff;
    }
    button:hover {
        background: linear-gradient(135deg, #6a11cb, #2575fc);
        transform: scale(1.05);
        box-shadow: 0 5px 15px rgba(37, 117, 252, 0.4);
    }
    .btn-secondary {
        background: #eee;
        color: #333;
        text-align: center;
    }
    .btn-secondary:hover {
        background: #ddd;
        color: #2575fc;
        transform: scale(1.02);
    }

    /* Responsive */
    @media (max-width: 640px) {
        .container {
            padding: 20px;
            margin: 30px 10px;
        }
    }

    /* Interactive feedback */
    input:invalid {
        border-color: #ff4d4f;
    }
    input:valid {
        border-color: #28a745;
    }
    select:invalid {
        border-color: #ff4d4f;
    }
    select:valid {
        border-color: #28a745;
    }
    select option:hover {
        background: #f0f0f0;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>Edit Schedule</h2>

    <form method="POST">
      <label>Route</label>
      <select name="route_id" required>
        <?php foreach ($routes as $r): ?>
          <option value="<?= $r['route_id'] ?>" <?= $r['route_id'] == $schedule['route_id'] ? 'selected' : '' ?>>
            <?= htmlspecialchars($r['route_name']) ?>
          </option>
        <?php endforeach; ?>
      </select>

      <label>Driver</label>
      <select name="driver_id" required>
        <?php foreach ($drivers as $d): ?>
          <option value="<?= $d['id'] ?>" <?= $d['id'] == $schedule['driver_id'] ? 'selected' : '' ?>>
            <?= htmlspecialchars($d['name']) ?>
          </option>
        <?php endforeach; ?>
      </select>

      <label>Departure Time</label>
      <input type="datetime-local" name="departure_time" value="<?= htmlspecialchars($schedule['departure_time']) ?>" required>

      <label>Arrival Time</label>
      <input type="datetime-local" name="arrival_time" value="<?= htmlspecialchars($schedule['arrival_time']) ?>" required>

      <label>Price (Ksh)</label>
      <input type="number" name="price" step="0.01" value="<?= htmlspecialchars($schedule['price']) ?>" required>

      <label>Status</label>
      <select name="status">
        <option value="active" <?= $schedule['status'] === 'active' ? 'selected' : '' ?>>Active</option>
        <option value="cancelled" <?= $schedule['status'] === 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
      </select>

      <button type="submit">Update Schedule</button>
      <a href="schedules.php" class="btn-secondary">Cancel</a>
    </form>
  </div>
</body>
</html>
