<?php
require_once 'check_admin.php';
require_once '../db_config.php';

// 处理删除操作（仅管理员）
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    if (!isAdmin()) {
        header('Location: contact_list.php?msg=no_permission');
        exit;
    }
    $id = intval($_GET['delete']);
    try {
        $stmt = $pdo->prepare("DELETE FROM contact_messages WHERE id = ?");
        $stmt->execute([$id]);
        header('Location: contact_list.php?msg=deleted');
        exit;
    } catch (PDOException $e) {
        $error = '删除失败';
    }
}

// 处理状态更新
if (isset($_GET['mark']) && is_numeric($_GET['mark']) && isset($_GET['status'])) {
    $id = intval($_GET['mark']);
    $status = $_GET['status'];
    $allowed_status = ['unread', 'read', 'replied'];
    if (in_array($status, $allowed_status)) {
        try {
            $stmt = $pdo->prepare("UPDATE contact_messages SET status = ? WHERE id = ?");
            $stmt->execute([$status, $id]);
            header('Location: contact_list.php?msg=updated');
            exit;
        } catch (PDOException $e) {
            $error = '更新失败';
        }
    }
}

// 获取所有留言
$stmt = $pdo->query("SELECT * FROM contact_messages ORDER BY created_at DESC");
$messages = $stmt->fetchAll();

// 统计
$unread_count = count(array_filter($messages, function($m) { return $m['status'] == 'unread'; }));
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>留言管理 - 华赛信息咨询</title>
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
        .alert { padding: 15px; margin-bottom: 20px; border-radius: 4px; }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 30px; }
        .stat-card { background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .stat-card h3 { font-size: 14px; color: #999; margin-bottom: 10px; font-weight: normal; }
        .stat-card .number { font-size: 32px; font-weight: bold; color: #4a6fa5; }
        .stat-card.unread .number { color: #e74c3c; }
        .message-table { width: 100%; background: #fff; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); overflow: hidden; }
        .message-table table { width: 100%; border-collapse: collapse; }
        .message-table th, .message-table td { padding: 15px; text-align: left; border-bottom: 1px solid #eee; }
        .message-table th { background: #f8f9fa; font-weight: 600; color: #333; }
        .message-table tr:hover { background: #f8f9fa; }
        .message-table tr.unread { background: #fff3cd; }
        .status-badge { padding: 4px 10px; border-radius: 4px; font-size: 12px; }
        .status-unread { background: #fff3cd; color: #856404; }
        .status-read { background: #d1ecf1; color: #0c5460; }
        .status-replied { background: #d4edda; color: #155724; }
        .action-btns { display: flex; gap: 10px; }
        .action-btn { padding: 6px 12px; border-radius: 4px; font-size: 12px; text-decoration: none; }
        .view-btn { background: #4a6fa5; color: #fff; }
        .mark-btn { background: #6c757d; color: #fff; }
        .delete-btn { background: #e74c3c; color: #fff; }
        .message-preview { max-width: 300px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .empty-state { text-align: center; padding: 60px 20px; color: #666; }
    </style>
</head>
<body>
    <div class="admin-container">
        <?php include 'sidebar.php'; ?>
        
        <main class="main-content">
            <div class="header">
                <h1>留言管理</h1>
                <div class="user-info">
                    <span>欢迎，<?php echo $_SESSION['admin_username']; ?></span>
                    <a href="logout.php" class="logout-btn">退出登录</a>
                </div>
            </div>
            
            <?php if (isset($_GET['msg']) && $_GET['msg'] === 'deleted'): ?>
            <div class="alert alert-success">留言删除成功！</div>
            <?php elseif (isset($_GET['msg']) && $_GET['msg'] === 'updated'): ?>
            <div class="alert alert-success">状态更新成功！</div>
            <?php elseif (isset($_GET['msg']) && $_GET['msg'] === 'no_permission'): ?>
            <div class="alert alert-error">您没有权限执行此操作！</div>
            <?php endif; ?>
            
            <?php
            $read_count = count(array_filter($messages, function($m) { return $m['status'] == 'read'; }));
            $replied_count = count(array_filter($messages, function($m) { return $m['status'] == 'replied'; }));
            ?>
            
            <div class="stats-grid">
                <div class="stat-card unread">
                    <h3>未读留言</h3>
                    <div class="number"><?php echo $unread_count; ?></div>
                </div>
                <div class="stat-card">
                    <h3>已读留言</h3>
                    <div class="number"><?php echo $read_count; ?></div>
                </div>
                <div class="stat-card">
                    <h3>已回复</h3>
                    <div class="number"><?php echo $replied_count; ?></div>
                </div>
                <div class="stat-card">
                    <h3>总留言数</h3>
                    <div class="number"><?php echo count($messages); ?></div>
                </div>
            </div>
            
            <div class="message-table">
                <?php if (empty($messages)): ?>
                <div class="empty-state">
                    <p>暂无留言</p>
                </div>
                <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>姓名</th>
                            <th>邮箱</th>
                            <th>电话</th>
                            <th>留言内容</th>
                            <th>状态</th>
                            <th>提交时间</th>
                            <th>操作</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($messages as $message): ?>
                        <tr class="<?php echo $message['status'] == 'unread' ? 'unread' : ''; ?>">
                            <td><?php echo $message['id']; ?></td>
                            <td><?php echo htmlspecialchars($message['name']); ?></td>
                            <td><?php echo htmlspecialchars($message['email']); ?></td>
                            <td><?php echo htmlspecialchars($message['phone'] ?: '-'); ?></td>
                            <td class="message-preview" title="<?php echo htmlspecialchars($message['message']); ?>">
                                <?php echo htmlspecialchars(mb_substr($message['message'], 0, 30)) . (mb_strlen($message['message']) > 30 ? '...' : ''); ?>
                            </td>
                            <td>
                                <span class="status-badge status-<?php echo $message['status']; ?>">
                                    <?php 
                                    $status_text = ['unread' => '未读', 'read' => '已读', 'replied' => '已回复'];
                                    echo $status_text[$message['status']];
                                    ?>
                                </span>
                            </td>
                            <td><?php echo date('Y-m-d H:i', strtotime($message['created_at'])); ?></td>
                            <td>
                                <div class="action-btns">
                                    <a href="contact_view.php?id=<?php echo $message['id']; ?>" class="action-btn view-btn">查看</a>
                                    <?php if ($message['status'] == 'unread'): ?>
                                    <a href="?mark=<?php echo $message['id']; ?>&status=read" class="action-btn mark-btn">标记已读</a>
                                    <?php elseif ($message['status'] == 'read'): ?>
                                    <a href="?mark=<?php echo $message['id']; ?>&status=replied" class="action-btn mark-btn">标记已回复</a>
                                    <?php endif; ?>
                                    <?php if (isAdmin()): ?>
                                    <a href="?delete=<?php echo $message['id']; ?>" class="action-btn delete-btn" onclick="return confirm('确定要删除这条留言吗？')">删除</a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <?php endif; ?>
            </div>
        </main>
    </div>
</body>
</html>
