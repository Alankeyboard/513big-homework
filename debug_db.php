<?php
/**
 * 数据库连接调试脚本
 */

// 设置显示所有错误
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

echo "=== 数据库连接调试 ===\n\n";

// 检查配置文件
$config_file = 'server/config.php';
$example_config_file = 'server/config.example.php';

echo "1. 检查配置文件\n";
if (file_exists($config_file)) {
    echo "   ✓ config.php 存在\n";
} else {
    echo "   ✗ config.php 不存在\n";
}

if (file_exists($example_config_file)) {
    echo "   ✓ config.example.php 存在\n";
} else {
    echo "   ✗ config.example.php 不存在\n";
}

// 加载配置文件
echo "\n2. 加载配置信息\n";
try {
    $config = require $config_file;
    echo "   配置文件内容:\n";
    echo "     主机名: " . $config['host'] . "\n";
    echo "     数据库名: " . $config['database'] . "\n";
    echo "     用户名: " . $config['username'] . "\n";
    echo "     密码: 已设置\n";
} catch (Exception $e) {
    echo "   ✗ 加载配置文件失败: " . $e->getMessage() . "\n";
}

// 测试数据库连接
echo "\n3. 测试数据库连接\n";
try {
    require_once 'server/Db.php';
    
    // 尝试连接
    $db = Db::conn();
    echo "   ✓ 数据库连接成功\n";
    
    // 获取数据库版本
    $version = $db->query("SELECT VERSION() as version")[0]['version'];
    echo "   数据库版本: " . $version . "\n";
    
    // 获取当前数据库
    $current_db = $db->query("SELECT DATABASE() as dbname")[0]['dbname'];
    echo "   当前连接的数据库: " . $current_db . "\n";
    
    // 检查forum_posts表是否存在
    $table_exists = $db->query("SHOW TABLES LIKE 'forum_posts'");
    if (!empty($table_exists)) {
        echo "   ✓ forum_posts表存在\n";
        
        // 检查表结构
        $columns = $db->query("DESCRIBE forum_posts");
        $columns = is_array($columns) ? $columns : [];
        echo "   表结构: " . count($columns) . " 个字段\n";
        foreach ($columns as $col) {
            echo "     - " . $col['Field'] . " (" . $col['Type'] . ")\n";
        }
        
        // 检查是否有数据
        $count_result = $db->query("SELECT COUNT(*) as count FROM forum_posts");
        $count = !empty($count_result) ? $count_result[0]['count'] : 0;
        echo "   表中数据数量: " . $count . "\n";
    } else {
        echo "   ✗ forum_posts表不存在\n";
        
        // 检查所有表
        $all_tables = $db->query("SHOW TABLES");
        $all_tables = is_array($all_tables) ? $all_tables : [];
        echo "   当前数据库中的所有表: " . count($all_tables) . " 个\n";
        foreach ($all_tables as $table) {
            echo "     - " . reset($table) . "\n";
        }
    }
    
} catch (PDOException $e) {
    echo "   ✗ PDO异常: " . $e->getMessage() . "\n";
    if (strpos($e->getMessage(), 'Unknown database') !== false) {
        echo "   原因: 数据库不存在\n";
    } elseif (strpos($e->getMessage(), 'Access denied') !== false) {
        echo "   原因: 用户名或密码错误\n";
    } elseif (strpos($e->getMessage(), 'Connection refused') !== false) {
        echo "   原因: 连接被拒绝，可能是主机名错误\n";
    }
} catch (Exception $e) {
    echo "   ✗ 其他异常: " . $e->getMessage() . "\n";
}

echo "\n=== 调试完成 ===\n";
?>
/**
 * 数据库连接调试脚本
 */

// 设置显示所有错误
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

echo "=== 数据库连接调试 ===\n\n";

// 检查配置文件
$config_file = 'server/config.php';
$example_config_file = 'server/config.example.php';

echo "1. 检查配置文件\n";
if (file_exists($config_file)) {
    echo "   ✓ config.php 存在\n";
} else {
    echo "   ✗ config.php 不存在\n";
}

if (file_exists($example_config_file)) {
    echo "   ✓ config.example.php 存在\n";
} else {
    echo "   ✗ config.example.php 不存在\n";
}

// 加载配置文件
echo "\n2. 加载配置信息\n";
try {
    $config = require $config_file;
    echo "   配置文件内容:\n";
    echo "     主机名: " . $config['host'] . "\n";
    echo "     数据库名: " . $config['database'] . "\n";
    echo "     用户名: " . $config['username'] . "\n";
    echo "     密码: 已设置\n";
} catch (Exception $e) {
    echo "   ✗ 加载配置文件失败: " . $e->getMessage() . "\n";
}

// 测试数据库连接
echo "\n3. 测试数据库连接\n";
try {
    require_once 'server/Db.php';
    
    // 尝试连接
    $db = Db::conn();
    echo "   ✓ 数据库连接成功\n";
    
    // 获取数据库版本
    $version = $db->query("SELECT VERSION() as version")[0]['version'];
    echo "   数据库版本: " . $version . "\n";
    
    // 检查当前数据库
    $current_db = $db->query("SELECT DATABASE() as dbname")[0]['dbname'];
    echo "   当前连接的数据库: " . $current_db . "\n";
    
    // 检查forum_posts表是否存在
    $table_exists = $db->query("SHOW TABLES LIKE 'forum_posts'");
    if (!empty($table_exists)) {
        echo "   ✓ forum_posts表存在\n";
        
        // 检查表结构
        $columns = $db->query("DESCRIBE forum_posts");
        echo "   表结构: " . count($columns) . " 个字段\n";
        foreach ($columns as $col) {
            echo "     - " . $col['Field'] . " (" . $col['Type'] . ")\n";
        }
        
        // 检查是否有数据
        $count = $db->query("SELECT COUNT(*) as count FROM forum_posts")[0]['count'];
        echo "   表中数据数量: " . $count . "\n";
    } else {
        echo "   ✗ forum_posts表不存在\n";
        
        // 检查所有表
        $all_tables = $db->query("SHOW TABLES");
        echo "   当前数据库中的所有表: " . count($all_tables) . " 个\n";
        foreach ($all_tables as $table) {
            echo "     - " . reset($table) . "\n";
        }
    }
    
} catch (PDOException $e) {
    echo "   ✗ PDO异常: " . $e->getMessage() . "\n";
    if (strpos($e->getMessage(), 'Unknown database') !== false) {
        echo "   原因: 数据库不存在\n";
    } elseif (strpos($e->getMessage(), 'Access denied') !== false) {
        echo "   原因: 用户名或密码错误\n";
    } elseif (strpos($e->getMessage(), 'Connection refused') !== false) {
        echo "   原因: 连接被拒绝，可能是主机名错误\n";
    }
} catch (Exception $e) {
    echo "   ✗ 其他异常: " . $e->getMessage() . "\n";
}

echo "\n=== 调试完成 ===\n";
?>