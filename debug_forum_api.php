<?php
/**
 * 论坛API调试脚本
 * 用于详细检查API响应，找出JSON解析错误的原因
 */

// 设置显示所有错误，便于调试
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

echo "=== 论坛API调试 ===\n\n";

// 测试获取帖子列表API - 直接包含文件进行测试
echo "1. 直接测试获取帖子列表功能\n";

try {
    // 重置可能的会话
    if (session_status() === PHP_SESSION_ACTIVE) {
        session_destroy();
    }
    
    // 直接包含帖子列表API文件
    ob_start();
    require_once 'server/api/forum_posts_list.php';
    $posts_output = ob_get_clean();
    
    echo "   输出内容长度: " . strlen($posts_output) . " 字节\n";
    
    if (empty($posts_output)) {
        echo "   ✗ 输出内容为空\n";
    } else {
        echo "   输出内容:\n";
        echo "     " . str_replace("\n", "\n     ", $posts_output) . "\n";
        
        // 尝试解析JSON
        echo "   JSON解析: ";
        $posts_data = json_decode($posts_output, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            echo "✗ 失败 - " . json_last_error_msg() . "\n";
            
            // 检查是否有HTML内容
            if (strpos($posts_output, '<!DOCTYPE') !== false || strpos($posts_output, '<html') !== false) {
                echo "   原因: 输出包含HTML内容，不是纯JSON\n";
            }
            
            // 检查是否有PHP错误
            if (strpos($posts_output, 'Fatal error') !== false || strpos($posts_output, 'Parse error') !== false) {
                echo "   原因: 服务器返回了PHP错误\n";
            }
        } else {
            echo "✓ 成功\n";
            echo "   帖子数量: " . count($posts_data['posts'] ?? []) . "\n";
        }
    }
    
} catch (Exception $e) {
    echo "✗ 测试错误: " . $e->getMessage() . "\n";
}

echo "\n";

// 检查数据库连接
echo "2. 测试数据库连接\n";

try {
    // 直接包含Db类
    require_once 'server/Db.php';
    
    // 测试数据库连接
    $db = Db::conn();
    echo "   ✓ 数据库连接成功\n";
    
    // 测试论坛表是否存在
    $tables = Db::query("SHOW TABLES LIKE 'forum_posts'");
    if (empty($tables)) {
        echo "   ✗ 论坛帖子表forum_posts不存在\n";
    } else {
        echo "   ✓ 论坛帖子表forum_posts存在\n";
    }
    
} catch (Exception $e) {
    echo "   ✗ 数据库错误: " . $e->getMessage() . "\n";
}

echo "\n=== 调试完成 ===\n";
?>
echo "1. 直接测试获取帖子列表功能\n";

try {
    // 重置可能的会话
    if (session_status() === PHP_SESSION_ACTIVE) {
        session_destroy();
    }
    
    // 直接包含帖子列表API文件
    ob_start();
    require_once 'server/api/forum_posts_list.php';
    $posts_output = ob_get_clean();
    
    echo "   输出内容长度: " . strlen($posts_output) . " 字节\n";
    
    if (empty($posts_output)) {
        echo "   ✗ 输出内容为空\n";
    } else {
        echo "   输出内容:\n";
        echo "     " . str_replace("\n", "\n     ", $posts_output) . "\n";
        
        // 尝试解析JSON
        echo "   JSON解析: ";
        $posts_data = json_decode($posts_output, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            echo "✗ 失败 - " . json_last_error_msg() . "\n";
            
            // 检查是否有HTML内容
            if (strpos($posts_output, '<!DOCTYPE') !== false || strpos($posts_output, '<html') !== false) {
                echo "   原因: 输出包含HTML内容，不是纯JSON\n";
            }
            
            // 检查是否有PHP错误
            if (strpos($posts_output, 'Fatal error') !== false || strpos($posts_output, 'Parse error') !== false) {
                echo "   原因: 服务器返回了PHP错误\n";
            }
        } else {
            echo "✓ 成功\n";
            echo "   帖子数量: " . count($posts_data['posts'] ?? []) . "\n";
        }
    }
    
} catch (Exception $e) {
    echo "✗ 测试错误: " . $e->getMessage() . "\n";
}

echo "\n";

// 检查数据库连接
echo "2. 测试数据库连接\n";

try {
    // 直接包含Db类
    require_once 'server/Db.php';
    
    // 测试数据库连接
    $db = Db::conn();
    echo "   ✓ 数据库连接成功\n";
    
    // 测试论坛表是否存在
    $tables = Db::query("SHOW TABLES LIKE 'forum_posts'");
    if (empty($tables)) {
        echo "   ✗ 论坛帖子表forum_posts不存在\n";
    } else {
        echo "   ✓ 论坛帖子表forum_posts存在\n";
    }
    
} catch (Exception $e) {
    echo "   ✗ 数据库错误: " . $e->getMessage() . "\n";
}

echo "\n=== 调试完成 ===\n";
?><?php
/**
 * 论坛API调试脚本
 * 用于详细检查API响应，找出JSON解析错误的原因
 */

// 设置显示所有错误，便于调试
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

echo "=== 论坛API调试 ===\n\n";

// 测试获取帖子列表API - 直接包含文件进行测试
echo "1. 直接测试获取帖子列表功能\n";

try {
    // 重置可能的会话
    if (session_status() === PHP_SESSION_ACTIVE) {
        session_destroy();
    }
    
    // 直接包含帖子列表API文件
    ob_start();
    require_once 'server/api/forum_posts_list.php';
    $posts_output = ob_get_clean();
    
    echo "   输出内容长度: " . strlen($posts_output) . " 字节\n";
    
    if (empty($posts_output)) {
        echo "   ✗ 输出内容为空\n";
    } else {
        echo "   输出内容:\n";
        echo "     " . str_replace("\n", "\n     ", $posts_output) . "\n";
        
        // 尝试解析JSON
        echo "   JSON解析: ";
        $posts_data = json_decode($posts_output, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            echo "✗ 失败 - " . json_last_error_msg() . "\n";
            
            // 检查是否有HTML内容
            if (strpos($posts_output, '<!DOCTYPE') !== false || strpos($posts_output, '<html') !== false) {
                echo "   原因: 输出包含HTML内容，不是纯JSON\n";
            }
            
            // 检查是否有PHP错误
            if (strpos($posts_output, 'Fatal error') !== false || strpos($posts_output, 'Parse error') !== false) {
                echo "   原因: 服务器返回了PHP错误\n";
            }
        } else {
            echo "✓ 成功\n";
            echo "   帖子数量: " . count($posts_data['posts'] ?? []) . "\n";
        }
    }
    
} catch (Exception $e) {
    echo "✗ 测试错误: " . $e->getMessage() . "\n";
}

echo "\n";

// 检查数据库连接
echo "2. 测试数据库连接\n";

try {
    // 直接包含Db类
    require_once 'server/Db.php';
    
    // 测试数据库连接
    $db = Db::conn();
    echo "   ✓ 数据库连接成功\n";
    
    // 测试论坛表是否存在
    $tables = Db::query("SHOW TABLES LIKE 'forum_posts'");
    if (empty($tables)) {
        echo "   ✗ 论坛帖子表forum_posts不存在\n";
    } else {
        echo "   ✓ 论坛帖子表forum_posts存在\n";
    }
    
} catch (Exception $e) {
    echo "   ✗ 数据库错误: " . $e->getMessage() . "\n";
}

echo "\n=== 调试完成 ===\n";
?>

// 设置不显示PHP错误
ini_set('display_errors', 0);
error_reporting(0);

echo "=== 论坛API调试 ===\n\n";

// 测试获取帖子列表API
$posts_url = 'http://localhost/学校/外教/513/7/server/api/forum_posts_list.php';
echo "1. 测试获取帖子列表API: {$posts_url}\n";

try {
    // 创建上下文选项
    $context = stream_context_create([
        'http' => [
            'method' => 'GET',
            'header' => "Content-Type: application/json\r\n",
            'ignore_errors' => true, // 捕获所有响应，包括错误
        ],
    ]);
    
    // 获取响应
    $posts_response = file_get_contents($posts_url, false, $context);
    
    // 检查是否成功获取响应
    if ($posts_response === false) {
        echo "✗ 请求失败，无法获取响应\n";
    } else {
        // 输出HTTP状态码
        $status_line = $http_response_header[0];
        $status_code = substr($status_line, 9, 3);
        echo "   HTTP状态码: {$status_code}\n";
        
        // 输出响应头
        echo "   响应头:\n";
        foreach ($http_response_header as $header) {
            echo "     {$header}\n";
        }
        
        // 输出响应内容
        echo "   响应内容长度: " . strlen($posts_response) . " 字节\n";
        
        if (empty($posts_response)) {
            echo "   ✗ 响应内容为空\n";
        } else {
            echo "   响应内容:\n";
            echo "     " . str_replace("\n", "\n     ", $posts_response) . "\n";
            
            // 尝试解析JSON
            echo "   JSON解析: ";
            $posts_data = json_decode($posts_response, true);
            if (json_last_error() !== JSON_ERROR_NONE) {
                echo "✗ 失败 - " . json_last_error_msg() . "\n";
                
                // 检查是否有HTML内容
                if (strpos($posts_response, '<!DOCTYPE') !== false || strpos($posts_response, '<html') !== false) {
                    echo "   原因: 响应包含HTML内容，不是纯JSON\n";
                }
                
                // 检查是否有PHP错误
                if (strpos($posts_response, 'Fatal error') !== false || strpos($posts_response, 'Parse error') !== false) {
                    echo "   原因: 服务器返回了PHP错误\n";
                }
            } else {
                echo "✓ 成功\n";
                echo "   帖子数量: " . count($posts_data['posts'] ?? []) . "\n";
            }
        }
    }
    
} catch (Exception $e) {
    echo "✗ 请求错误: " . $e->getMessage() . "\n";
}

echo "\n";

// 测试创建帖子API（需要登录）
$create_url = 'http://localhost/学校/外教/513/7/server/api/forum_posts_create.php';
echo "2. 测试创建帖子API: {$create_url}\n";

// 创建一个简单的帖子数据
$post_data = [
    'title' => '测试帖子',
    'content' => '这是一个测试帖子内容'
];

// 创建上下文选项
$context = stream_context_create([
    'http' => [
        'method' => 'POST',
        'header' => "Content-Type: application/x-www-form-urlencoded\r\n",
        'content' => http_build_query($post_data),
        'ignore_errors' => true, // 捕获所有响应，包括错误
    ],
]);

try {
    // 获取响应
    $create_response = file_get_contents($create_url, false, $context);
    
    // 检查是否成功获取响应
    if ($create_response === false) {
        echo "✗ 请求失败，无法获取响应\n";
    } else {
        // 输出HTTP状态码
        $status_line = $http_response_header[0];
        $status_code = substr($status_line, 9, 3);
        echo "   HTTP状态码: {$status_code}\n";
        
        // 输出响应内容
        echo "   响应内容长度: " . strlen($create_response) . " 字节\n";
        
        if (empty($create_response)) {
            echo "   ✗ 响应内容为空\n";
        } else {
            echo "   响应内容:\n";
            echo "     " . str_replace("\n", "\n     ", $create_response) . "\n";
            
            // 尝试解析JSON
            echo "   JSON解析: ";
            $create_data = json_decode($create_response, true);
            if (json_last_error() !== JSON_ERROR_NONE) {
                echo "✗ 失败 - " . json_last_error_msg() . "\n";
            } else {
                echo "✓ 成功\n";
                if (isset($create_data['error'])) {
                    echo "   错误信息: " . $create_data['error'] . "\n";
                } else if (isset($create_data['success']) && $create_data['success']) {
                    echo "   ✓ 帖子创建成功\n";
                    echo "   帖子ID: " . $create_data['post']['id'] . "\n";
                }
            }
        }
    }
    
} catch (Exception $e) {
    echo "✗ 请求错误: " . $e->getMessage() . "\n";
}

echo "\n=== 调试完成 ===\n";
?>