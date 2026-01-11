<?php
// 简单的app.js检查脚本
$js_file = 'app.js';

if (!file_exists($js_file)) {
    die("错误: 找不到app.js文件\n");
}

$content = file_get_contents($js_file);

// 检查关键函数和方法
$checks = [
    'initForum函数' => 'function initForum()',
    'Backend.getForumPosts方法' => 'async getForumPosts()',
    'Backend.createForumPost方法' => 'async createForumPost(title, content)',
    'DOMContentLoaded监听器' => "document.addEventListener('DOMContentLoaded'",
    'initForum调用' => 'await initForum()'
];

echo "=== app.js文件检查结果 ===\n";
echo "文件大小: " . filesize($js_file) . " 字节\n\n";

foreach ($checks as $name => $pattern) {
    $found = strpos($content, $pattern) !== false;
    echo "$name: " . ($found ? "✓ 找到" : "✗ 未找到") . "\n";
}

// 检查forum.html是否正确引用app.js
echo "\n=== forum.html文件检查结果 ===\n";
$forum_file = 'forum.html';
if (file_exists($forum_file)) {
    $forum_content = file_get_contents($forum_file);
    $app_js_ref = strpos($forum_content, '<script src="app.js"></script>') !== false;
    echo "引用app.js: " . ($app_js_ref ? "✓ 找到" : "✗ 未找到") . "\n";
    
    // 检查是否有内联脚本调用initForum
    $inline_init = strpos($forum_content, 'initForum()') !== false;
    echo "内联调用initForum: " . ($inline_init ? "✓ 找到" : "✗ 未找到") . "\n";
} else {
    echo "错误: 找不到forum.html文件\n";
}

// 检查数据库连接和论坛表
 echo "\n=== 数据库和论坛表检查结果 ===\n";
$db_config_file = 'server/config.php';
if (file_exists($db_config_file)) {
    echo "✓ 找到数据库配置文件\n";
    include($db_config_file);
    
    try {
        $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        echo "✓ 数据库连接成功\n";
        
        // 检查forum_posts表是否存在
        $stmt = $pdo->query("SHOW TABLES LIKE 'forum_posts'");
        $table_exists = $stmt->rowCount() > 0;
        echo "forum_posts表: " . ($table_exists ? "✓ 存在" : "✗ 不存在") . "\n";
        
        if ($table_exists) {
            // 检查表结构
            $stmt = $pdo->query("DESCRIBE forum_posts");
            $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);
            $required_columns = ['id', 'title', 'content', 'author', 'created_at'];
            $all_columns_exist = true;
            
            foreach ($required_columns as $col) {
                if (!in_array($col, $columns)) {
                    echo "✗ 缺少必要列: $col\n";
                    $all_columns_exist = false;
                }
            }
            
            if ($all_columns_exist) {
                echo "✓ 所有必要列都存在\n";
            }
            
            // 检查是否有帖子数据
            $stmt = $pdo->query("SELECT COUNT(*) FROM forum_posts");
            $post_count = $stmt->fetchColumn();
            echo "帖子数量: $post_count\n";
        }
        
    } catch (PDOException $e) {
        echo "✗ 数据库连接失败: " . $e->getMessage() . "\n";
    }
} else {
    echo "✗ 找不到数据库配置文件\n";
}
?>