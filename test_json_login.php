<?php
/**
 * JSON登录测试
 * 用于验证修复后的登录API是否能正确处理JSON格式的请求
 */

// 启用错误显示
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// 测试数据
$test_cases = [
    [
        'name' => '邮箱登录测试',
        'data' => ['username' => 'test@example.com', 'password' => 'test123']
    ],
    [
        'name' => '用户名登录测试',
        'data' => ['username' => 'Test User', 'password' => 'test123']
    ],
    [
        'name' => '管理员登录测试',
        'data' => ['username' => 'admin', 'password' => 'admin123']
    ]
];

// 测试函数
function test_login($data) {
    $url = 'http://localhost/学校/外教/513/7/server/api/login.php';
    
    $options = [
        'http' => [
            'header'  => "Content-Type: application/json\r\n",
            'method'  => 'POST',
            'content' => json_encode($data),
            'ignore_errors' => true
        ]
    ];
    
    $context  = stream_context_create($options);
    $result = file_get_contents($url, false, $context);
    $response = json_decode($result, true);
    
    return [
        'http_code' => explode(' ', $http_response_header[0])[1],
        'response' => $response
    ];
}

// 运行测试
echo "=== JSON登录测试 ===\n\n";

foreach ($test_cases as $test) {
    echo "测试: {$test['name']}\n";
    echo "请求数据: " . json_encode($test['data']) . "\n";
    
    $result = test_login($test['data']);
    
    echo "HTTP状态码: {$result['http_code']}\n";
    echo "响应数据: " . json_encode($result['response'], JSON_UNESCAPED_UNICODE) . "\n\n";
}

echo "=== 测试完成 ===\n";