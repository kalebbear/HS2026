<?php
require_once 'check_admin.php';
require_once '../db_config.php';

// 只有管理员可以编辑新闻
checkEditPermission();

// 获取新闻ID
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
    header('Location: news_list.php');
    exit;
}

// 获取新闻详情
$stmt = $pdo->prepare("SELECT * FROM news WHERE id = :id");
$stmt->execute([':id' => $id]);
$news = $stmt->fetch();

if (!$news) {
    header('Location: news_list.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $summary = trim($_POST['summary'] ?? '');
    $content = $_POST['content'] ?? '';
    $category = trim($_POST['category'] ?? '');
    $author = trim($_POST['author'] ?? '管理员');
    $status = intval($_POST['status'] ?? 1);
    
    if (empty($title)) {
        $error = '请输入新闻标题';
    } elseif (empty($content)) {
        $error = '请输入新闻内容';
    } else {
        try {
            $sql = "UPDATE news SET 
                    title = :title, 
                    summary = :summary, 
                    content = :content, 
                    category = :category, 
                    author = :author, 
                    status = :status,
                    updated_at = NOW()
                    WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':title' => $title,
                ':summary' => $summary,
                ':content' => $content,
                ':category' => $category,
                ':author' => $author,
                ':status' => $status,
                ':id' => $id
            ]);
            header('Location: news_list.php?msg=updated');
            exit;
        } catch (PDOException $e) {
            $error = '更新失败：' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>编辑新闻 - 华赛信息咨询</title>
    <!-- 引入 Quill 富文本编辑器 -->
    <link href="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.snow.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.min.js"></script>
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
        .form-container { background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; color: #333; font-size: 14px; font-weight: 500; }
        .form-group input[type="text"], .form-group select, .form-group textarea {
            width: 100%; padding: 10px 15px; border: 1px solid #ddd; border-radius: 4px; font-size: 14px;
        }
        .form-group textarea { min-height: 80px; resize: vertical; }
        .form-group input:focus, .form-group select:focus, .form-group textarea:focus {
            outline: none; border-color: #4a6fa5;
        }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .btn-group { display: flex; gap: 15px; margin-top: 30px; }
        .btn { padding: 12px 30px; border: none; border-radius: 4px; font-size: 14px; cursor: pointer; text-decoration: none; display: inline-block; }
        .btn-primary { background: #4a6fa5; color: #fff; }
        .btn-secondary { background: #95a5a6; color: #fff; }
        .btn:hover { opacity: 0.9; }
        .alert { padding: 15px; margin-bottom: 20px; border-radius: 4px; }
        .alert-error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
    </style>
</head>
<body>
    <div class="admin-container">
        <?php include 'sidebar.php'; ?>
        
        <main class="main-content">
            <div class="header">
                <h1>编辑新闻</h1>
                <div class="user-info">
                    <span>欢迎，<?php echo $_SESSION['admin_username']; ?></span>
                    <a href="logout.php" class="logout-btn">退出登录</a>
                </div>
            </div>
            
            <?php if ($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <div class="form-container">
                <form method="POST" action="">
                    <div class="form-group">
                        <label for="title">新闻标题 *</label>
                        <input type="text" id="title" name="title" required value="<?php echo htmlspecialchars($news['title']); ?>" placeholder="请输入新闻标题">
                    </div>
                    
                    <div class="form-group">
                        <label for="summary">新闻摘要</label>
                        <textarea id="summary" name="summary" placeholder="请输入新闻摘要（可选）"><?php echo htmlspecialchars($news['summary']); ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="content">新闻内容 *</label>
                        <div id="editor-container" style="height: 300px; border: 1px solid #ddd; border-radius: 4px;"></div>
                        <textarea id="content" name="content" style="display: none;"><?php echo htmlspecialchars($news['content']); ?></textarea>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="category">分类</label>
                            <select id="category" name="category">
                                <option value="公司动态" <?php echo $news['category'] === '公司动态' ? 'selected' : ''; ?>>公司动态</option>
                                <option value="行业资讯" <?php echo $news['category'] === '行业资讯' ? 'selected' : ''; ?>>行业资讯</option>
                                <option value="荣誉资质" <?php echo $news['category'] === '荣誉资质' ? 'selected' : ''; ?>>荣誉资质</option>
                                <option value="活动会议" <?php echo $news['category'] === '活动会议' ? 'selected' : ''; ?>>活动会议</option>
                                <option value="成功案例" <?php echo $news['category'] === '成功案例' ? 'selected' : ''; ?>>成功案例</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="author">作者</label>
                            <input type="text" id="author" name="author" value="<?php echo htmlspecialchars($news['author']); ?>" placeholder="请输入作者">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="status">发布状态</label>
                            <select id="status" name="status">
                                <option value="1" <?php echo $news['status'] == 1 ? 'selected' : ''; ?>>已发布</option>
                                <option value="0" <?php echo $news['status'] == 0 ? 'selected' : ''; ?>>草稿</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="btn-group">
                        <button type="submit" class="btn btn-primary">更新新闻</button>
                        <a href="news_list.php" class="btn btn-secondary">返回列表</a>
                    </div>
                </form>
            </div>
        </main>
    </div>
    
    <script>
        // 初始化 Quill 富文本编辑器
        const quill = new Quill('#editor-container', {
            theme: 'snow',
            placeholder: '请输入新闻内容...',
            modules: {
                toolbar: [
                    [{ 'header': [1, 2, 3, 4, 5, 6, false] }],
                    ['bold', 'italic', 'underline', 'strike'],
                    [{ 'color': [] }, { 'background': [] }],
                    [{ 'align': [] }],
                    ['blockquote', 'code-block'],
                    [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                    [{ 'indent': '-1'}, { 'indent': '+1' }],
                    ['link', 'image'],
                    ['clean']
                ]
            }
        });
        
        // 加载现有内容
        quill.root.innerHTML = document.getElementById('content').value;
        
        // 表单提交时同步编辑器内容到textarea
        document.querySelector('form').addEventListener('submit', function() {
            document.getElementById('content').value = quill.root.innerHTML;
        });
    </script>
</body>
</html>