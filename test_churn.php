<?php
// 测试客户流失预测API的数据库连接
header('Content-Type: text/plain');

// 加载配置
require_once 'server/config.php';
$config = include 'server/config.php';

echo "Database Configuration:\n";
echo "Host: " . $config['host'] . "\n";
echo "Database: " . $config['database'] . "\n";
echo "Username: " . $config['username'] . "\n";
echo "\n";

try {
    // 使用PDO连接数据库
    $dsn = "mysql:host={$config['host']};dbname={$config['database']};charset={$config['charset']}";
    $conn = new PDO($dsn, $config['username'], $config['password']);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "✓ Connected to database successfully!\n\n";
    
    // 检查customers表是否存在
    $stmt = $conn->prepare("SHOW TABLES LIKE 'customers'");
    $stmt->execute();
    $tableExists = $stmt->rowCount() > 0;
    
    if ($tableExists) {
        echo "✓ Customers table exists!\n\n";
        
        // 检查表结构
        $stmt = $conn->prepare("DESCRIBE customers");
        $stmt->execute();
        $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo "Table Structure:\n";
        echo "----------------\n";
        foreach ($columns as $column) {
            echo $column['Field'] . " (" . $column['Type'] . ")\n";
        }
    } else {
        echo "✗ Customers table does NOT exist!\n\n";
        
        // 显示所有表
        $stmt = $conn->prepare("SHOW TABLES");
        $stmt->execute();
        $tables = $stmt->fetchAll(PDO::FETCH_NUM);
        
        echo "Available Tables:\n";
        echo "-----------------\n";
        foreach ($tables as $table) {
            echo $table[0] . "\n";
        }
    }
    
    $conn = null;
    
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

echo "\nTest completed!\n";
?>