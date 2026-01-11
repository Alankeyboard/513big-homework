<?php
// debug_subscribe.php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

echo "<h2>订阅者页面调试</h2>";

// 检查配置文件
echo "<h3>1. 检查配置文件</h3>";
if (file_exists('config_wp.php')) {
    echo "✓ config_wp.php 文件存在<br>";
    $config = require 'config_wp.php';
    echo "主机: " . $config['host'] . "<br>";
    echo "数据库: " . $config['dbname'] . "<br>";
    echo "用户名: " . $config['username'] . "<br>";
} else {
    echo "✗ config_wp.php 文件不存在<br>";
}

// 检查 Db.php
echo "<h3>2. 检查 server/Db.php</h3>";
if (file_exists('server/Db.php')) {
    echo "✓ server/Db.php 文件存在<br>";
    
    // 尝试使用 Db 类
    try {
        require_once 'server/Db.php';
        echo "✓ Db 类加载成功<br>";
        
        // 测试查询
        echo "<h3>3. 测试数据库查询</h3>";
        
        // 尝试查询 wpyg_fc_subscribers 表
        $result = Db::query("SELECT COUNT(*) as count FROM wpyg_fc_subscribers");
        echo "查询结果: " . $result[0]['count'] . " 条记录<br>";
        
        if ($result[0]['count'] > 0) {
            // 显示数据
            $users = Db::query("SELECT id, first_name, last_name, email FROM wpyg_fc_subscribers LIMIT 5");
            echo "<h4>前5条记录：</h4>";
            echo "<table border='1' cellpadding='5'>";
            echo "<tr><th>ID</th><th>First Name</th><th>Last Name</th><th>Email</th></tr>";
            foreach ($users as $user) {
                echo "<tr>";
                echo "<td>" . $user['id'] . "</td>";
                echo "<td>" . htmlspecialchars($user['first_name']) . "</td>";
                echo "<td>" . htmlspecialchars($user['last_name']) . "</td>";
                echo "<td>" . htmlspecialchars($user['email']) . "</td>";
                echo "</tr>";
            }
            echo "</table>";
        } else {
            echo "表中没有数据<br>";
        }
        
    } catch (Exception $e) {
        echo "✗ Db 类错误: " . $e->getMessage() . "<br>";
    }
} else {
    echo "✗ server/Db.php 文件不存在<br>";
}

// 直接PDO连接测试
echo "<h3>4. 直接PDO连接测试</h3>";
try {
    $config = require 'config_wp.php';
    $dsn = "mysql:host={$config['host']};dbname={$config['dbname']};charset={$config['charset']}";
    $pdo = new PDO($dsn, $config['username'], $config['password'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
    
    echo "✓ PDO连接成功<br>";
    
    // 查询表是否存在
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM wpyg_fc_subscribers");
    $count = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
    echo "表 wpyg_fc_subscribers 中的记录数: " . $count . "<br>";
    
    // 显示所有表
    echo "<h4>数据库中的所有表：</h4>";
    $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
    foreach ($tables as $table) {
        echo "- $table<br>";
        if (stripos($table, 'subscriber') !== false) {
            echo "  → 这是订阅者相关表！<br>";
        }
    }
    
} catch (PDOException $e) {
    echo "✗ PDO连接错误: " . $e->getMessage() . "<br>";
}

echo "<hr><h3>调试完成</h3>";
?>