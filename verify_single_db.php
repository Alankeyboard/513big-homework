<?php
/**
 * 单一数据库方案验证脚本
 * 验证所有功能是否能在单一WordPress数据库上正常工作
 */
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

header('Content-Type: text/html; charset=utf-8');

echo '<h1>单一数据库方案验证</h1>';

// 1. 测试数据库连接
echo '<h2>1. 测试数据库连接</h2>';
try {
    $config = require 'server/config.php';
    echo '<p class="success">✓ 配置文件加载成功</p>';
    echo '<p>当前数据库: ' . $config['database'] . '</p>';
    
    require_once 'server/Db.php';
    $db = Db::conn();
    echo '<p class="success">✓ 数据库连接成功</p>';
} catch (Exception $e) {
    echo '<p class="error">✗ 数据库连接失败: ' . $e->getMessage() . '</p>';
    exit;
}

// 2. 测试WordPress用户表访问
echo '<h2>2. 测试WordPress用户表访问</h2>';
try {
    $users = Db::query("SELECT 
        u.ID as id,
        MAX(CASE WHEN um.meta_key = 'first_name' THEN um.meta_value END) as first_name,
        MAX(CASE WHEN um.meta_key = 'last_name' THEN um.meta_value END) as last_name,
        u.user_email as email
    FROM wp_users u
    LEFT JOIN wp_usermeta um ON u.ID = um.user_id
    GROUP BY u.ID, u.user_email
    ORDER BY u.ID DESC
    LIMIT 3");
    
    echo '<p class="success">✓ 成功从WordPress用户表获取数据</p>';
    echo '<h3>用户样本数据:</h3>';
    echo '<table border="1" style="border-collapse: collapse; width: 100%;">';
    echo '<tr><th>ID</th><th>First Name</th><th>Last Name</th><th>Email</th></tr>';
    
    foreach ($users as $user) {
        echo '<tr>';
        echo '<td>' . $user['id'] . '</td>';
        echo '<td>' . (empty($user['first_name']) ? 'N/A' : $user['first_name']) . '</td>';
        echo '<td>' . (empty($user['last_name']) ? 'N/A' : $user['last_name']) . '</td>';
        echo '<td>' . $user['email'] . '</td>';
        echo '</tr>';
    }
    echo '</table>';
    
} catch (Exception $e) {
    echo '<p class="error">✗ 访问WordPress用户表失败: ' . $e->getMessage() . '</p>';
}

// 3. 测试论坛功能
echo '<h2>3. 测试论坛功能</h2>';
try {
    // 检查论坛表是否存在
    $posts = Db::query("SELECT COUNT(*) as count FROM forum_posts");
    echo '<p class="success">✓ 成功访问论坛帖子表</p>';
    echo '<p>论坛帖子数量: ' . $posts[0]['count'] . '</p>';
    
    // 显示最近的帖子
    $recentPosts = Db::query("SELECT id, title, author, created_at FROM forum_posts ORDER BY created_at DESC LIMIT 3");
    if (!empty($recentPosts)) {
        echo '<h3>最近的论坛帖子:</h3>';
        echo '<table border="1" style="border-collapse: collapse; width: 100%;">';
        echo '<tr><th>ID</th><th>Title</th><th>Author</th><th>Created At</th></tr>';
        
        foreach ($recentPosts as $post) {
            echo '<tr>';
            echo '<td>' . $post['id'] . '</td>';
            echo '<td>' . $post['title'] . '</td>';
            echo '<td>' . $post['author'] . '</td>';
            echo '<td>' . $post['created_at'] . '</td>';
            echo '</tr>';
        }
        echo '</table>';
    }
    
} catch (Exception $e) {
    echo '<p class="warning">? 论坛功能测试失败: ' . $e->getMessage() . '</p>';
    echo '<p>如果是第一次运行，这可能是正常的，因为论坛表可能还没有创建。</p>';
}

// 4. 测试项目用户表
echo '<h2>4. 测试项目用户表</h2>';
try {
    $users = Db::query("SELECT COUNT(*) as count FROM users");
    echo '<p class="success">✓ 成功访问项目用户表</p>';
    echo '<p>项目用户数量: ' . $users[0]['count'] . '</p>';
} catch (Exception $e) {
    echo '<p class="warning">? 项目用户表测试失败: ' . $e->getMessage() . '</p>';
    echo '<p>如果是第一次运行，这可能是正常的，因为项目用户表可能还没有创建。</p>';
}

echo '<h2>验证完成</h2>';
echo '<p>如果所有测试都显示为绿色的✓，则单一数据库方案已经成功实施！</p>';
echo '<p>您现在可以访问以下页面测试具体功能：</p>';
echo '<ul>';
echo '<li><a href="subscribe.php">订阅页面 (subscribe.php)</a> - 测试从WordPress用户表获取用户信息</li>';
echo '<li><a href="forum.html">论坛页面 (forum.html)</a> - 测试论坛功能</li>';
echo '<li><a href="login.html">登录页面 (login.html)</a> - 测试登录功能</li>';
echo '</ul>';

// 样式
?> 
<style>
    body { font-family: Arial, sans-serif; margin: 20px; }
    h1, h2 { color: #2e7d32; }
    h3 { color: #33691e; }
    .success { color: green; font-weight: bold; }
    .error { color: red; font-weight: bold; }
    .warning { color: orange; font-weight: bold; }
    table { border-collapse: collapse; width: 100%; margin: 10px 0; }
    th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
    th { background-color: #f1f8e9; }
</style>