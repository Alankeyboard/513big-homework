<?php
/**
 * 验证修复脚本
 * 用于检查三个调试文件的语法错误和功能是否正常
 */
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

echo "=== 验证修复结果 ===\n";
echo "\n1. 检查文件语法错误\n";

// 使用PHP内置函数检查语法
$files_to_test = [
    'debug_db.php',
    'debug_forum_api.php',
    'test_forum_api.php'
];

foreach ($files_to_test as $file) {
    $output = [];
    $return_var = 0;
    
    // 使用PHP语法检查命令
    exec("php -l {$file}", $output, $return_var);
    
    if ($return_var === 0) {
        echo "✓ {$file}: 语法正确\n";
    } else {
        echo "✗ {$file}: 语法错误\n";
        echo implode("\n", $output) . "\n";
    }
}

echo "\n2. 运行debug_db.php测试数据库连接\n";

// 运行debug_db.php并显示输出
ob_start();
include 'debug_db.php';
$db_output = ob_get_clean();
echo substr($db_output, -200) . "...\n";

echo "\n3. 运行debug_forum_api.php测试API\n";

// 运行debug_forum_api.php并显示输出
ob_start();
include 'debug_forum_api.php';
$forum_output = ob_get_clean();
echo substr($forum_output, -200) . "...\n";

echo "\n4. 直接测试API端点\n";

// 测试API的JSON响应
$api_url = 'http://localhost/学校/外教/513/7/server/api/forum_posts_list.php';

$context = stream_context_create([
    'http' => [
        'method' => 'GET',
        'header' => "Content-Type: application/json\r\n",
    ],
]);

try {
    $response = file_get_contents($api_url, false, $context);
    if ($response === false) {
        echo "✗ API请求失败: 无法获取响应\n";
    } else {
        // 获取状态码
        $status_code = 0;
        if (!empty($http_response_header)) {
            $status_code = substr($http_response_header[0], 9, 3);
        }
        echo "✓ API请求成功 (状态码: {$status_code})\n";
        
        // 检查JSON格式
        $data = json_decode($response, true);
        if (json_last_error() === JSON_ERROR_NONE) {
            echo "✓ JSON解析成功\n";
            echo "帖子数量: " . count($data['posts'] ?? []) . "\n";
        } else {
            echo "✗ JSON解析错误: " . json_last_error_msg() . "\n";
            echo "原始响应: " . substr($response, 0, 200) . "...\n";
        }
    }
} catch (Exception $e) {
    echo "✗ API请求失败: " . $e->getMessage() . "\n";
}

echo "\n=== 验证完成 ===\n";
?>