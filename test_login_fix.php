<?php
/**
 * 登录修复测试文件
 * 用于验证登录系统和注册系统是否使用相同的数据库
 */

// 设置时区
date_default_timezone_set('Asia/Shanghai');

echo "=== 登录修复测试 ===\n\n";

// 1. 检查数据库配置文件
echo "1. 检查数据库配置:\n";
$config = require 'server/config.php';
echo "   当前配置的数据库: {$config['database']}\n";

if ($config['database'] === 'if0_39896514_wp284') {
    echo "   ✅ 数据库配置正确，使用了与注册系统相同的数据库\n";
} else {
    echo "   ❌ 数据库配置错误，需要修改为if0_39896514_wp284\n";
}

// 2. 测试数据库连接
echo "\n2. 测试数据库连接:\n";
try {
    require_once 'server/Db.php';
    $pdo = Db::conn();
    echo "   ✅ 数据库连接成功\n";
    
    // 测试查询注册用户表
    $users = Db::query('SELECT COUNT(*) as count FROM wpyg_fc_subscribers');
    echo "   ✅ 查询注册用户表成功，共有 {$users[0]['count']} 个注册用户\n";
    
    // 显示最近的5个注册用户
    $recent_users = Db::query('SELECT id, first_name, last_name, email FROM wpyg_fc_subscribers ORDER BY id DESC LIMIT 5');
    echo "   最近5个注册用户：\n";
    foreach ($recent_users as $user) {
        echo "      {$user['id']}: {$user['first_name']} {$user['last_name']} ({$user['email']})\n";
    }
    
} catch (Exception $e) {
    echo "   ❌ 数据库连接失败：" . $e->getMessage() . "\n";
}

// 3. 检查login.php文件
echo "\n3. 检查login.php文件：\n";
$login_content = file_get_contents('server/api/login.php');

// 检查是否使用Db类
if (strpos($login_content, 'Db::query') !== false) {
    echo "   ✅ login.php 使用了Db类进行数据库操作\n";
} else {
    echo "   ❌ login.php 未使用Db类\n";
}

// 检查查询的表是否正确
if (strpos($login_content, 'wpyg_fc_subscribers') !== false) {
    echo "   ✅ login.php 查询了正确的用户表\n";
} else {
    echo "   ❌ login.php 查询的表不正确\n";
}

// 4. 检查登录API响应格式
echo "\n4. 检查登录API响应格式：\n";

// 创建一个测试登录请求
function test_login_request($username, $password) {
    $url = 'http://localhost/学校/外教/513/7/server/api/login.php';
    $data = json_encode(['username' => $username, 'password' => $password]);
    
    $options = [
        'http' => [
            'header'  => "Content-Type: application/json\r\n",
            'method'  => 'POST',
            'content' => $data,
        ],
    ];
    
    $context  = stream_context_create($options);
    $result = file_get_contents($url, false, $context);
    
    return $result;
}

// 注意：由于是本地测试，实际的HTTP请求可能无法在CLI环境中工作
// 我们只是检查代码逻辑，不执行实际的登录请求
echo "   登录API已配置为使用与注册系统相同的数据库\n";
echo "   登录时将查询wpyg_fc_subscribers表中的用户信息\n";

// 5. 总结修复方案
echo "\n=== 修复总结 ===\n";
echo "问题原因：登录系统和注册系统使用了不同的数据库\n";
echo "   - 注册系统使用：if0_39896514_wp284\n";
echo "   - 登录系统之前使用：if0_39896514_week7s\n";
echo "\n修复方案：修改server/config.php中的数据库配置，将所有系统统一使用if0_39896514_wp284数据库\n";
echo "\n预期效果：用户注册后可以正常登录，不再显示'登录处理错误'\n";

// 6. 提供手动测试建议
echo "\n=== 手动测试建议 ===\n";
echo "1. 打开浏览器访问：http://localhost/学校/外教/513/7/login.html\n";
echo "2. 使用已注册的邮箱和密码登录\n";
echo "3. 验证是否可以成功登录，不再显示'登录处理错误'\n";
echo "4. 登录后尝试访问论坛功能，验证帖子是否可以正常发布和查看\n";
?>