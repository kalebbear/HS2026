<?php
require_once 'check_admin.php';
require_once '../db_config.php';

// 只有管理员可以访问此页面
checkEditPermission();

// 处理删除操作
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = intval($_GET['delete']);
    // 不能删除自己
    if ($id == $_SESSION['admin_user_id']) {
        $error = '不能删除当前登录账号';
    } else {
        try {
            $stmt = $pdo->prepare("DELETE FROM admin_users WHERE id = ?");
            $stmt->execute([$id]);
            header('Location: user_list.php?msg=deleted');
            exit;
        } catch (PDOException $e) {
            $error = '删除失败';
        }
    }
}

// 处理状态切换
if (isset($_GET['toggle']) && is_numeric($_GET['toggle'])) {
    $id = intval($_GET['toggle']);
    if ($id == $_SESSION['admin_user_id']) {
        $error = '不能禁用自己';
    } else {
        try {
            $stmt = $pdo->prepare("UPDATE admin_users SET status = IF(status = 1, 0, 1) WHERE id = ?");
            $stmt->execute([$id]);
            header('Location: user_list.php?msg=updated');
            exit;
        } catch (PDOException $e) {
            $error = '操作失败';
        }
    }
}

// 获取所有用户
$users = $pdo->query("SELECT * FROM admin_users ORDER BY created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>用户管理 - 华赛信息咨询</title>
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
        .add-btn { padding: 10px 20px; background: #27ae60; color: #fff; text-decoration: none; border-radius: 4px; font-size: 14px; }
        .alert { padding: 15px; margin-bottom: 20px; border-radius: 4px; }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert-error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .user-table { width: 100%; background: #fff; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); overflow: hidden; }
        .user-table table { width: 100%; border-collapse: collapse; }
        .user-table th, .user-table td { padding: 15px; text-align: left; border-bottom: 1px solid #eee; }
        .user-table th { background: #f8f9fa; font-weight: 600; color: #333; }
        .user-table tr:hover { background: #f8f9fa; }
        .role-badge { padding: 4px 10px; border-radius: 4px; font-size: 12px; }
        .role-admin { background: #d4edda; color: #155724; }
        .role-user { background: #e2e3e5; color: #383d41; }
        .status-badge { padding: 4px 10px; border-radius: 4px; font-size: 12px; }
        .status-active { background: #d4edda; color: #155724; }
        .status-inactive { background: #f8d7da; color: #721c24; }
        .action-btns { display: flex; gap: 10px; }
        .action-btn { padding: 6px 12px; border-radius: 4px; font-size: 12px; text-decoration: none; }
        .edit-btn { background: #4a6fa5; color: #fff; }
        .toggle-btn { background: #6c757d; color: #fff; }
        .delete-btn { background: #e74c3c; color: #fff; }
        .current-user { background: #fff3cd !important; }
    </style>
</head>
<body>
    <div class="admin-container">
        <?php include 'sidebar.php'; ?>
        
        <main class="main-content">
            <div class="header">
                <h1>用户管理</h1>
                <div class="user-info">
                    <span>欢迎，<?php echo $_SESSION['admin_username']; ?> (<?php echo $_SESSION['admin_role'] === 'admin' ? '管理员' : '普通用户'; ?>)</span>
                    <a href="logout.php" class="logout-btn">退出登录</a>
                </div>
            </div>
            
            <?php if (isset($_GET['msg']) && $_GET['msg'] === 'deleted'): ?>
            <div class="alert alert-success">用户删除成功！</div>
            <?php elseif (isset($_GET['msg']) && $_GET['msg'] === 'updated'): ?>
            <div class="alert alert-success">状态更新成功！</div>
            <?php elseif (isset($_GET['msg']) && $_GET['msg'] === 'added'): ?>
            <div class="alert alert-success">用户添加成功！</div>
            <?php elseif (isset($error)): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <div style="margin-bottom: 20px;">
                <a href="user_add.php" class="add-btn">+ 添加用户</a>
            </div>
            
            <div class="user-table">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>用户名</th>
                            <th>角色</th>
                            <th>状态</th>
                            <th>创建时间</th>
                            <th>操作</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                        <tr class="<?php echo $user['id'] == $_SESSION['admin_user_id'] ? 'current-user' : ''; ?>">
                            <td><?php echo $user['id']; ?></td>
                            <td><?php echo htmlspecialchars($user['username']); ?> <?php if($user['id'] == $_SESSION['admin_user_id']) echo '<span style="color: #856404; font-size: 12px;">(当前用户)</span>'; ?></td>
                            <td>
                                <span class="role-badge <?php echo $user['role'] === 'admin' ? 'role-admin' : 'role-user'; ?>">
                                    <?php echo $user['role'] === 'admin' ? '管理员' : '普通用户'; ?>
                                </span>
                            </td>
                            <td>
                                <span class="status-badge <?php echo $user['status'] ? 'status-active' : 'status-inactive'; ?>">
                                    <?php echo $user['status'] ? '启用' : '禁用'; ?>
                                </span>
                            </td>
                            <td><?php echo date('Y-m-d H:i', strtotime($user['created_at'])); ?></td>
                            <td>
                                <div class="action-btns">
                                    <a href="user_edit.php?id=<?php echo $user['id']; ?>" class="action-btn edit-btn">编辑</a>
                                    <?php if ($user['id'] != $_SESSION['admin_user_id']): ?>
                                    <a href="?toggle=<?php echo $user['id']; ?>" class="action-btn toggle-btn"><?php echo $user['status'] ? '禁用' : '启用'; ?></a>
                                    <a href="?delete=<?php echo $user['id']; ?>" class="action-btn delete-btn" onclick="return confirm('确定要删除此用户吗？')">删除</a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>
