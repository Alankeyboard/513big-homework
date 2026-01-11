<?php
// 模拟CSV导出功能测试

header('Content-Type: text/plain; charset=utf-8');
echo "=== CSV Export Functionality Test ===\n\n";

// 测试1：模拟用户分析CSV导出
echo "1. Customer Profile CSV Export Test:\n";
echo "   Generating customer_profile.csv...\n";

try {
    // 模拟用户数据
    $user = [
        'id' => 1,
        'username' => 'testuser',
        'email' => 'test@example.com',
        'full_name' => 'Test User'
    ];
    
    // 模拟订单统计
    $orders = [
        'orders_count' => 5,
        'total_spent' => 125.50,
        'last_order_date' => '2025-12-20'
    ];
    
    // 模拟产品分类偏好
    $categoryPreferences = [
        ['category' => 'Fruits', 'purchase_count' => 2],
        ['category' => 'Vegetables', 'purchase_count' => 3]
    ];
    
    // 模拟CSV内容生成
    $csvContent = "User Information\n";
    $csvContent .= "User ID,Username,Email,Full Name\n";
    $csvContent .= "{$user['id']},{$user['username']},{$user['email']},{$user['full_name']}\n\n";
    
    $csvContent .= "Order Statistics\n";
    $csvContent .= "Total Orders,Total Spent,Last Order Date\n";
    $csvContent .= "{$orders['orders_count']},{$orders['total_spent']},{$orders['last_order_date']}\n\n";
    
    $csvContent .= "Product Category Preferences\n";
    $csvContent .= "Category,Purchase Count\n";
    foreach ($categoryPreferences as $pref) {
        $csvContent .= "{$pref['category']},{$pref['purchase_count']}\n";
    }
    
    echo "   ✅ CSV content generated successfully\n";
    echo "   Sample content: " . substr($csvContent, 0, 150) . "...\n";
    
} catch (Exception $e) {
    echo "   ❌ Error: " . $e->getMessage() . "\n";
}

// 测试2：模拟销售分析CSV导出
echo "\n2. Sales Analytics CSV Export Test:\n";
echo "   Generating sales_analytics.csv...\n";

try {
    // 模拟销售数据
    $monthlySales = [
        ['month' => '2025-11', 'order_count' => 120, 'total_amount' => 3500.75],
        ['month' => '2025-12', 'order_count' => 150, 'total_amount' => 4200.50]
    ];
    
    // 模拟CSV内容生成
    $csvContent = "Monthly Sales Data\n";
    $csvContent .= "Month,Order Count,Total Amount\n";
    foreach ($monthlySales as $sale) {
        $csvContent .= "{$sale['month']},{$sale['order_count']},{$sale['total_amount']}\n";
    }
    
    echo "   ✅ CSV content generated successfully\n";
    echo "   Sample content: " . substr($csvContent, 0, 100) . "...\n";
    
} catch (Exception $e) {
    echo "   ❌ Error: " . $e->getMessage() . "\n";
}

// 测试3：模拟满意度分析CSV导出
echo "\n3. Satisfaction Analytics CSV Export Test:\n";
echo "   Generating satisfaction_analytics.csv...\n";

try {
    // 模拟满意度数据
    $surveyOverview = [
        'avg_rating' => 4.2,
        'total_surveys' => 85
    ];
    
    $ratingDistribution = [
        ['rating' => 5, 'count' => 45],
        ['rating' => 4, 'count' => 25],
        ['rating' => 3, 'count' => 10],
        ['rating' => 2, 'count' => 3],
        ['rating' => 1, 'count' => 2]
    ];
    
    // 模拟CSV内容生成
    $csvContent = "Survey Overview\n";
    $csvContent .= "Average Rating,Total Surveys\n";
    $csvContent .= "{$surveyOverview['avg_rating']},{$surveyOverview['total_surveys']}\n\n";
    
    $csvContent .= "Rating Distribution\n";
    $csvContent .= "Rating,Count\n";
    foreach ($ratingDistribution as $dist) {
        $csvContent .= "{$dist['rating']},{$dist['count']}\n";
    }
    
    echo "   ✅ CSV content generated successfully\n";
    echo "   Sample content: " . substr($csvContent, 0, 100) . "...\n";
    
} catch (Exception $e) {
    echo "   ❌ Error: " . $e->getMessage() . "\n";
}

echo "\n=== Test Summary ===\n";
echo "All CSV export tests completed!\n";
echo "\nTo test actual download functionality, visit: http://localhost:8080/test_csv_download.php\n";
?>