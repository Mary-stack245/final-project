<?php
require_once __DIR__ . '/../includes/config.php';
session_start();

// ✅ Ensure only logged-in drivers can access
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'driver') {
    header("Location: ../public/login.php");
    exit;
}

$driver = $_SESSION['user'];
$driver_id = $driver['user_id'];

// ✅ Handle passenger image upload (admin or driver updating profile)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_image'])) {
    $user_id = $_POST['user_id'];
    if (!empty($_FILES['profile_image']['name'])) {
        $file = $_FILES['profile_image'];
        $targetDir = __DIR__ . '/../uploads/users/';
        $filename = time() . '_' . basename($file['name']);
        $targetFile = $targetDir . $filename;
        $fileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        if (in_array($fileType, $allowed) && move_uploaded_file($file['tmp_name'], $targetFile)) {
            $stmt = $pdo->prepare("UPDATE users SET profile_image = ? WHERE user_id = ?");
            $stmt->execute([$filename, $user_id]);
            $msg = "✅ Image updated successfully!";
        } else {
            $msg = "⚠️ Invalid file type or upload failed.";
        }
    }
}

// ✅ Fetch all passengers for this driver’s trips
$stmt = $pdo->prepare("
    SELECT 
        u.user_id,
        u.name AS passenger_name,
        u.phone,
        u.email,
        u.profile_image,
        r.origin,
        r.destination,
        s.departure_time,
        b.pickup,
        b.dropoff,
        b.status AS booking_status
    FROM bookings b
    JOIN users u ON b.user_id = u.user_id
    JOIN schedules s ON b.schedule_id = s.schedule_id
    JOIN routes r ON s.route_id = r.route_id
    WHERE s.driver_id = ?
    ORDER BY s.departure_time DESC
");
$stmt->execute([$driver_id]);
$passengers = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Passengers - Driver Dashboard</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
body {
  font-family: "Segoe UI", sans-serif;
  background:#f4f6f8;
  margin:0;
}
.sidebar {
  width:220px;
  background:#222;
  height:100vh;
  position:fixed;
  top:0;
  left:0;
  padding-top:20px;
}
.sidebar h2 {
  color:#ff6b00;
  text-align:center;
}
.sidebar a {
  color:#fff;
  display:block;
  padding:12px 20px;
  text-decoration:none;
}
.sidebar a:hover {
  background:#ff6b00;
}
.main {
  margin-left:240px;
  padding:20px;
}
table {
  width:100%;
  border-collapse:collapse;
  background:#fff;
  box-shadow:0 2px 6px rgba(0,0,0,0.1);
}
th, td {
  border:1px solid #ddd;
  padding:10px;
  text-align:left;
}
th {
  background:#ff6b00;
  color:#fff;
}
tr:nth-child(even) {
  background:#f9f9f9;
}
.passenger-img {
  width:45px;
  height:45px;
  border-radius:50%;
  object-fit:cover;
  margin-right:10px;
  vertical-align:middle;
}
.contact a {
  text-decoration:none;
  color:#007bff;
}
.contact a:hover {
  text-decoration:underline;
}
.status-confirmed {
  background:#d4edda;
  color:#155724;
  padding:5px 10px;
  border-radius:6px;
}
.status-pending {
  background:#fff3cd;
  color:#856404;
  padding:5px 10px;
  border-radius:6px;
}
.status-cancelled {
  background:#f8d7da;
  color:#721c24;
  padding:5px 10px;
  border-radius:6px;
}
form.upload-form {
  margin-top:5px;
}
form.upload-form input[type="file"] {
  font-size:0.8em;
}
form.upload-form button {
  background:#ff6b00;
  color:#fff;
  border:none;
  padding:5px 10px;
  border-radius:5px;
  cursor:pointer;
  font-size:0.8em;
}
.message {
  margin:10px 0;
  padding:10px;
  border-radius:6px;
  background:#d1ecf1;
  color:#0c5460;
}
</style>
</head>
<body>

<div class="sidebar">
  <h2>Driver</h2>
  <a href="driver_dashboard.php"><i class="fas fa-home"></i> Dashboard</a>
  <a href="driver_passengers.php"><i class="fas fa-users"></i> Passengers</a>
  <a href="../public/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
</div>

<div class="main">
  <h1>My Passengers</h1>

  <?php if (!empty($msg)): ?>
    <div class="message"><?php echo htmlspecialchars($msg); ?></div>
  <?php endif; ?>

  <?php if ($passengers): ?>
  <table>
    <tr>
      <th>Passenger</th>
      <th>Contact</th>
      <th>Route</th>
      <th>Pickup</th>
      <th>Dropoff</th>
      <th>Status</th>
      <th>Update Image</th>
    </tr>
    <?php foreach ($passengers as $p): ?>
    <tr>
      <td>
        <img src="../uploads/users/<?php echo htmlspecialchars($p['profile_image'] ?: 'default.png'); ?>" 
             alt="Profile" class="passenger-img">
        <?php echo htmlspecialchars($p['passenger_name']); ?>
      </td>
      <td class="contact">
        📞 <a href="tel:<?php echo htmlspecialchars($p['phone']); ?>">
            <?php echo htmlspecialchars($p['phone']); ?>
          </a><br>
        ✉️ <a href="mailto:<?php echo htmlspecialchars($p['email']); ?>">
            <?php echo htmlspecialchars($p['email']); ?>
          </a>
      </td>
      <td><?php echo htmlspecialchars($p['origin'] . " → " . $p['destination']); ?><br>
          <small><i class="fas fa-clock"></i> 
          <?php echo date("D, M j Y g:i A", strtotime($p['departure_time'])); ?></small>
      </td>
      <td><?php echo htmlspecialchars($p['pickup']); ?></td>
      <td><?php echo htmlspecialchars($p['dropoff']); ?></td>
      <td><span class="status-<?php echo strtolower($p['booking_status']); ?>">
            <?php echo ucfirst($p['booking_status']); ?>
          </span></td>
      <td>
        <form method="POST" enctype="multipart/form-data" class="upload-form">
          <input type="hidden" name="user_id" value="<?php echo $p['user_id']; ?>">
          <input type="file" name="profile_image" accept="image/*" required>
          <button type="submit" name="update_image">Upload</button>
        </form>
      </td>
    </tr>
    <?php endforeach; ?>
  </table>
  <?php else: ?>
      <p>No passengers assigned to your trips yet.</p>
  <?php endif; ?>
</div>

</body>
</html>
