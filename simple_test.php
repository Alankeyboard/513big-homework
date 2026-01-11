<?php
/**
 * 简单的论坛API测试脚本
 */

// 设置显示所有错误
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

echo "=== 论坛API简单测试 ===\n\n";

// 测试获取帖子列表API
echo "1. 测试获取帖子列表API\n";
try {
    // 重置输出缓冲区
    ob_start();
    
    // 包含API文件
    require_once 'server/api/forum_posts_list.php';
    
    // 获取输出内容
    $output = ob_get_clean();
    
    echo "   输出内容长度: " . strlen($output) . " 字节\n";
    
    if (empty($output)) {
        echo "   ✗ 输出内容为空\n";
    } else {
        echo "   输出内容:\n";
        echo "     " . str_replace("\n", "\n     ", $output) . "\n";
        
        // 解析JSON
        $data = json_decode($output, true);
        if (json_last_error() === JSON_ERROR_NONE) {
            echo "   ✓ JSON解析成功\n";
            echo "   帖子数量: " . count($data['posts'] ?? []) . "\n";
        } else {
            echo "   ✗ JSON解析失败: " . json_last_error_msg() . "\n";
        }
    }
    
} catch (Exception $e) {
    echo "   ✗ 测试失败: " . $e->getMessage() . "\n";
}

echo "\n=== 测试完成 ===\n";
?>