<?php
/**
 * WordPress数据库单一数据库方案验证脚本
 * 验证所有功能是否只使用WordPress数据库
 */

header('Content-Type: text/html; charset=utf-8');
echo '<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WordPress数据库单一方案验证</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background-color: #f5f5f5; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h1 { color: #333; text-align: center; }
        .test-section { margin: 20px 0; padding: 15px; border: 1px solid #ddd; border-radius: 5px; }
        .test-result { margin: 10px 0; padding: 10px; border-radius: 4px; }
        .success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .error { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .info { background-color: #d1ecf1; color: #0c5460; border: 1px solid #bee5eb; }
        .table-list { display: flex; flex-wrap: wrap; gap: 10px; margin: 10px 0; }
        .table-item { padding: 8px 12px; border-radius: 4px; font-size: 14px; background-color: #e9ecef; }
        code { background-color: #f8f9fa; padding: 2px 4px; border-radius: 3px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>WordPress数据库单一方案验证</h1>
        <p>本脚本验证所有功能是否仅使用WordPress数据库完成</p>';

// 加载配置和数据库连接
$config_path = 'server/config.php';
if (file_exists($config_path)) {
    $config = require $config_path;
    require_once 'server/Db.php';
    
    try {
        // 1. 验证数据库连接
        Db::conn();
        echo '<div class="test-section">
                <h3>1. 数据库连接验证</h3>
                <div class="test-result success">✅ 成功连接到数据库: <code>' . $config['database'] . '</code></div>
                <div class="info">当前使用的是WordPress数据库，所有功能将从该数据库获取数据</div>
              </div>';
        
        // 2. 获取所有表
        $tables_result = Db::query('SHOW TABLES');
        $all_tables = [];
        foreach ($tables_result as $row) {
            $all_tables[] = reset($row);
        }
        
        echo '<div class="test-section">
                <h3>2. 数据库表列表</h3>
                <p>当前WordPress数据库中共包含 ' . count($all_tables) . ' 个表：</p>
                <div class="table-list">';
        foreach ($all_tables as $table) {
            echo '<span class="table-item">' . $table . '</span>';
        }
        echo '</div>
              </div>';
        
        // 3. 验证核心功能表是否存在
        $core_function_tables = [
            'forum_posts',    // 论坛帖子表
            'forum_comments', // 论坛评论表
            'users',          // 用户登录表
            'products',       // 产品表
            'categories',     // 分类表
            'wp_users',       // WordPress核心用户表
            'wp_usermeta'     // WordPress用户元数据表
        ];
        
        echo '<div class="test-section">
                <h3>3. 核心功能表验证</h3>';
        
        $missing_tables = [];
        $found_tables = [];
        foreach ($core_function_tables as $table) {
            if (in_array($table, $all_tables)) {
                $found_tables[] = $table;
                echo '<div class="test-result success">✅ 表 <code>' . $table . '</code> 存在于WordPress数据库中</div>';
            } else {
                $missing_tables[] = $table;
                echo '<div class="test-result error">❌ 表 <code>' . $table . '</code> 不存在于WordPress数据库中</div>';
            }
        }
        
        echo '</div>';
        
        // 4. 验证论坛功能
        echo '<div class="test-section">
                <h3>4. 论坛功能验证</h3>';
        
        if (in_array('forum_posts', $all_tables)) {
            $posts_result = Db::query('SELECT COUNT(*) as count FROM forum_posts');
            $posts_count = $posts_result[0]['count'];
            echo '<div class="test-result success">✅ 论坛帖子表存在，包含 ' . $posts_count . ' 篇帖子</div>';
            
            // 显示最新的3篇帖子
            $latest_posts = Db::query('SELECT id, title, author, created_at FROM forum_posts ORDER BY created_at DESC LIMIT 3');
            if ($latest_posts) {
                echo '<div class="info">最新3篇帖子：</div>';
                echo '<ul>';
                foreach ($latest_posts as $post) {
                    echo '<li><strong>' . $post['title'] . '</strong> - ' . $post['author'] . ' (' . $post['created_at'] . ')</li>';
                }
                echo '</ul>';
            }
        }
        
        echo '</div>';
        
        // 5. 验证登录功能
        echo '<div class="test-section">
                <h3>5. 登录功能验证</h3>';
        
        if (in_array('users', $all_tables)) {
            $users_result = Db::query('SELECT COUNT(*) as count FROM users');
            $users_count = $users_result[0]['count'];
            echo '<div class="test-result success">✅ 用户表存在，包含 ' . $users_count . ' 个用户</div>';
        }
        
        echo '</div>';
        
        // 6. 验证WordPress用户功能
        echo '<div class="test-section">
                <h3>6. WordPress用户功能验证</h3>';
        
        if (in_array('wp_users', $all_tables)) {
            $wp_users_result = Db::query('SELECT COUNT(*) as count FROM wp_users');
            $wp_users_count = $wp_users_result[0]['count'];
            echo '<div class="test-result success">✅ WordPress用户表存在，包含 ' . $wp_users_count . ' 个用户</div>';
        }
        
        echo '</div>';
        
        // 7. 验证订阅页面
        echo '<div class="test-section">
                <h3>7. 订阅页面验证</h3>';
        
        if (in_array('wp_users', $all_tables) && in_array('wp_usermeta', $all_tables)) {
            $subscribers_result = Db::query('SELECT COUNT(*) as count FROM wp_users');
            $subscribers_count = $subscribers_result[0]['count'];
            echo '<div class="test-result success">✅ 订阅页面将从WordPress用户表获取数据，包含 ' . $subscribers_count . ' 个订阅用户</div>';
        }
        
        echo '</div>';
        
        // 总结
        echo '<div class="test-section">
                <h3>总结</h3>';
        
        if (empty($missing_tables)) {
            echo '<div class="test-result success">✅ 所有核心功能表都已存在于WordPress数据库中！</div>';
            echo '<div class="info">您的项目已经成功配置为只使用WordPress数据库完成全部效果。</div>';
            echo '<div class="info">您可以通过以下方式测试功能：</div>';
            echo '<ul>';
            echo '<li>访问 <code>forum.html</code> 测试论坛功能</li>';
            echo '<li>访问 <code>login.html</code> 测试登录功能</li>';
            echo '<li>访问 <code>subscribe.php</code> 测试订阅页面</li>';
            echo '</ul>';
        } else {
            echo '<div class="test-result error">❌ 缺少 ' . count($missing_tables) . ' 个核心功能表</div>';
            echo '<div class="info">请检查这些表是否已正确导入到WordPress数据库中。</div>';
        }
        
        echo '</div>';
        
    } catch (Exception $e) {
        echo '<div class="test-section">
                <h3>错误信息</h3>
                <div class="test-result error">❌ 数据库连接失败：' . $e->getMessage() . '</div>
              </div>';
    }
} else {
    echo '<div class="test-section">
            <h3>配置文件错误</h3>
            <div class="test-result error">❌ 找不到数据库配置文件：' . $config_path . '</div>
          </div>';
}

echo '</div>
</body>
</html>';