<?php
session_start();
require_once __DIR__ . '/../includes/config.php';

// ✅ Ensure admin is logged in
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

// ✅ Get schedule ID from URL
$schedule_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($schedule_id <= 0) {
    die("Invalid Schedule ID.");
}

// ✅ Optional: Check if schedule exists before deleting
$stmt = $pdo->prepare("SELECT * FROM schedules WHERE schedule_id = ?");
$stmt->execute([$schedule_id]);
$schedule = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$schedule) {
    die("Schedule not found.");
}

// ✅ Delete schedule
$delete = $pdo->prepare("DELETE FROM schedules WHERE schedule_id = ?");
$delete->execute([$schedule_id]);

// ✅ Redirect back to schedules page with a message
header("Location: schedules.php?deleted=1");
exit;
