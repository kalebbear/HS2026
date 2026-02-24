<?php
require_once 'check_admin.php';
require_once '../db_config.php';

// 获取留言ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: contact_list.php');
    exit;
}

$id = intval($_GET['id']);

// 获取留言详情
$stmt = $pdo->prepare("SELECT * FROM contact_messages WHERE id = ?");
$stmt->execute([$id]);
$message = $stmt->fetch();

if (!$message) {
    header('Location: contact_list.php');
    exit;
}

// 自动标记为已读
if ($message['status'] == 'unread') {
    $stmt = $pdo->prepare("UPDATE contact_messages SET status = 'read' WHERE id = ?");
    $stmt->execute([$id]);
    $message['status'] = 'read';
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>查看留言 - 华赛信息咨询</title>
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
        .back-btn { padding: 8px 16px; background: #6c757d; color: #fff; text-decoration: none; border-radius: 4px; font-size: 14px; margin-right: 10px; }
        .message-card { background: #fff; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); padding: 30px; }
        .message-header { border-bottom: 1px solid #eee; padding-bottom: 20px; margin-bottom: 20px; }
        .message-header h2 { font-size: 20px; margin-bottom: 20px; color: #333; }
        .info-row { display: flex; margin-bottom: 15px; }
        .info-label { width: 100px; color: #666; font-weight: 500; }
        .info-value { flex: 1; color: #333; }
        .status-badge { padding: 4px 10px; border-radius: 4px; font-size: 12px; }
        .status-unread { background: #fff3cd; color: #856404; }
        .status-read { background: #d1ecf1; color: #0c5460; }
        .status-replied { background: #d4edda; color: #155724; }
        .message-content { background: #f8f9fa; padding: 20px; border-radius: 8px; margin-top: 20px; }
        .message-content h3 { font-size: 16px; margin-bottom: 15px; color: #333; }
        .message-content p { line-height: 1.8; color: #555; white-space: pre-wrap; }
        .actions { margin-top: 30px; display: flex; gap: 15px; }
        .btn { padding: 10px 20px; border-radius: 4px; font-size: 14px; text-decoration: none; border: none; cursor: pointer; }
        .btn-back { background: #6c757d; color: #fff; }
        .btn-mark { background: #4a6fa5; color: #fff; }
        .btn-delete { background: #e74c3c; color: #fff; }
    </style>
</head>
<body>
    <div class="admin-container">
        <?php include 'sidebar.php'; ?>
        
        <main class="main-content">
            <div class="header">
                <h1>查看留言详情</h1>
                <div class="user-info">
                    <a href="contact_list.php" class="back-btn">← 返回列表</a>
                    <span>欢迎，<?php echo $_SESSION['admin_username']; ?></span>
                    <a href="logout.php" class="logout-btn">退出登录</a>
                </div>
            </div>
            
            <div class="message-card">
                <div class="message-header">
                    <h2>留言 #<?php echo $message['id']; ?></h2>
                    <div class="info-row">
                        <div class="info-label">状态：</div>
                        <div class="info-value">
                            <span class="status-badge status-<?php echo $message['status']; ?>">
                                <?php 
                                $status_text = ['unread' => '未读', 'read' => '已读', 'replied' => '已回复'];
                                echo $status_text[$message['status']];
                                ?>
                            </span>
                        </div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">姓名：</div>
                        <div class="info-value"><?php echo htmlspecialchars($message['name']); ?></div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">邮箱：</div>
                        <div class="info-value"><?php echo htmlspecialchars($message['email']); ?></div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">电话：</div>
                        <div class="info-value"><?php echo htmlspecialchars($message['phone'] ?: '-'); ?></div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">提交时间：</div>
                        <div class="info-value"><?php echo date('Y-m-d H:i:s', strtotime($message['created_at'])); ?></div>
                    </div>
                </div>
                
                <div class="message-content">
                    <h3>留言内容</h3>
                    <p><?php echo nl2br(htmlspecialchars($message['message'])); ?></p>
                </div>
                
                <div class="actions">
                    <a href="contact_list.php" class="btn btn-back">返回列表</a>
                    <?php if ($message['status'] == 'read'): ?>
                    <a href="contact_list.php?mark=<?php echo $message['id']; ?>&status=replied" class="btn btn-mark">标记为已回复</a>
                    <?php endif; ?>
                    <?php if (isAdmin()): ?>
                    <a href="contact_list.php?delete=<?php echo $message['id']; ?>" class="btn btn-delete" onclick="return confirm('确定要删除这条留言吗？')">删除留言</a>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
