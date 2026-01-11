<?php
/**
 * 论坛API测试脚本
 * 用于测试论坛API是否返回正确的JSON格式
 */
// 设置基本的响应头
header('Content-Type: text/html; charset=utf-8');

echo '<h1>论坛API测试</h1>';

// 测试数据库连接
echo '<h2>1. 数据库连接测试</h2>';
try {
    require_once __DIR__ . '/server/Db.php';
    $pdo = Db::conn();
    echo '<p style="color: green;">✓ 数据库连接成功</p>';
} catch (Exception $e) {
    echo '<p style="color: red;">✗ 数据库连接失败: ' . $e->getMessage() . '</p>';
    exit;
}

// 测试表结构
echo '<h2>2. 表结构测试</h2>';
try {
    $result = $pdo->query("SHOW TABLES LIKE 'forum_posts'");
    if ($result->rowCount() > 0) {
        echo '<p style="color: green;">✓ forum_posts表已存在</p>';
        
        // 测试表结构
        $result = $pdo->query("DESCRIBE forum_posts");
        $columns = [];
        while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
            $columns[] = $row['Field'];
        }
        
        $requiredColumns = ['id', 'title', 'content', 'author', 'created_at', 'updated_at'];
        $missingColumns = array_diff($requiredColumns, $columns);
        
        if (empty($missingColumns)) {
            echo '<p style="color: green;">✓ 表结构完整，包含所有必要字段</p>';
        } else {
            echo '<p style="color: red;">✗ 缺少必要字段: ' . implode(', ', $missingColumns) . '</p>';
        }
        
        // 测试帖子数量
        $result = $pdo->query("SELECT COUNT(*) FROM forum_posts");
        $postCount = $result->fetchColumn();
        echo '<p style="color: blue;">ℹ 现有帖子数量: ' . $postCount . '</p>';
        
        // 显示最近的帖子
        if ($postCount > 0) {
            echo '<h3>最近的帖子</h3>';
            echo '<table border="1" cellspacing="0" cellpadding="5" style="border-collapse: collapse;">';
            echo '<tr><th>ID</th><th>标题</th><th>作者</th><th>创建时间</th></tr>';
            
            $result = $pdo->query("SELECT id, title, author, created_at FROM forum_posts ORDER BY created_at DESC LIMIT 5");
            while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
                echo '<tr>';
                echo '<td>' . $row['id'] . '</td>';
                echo '<td>' . htmlspecialchars($row['title']) . '</td>';
                echo '<td>' . htmlspecialchars($row['author']) . '</td>';
                echo '<td>' . $row['created_at'] . '</td>';
                echo '</tr>';
            }
            echo '</table>';
        }
        
    } else {
        echo '<p style="color: red;">✗ forum_posts表不存在</p>';
        echo '<p>请先运行 <a href="create_forum_tables.html">创建论坛表</a></p>';
    }
} catch (Exception $e) {
    echo '<p style="color: red;">✗ 表测试失败: ' . $e->getMessage() . '</p>';
}

// 测试API端点
echo '<h2>3. API端点测试</h2>';

// 测试获取帖子API
echo '<h3>测试获取帖子API (forum_posts_list.php)</h3>';
try {
    $postsUrl = 'http://localhost/学校/外教/513/7/server/api/forum_posts_list.php';
    $postsResponse = file_get_contents($postsUrl);
    $postsData = json_decode($postsResponse, true);
    
    if ($postsData && isset($postsData['posts'])) {
        echo '<p style="color: green;">✓ 获取帖子API正常工作</p>';
        echo '<p style="color: blue;">ℹ 返回的帖子数量: ' . count($postsData['posts']) . '</p>';
    } else {
        echo '<p style="color: red;">✗ 获取帖子API返回数据格式不正确</p>';
        echo '<p>响应内容: ' . htmlspecialchars($postsResponse) . '</p>';
    }
} catch (Exception $e) {
    echo '<p style="color: red;">✗ 获取帖子API调用失败: ' . $e->getMessage() . '</p>';
}

echo '<h2>4. 测试总结</h2>';
echo '<p>如果所有测试都通过，那么论坛功能应该可以正常工作了。</p>';
echo '<p>请尝试以下操作:</p>';
echo '<ol>';
echo '<li>访问 <a href="forum.html">论坛页面</a></li>';
echo '<li>使用用户名 "admin" 和密码 "admin123" 登录</li>';
echo '<li>发表一个新帖子</li>';
echo '<li>刷新页面，查看新帖子是否显示</li>';
echo '</ol>';
echo '<p>如果遇到问题，请检查浏览器的控制台，查看是否有错误信息。</p>';
echo "\n=== 测试完成 ===\n";

// 关闭PHP标签
?>

<?php
/**
 * 论坛API测试脚本
 * 用于测试论坛API是否返回正确的JSON格式
 */

// 设置基本的响应头
header('Content-Type: text/html; charset=utf-8');

echo '<h1>论坛API测试</h1>';

// 测试数据库连接
echo '<h2>1. 数据库连接测试</h2>';
try {
    require_once __DIR__ . '/server/Db.php';
    $pdo = Db::conn();
    echo '<p style="color: green;">✓ 数据库连接成功</p>';
} catch (Exception $e) {
    echo '<p style="color: red;">✗ 数据库连接失败: ' . $e->getMessage() . '</p>';
    exit;
}

// 测试表结构
echo '<h2>2. 表结构测试</h2>';
try {
    $result = $pdo->query("SHOW TABLES LIKE 'forum_posts'");
    if ($result->rowCount() > 0) {
        echo '<p style="color: green;">✓ forum_posts表已存在</p>';
        
        // 测试表结构
        $result = $pdo->query("DESCRIBE forum_posts");
        $columns = [];
        while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
            $columns[] = $row['Field'];
        }
        
        $requiredColumns = ['id', 'title', 'content', 'author', 'created_at', 'updated_at'];
        $missingColumns = array_diff($requiredColumns, $columns);
        
        if (empty($missingColumns)) {
            echo '<p style="color: green;">✓ 表结构完整，包含所有必要字段</p>';
        } else {
            echo '<p style="color: red;">✗ 缺少必要字段: ' . implode(', ', $missingColumns) . '</p>';
        }
        
        // 测试帖子数量
        $result = $pdo->query("SELECT COUNT(*) FROM forum_posts");
        $postCount = $result->fetchColumn();
        echo '<p style="color: blue;">ℹ 现有帖子数量: ' . $postCount . '</p>';
        
        // 显示最近的帖子
        if ($postCount > 0) {
            echo '<h3>最近的帖子</h3>';
            echo '<table border="1" cellspacing="0" cellpadding="5" style="border-collapse: collapse;">';
            echo '<tr><th>ID</th><th>标题</th><th>作者</th><th>创建时间</th></tr>';
            
            $result = $pdo->query("SELECT id, title, author, created_at FROM forum_posts ORDER BY created_at DESC LIMIT 5");
            while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
                echo '<tr>';
                echo '<td>' . $row['id'] . '</td>';
                echo '<td>' . htmlspecialchars($row['title']) . '</td>';
                echo '<td>' . htmlspecialchars($row['author']) . '</td>';
                echo '<td>' . $row['created_at'] . '</td>';
                echo '</tr>';
            }
            echo '</table>';
        }
        
    } else {
        echo '<p style="color: red;">✗ forum_posts表不存在</p>';
        echo '<p>请先运行 <a href="create_forum_tables.html">创建论坛表</a></p>';
    }
} catch (Exception $e) {
    echo '<p style="color: red;">✗ 表测试失败: ' . $e->getMessage() . '</p>';
}

// 测试API端点
echo '<h2>3. API端点测试</h2>';

// 测试获取帖子API
echo '<h3>测试获取帖子API (forum_posts_list.php)</h3>';
try {
    $posts_url = 'http://localhost/学校/外教/513/7/server/api/forum_posts_list.php';
    echo '<p>测试URL: ' . $posts_url . '</p>';

    try {
        $posts_response = file_get_contents($posts_url, false, stream_context_create([
            'http' => [
                'method' => 'GET',
                'header' => "Content-Type: application/json\r\n",
            ],
        ]));
        
        $status_code = substr($http_response_header[0], 9, 3);
        echo '<p>响应状态码: ' . $status_code . '</p>';
        echo '<p>响应内容(前200字符): ' . substr($posts_response, 0, 200) . '...</p>';
        
        // 尝试解析JSON
        $posts_data = json_decode($posts_response, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            echo '<p style="color: red;">✗ JSON解析错误: ' . json_last_error_msg() . '</p>';
            echo '<p style="color: red;">原始响应内容: ' . htmlspecialchars($posts_response) . '</p>';
        } else {
            echo '<p style="color: green;">✓ JSON解析成功！</p>';
            echo '<p>帖子数量: ' . count($posts_data['posts'] ?? []) . '</p>';
        }
        
    } catch (Exception $e) {
        echo '<p style="color: red;">✗ 请求错误: ' . $e->getMessage() . '</p>';
    }

} catch (Exception $e) {
    echo '<p style="color: red;">✗ 获取帖子API调用失败: ' . $e->getMessage() . '</p>';
}

// 测试总结
echo '<h2>4. 测试总结</h2>';
echo '<p>如果所有测试都通过，那么论坛功能应该可以正常工作了。</p>';
echo '<p>请尝试以下操作:</p>';
echo '<ol>';
echo '<li>访问 <a href="forum.html">论坛页面</a></li>';
echo '<li>使用用户名 "admin" 和密码 "admin123" 登录</li>';
echo '<li>发表一个新帖子</li>';
echo '<li>刷新页面，查看新帖子是否显示</li>';
echo '</ol>';
echo '<p>如果遇到问题，请检查浏览器的控制台，查看是否有错误信息。</p>';
echo '<h2>测试完成</h2>';
?>