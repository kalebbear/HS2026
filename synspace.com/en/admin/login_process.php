<?php
session_start();
require_once '../db_config.php';

// 获取登录信息
$username = isset($_POST['username']) ? trim($_POST['username']) : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';

// 从数据库验证用户
$stmt = $pdo->prepare("SELECT * FROM admin_users WHERE username = ? AND status = 1");
$stmt->execute([$username]);
$user = $stmt->fetch();

if ($user && password_verify($password, $user['password'])) {
    $_SESSION['admin_logged_in'] = true;
    $_SESSION['admin_username'] = $user['username'];
    $_SESSION['admin_role'] = $user['role'];
    $_SESSION['admin_user_id'] = $user['id'];
    header('Location: index.php');
    exit;
} else {
    $error = urlencode('用户名或密码错误');
    header('Location: login.php?error=' . $error);
    exit;
}
?>
