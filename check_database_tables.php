<?php
// 检查数据库表结构的脚本
require_once 'server/Db.php';

echo '<h2>数据库表结构检查</h2>';
echo '<p>当前数据库: ' . require('server/config.php')['database'] . '</p>';

try {
    // 获取所有表
    $tables = Db::query("SHOW TABLES");
    
    echo '<h3>数据库中存在的表:</h3>';
    echo '<ul>';
    foreach ($tables as $table) {
        $tableName = reset($table);
        echo '<li>' . $tableName . '</li>';
        
        // 获取表结构
        $columns = Db::query("DESCRIBE {$tableName}");
        echo '<ul>';
        foreach ($columns as $column) {
            echo '<li>' . $column['Field'] . ' (' . $column['Type'] . ')</li>';
        }
        echo '</ul>';
    }
    echo '</ul>';
    
    // 检查关键表是否存在
    $requiredTables = ['users', 'products', 'categories', 'forum_posts', 'subscriber'];
    echo '<h3>关键表存在性检查:</h3>';
    echo '<ul>';
    foreach ($requiredTables as $table) {
        $exists = false;
        foreach ($tables as $existingTable) {
            if (reset($existingTable) === $table) {
                $exists = true;
                break;
            }
        }
        echo '<li>' . $table . ': ' . ($exists ? '<span style="color:green;">✓ 存在</span>' : '<span style="color:red;">✗ 不存在</span>') . '</li>';
    }
    echo '</ul>';
    
    // 测试用户数据查询
    echo '<h3>用户数据测试查询:</h3>';
    try {
        $users = Db::query("SELECT * FROM users LIMIT 5");
        echo '<p>users表数据 (前5条):</p>';
        echo '<pre>' . print_r($users, true) . '</pre>';
    } catch (Exception $e) {
        echo '<p style="color:red;">查询users表失败: ' . $e->getMessage() . '</p>';
    }
    
    try {
        $subscribers = Db::query("SELECT * FROM subscriber LIMIT 5");
        echo '<p>subscriber表数据 (前5条):</p>';
        echo '<pre>' . print_r($subscribers, true) . '</pre>';
    } catch (Exception $e) {
        echo '<p style="color:red;">查询subscriber表失败: ' . $e->getMessage() . '</p>';
    }
    
    // 测试论坛数据查询
    try {
        $posts = Db::query("SELECT * FROM forum_posts LIMIT 5");
        echo '<p>forum_posts表数据 (前5条):</p>';
        echo '<pre>' . print_r($posts, true) . '</pre>';
    } catch (Exception $e) {
        echo '<p style="color:red;">查询forum_posts表失败: ' . $e->getMessage() . '</p>';
    }
    
} catch (Exception $e) {
    echo '<p style="color:red;">数据库连接错误: ' . $e->getMessage() . '</p>';
}