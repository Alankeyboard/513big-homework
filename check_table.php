<?php
// Database configuration
define('DB_HOST', 'sql101.infinityfree.com');
define('DB_NAME', 'if0_39896514_wp284');
define('DB_USER', 'if0_39896514');
define('DB_PASSWORD', 'Lyy2956522720');

try {
    // Connect to database
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4", DB_USER, DB_PASSWORD);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "Database connection successful!<br><br>";
    
    // Check table structure
    echo "Checking wpyg_fc_subscribers table structure:<br>";
    $stmt = $pdo->query("DESCRIBE wpyg_fc_subscribers");
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<table border='1' cellpadding='5' cellspacing='0'>";
    echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
    
    foreach ($columns as $column) {
        echo "<tr>";
        echo "<td>" . $column['Field'] . "</td>";
        echo "<td>" . $column['Type'] . "</td>";
        echo "<td>" . $column['Null'] . "</td>";
        echo "<td>" . $column['Key'] . "</td>";
        echo "<td>" . $column['Default'] . "</td>";
        echo "<td>" . $column['Extra'] . "</td>";
        echo "</tr>";
    }
    
    echo "</table>";
    
    echo "<br><br>Checking for password-related columns:<br>";
    $password_columns = array_filter($columns, function($col) {
        return strpos($col['Field'], 'pass') !== false;
    });
    
    if (count($password_columns) > 0) {
        echo "Found password-related columns:<br>";
        foreach ($password_columns as $col) {
            echo "- " . $col['Field'] . " (" . $col['Type'] . ")<br>";
        }
    } else {
        echo "No password-related columns found!<br>";
    }
    
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}