<?php
// 简化的数据库测试脚本
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

header('Content-Type: text/html; charset=utf-8');

echo '<h1>简化的数据库测试</h1>';

// 直接运行完整的测试脚本
include 'test_db_connection.php';