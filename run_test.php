<?php
// 运行数据库测试脚本
header('Content-Type: text/html; charset=utf-8');

echo '<h1>运行数据库测试</h1>';
echo '<p>正在运行测试脚本...请稍候</p>';

// 执行测试脚本
include 'test_db_connection.php';

// 运行论坛API测试
// 切换到项目根目录
chdir(__DIR__);

echo "<h2>正在运行论坛API测试...</h2>";
// 直接包含测试文件，这样可以看到更详细的错误信息
require_once 'test_forum_api.php';

echo "\n=== 运行简单测试脚本 ===\n";
$output = shell_exec('php test_forum_simple.php');
echo $output . "\n";

echo "\n=== 测试完成 ===\n";
?>