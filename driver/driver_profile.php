<?php
require_once __DIR__ . '/../includes/config.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Ensure only drivers access
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'driver') {
    header("Location: ../public/login.php");
    exit;
}
$driver = $_SESSION['user'];

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name   = trim($_POST['name']);
    $phone  = trim($_POST['phone']);
    $pass   = $_POST['password'];
    $pic    = $driver['profile_pic'];

    // Handle profile pic upload
    if (!empty($_FILES['profile_pic']['name'])) {
        $uploadDir = '../uploads/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

        $fileName = time() . '_' . basename($_FILES['profile_pic']['name']);
        $targetPath = $uploadDir . $fileName;

        if (move_uploaded_file($_FILES['profile_pic']['tmp_name'], $targetPath)) {
            $pic = 'uploads/' . $fileName;
        }
    }

    // Update DB
    $query = "UPDATE users SET name=?, phone=?, profile_pic=? " . 
             (!empty($pass) ? ", password=? " : "") . 
             "WHERE id=?";
    $params = [$name, $phone, $pic];
    if (!empty($pass)) {
        $params[] = password_hash($pass, PASSWORD_DEFAULT);
    }
    $params[] = $driver['id'];

    $stmt = $pdo->prepare($query);
    $stmt->execute($params);

    // Refresh session data
    $stmt2 = $pdo->prepare("SELECT * FROM users WHERE id=?");
    $stmt2->execute([$driver['id']]);
    $_SESSION['user'] = $stmt2->fetch(PDO::FETCH_ASSOC);

    $driver = $_SESSION['user'];
    $message = "Profile updated successfully!";



// Fetch license_no if not present
if (!isset($driver['license_no'])) {
    $stmt = $pdo->prepare("SELECT license_no FROM users WHERE user_id = ?");
    $stmt->execute([$driver['user_id']]);
    $driver['license_no'] = $stmt->fetchColumn();
}

// Fetch assigned vehicle plate_no
$stmt = $pdo->prepare("SELECT v.plate_no FROM vehicles v
    INNER JOIN schedules s ON v.vehicle_id = s.vehicle_id
    WHERE s.driver_id = ? ORDER BY s.departure_time DESC LIMIT 1");
$stmt->execute([$driver['user_id']]);
$driver['plate_no'] = $stmt->fetchColumn();
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Driver Profile</title>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <style>
    body { margin:0; font-family:Segoe UI,Arial; background:#f5f7fa; }
    .wrapper { display:flex; min-height:100vh; }
    .sidebar { width:240px; background:#343a40; color:#fff; flex-shrink:0; display:flex; flex-direction:column; }
    .sidebar h4 { background:#007bff; margin:0; padding:15px; text-align:center; }
    .sidebar a { color:#ddd; padding:12px 20px; text-decoration:none; display:block; }
    .sidebar a:hover { background:#495057; color:#fff; }
    .sidebar-pic { width:80px; height:80px; border-radius:50%; object-fit:cover; border:2px solid #007bff; margin:15px auto; display:block; }
    .sidebar p { text-align:center; color:#bbb; margin-bottom:20px; }
    .main { flex:1; padding:20px; }
    .main h2 { margin-top:0; }
    .form-box { background:#fff; padding:20px; border-radius:10px; box-shadow:0 4px 10px rgba(0,0,0,0.1); max-width:500px; }
    label { display:block; margin-top:15px; font-weight:bold; }
    input[type="text"], input[type="tel"], input[type="password"], input[type="file"] {
      width:100%; padding:10px; margin-top:5px; border:1px solid #ccc; border-radius:5px;
    }
    button { margin-top:20px; padding:10px 15px; border:none; border-radius:5px; background:#007bff; color:#fff; cursor:pointer; }
    button:hover { background:#0056b3; }
    .msg { color:green; font-weight:bold; }
  </style>
</head>
<body>
<div class="wrapper">

  <!-- Sidebar -->
  <div class="sidebar">
    <h4>Driver Panel</h4>
    <?php if (!empty($driver['profile_pic'])): ?>
      <img src="../<?php echo htmlspecialchars($driver['profile_pic']); ?>" class="sidebar-pic" alt="Profile Picture">
    <?php else: ?>
      <img src="https://via.placeholder.com/80" class="sidebar-pic" alt="Default Picture">
    <?php endif; ?>
    <p><?php echo htmlspecialchars($driver['name'] ?? 'Driver'); ?></p>

    <a href="driver_dashboard.php"><i class="fas fa-home"></i> Dashboard</a>
    <a href="driver_profile.php"><i class="fas fa-user"></i> Profile</a>
    <a href="driver_trips.php"><i class="fas fa-road"></i> My Trips</a>
    <a href="driver_passenger.php"><i class="fas fa-users"></i> Passengers</a>
    <a href="driver_notifications.php"><i class="fas fa-bell"></i> Notifications</a>
    <a href="../public/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
  </div>

  <!-- Main Content -->
  <div class="main">
    <h2>My Profile</h2>
    <?php if (!empty($message)): ?>
      <p class="msg"><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <div class="form-box">
      <form method="POST" enctype="multipart/form-data">
        <label>Name</label>
        <input type="text" name="name" value="<?php echo htmlspecialchars($driver['name']); ?>" required>

        <label>Phone</label>
        <input type="tel" name="phone" value="<?php echo htmlspecialchars($driver['phone'] ?? ''); ?>">
        
        <label>License Number</label>
        <input type="text" name="license" value="<?php echo htmlspecialchars($driver['license_no'] ?? ''); ?>">

        <label>Assigned Vehicle</label>
        <input type="text" name="vehicle" value="<?php echo htmlspecialchars($driver['plate_no'] ?? ''); ?>">

        <label>Change Profile Picture</label>
        <input type="file" name="profile_pic">

        <label>New Password (leave blank to keep current)</label>
        <input type="password" name="password">

        <button type="submit">Update Profile</button>
      </form>
    </div>
  </div>
</div>
</body>
</html>
