<?php
require_once 'check_admin.php';
require_once '../db_config.php';

// 只有管理员可以访问此页面
checkEditPermission();

// 获取用户ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: user_list.php');
    exit;
}

$id = intval($_GET['id']);

// 获取用户信息
$stmt = $pdo->prepare("SELECT * FROM admin_users WHERE id = ?");
$stmt->execute([$id]);
$user = $stmt->fetch();

if (!$user) {
    header('Location: user_list.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $role = $_POST['role'];
    
    // 验证
    if (empty($username)) {
        $error = '用户名不能为空';
    } else {
        // 检查用户名是否已被其他用户使用
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM admin_users WHERE username = ? AND id != ?");
        $stmt->execute([$username, $id]);
        if ($stmt->fetchColumn() > 0) {
            $error = '用户名已存在';
        } else {
            // 更新用户
            if (!empty($password)) {
                if (strlen($password) < 6) {
                    $error = '密码长度至少6位';
                } else {
                    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                    $stmt = $pdo->prepare("UPDATE admin_users SET username = ?, password = ?, role = ? WHERE id = ?");
                    try {
                        $stmt->execute([$username, $hashedPassword, $role, $id]);
                        header('Location: user_list.php?msg=updated');
                        exit;
                    } catch (PDOException $e) {
                        $error = '更新用户失败';
                    }
                }
            } else {
                $stmt = $pdo->prepare("UPDATE admin_users SET username = ?, role = ? WHERE id = ?");
                try {
                    $stmt->execute([$username, $role, $id]);
                    header('Location: user_list.php?msg=updated');
                    exit;
                } catch (PDOException $e) {
                    $error = '更新用户失败';
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>编辑用户 - 华赛信息咨询</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif; background: #f5f5f5; }
        .admin-container { display: flex; min-height: 100vh; }
        .sidebar { width: 250px; background: #2c3e50; color: #fff; position: fixed; height: 100vh; overflow-y: auto; }
        .sidebar-header { padding: 20px; background: #243342; border-bottom: 1px solid #34495e; }
        .sidebar-header h2 { font-size: 18px; font-weight: 500; }
        .sidebar-header p { font-size: 12px; color: #95a5a6; margin-top: 5px; }
        .sidebar-menu { padding: 20px 0; }
        .menu-item { display: block; padding: 15px 20px; color: #ecf0f1; text-decoration: none; transition: background 0.3s; border-left: 3px solid transparent; }
        .menu-item:hover, .menu-item.active { background: #34495e; border-left-color: #4a6fa5; }
        .main-content { flex: 1; margin-left: 250px; padding: 30px; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; padding-bottom: 20px; border-bottom: 1px solid #ddd; }
        .header h1 { font-size: 24px; color: #333; }
        .user-info { display: flex; align-items: center; gap: 15px; }
        .user-info span { color: #666; }
        .logout-btn { padding: 8px 16px; background: #e74c3c; color: #fff; text-decoration: none; border-radius: 4px; font-size: 14px; }
        .back-btn { padding: 8px 16px; background: #6c757d; color: #fff; text-decoration: none; border-radius: 4px; font-size: 14px; }
        .form-container { background: #fff; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); padding: 30px; max-width: 600px; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; color: #333; font-weight: 500; }
        .form-group input, .form-group select { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; font-size: 14px; }
        .form-group input:focus, .form-group select:focus { outline: none; border-color: #4a6fa5; }
        .submit-btn { padding: 12px 30px; background: #4a6fa5; color: #fff; border: none; border-radius: 4px; font-size: 14px; cursor: pointer; }
        .submit-btn:hover { background: #3d5d8a; }
        .alert { padding: 15px; margin-bottom: 20px; border-radius: 4px; }
        .alert-error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .hint { font-size: 12px; color: #666; margin-top: 5px; }
    </style>
</head>
<body>
    <div class="admin-container">
        <?php include 'sidebar.php'; ?>
        
        <main class="main-content">
            <div class="header">
                <h1>编辑用户</h1>
                <div class="user-info">
                    <a href="user_list.php" class="back-btn">← 返回列表</a>
                    <span>欢迎，<?php echo $_SESSION['admin_username']; ?></span>
                    <a href="logout.php" class="logout-btn">退出登录</a>
                </div>
            </div>
            
            <?php if ($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <div class="form-container">
                <form method="post">
                    <div class="form-group">
                        <label>用户名 *</label>
                        <input type="text" name="username" required value="<?php echo htmlspecialchars($user['username']); ?>" placeholder="请输入用户名">
                    </div>
                    <div class="form-group">
                        <label>密码</label>
                        <input type="password" name="password" placeholder="不修改请留空（至少6位）">
                        <p class="hint">不修改密码请留空</p>
                    </div>
                    <div class="form-group">
                        <label>角色 *</label>
                        <select name="role" required>
                            <option value="user" <?php echo $user['role'] === 'user' ? 'selected' : ''; ?>>普通用户（只能查看）</option>
                            <option value="admin" <?php echo $user['role'] === 'admin' ? 'selected' : ''; ?>>管理员（可以增删改）</option>
                        </select>
                    </div>
                    <button type="submit" class="submit-btn">保存修改</button>
                </form>
            </div>
        </main>
    </div>
</body>
</html>
