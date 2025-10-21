<?php
session_start();
require_once '../includes/config.php';

if (!isset($_SESSION['user'])) {
    header("Location: ../public/login.php");
    exit;
}

$user_id = $_SESSION['user']['user_id'];

// Fetch user info
$stmt = $pdo->prepare("SELECT name, email, phone, profile_pic FROM users WHERE user_id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $profile_pic = $user['profile_pic'];

    // Upload new profile picture
    if (!empty($_FILES['profile_pic']['name'])) {
        $targetDir = "../uploads/profile_pics/";
        if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);

        $fileName = time() . "_" . basename($_FILES['profile_pic']['name']);
        $targetFile = $targetDir . $fileName;

        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
        if (in_array($_FILES['profile_pic']['type'], $allowedTypes)) {
            if (move_uploaded_file($_FILES['profile_pic']['tmp_name'], $targetFile)) {
                $profile_pic = $targetFile;
            }
        }
    }

    // Update user info
    $updateStmt = $pdo->prepare("UPDATE users SET name=?, email=?, phone=?, profile_pic=? WHERE user_id=?");
    $updateStmt->execute([$name, $email, $phone, $profile_pic, $user_id]);

    $_SESSION['user']['name'] = $name;
    $_SESSION['user']['email'] = $email;
    $_SESSION['user']['phone'] = $phone;
    $_SESSION['user']['profile_pic'] = $profile_pic;

    $message = "✅ Profile updated successfully!";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Profile | Shuttle System</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
body {
    font-family: 'Segoe UI', sans-serif;
    background: #f4f6f8;
    margin: 0;
    display: flex;
    height: 100vh;
}

/* Sidebar */
.sidebar {
    width: 230px;
    background: #0056b3;
    color: white;
    padding: 20px;
    display: flex;
    flex-direction: column;
    align-items: start;
    box-shadow: 2px 0 10px rgba(0,0,0,0.2);
}
.sidebar h2 {
    color: white;
    margin-bottom: 30px;
}
.sidebar a {
    color: #fff;
    text-decoration: none;
    display: block;
    margin: 10px 0;
    padding: 10px 15px;
    border-radius: 8px;
    transition: background 0.3s;
}
.sidebar a:hover {
    background: rgba(255,255,255,0.2);
}

/* Main container */
.container {
    flex: 1;
    display: flex;
    justify-content: center;
    align-items: flex-start;
    padding: 50px;
}
.card {
    width: 100%;
    max-width: 600px;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    padding: 30px 40px;
    animation: fadeIn 0.5s ease;
}
.card h2 {
    text-align: center;
    margin-top: 0;
    color: #007bff;
}
label {
    display: block;
    font-weight: 600;
    margin-top: 15px;
    color: #333;
}
input[type="text"], input[type="email"], input[type="file"] {
    width: 100%;
    padding: 12px;
    border: 1px solid #ccc;
    border-radius: 8px;
    margin-top: 5px;
    font-size: 15px;
}
button {
    margin-top: 25px;
    width: 100%;
    padding: 12px;
    border: none;
    border-radius: 50px;
    background: #ff6b00;
    color: white;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
    transition: background 0.3s, transform 0.2s;
}
button:hover {
    background: #e65c00;
    transform: translateY(-2px);
}
.success {
    background: #d4edda;
    color: #155724;
    padding: 10px;
    border-radius: 6px;
    text-align: center;
}
.profile-pic {
    text-align: center;
    margin-top: 10px;
}
.profile-pic img {
    border-radius: 50%;
    width: 100px;
    height: 100px;
    object-fit: cover;
    border: 3px solid #007bff;
}
footer {
    text-align: center;
    margin-top: 20px;
    color: #666;
    font-size: 14px;
}
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(15px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>
</head>
<body>

<div class="sidebar">
    <h2><i class="fa-solid fa-user"></i> User Panel</h2>
    <a href="users_dashboard.php"><i class="fa-solid fa-house"></i> Dashboard</a>
    <a href="booking.php"><i class="fa-solid fa-ticket"></i> Book Shuttle</a>
    <a href="view_bookings.php"><i class="fa-solid fa-list"></i> My Bookings</a>
    <a href="edit-profile.php"><i class="fa-solid fa-pen-to-square"></i> Edit Profile</a>
    <a href="../public/logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
</div>

<div class="container">
    <div class="card">
        <h2>Edit Profile</h2>

        <?php if (!empty($message)): ?>
            <p class="success"><?php echo htmlspecialchars($message); ?></p>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
            <div class="profile-pic">
                <img id="previewImage" src="<?php echo htmlspecialchars($user['profile_pic'] ?: '../images/default-user.png'); ?>" alt="Profile Picture">
            </div>

            <label>Name</label>
            <input type="text" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" required>

            <label>Email</label>
            <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>

            <label>Phone</label>
            <input type="text" name="phone" value="<?php echo htmlspecialchars($user['phone']); ?>">

            <label>Change Profile Picture</label>
            <input type="file" name="profile_pic" accept="image/*" onchange="previewFile(event)">

            <button type="submit"><i class="fa-solid fa-save"></i> Update Profile</button>
        </form>

        <footer>© <?= date('Y') ?> Online Shuttle Booking System</footer>
    </div>
</div>

<script>
function previewFile(event) {
    const reader = new FileReader();
    reader.onload = function(){
        const output = document.getElementById('previewImage');
        output.src = reader.result;
    };
    reader.readAsDataURL(event.target.files[0]);
}
</script>

</body>
</html>
