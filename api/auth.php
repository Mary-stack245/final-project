<?php
require_once __DIR__ . '/../includes/config.php';
$action = $_GET['action'] ?? ($_POST['action'] ?? null);
header('Content-Type: application/json');
if($action==='logout'){
session_destroy();
if(isset($_GET['return'])) header('Location: '.$_GET['return']); else header('Location:/');
exit;
}
if($_SERVER['REQUEST_METHOD']==='POST' && $action==='login'){
$email = $_POST['email']; $pass = $_POST['password'];
$stmt = $pdo->prepare('SELECT * FROM users WHERE email=?'); $stmt->execute([$email]); $u = $stmt->fetch();
if($u && password_verify($pass, $u['password_hash'])){ unset($u['password_hash']); $_SESSION['user']=$u; echo json_encode(['success'=>true]); }
else echo json_encode(['success'=>false,'msg'=>'invalid']);
exit;
}