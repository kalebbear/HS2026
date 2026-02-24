<?php
require_once 'check_admin.php';
require_once '../db_config.php';

// 获取新闻列表
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$itemsPerPage = 10;
$offset = ($page - 1) * $itemsPerPage;

// 获取总记录数
$totalItems = $pdo->query("SELECT COUNT(*) FROM news")->fetchColumn();
$totalPages = ceil($totalItems / $itemsPerPage);

// 获取新闻列表
$news = $pdo->query("SELECT id, title, category, author, views, status, published_at FROM news ORDER BY id DESC LIMIT $offset, $itemsPerPage")->fetchAll();
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>新闻管理 - 华赛信息咨询</title>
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
        .news-table { width: 100%; background: #fff; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); overflow: hidden; }
        .news-table table { width: 100%; border-collapse: collapse; }
        .news-table th, .news-table td { padding: 15px; text-align: left; border-bottom: 1px solid #eee; }
        .news-table th { background: #f8f9fa; font-weight: 600; color: #333; }
        .news-table tr:hover { background: #f8f9fa; }
        .status-badge { padding: 4px 10px; border-radius: 4px; font-size: 12px; }
        .status-published { background: #d4edda; color: #155724; }
        .status-draft { background: #f8d7da; color: #721c24; }
        .action-btns { display: flex; gap: 10px; }
        .action-btn { padding: 6px 12px; border-radius: 4px; font-size: 12px; text-decoration: none; }
        .edit-btn { background: #4a6fa5; color: #fff; }
        .delete-btn { background: #e74c3c; color: #fff; }
        .pagination { display: flex; justify-content: center; gap: 10px; margin-top: 30px; }
        .pagination a, .pagination span { padding: 8px 12px; border: 1px solid #ddd; border-radius: 4px; text-decoration: none; color: #333; background: #fff; }
        .pagination .current { background: #4a6fa5; color: #fff; border-color: #4a6fa5; }
        .alert { padding: 15px; margin-bottom: 20px; border-radius: 4px; }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
    </style>
</head>
<body>
    <div class="admin-container">
        <?php include 'sidebar.php'; ?>
        
        <main class="main-content">
            <div class="header">
                <h1>新闻管理</h1>
                <div class="user-info">
                    <span>欢迎，<?php echo $_SESSION['admin_username']; ?></span>
                    <a href="logout.php" class="logout-btn">退出登录</a>
                </div>
            </div>
            
            <?php if (isset($_GET['msg']) && $_GET['msg'] === 'deleted'): ?>
            <div class="alert alert-success">新闻删除成功！</div>
            <?php elseif (isset($_GET['msg']) && $_GET['msg'] === 'added'): ?>
            <div class="alert alert-success">新闻添加成功！</div>
            <?php elseif (isset($_GET['msg']) && $_GET['msg'] === 'updated'): ?>
            <div class="alert alert-success">新闻更新成功！</div>
            <?php endif; ?>
            
            <?php if (isAdmin()): ?>
            <div style="margin-bottom: 20px;">
                <a href="news_add.php" class="add-btn">+ 添加新闻</a>
            </div>
            <?php endif; ?>
            
            <div class="news-table">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>标题</th>
                            <th>分类</th>
                            <th>作者</th>
                            <th>浏览</th>
                            <th>状态</th>
                            <th>发布时间</th>
                            <th>操作</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($news as $item): ?>
                        <tr>
                            <td><?php echo $item['id']; ?></td>
                            <td><?php echo htmlspecialchars($item['title']); ?></td>
                            <td><?php echo htmlspecialchars($item['category']); ?></td>
                            <td><?php echo htmlspecialchars($item['author']); ?></td>
                            <td><?php echo $item['views']; ?></td>
                            <td>
                                <span class="status-badge <?php echo $item['status'] == 1 ? 'status-published' : 'status-draft'; ?>">
                                    <?php echo $item['status'] == 1 ? '已发布' : '草稿'; ?>
                                </span>
                            </td>
                            <td><?php echo $item['published_at']; ?></td>
                            <td>
                                <div class="action-btns">
                                    <?php if (isAdmin()): ?>
                                    <a href="news_edit.php?id=<?php echo $item['id']; ?>" class="action-btn edit-btn">编辑</a>
                                    <a href="news_delete.php?id=<?php echo $item['id']; ?>" class="action-btn delete-btn" onclick="return confirm('确定要删除这条新闻吗？')">删除</a>
                                    <?php else: ?>
                                    <span style="color: #999; font-size: 12px;">无权限</span>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <?php if ($totalPages > 1): ?>
            <div class="pagination">
                <?php if ($page > 1): ?>
                <a href="?page=<?php echo $page - 1; ?>">上一页</a>
                <?php endif; ?>
                
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <?php if ($i == $page): ?>
                    <span class="current"><?php echo $i; ?></span>
                    <?php else: ?>
                    <a href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                    <?php endif; ?>
                <?php endfor; ?>
                
                <?php if ($page < $totalPages): ?>
                <a href="?page=<?php echo $page + 1; ?>">下一页</a>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </main>
    </div>
</body>
</html>