<?php
// 验证论坛修复的脚本
$forum_html_file = 'forum.html';
$forum_app_file = 'forum_app.js';

// 检查文件是否存在
echo "=== 论坛修复验证 ===\n";

echo "1. 检查文件存在性:\n";
$html_exists = file_exists($forum_html_file);
$app_exists = file_exists($forum_app_file);

echo "   forum.html: " . ($html_exists ? "✓ 存在" : "✗ 不存在") . "\n";
echo "   forum_app.js: " . ($app_exists ? "✓ 存在" : "✗ 不存在") . "\n";

// 检查forum.html的脚本引用
if ($html_exists) {
    echo "\n2. 检查forum.html的脚本引用:\n";
    $html_content = file_get_contents($forum_html_file);
    $has_forum_app_ref = strpos($html_content, '<script src="forum_app.js"></script>') !== false;
    $has_old_app_ref = strpos($html_content, '<script src="app.js"></script>') !== false;
    
    echo "   引用forum_app.js: " . ($has_forum_app_ref ? "✓ 是" : "✗ 否") . "\n";
    echo "   引用旧版app.js: " . ($has_old_app_ref ? "✗ 是" : "✓ 否") . "\n";
}

// 检查forum_app.js的关键函数
if ($app_exists) {
    echo "\n3. 检查forum_app.js的关键函数:\n";
    $app_content = file_get_contents($forum_app_file);
    
    $checks = [
        'initForum函数' => 'function initForum()',
        'Backend.getForumPosts方法' => 'async getForumPosts()',
        'Backend.createForumPost方法' => 'async createForumPost(title, content)',
        'DOMContentLoaded监听器' => "document.addEventListener('DOMContentLoaded'",
        'window.initForum导出' => 'window.initForum = initForum'
    ];
    
    foreach ($checks as $name => $pattern) {
        $found = strpos($app_content, $pattern) !== false;
        echo "   $name: " . ($found ? "✓ 找到" : "✗ 未找到") . "\n";
    }
}

// 检查服务器API文件
echo "\n4. 检查服务器API文件:\n";
$api_files = [
    'server/api/forum_posts_list.php',
    'server/api/forum_posts_create.php',
    'server/api/login.php',
    'server/api/logout.php',
    'server/api/me.php'
];

foreach ($api_files as $file) {
    $exists = file_exists($file);
    echo "   $file: " . ($exists ? "✓ 存在" : "✗ 不存在") . "\n";
}

// 检查数据库连接
echo "\n5. 检查数据库连接和论坛表:\n";
$db_config_file = 'server/config.php';
if (file_exists($db_config_file)) {
    echo "   ✓ 找到数据库配置文件\n";
    include($db_config_file);
    
    try {
        $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        echo "   ✓ 数据库连接成功\n";
        
        // 检查forum_posts表是否存在
        $stmt = $pdo->query("SHOW TABLES LIKE 'forum_posts'");
        $table_exists = $stmt->rowCount() > 0;
        echo "   forum_posts表: " . ($table_exists ? "✓ 存在" : "✗ 不存在") . "\n";
        
        if ($table_exists) {
            // 检查帖子数量
            $stmt = $pdo->query("SELECT COUNT(*) FROM forum_posts");
            $post_count = $stmt->fetchColumn();
            echo "   帖子数量: $post_count 条\n";
        }
        
    } catch (PDOException $e) {
        echo "   ✗ 数据库连接失败: " . $e->getMessage() . "\n";
    }
} else {
    echo "   ✗ 找不到数据库配置文件\n";
}

echo "\n=== 验证完成 ===\n";
echo "\n下一步操作建议:\n";
echo "1. 清除浏览器缓存\n";
echo "2. 访问 forum.html 页面\n";
echo "3. 使用管理员账户登录 (用户名: admin, 密码: admin123)\n";
echo "4. 尝试发布一个新帖子\n";
echo "5. 检查帖子是否显示在列表中\n";
echo "\n如果仍然遇到问题，请检查浏览器控制台的错误信息。\n";