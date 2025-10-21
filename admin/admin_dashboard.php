<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/helpers.php';
session_start();

// Keep session alive
if (isset($_SESSION['user'])) $_SESSION['last_activity'] = time();

// Ensure only admin can access
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('Location: ../public/login.php');
    exit;
}

// Dashboard stats
$totalUsers     = $pdo->query("SELECT COUNT(*) FROM users WHERE role='customer'")->fetchColumn();
$totalDrivers   = $pdo->query("SELECT COUNT(*) FROM users WHERE role='driver'")->fetchColumn();
$totalSchedules = $pdo->query("SELECT COUNT(*) FROM schedules")->fetchColumn();
$totalBookings  = $pdo->query("SELECT COUNT(*) FROM bookings")->fetchColumn();
$revenue        = $pdo->query("SELECT SUM(amount) FROM payments")->fetchColumn() ?? 0;

// Handle dynamic section
$list = [];
$title = '';
if (isset($_GET['section'])) {
    if ($_GET['section'] === 'drivers') {
        $stmt = $pdo->query("SELECT user_id, name, email, phone, created_at FROM users WHERE role='driver' ORDER BY created_at DESC");
        $list = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $title = "Drivers List";
    } elseif ($_GET['section'] === 'users') {
        $stmt = $pdo->query("SELECT user_id, name, email, role, created_at FROM users ORDER BY created_at DESC");
        $list = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $title = "Users List";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard | Shuttle Booking</title>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
/* --- Reset & Body --- */
body{margin:0;font-family:'Segoe UI',Arial,sans-serif;background:#f4f6f9;transition:background 0.3s,color 0.3s;}

/* --- Sidebar --- */
.sidebar{
  width:240px;height:100vh;background:linear-gradient(180deg,#1e3c72,#2a5298);
  color:#fff;position:fixed;top:0;left:0;display:flex;flex-direction:column;box-shadow:2px 0 6px rgba(0,0,0,0.2);
}
.profile{padding:25px;text-align:center;border-bottom:1px solid rgba(255,255,255,0.2);background:rgba(0,0,0,0.2);}
.profile img{border-radius:50%;margin-bottom:10px;border:3px solid #fff;width:80px;height:80px;object-fit:cover;}
.profile h3{margin:0;font-size:18px;color:#ecf0f1;}
.profile p{margin:0;font-size:13px;color:#bdc3c7;}

nav a{color:#fff;text-decoration:none;padding:12px;margin:5px 10px;border-radius:8px;display:flex;align-items:center;transition:all 0.3s;font-weight:500;}
nav a:hover{background:rgba(255,255,255,0.2);padding-left:20px;}
nav a.active{background:#16a085;font-weight:bold;}
.logout{margin-top:auto;color:#fff;text-decoration:none;padding:15px;background:#e74c3c;text-align:center;font-weight:bold;border-radius:0 0 12px 12px;transition:0.3s;}
.logout:hover{background:#c0392b;}

/* --- Main Content --- */
.main{margin-left:240px;padding:20px;}
.header{display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;}
.header h1{color:#2c3e50;margin:0;}
.header button{padding:8px 15px;border:none;border-radius:6px;background:#2c3e50;color:#fff;cursor:pointer;transition:0.3s;}
.header button:hover{background:#000;}
.hero{background:url('https://img.freepik.com/free-vector/urban-public-transport-isometric-composition_1284-55066.jpg') no-repeat center/cover;height:180px;border-radius:12px;margin-bottom:25px;box-shadow:0 4px 12px rgba(0,0,0,0.2);}

/* --- Stats Cards --- */
.stats{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:1rem;}
.card{padding:20px;border-radius:12px;color:#fff;box-shadow:0 6px 15px rgba(0,0,0,0.15);transition:transform 0.3s;}
.card:hover{transform:scale(1.05);}
.card h3{margin:0;font-size:20px;}
.card p{font-size:28px;font-weight:bold;}

/* --- Chart --- */
.chart-container{margin-top:30px;background:#fff;padding:20px;border-radius:12px;box-shadow:0 4px 12px rgba(0,0,0,0.1);}
.chart-container h2{margin-bottom:20px;color:#2c3e50;}

/* --- Table --- */
.dynamic-table{width:100%;border-collapse:collapse;margin-top:15px;background:#fff;border-radius:12px;overflow:hidden;box-shadow:0 4px 12px rgba(0,0,0,0.1);}
.dynamic-table th, .dynamic-table td{padding:12px;text-align:left;}
.dynamic-table th{background:#2980b9;color:#fff;}
.dynamic-table tr:hover{background:#f1f1f1;transition:0.2s;}

/* --- Dark Mode --- */
.dark{background:#121212;color:#fff;}
.dark .chart-container,.dark .dynamic-table{background:#1e1e1e;color:#fff;}
.dark h1,h2{color:#fff;}
</style>
</head>
<body>
<div class="sidebar">
  <div class="profile">
    <img src="https://img.icons8.com/clouds/100/admin-settings-male.png" alt="Admin">
    <h3>Admin</h3>
    <p>System Manager</p>
  </div>
  <nav>
    <a href="admin_dashboard.php" class="active">Dashboard</a>
    <a href="admin_dashboard.php?section=drivers">
      <img src="https://img.icons8.com/color/24/bus-driver.png"  style="vertical-align:middle;margin-right:8px;">Driver
    </a>
    <a href="admin_dashboard.php?section=users">
      <img src="https://img.icons8.com/color/24/user-group-man-man.png" style="vertical-align:middle;margin-right:8px;">Users
      <img src="https://img.icons8.com/color/24/user.png" style="vertical-align:middle;margin-left:4px;">
    </a>
    <a href="schedules.php">
      <img src="https://img.icons8.com/color/24/calendar.png" style="vertical-align:middle;margin-right:8px;">
      Schedules
    </a>
    <a href="bookings.php">
      <img src="https://img.icons8.com/color/24/ticket.png" style="vertical-align:middle;margin-right:8px;">
      Bookings
    </a>
    <a href="reports.php">
      <img src="https://img.icons8.com/color/24/combo-chart.png" style="vertical-align:middle;margin-right:8px;">
      Reports
    </a>
    <a href="settings.php">
      <img src="https://img.icons8.com/color/24/settings.png" style="vertical-align:middle;margin-right:8px;">
      Settings
    </a>
  </nav>
  <a href="../public/logout.php" class="logout">🚪 Logout</a>
</div>

<div class="main">
  <div class="header">
      <h1>📊 Admin Dashboard</h1>
      <button onclick="toggleDark()">🌙 Toggle Dark</button>
  </div>

  <div class="hero"></div>

  <div class="stats">
      <div class="card" style="background:linear-gradient(135deg,#3498db,#2980b9);">
          <h3>Total Bookings</h3>
          <p><?= $totalBookings ?></p>
      </div>
      <div class="card" style="background:linear-gradient(135deg,#9b59b6,#8e44ad);">
          <h3>Total Schedules</h3>
          <p><?= $totalSchedules ?></p>
      </div>
      <div class="card" style="background:linear-gradient(135deg,#1abc9c,#16a085);">
          <h3>Total Drivers</h3>
          <p><?= $totalDrivers ?></p>
      </div>
      <div class="card" style="background:linear-gradient(135deg,#e67e22,#d35400);">
          <h3>Total customers</h3>
          <p><?= $totalUsers ?></p>
      </div>
  </div>

  <div class="chart-container">
      <h2>💰 Revenue Trends</h2>
      <canvas id="revenueChart" style="max-width:100%; height:300px;"></canvas>
  </div>

  <!-- Dynamic Users/Drivers Section -->
  <?php if(!empty($list)): ?>
  <div style="margin-top:40px;">
      <h2>📋 <?= $title ?></h2>
      <a href="admin_dashboard.php" style="color:#3498db; text-decoration:none;">← Back to Dashboard</a>
      <table class="dynamic-table">
          <thead>
            <tr>
              <?php if($_GET['section']==='drivers'): ?>
                <th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Joined</th>
              <?php else: ?>
                <th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Joined</th>
              <?php endif; ?>
            </tr>
          </thead>
          <tbody>
            <?php foreach($list as $row): ?>
              <tr>
                <?php if($_GET['section']==='drivers'): ?>
                  <td><?= htmlspecialchars($row['user_id']) ?></td>
                  <td><?= htmlspecialchars($row['name']) ?></td>
                  <td><?= htmlspecialchars($row['email']) ?></td>
                  <td><?= htmlspecialchars($row['phone'] ?: '—') ?></td>
                  <td><?= date('M j, Y', strtotime($row['created_at'])) ?></td>
                <?php else: ?>
                  <td><?= htmlspecialchars($row['user_id']) ?></td>
                  <td><?= htmlspecialchars($row['name']) ?></td>
                  <td><?= htmlspecialchars($row['email']) ?></td>
                  <td><?= htmlspecialchars($row['role']) ?></td>
                  <td><?= date('M j, Y', strtotime($row['created_at'])) ?></td>
                <?php endif; ?>
              </tr>
            <?php endforeach; ?>
          </tbody>
      </table>
  </div>
  <?php elseif(isset($_GET['section'])): ?>
    <p style="margin-top:20px;">No <?= strtolower($title) ?> found.</p>
  <?php endif; ?>

</div>

<script>
function toggleDark(){ document.body.classList.toggle('dark'); }
const ctx = document.getElementById('revenueChart').getContext('2d');
new Chart(ctx,{type:'line',data:{labels:["Mon","Tue","Wed","Thu","Fri","Sat","Sun"],datasets:[{label:"Revenue (Ksh)",data:[2000,4000,3500,5000,6000,7000,8000],borderColor:"#3498db",backgroundColor:"rgba(52,152,219,0.2)",borderWidth:2,tension:0.3,fill:true,pointBackgroundColor:"#2980b9",pointRadius:4} ]},options:{responsive:true,scales:{y:{beginAtZero:true}}}});
</script>
</body>
</html>
