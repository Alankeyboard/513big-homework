<?php
// 测试CSV下载功能

echo "<html><head><title>CSV Export Test</title></head><body>";
echo "<h1>CSV Export Functionality Test</h1>";
echo "<p>Click the buttons below to test CSV download functionality:</p>";
echo "<ul>";
echo "<li><a href='test_csv_download.php?type=customer' target='_blank'>Download Customer Profile CSV</a></li>";
echo "<li><a href='test_csv_download.php?type=sales' target='_blank'>Download Sales Analytics CSV</a></li>";
echo "<li><a href='test_csv_download.php?type=satisfaction' target='_blank'>Download Satisfaction Analytics CSV</a></li>";
echo "</ul>";

// 处理CSV下载请求
if (isset($_GET['type'])) {
    $type = $_GET['type'];
    
    switch ($type) {
        case 'customer':
            // 模拟用户分析CSV
            $filename = 'customer_profile.csv';
            
            // 设置CSV头
            header('Content-Type: text/csv; charset=utf-8');
            header('Content-Disposition: attachment; filename=' . $filename);
            
            // 打开输出流
            $output = fopen('php://output', 'w');
            
            // 写入用户信息
            fputcsv($output, ['User Information']);
            fputcsv($output, ['User ID', 'Username', 'Email', 'Full Name']);
            fputcsv($output, [1, 'testuser', 'test@example.com', 'Test User']);
            fputcsv($output, []);
            
            // 写入订单统计
            fputcsv($output, ['Order Statistics']);
            fputcsv($output, ['Total Orders', 'Total Spent', 'Last Order Date']);
            fputcsv($output, [5, 125.50, '2025-12-20']);
            fputcsv($output, []);
            
            // 写入产品分类偏好
            fputcsv($output, ['Product Category Preferences']);
            fputcsv($output, ['Category', 'Purchase Count']);
            fputcsv($output, ['Fruits', 2]);
            fputcsv($output, ['Vegetables', 3]);
            
            fclose($output);
            exit;
            
        case 'sales':
            // 模拟销售分析CSV
            $filename = 'sales_analytics.csv';
            
            // 设置CSV头
            header('Content-Type: text/csv; charset=utf-8');
            header('Content-Disposition: attachment; filename=' . $filename);
            
            // 打开输出流
            $output = fopen('php://output', 'w');
            
            // 写入月度销售数据
            fputcsv($output, ['Monthly Sales Data']);
            fputcsv($output, ['Month', 'Order Count', 'Total Amount']);
            fputcsv($output, ['2025-11', 120, 3500.75]);
            fputcsv($output, ['2025-12', 150, 4200.50]);
            
            fclose($output);
            exit;
            
        case 'satisfaction':
            // 模拟满意度分析CSV
            $filename = 'satisfaction_analytics.csv';
            
            // 设置CSV头
            header('Content-Type: text/csv; charset=utf-8');
            header('Content-Disposition: attachment; filename=' . $filename);
            
            // 打开输出流
            $output = fopen('php://output', 'w');
            
            // 写入调查概览
            fputcsv($output, ['Survey Overview']);
            fputcsv($output, ['Average Rating', 'Total Surveys']);
            fputcsv($output, [4.2, 85]);
            fputcsv($output, []);
            
            // 写入评分分布
            fputcsv($output, ['Rating Distribution']);
            fputcsv($output, ['Rating', 'Count']);
            fputcsv($output, [5, 45]);
            fputcsv($output, [4, 25]);
            fputcsv($output, [3, 10]);
            fputcsv($output, [2, 3]);
            fputcsv($output, [1, 2]);
            
            fclose($output);
            exit;
    }
}

echo "</body></html>";
?>