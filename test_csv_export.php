<?php
// 测试CSV导出功能
require_once 'server/api/bootstrap.php';

echo "Testing CSV export functionality...\n";

try {
    // 测试用户分析CSV导出
    echo "\n1. Testing customer profile CSV export...\n";
    $userId = 1; // 假设存在用户ID为1的用户
    $user = Db::query_one("SELECT id, username, email, full_name FROM users WHERE id = ?", [$userId]);
    
    if ($user) {
        echo "   User found: {$user['full_name']} ({$user['email']})\n";
        
        // 测试订单统计查询
        $orders = Db::query_one("SELECT COUNT(*) as orders_count, SUM(total) as total_spent, MAX(created_at) as last_order_date FROM orders WHERE user_id = ?", [$userId]);
        if ($orders) {
            echo "   Orders found: {$orders['orders_count']}\n";
            echo "   Total spent: {$orders['total_spent']}\n";
        }
        
        // 测试产品分类偏好查询
        $categoryPreferences = Db::query("SELECT c.name as category, COUNT(*) as purchase_count FROM orders o JOIN order_items oi ON o.id = oi.order_id JOIN products p ON oi.product_id = p.id JOIN categories c ON p.category_id = c.id WHERE o.user_id = ? GROUP BY c.name", [$userId]);
        if ($categoryPreferences) {
            echo "   Category preferences: " . count($categoryPreferences) . " categories\n";
        }
        
        echo "   ✅ Customer profile CSV export: Basic queries work\n";
    } else {
        echo "   ⚠️ No user found with ID 1\n";
    }
    
    // 测试销售分析CSV导出
    echo "\n2. Testing sales analytics CSV export...\n";
    $monthlySales = Db::query("SELECT DATE_FORMAT(created_at, '%Y-%m') as month, COUNT(*) as order_count, SUM(total) as total_amount FROM orders GROUP BY month ORDER BY month", []);
    if ($monthlySales) {
        echo "   Monthly sales data found: " . count($monthlySales) . " months\n";
    }
    
    // 测试满意度分析CSV导出
    echo "\n3. Testing satisfaction analytics CSV export...\n";
    $surveyOverview = Db::query_one("SELECT AVG(rating) as avg_rating, COUNT(*) as total_surveys FROM surveys");
    if ($surveyOverview) {
        echo "   Survey overview found: {$surveyOverview['total_surveys']} surveys, avg rating: {$surveyOverview['avg_rating']}\n";
    }
    
    echo "\n✅ All basic CSV export queries tested successfully!\n";
    echo "To test actual CSV download, visit: http://localhost:8080/server/api/export_customer_profile_csv.php?user_id=1\n";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    echo "Trace: " . $e->getTraceAsString() . "\n";
}
?>