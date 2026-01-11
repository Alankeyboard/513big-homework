<?php
/**
 * 简单的论坛API测试脚本
 */

// 关闭错误输出
error_reporting(0);

// 测试获取帖子列表API
$posts_url = 'http://localhost/学校/外教/513/7/server/api/forum_posts_list.php';

echo "=== 论坛API简单测试 ===\n\n";
echo "测试URL: {$posts_url}\n\n";

// 发送请求
$context = stream_context_create([
    'http' => [
        'method' => 'GET',
        'header' => "Content-Type: application/json\r\n",
        'ignore_errors' => true, // 忽略HTTP错误
    ],
]);

$response = file_get_contents($posts_url, false, $context);

// 检查响应状态
if ($http_response_header) {
    echo "响应头: {$http_response_header[0]}\n\n";
}

// 输出原始响应
if ($response) {
    echo "原始响应:\n";
    echo $response . "\n\n";
} else {
    echo "无响应内容\n\n";
}

// 尝试解析JSON
if ($response) {
    $data = json_decode($response, true);
    if (json_last_error() === JSON_ERROR_NONE) {
        echo "✅ JSON解析成功！\n";
        echo "帖子数量: " . count($data['posts'] ?? []) . "\n";
    } else {
        echo "❌ JSON解析失败: " . json_last_error_msg() . "\n";
        echo "可能的原因: 响应不是有效的JSON格式\n";
        
        // 检查是否有HTML标签或PHP错误
        if (strpos($response, '<') !== false) {
            echo "检测到HTML标签，可能是服务器错误页面\n";
        }
        
        if (strpos($response, 'PHP Warning') !== false || strpos($response, 'PHP Error') !== false) {
            echo "检测到PHP错误\n";
        }
    }
}

echo "\n=== 测试完成 ===\n";
?>