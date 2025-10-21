<?php
session_start();
$_SESSION['user'] = [
    'id' => 1,
    'name' => 'Test User',
    'email' => 'test@example.com',
    'role' => 'user'
];
header('Location: /users/test-dashboard.php');
exit;
?>