<?php
// 获取当前页面文件名
$current_page = basename($_SERVER['PHP_SELF']);

// 判断当前菜单项是否激活
function isActive($page) {
    global $current_page;
    return $current_page === $page ? 'active' : '';
}
?>
<aside class="sidebar">
    <div class="sidebar-header">
        <h2>华赛信息咨询</h2>
        <p>后台管理系统</p>
    </div>
    <nav class="sidebar-menu">
        <a href="index.php" class="menu-item <?php echo isActive('index.php'); ?>">📊 控制台</a>
        <a href="news_list.php" class="menu-item <?php echo isActive('news_list.php'); ?>">📰 新闻管理</a>
        <a href="contact_list.php" class="menu-item <?php echo isActive('contact_list.php') || isActive('contact_view.php') ? 'active' : ''; ?>">📧 留言管理</a>
        <?php if (isAdmin()): ?>
        <a href="user_list.php" class="menu-item <?php echo isActive('user_list.php') || isActive('user_add.php') || isActive('user_edit.php') ? 'active' : ''; ?>">👤 用户管理</a>
        <?php endif; ?>
    </nav>
</aside>
