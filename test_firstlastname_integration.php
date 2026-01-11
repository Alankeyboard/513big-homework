<?php
/**
 * 测试脚本：验证first_name和last_name字段的集成是否正常工作
 */

// 设置错误报告
error_reporting(E_ALL);
ini_set('display_errors', 1);

// 设置响应头
header('Content-Type: text/html; charset=utf-8');

// 引入数据库配置
require __DIR__ . '/server/bootstrap.php';

echo '<h1>First Name/Last Name 集成测试</h1>';

try {
    // 测试1：检查数据库表结构
    echo '<h2>1. 数据库表结构测试</h2>';
    $columns = Db::query('SHOW COLUMNS FROM users');
    $columnNames = array_column($columns, 'Field');
    
    $hasFirstName = in_array('first_name', $columnNames);
    $hasLastName = in_array('last_name', $columnNames);
    $hasFullName = in_array('full_name', $columnNames);
    
    echo '<p>first_name 字段存在: ' . ($hasFirstName ? '<span style="color: green;">✓</span>' : '<span style="color: red;">✗</span>') . '</p>';
    echo '<p>last_name 字段存在: ' . ($hasLastName ? '<span style="color: green;">✓</span>' : '<span style="color: red;">✗</span>') . '</p>';
    echo '<p>full_name 字段不存在: ' . (!$hasFullName ? '<span style="color: green;">✓</span>' : '<span style="color: orange;">⚠️</span>') . '</p>';
    
    // 测试2：检查管理员用户数据
    echo '<h2>2. 管理员用户数据测试</h2>';
    $admin = Db::query('SELECT * FROM users WHERE username = "admin" LIMIT 1');
    if (count($admin) > 0) {
        $admin = $admin[0];
        echo '<p>管理员用户存在: <span style="color: green;">✓</span></p>';
        echo '<p>用户名: ' . htmlspecialchars($admin['username']) . '</p>';
        echo '<p>First Name: ' . htmlspecialchars($admin['first_name'] ?? '') . '</p>';
        echo '<p>Last Name: ' . htmlspecialchars($admin['last_name'] ?? '') . '</p>';
        echo '<p>邮箱: ' . htmlspecialchars($admin['email']) . '</p>';
        echo '<p>角色: ' . htmlspecialchars($admin['role']) . '</p>';
    } else {
        echo '<p style="color: red;">✗ 管理员用户不存在</p>';
    }
    
    // 测试3：测试用户创建API
    echo '<h2>3. 用户创建API测试</h2>';
    
    // 创建测试用户
    $testUsername = 'test_user_' . time();
    $testEmail = 'test_' . time() . '@example.com';
    $testFirstName = 'Test';
    $testLastName = 'User';
    $testPassword = 'Test123!';
    
    $postData = [
        'username' => $testUsername,
        'email' => $testEmail,
        'first_name' => $testFirstName,
        'last_name' => $testLastName,
        'password' => $testPassword
    ];
    
    // 使用curl模拟POST请求
    $ch = curl_init('http://localhost/7/server/api/users_create.php');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/x-www-form-urlencoded'
    ]);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($httpCode === 200) {
        $result = json_decode($response, true);
        if ($result && $result['success']) {
            echo '<p style="color: green;">✓ 用户创建API调用成功</p>';
            
            // 验证创建的用户
            $createdUser = Db::query('SELECT * FROM users WHERE username = ? LIMIT 1', [$testUsername]);
            if (count($createdUser) > 0) {
                $createdUser = $createdUser[0];
                echo '<p>创建的用户数据：</p>';
                echo '<p>用户名: ' . htmlspecialchars($createdUser['username']) . '</p>';
                echo '<p>First Name: ' . htmlspecialchars($createdUser['first_name']) . '</p>';
                echo '<p>Last Name: ' . htmlspecialchars($createdUser['last_name']) . '</p>';
                echo '<p>邮箱: ' . htmlspecialchars($createdUser['email']) . '</p>';
                
                // 删除测试用户
                Db::execute('DELETE FROM users WHERE username = ?', [$testUsername]);
                echo '<p>✓ 测试用户已删除</p>';
            } else {
                echo '<p style="color: red;">✗ 无法找到创建的测试用户</p>';
            }
        } else {
            echo '<p style="color: red;">✗ 用户创建API调用失败: ' . ($result['message'] ?? '未知错误') . '</p>';
        }
    } else {
        echo '<p style="color: red;">✗ 用户创建API调用失败，HTTP状态码: ' . $httpCode . '</p>';
        echo '<p>API响应: ' . htmlspecialchars($response) . '</p>';
    }
    
    // 测试4：测试登录API支持的登录方式
    echo '<h2>4. 登录API测试</h2>';
    echo '<p>登录API支持两种登录方式：</p>';
    echo '<ol>';
    echo '<li>使用用户名登录 (兼容旧版本)</li>';
    echo '<li>使用firstname和lastname登录 (新版本)</li>';
    echo '</ol>';
    
    // 测试用户名登录
    $loginData = [
        'username' => 'admin',
        'password' => 'admin123'
    ];
    
    $ch = curl_init('http://localhost/7/server/api/login.php');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($loginData));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/x-www-form-urlencoded'
    ]);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($httpCode === 200) {
        $result = json_decode($response, true);
        if ($result && $result['success']) {
            echo '<p style="color: green;">✓ 用户名登录方式工作正常</p>';
        } else {
            echo '<p style="color: orange;">⚠️ 用户名登录方式可能有问题: ' . ($result['message'] ?? '未知错误') . '</p>';
        }
    } else {
        echo '<p style="color: red;">✗ 用户名登录API调用失败，HTTP状态码: ' . $httpCode . '</p>';
    }
    
    // 测试5：测试profile.html页面是否包含正确的输入字段
    echo '<h2>5. 前端页面测试</h2>';
    $profileHtml = file_get_contents(__DIR__ . '/profile.html');
    if ($profileHtml) {
        if (strpos($profileHtml, 'id="first_name"') !== false && strpos($profileHtml, 'id="last_name"') !== false) {
            echo '<p style="color: green;">✓ profile.html 页面包含正确的first_name和last_name输入字段</p>';
        } else {
            echo '<p style="color: red;">✗ profile.html 页面缺少first_name或last_name输入字段</p>';
        }
    } else {
        echo '<p style="color: red;">✗ 无法读取profile.html页面</p>';
    }
    
    // 测试6：测试app.js中是否包含正确的代码
    echo '<h2>6. JavaScript代码测试</h2>';
    $appJs = file_get_contents(__DIR__ . '/app.js');
    if ($appJs) {
        if (strpos($appJs, 'first_name') !== false && strpos($appJs, 'last_name') !== false) {
            echo '<p style="color: green;">✓ app.js 包含first_name和last_name相关代码</p>';
        } else {
            echo '<p style="color: red;">✗ app.js 缺少first_name或last_name相关代码</p>';
        }
        
        if (strpos($appJs, 'full_name') === false) {
            echo '<p style="color: green;">✓ app.js 已移除full_name相关代码</p>';
        } else {
            echo '<p style="color: orange;">⚠️ app.js 中仍存在full_name相关代码，可能需要进一步清理</p>';
        }
    } else {
        echo '<p style="color: red;">✗ 无法读取app.js文件</p>';
    }
    
    echo '<h2>测试总结</h2>';
    echo '<p>如果所有测试都显示绿色的 ✓，则说明first_name和last_name字段的集成已成功完成。</p>';
    echo '<p>如果有橙色的 ⚠️ 或红色的 ✗，请根据提示进行进一步检查和修复。</p>';
    
} catch (Exception $e) {
    echo '<p style="color: red;">测试过程中发生错误：</p>';
    echo '<pre>' . htmlspecialchars($e->getMessage()) . '</pre>';
    echo '<p>请检查错误信息并尝试解决后重新运行测试。</p>';
}

echo '<br><hr><p>注意：完成测试后，您可以使用以下账户登录系统：</p>';
echo '<ul>';
echo '<li>用户名: admin</li>';
echo '<li>密码: admin123</li>';
echo '<li>First Name: Admin</li>';
echo '<li>Last Name: (空)</li>';
echo '</ul>';
echo '<p>或者，您可以使用firstname和lastname登录，具体取决于您的登录页面实现。</p>';