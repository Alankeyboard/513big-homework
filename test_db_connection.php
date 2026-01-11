<?php
/**
 * 数据库连接测试脚本
 * 用于验证修改后的数据库配置是否正常工作
 */
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// HTML头部，使输出更美观
if (php_sapi_name() !== 'cli') {
    echo '<!DOCTYPE html><html><head><title>数据库连接测试</title><style>';
    echo 'body { font-family: Arial, sans-serif; margin: 20px; }';
    echo '.success { color: green; } .error { color: red; } .warning { color: orange; }';
    echo 'pre { background: #f5f5f5; padding: 10px; border-radius: 5px; }';
    echo 'h1 { border-bottom: 2px solid #333; padding-bottom: 10px; }';
    echo 'h2 { color: #333; margin-top: 30px; }';
    echo 'h3 { color: #555; margin-top: 20px; }';
    echo 'table { border-collapse: collapse; width: 100%; margin-top: 10px; }';
    echo 'th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }';
    echo 'th { background-color: #f2f2f2; }';
    echo '</style></head><body>';
}

echo "=== 数据库连接测试 ===\n\n";

// 测试配置文件加载
echo "1. 加载主配置文件...\n";
try {
    $config = require_once 'server/config.php';
    echo "✓ 配置文件加载成功\n";
    echo "   主机: " . $config['host'] . "\n";
    echo "   数据库: " . $config['database'] . "\n";
    echo "   用户名: " . $config['username'] . "\n";
} catch (Exception $e) {
    echo "✗ 配置文件加载失败: " . $e->getMessage() . "\n";
    exit;
}

// 测试直接PDO连接
echo "\n2. 测试直接PDO连接...\n";
try {
    $dsn = "mysql:host=" . $config['host'] . ";dbname=" . $config['database'] . ";charset=" . $config['charset'];
    $pdo = new PDO($dsn, $config['username'], $config['password'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
    echo "✓ PDO连接成功\n";
} catch (PDOException $e) {
    echo "✗ PDO连接失败: " . $e->getMessage() . "\n";
    exit;
}

// 测试Db类连接
echo "\n3. 测试Db类连接...\n";
try {
    require_once 'server/Db.php';
    $db = Db::conn();
    echo "✓ Db类连接成功\n";
} catch (Exception $e) {
    echo "✗ Db类连接失败: " . $e->getMessage() . "\n";
    exit;
}

// 测试用户表
echo "\n4. 测试用户表...\n";
try {
    // 测试subscriber表
    $subscribers = $pdo->query("SELECT COUNT(*) as count FROM subscriber")->fetchColumn();
    echo "✓ subscriber表存在，共有 " . $subscribers . " 个用户\n";
} catch (PDOException $e) {
    echo "? subscriber表查询失败: " . $e->getMessage() . "\n";
}

try {
    // 测试users表（原来的表）
    $users = $pdo->query("SELECT COUNT(*) as count FROM users")->fetchColumn();
    echo "✓ users表存在，共有 " . $users . " 个用户\n";
} catch (PDOException $e) {
    echo "? users表查询失败: " . $e->getMessage() . "\n";
}

// 测试WordPress用户表
echo "\n5. 测试WordPress用户表...\n";
try {
    // 测试wp_users表
    $wp_users = $pdo->query("SELECT COUNT(*) as count FROM wp_users")->fetchColumn();
    echo "✓ wp_users表存在，共有 " . $wp_users . " 个用户\n";
} catch (PDOException $e) {
    echo "? wp_users表查询失败: " . $e->getMessage() . "\n";
}

// 测试论坛帖子表
echo "\n6. 测试论坛功能...\n";
try {
    $posts = $pdo->query("SELECT COUNT(*) as count FROM forum_posts")->fetchColumn();
    echo "✓ forum_posts表存在，共有 " . $posts . " 个帖子\n";
} catch (PDOException $e) {
    echo "? forum_posts表查询失败: " . $e->getMessage() . "\n";
}

// 测试API功能
echo "\n7. 测试API功能...\n";
try {
    // 使用Db类测试查询
    $db_posts = Db::query("SELECT COUNT(*) as count FROM forum_posts");
    if (isset($db_posts[0]['count'])) {
        echo "✓ Db::query() 方法工作正常，论坛帖子数: " . $db_posts[0]['count'] . "\n";
    }
} catch (Exception $e) {
    echo "? Db::query() 方法测试失败: " . $e->getMessage() . "\n";
}

// 测试数据库表结构
echo "\n8. 检查数据库表结构...\n";
try {
    // 获取所有表
    $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
    
    echo "\n数据库中存在的表 (共" . count($tables) . "个):\n";
    echo "<ul>";
    foreach ($tables as $table) {
        echo "<li>" . $table . "</li>";
    }
    echo "</ul>";
    
    // 详细检查关键表的结构
    $keyTables = ['users', 'subscriber', 'wp_users', 'forum_posts'];
    
    foreach ($keyTables as $table) {
        if (in_array($table, $tables)) {
            echo "\n<h3>表 {$table} 的结构:</h3>";
            echo "<table>";
            echo "<tr><th>字段名</th><th>类型</th><th>允许空</th><th>键</th><th>默认值</th><th>额外</th></tr>";
            
            $columns = $pdo->query("DESCRIBE {$table}")->fetchAll(PDO::FETCH_ASSOC);
            foreach ($columns as $column) {
                echo "<tr>";
                echo "<td>{$column['Field']}</td>";
                echo "<td>{$column['Type']}</td>";
                echo "<td>{$column['Null']}</td>";
                echo "<td>{$column['Key']}</td>";
                echo "<td>{$column['Default']}</td>";
                echo "<td>{$column['Extra']}</td>";
                echo "</tr>";
            }
            echo "</table>";
            
            // 显示表中的样本数据
            try {
                $sample = $pdo->query("SELECT * FROM {$table} LIMIT 3")->fetchAll(PDO::FETCH_ASSOC);
                if (!empty($sample)) {
                    echo "<h4>表 {$table} 的样本数据:</h4>";
                    echo "<table>";
                    echo "<tr>";
                    foreach (array_keys($sample[0]) as $col) {
                        echo "<th>{$col}</th>";
                    }
                    echo "</tr>";
                    
                    foreach ($sample as $row) {
                        echo "<tr>";
                        foreach ($row as $val) {
                            echo "<td>", strlen($val) > 50 ? substr($val, 0, 50) . "..." : $val, "</td>";
                        }
                        echo "</tr>";
                    }
                    echo "</table>";
                }
            } catch (PDOException $e) {
                echo "<p class='warning'>无法获取表 {$table} 的样本数据: {$e->getMessage()}</p>";
            }
        }
    }
    
} catch (PDOException $e) {
    echo "✗ 表结构检查失败: " . $e->getMessage() . "\n";
}

echo "\n=== 测试完成 ===\n";
echo "所有测试都已完成，查看结果以了解数据库当前状态！\n";

// HTML尾部
if (php_sapi_name() !== 'cli') {
    echo '</body></html>';
}
?>