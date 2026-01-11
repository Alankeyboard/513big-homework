<?php
// Test database connection and table structure
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Database configuration
$db_config = [
    'host' => 'sql101.infinityfree.com',
    'dbname' => 'if0_39896514_wp284',
    'username' => 'if0_39896514',
    'password' => 'Lyy2956522720',
    'charset' => 'utf8mb4'
];

echo "Testing database connection...<br>";

try {
    $dsn = sprintf('mysql:host=%s;dbname=%s;charset=%s', 
        $db_config['host'], 
        $db_config['dbname'], 
        $db_config['charset']
    );
    
    $pdo = new PDO($dsn, $db_config['username'], $db_config['password'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
    
    echo "✅ Database connection successful!<br><br>";
    
    // Test table structure
    echo "Testing table structure...<br>";
    $stmt = $pdo->query("DESCRIBE wpyg_fc_subscribers");
    $columns = $stmt->fetchAll();
    
    echo "Table columns:<br>";
    echo "<table border='1' cellpadding='5' cellspacing='0'>";
    echo "<tr><th>Column</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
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
    echo "</table><br>";
    
    // Test inserting a simple record
    echo "Testing simple insert...<br>";
    try {
        $test_email = "test_" . time() . "@example.com";
        $stmt = $pdo->prepare("INSERT INTO wpyg_fc_subscribers (email, first_name, last_name, password) VALUES (?, ?, ?, ?)");
        $result = $stmt->execute([$test_email, "Test", "User", password_hash("test123", PASSWORD_DEFAULT)]);
        
        if ($result) {
            echo "✅ Simple insert successful!<br>";
            echo "Inserted user with email: {$test_email}<br>";
            
            // Clean up
            $stmt = $pdo->prepare("DELETE FROM wpyg_fc_subscribers WHERE email = ?");
            $stmt->execute([$test_email]);
            echo "✅ Test record cleaned up.<br>";
        } else {
            echo "❌ Simple insert failed!<br>";
        }
    } catch (PDOException $e) {
        echo "❌ Insert test failed: " . $e->getMessage() . "<br>";
    }
    
} catch (PDOException $e) {
    echo "❌ Database connection failed: " . $e->getMessage() . "<br>";
}

echo "<br>Test completed.";
?>