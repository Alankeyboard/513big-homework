<?php
/**
 * 论坛功能修复测试
 * 用于验证登录和论坛功能是否正常工作
 */

// 设置时区
date_default_timezone_set('Asia/Shanghai');

echo "=== 论坛功能修复测试 ===\n\n";

// 测试1: 检查文件存在性
echo "1. 检查文件存在性:\n";
$files_to_check = [
    'server/api/forum_posts_list.php',
    'server/api/forum_posts_create.php',
    'server/api/login.php',
    'server/Db.php',
    'server/config.php'
];

foreach ($files_to_check as $file) {
    if (file_exists($file)) {
        echo "   ✅ $file 存在\n";
    } else {
        echo "   ❌ $file 不存在\n";
    }
}

echo "\n2. 检查数据库配置一致性:\n";

// 测试2: 检查login.php和config.php的数据库配置
$login_content = file_get_contents('server/api/login.php');
$config_content = file_get_contents('server/config.php');

// 检查login.php是否使用了Db类
if (strpos($login_content, 'Db::query') !== false) {
    echo "   ✅ login.php 使用了Db类进行数据库操作\n";
} else {
    echo "   ❌ login.php 未使用Db类进行数据库操作\n";
}

// 检查login.php中的旧数据库配置是否已移除
if (strpos($login_content, 'if0_39896514_wp284') === false) {
    echo "   ✅ login.php 已移除旧的数据库配置\n";
} else {
    echo "   ❌ login.php 仍包含旧的数据库配置\n";
}

// 测试3: 检查forum_app.js是否移除了自定义Storage对象
echo "\n3. 检查forum_app.js修复:\n";
$forum_app_content = file_get_contents('forum_app.js');

if (strpos($forum_app_content, 'class Storage') === false) {
    echo "   ✅ forum_app.js 已移除自定义Storage对象\n";
} else {
    echo "   ❌ forum_app.js 仍包含自定义Storage对象\n";
}

echo "\n4. 检查login.html修复:\n";

// 测试4: 检查login.html是否使用Storage类
$login_html_content = file_get_contents('login.html');

if (strpos($login_html_content, 'Storage.setCurrentUser') !== false && strpos($login_html_content, 'localStorage.setItem') === false) {
    echo "   ✅ login.html 已使用Storage类存储用户信息\n";
} else {
    echo "   ❌ login.html 修复不完整\n";
}

echo "\n=== 测试完成 ===\n";
echo "请确保以下几点：\n";
echo "1. 所有PHP文件都使用统一的Db类进行数据库操作\n";
echo "2. 所有前端文件都使用统一的Storage对象管理登录状态\n";
echo "3. 数据库配置文件config.php正确配置\n";
echo "\n修复后，论坛功能应该能正常工作：\n";
echo "- 登录后可以发表帖子\n";
echo "- 已有的帖子会显示出来\n";
echo "- 新发表的帖子会立即显示\n";
?>