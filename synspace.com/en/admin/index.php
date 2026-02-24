<?php
require_once 'check_admin.php';
require_once '../db_config.php';

// 获取统计数据
$totalNews = $pdo->query("SELECT COUNT(*) FROM news WHERE status = 1")->fetchColumn();
$totalViews = $pdo->query("SELECT SUM(views) FROM news")->fetchColumn();
$latestNews = $pdo->query("SELECT COUNT(*) FROM news WHERE status = 1 AND published_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)")->fetchColumn();
$unreadMessages = $pdo->query("SELECT COUNT(*) FROM contact_messages WHERE status = 'unread'")->fetchColumn();
$totalMessages = $pdo->query("SELECT COUNT(*) FROM contact_messages")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>后台管理 - 华赛信息咨询</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            background: #f5f5f5;
        }
        .admin-container {
            display: flex;
            min-height: 100vh;
        }
        .sidebar {
            width: 250px;
            background: #2c3e50;
            color: #fff;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
        }
        .sidebar-header {
            padding: 20px;
            background: #243342;
            border-bottom: 1px solid #34495e;
        }
        .sidebar-header h2 {
            font-size: 18px;
            font-weight: 500;
        }
        .sidebar-header p {
            font-size: 12px;
            color: #95a5a6;
            margin-top: 5px;
        }
        .sidebar-menu {
            padding: 20px 0;
        }
        .menu-item {
            display: block;
            padding: 15px 20px;
            color: #ecf0f1;
            text-decoration: none;
            transition: background 0.3s;
            border-left: 3px solid transparent;
        }
        .menu-item:hover,
        .menu-item.active {
            background: #34495e;
            border-left-color: #4a6fa5;
        }
        .menu-item i {
            margin-right: 10px;
            width: 20px;
            display: inline-block;
        }
        .main-content {
            flex: 1;
            margin-left: 250px;
            padding: 30px;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid #ddd;
        }
        .header h1 {
            font-size: 24px;
            color: #333;
        }
        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .user-info span {
            color: #666;
        }
        .logout-btn {
            padding: 8px 16px;
            background: #e74c3c;
            color: #fff;
            text-decoration: none;
            border-radius: 4px;
            font-size: 14px;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: #fff;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .stat-card h3 {
            font-size: 14px;
            color: #999;
            margin-bottom: 10px;
            font-weight: normal;
        }
        .stat-card .number {
            font-size: 36px;
            font-weight: bold;
            color: #4a6fa5;
        }
        .quick-actions {
            background: #fff;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .quick-actions h2 {
            font-size: 18px;
            margin-bottom: 20px;
            color: #333;
        }
        .action-buttons {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }
        .action-btn {
            padding: 12px 24px;
            background: #4a6fa5;
            color: #fff;
            text-decoration: none;
            border-radius: 6px;
            font-size: 14px;
            transition: background 0.3s;
        }
        .action-btn:hover {
            background: #3d5d8a;
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <?php include 'sidebar.php'; ?>
        
        <main class="main-content">
            <div class="header">
                <h1>控制台</h1>
                <div class="user-info">
                    <span>欢迎，<?php echo $_SESSION['admin_username']; ?></span>
                    <a href="logout.php" class="logout-btn">退出登录</a>
                </div>
            </div>
            
            <div class="stats-grid">
                <div class="stat-card">
                    <h3>已发布新闻</h3>
                    <div class="number"><?php echo $totalNews; ?></div>
                </div>
                <div class="stat-card">
                    <h3>总浏览量</h3>
                    <div class="number"><?php echo $totalViews ?: 0; ?></div>
                </div>
                <div class="stat-card">
                    <h3>近7天新增</h3>
                    <div class="number"><?php echo $latestNews; ?></div>
                </div>
                <div class="stat-card">
                    <h3>未读留言</h3>
                    <div class="number" style="color: <?php echo $unreadMessages > 0 ? '#e74c3c' : '#4a6fa5'; ?>"><?php echo $unreadMessages; ?></div>
                </div>
                <div class="stat-card">
                    <h3>总留言数</h3>
                    <div class="number"><?php echo $totalMessages; ?></div>
                </div>
            </div>
            
            <div class="quick-actions">
                <h2>快捷操作</h2>
                <div class="action-buttons">
                    <a href="news_add.php" class="action-btn">添加新闻</a>
                    <a href="news_list.php" class="action-btn">管理新闻</a>
                    <a href="contact_list.php" class="action-btn">留言管理<?php if($unreadMessages > 0) echo ' ('.$unreadMessages.')'; ?></a>
                    <a href="../news.php" target="_blank" class="action-btn">查看前台</a>
                </div>
            </div>
        </main>
    </div>
</body>
</html>