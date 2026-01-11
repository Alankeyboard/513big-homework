<?php
/**
 * 数据库表完整性检查脚本
 * 检查WordPress数据库中是否包含所有必要的项目表
 */

// 设置响应类型为HTML
header('Content-Type: text/html; charset=utf-8');

echo '<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>数据库表完整性检查</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .container { max-width: 800px; margin: 0 auto; }
        h1 { color: #333; text-align: center; }
        .check-section { margin: 20px 0; padding: 15px; border: 1px solid #ddd; border-radius: 5px; }
        .table-list { display: flex; flex-wrap: wrap; gap: 10px; margin: 10px 0; }
        .table-item { padding: 8px 12px; border-radius: 4px; font-size: 14px; }
        .exists { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .missing { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .status { font-weight: bold; margin: 10px 0; }
        .success { color: #28a745; }
        .error { color: #dc3545; }
        .info { color: #17a2b8; }
    </style>
</head>
<body>
    <div class="container">
        <h1>数据库表完整性检查</h1>';

// 尝试连接数据库
$config_path = 'server/config.php';
if (file_exists($config_path)) {
    require_once $config_path;
    require_once 'server/Db.php';
    
    try {
        // 初始化数据库连接
        Db::conn(); // 连接数据库
        // 获取配置信息
        $config = require 'server/config.php';
        echo '<div class="check-section">
                <h3>数据库连接状态</h3>
                <div class="status success">✅ 数据库连接成功</div>
                <p>当前连接到: ' . $config['database'] . ' (用户名: ' . $config['username'] . ')</p>
              </div>';
        
        // 获取数据库中所有表
        $result = Db::query('SHOW TABLES');
        $existing_tables = [];
        foreach ($result as $row) {
            $existing_tables[] = reset($row);
        }
        
        echo '<div class="check-section">
                <h3>数据库中现有表 (' . count($existing_tables) . '个)</h3>
                <div class="table-list">';
        foreach ($existing_tables as $table) {
            echo '<span class="table-item exists">' . $table . '</span>';
        }
        echo '</div>
              </div>';
        
        // 定义所有必要的表
        $required_tables = [
            // WordPress核心表
            'wp_users',
            'wp_usermeta',
            
            // 项目用户系统
            'users',
            
            // 论坛功能
            'forum_posts',
            'forum_comments',
            
            // 产品系统
            'products',
            'categories',
            
            // 订单系统
            'orders',
            'order_items',
            
            // 购物车功能
            'carts',
            'cart_items',
            
            // 其他功能
            'surveys'
        ];
        
        // 检查必要的表
        $missing_tables = [];
        $found_tables = [];
        
        foreach ($required_tables as $table) {
            if (in_array($table, $existing_tables)) {
                $found_tables[] = $table;
            } else {
                $missing_tables[] = $table;
            }
        }
        
        echo '<div class="check-section">
                <h3>必要表检查结果</h3>
                <div class="status ' . (empty($missing_tables) ? 'success' : 'error') . '">
                    ' . (empty($missing_tables) ? '✅ 所有必要表都存在' : '❌ 缺少必要表') . '
                </div>
                
                <h4>已找到的必要表 (' . count($found_tables) . '/' . count($required_tables) . ')</h4>
                <div class="table-list">';
        foreach ($found_tables as $table) {
            echo '<span class="table-item exists">' . $table . '</span>';
        }
        echo '</div>
                
                ';
        
        if (!empty($missing_tables)) {
            echo '<h4>缺少的必要表 (' . count($missing_tables) . '个)</h4>
                <div class="table-list">';
            foreach ($missing_tables as $table) {
                echo '<span class="table-item missing">' . $table . '</span>';
            }
            echo '</div>
                <p class="info">提示: 可以运行 <code>db/migrate_to_wordpress.sql</code> 脚本创建缺失的表</p>';
        }
        
        echo '</div>';
        
        // 检查表中的数据量
        echo '<div class="check-section">
                <h3>关键表数据量检查</h3>';
        
        $key_tables = ['users', 'forum_posts', 'forum_comments', 'products', 'wp_users'];
        foreach ($key_tables as $table) {
            if (in_array($table, $existing_tables)) {
                $result = Db::query('SELECT COUNT(*) as count FROM ' . $table);
                $count = $result[0]['count'];
                echo '<p><strong>' . $table . ':</strong> ' . $count . ' 条记录</p>';
            }
        }
        
        echo '</div>';
        
    } catch (Exception $e) {
        echo '<div class="check-section">
                <h3>数据库连接错误</h3>
                <div class="status error">❌ 连接失败: ' . $e->getMessage() . '</div>
              </div>';
    }
} else {
    echo '<div class="check-section">
            <h3>配置文件错误</h3>
            <div class="status error">❌ 找不到配置文件: ' . $config_path . '</div>
            <p>请检查配置文件是否存在并包含正确的数据库信息</p>
          </div>';
}

echo '</div>
</body>
</html>';