<?php
/**
 * 修复后的论坛API测试脚本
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
    } else {
        echo '<p style="color: red;">✗ forum_posts表不存在，请先运行create_forum_tables.html创建表</p>';
    }
} catch (Exception $e) {
    echo '<p style="color: red;">✗ 表结构测试失败: ' . $e->getMessage() . '</p>';
}

// 测试获取帖子列表API
echo '<h2>3. 获取帖子列表API测试</h2>';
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

echo '<h2>测试完成</h2>';
?><?php
/**
 * 修复后的论坛API测试脚本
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
    } else {
        echo '<p style="color: red;">✗ forum_posts表不存在，请先运行create_forum_tables.html创建表</p>';
    }
} catch (Exception $e) {
    echo '<p style="color: red;">✗ 表结构测试失败: ' . $e->getMessage() . '</p>';
}

// 测试获取帖子列表API
echo '<h2>3. 获取帖子列表API测试</h2>';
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

echo '<h2>测试完成</h2>';
?>