<?php
/**
 * 服务器端登录测试
 * 直接在服务器环境中测试login.php的逻辑
 */

// 启用错误显示
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// 模拟$_SERVER和$_POST
$_SERVER['CONTENT_TYPE'] = 'application/json';

// 测试用例
$test_cases = [
    [
        'name' => '管理员登录测试',
        'request_body' => json_encode(['username' => 'admin', 'password' => 'admin123'])
    ],
    [
        'name' => '邮箱登录测试',
        'request_body' => json_encode(['username' => 'test@example.com', 'password' => 'test123'])
    ],
    [
        'name' => '用户名登录测试',
        'request_body' => json_encode(['username' => 'Test User', 'password' => 'test123'])
    ]
];

// 不直接替换原生函数，而是修改测试方法以直接使用$_POST
function test_login($request_body) {
    // 重置全局变量
    unset($_POST);
    $_POST = [];
    
    // 直接解析JSON到$_POST
    $request_data = json_decode($request_body, true);
    $_POST = array_merge($_POST, $request_data);
    
    // 捕获输出
    ob_start();
    try {
        include 'server/api/login.php';
        $output = ob_get_clean();
        return $output;
    } catch (Exception $e) {
        ob_end_clean();
        return "异常: {$e->getMessage()}";
    }
}

// 运行测试
echo "=== 服务器端登录测试 ===\n\n";

foreach ($test_cases as $test) {
    echo "测试: {$test['name']}\n";
    echo "请求数据: {$test['request_body']}\n";
    
    // 重置并设置$_POST
    unset($_POST);
    $_POST = json_decode($test['request_body'], true);
    
    // 捕获输出
    ob_start();
    try {
        include 'server/api/login.php';
        $output = ob_get_clean();
        echo "输出: {$output}\n\n";
    } catch (Exception $e) {
        ob_end_clean();
        echo "异常: {$e->getMessage()}\n\n";
    }
}

echo "=== 测试完成 ===\n";