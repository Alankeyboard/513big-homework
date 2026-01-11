<?php
/**
 * AJAX接口：获取订阅者数据
 * 用于实时更新subscribe.php页面的订阅者列表
 */

// 设置响应类型为JSON
header('Content-Type: application/json');

// 初始化响应数据
$response = [
    'success' => false,
    'subscribers' => [],
    'total' => 0,
    'error' => ''
];

try {
    // 连接到数据库
    require_once 'server/Db.php';
    
    // 从wpyg_fc_subscribers表获取用户信息
    $subscribers = Db::query("SELECT 
        id,
        first_name,
        last_name,
        email
    FROM wpyg_fc_subscribers
    ORDER BY id DESC");
    
    // 处理没有填写姓名的用户
    foreach ($subscribers as &$subscriber) {
        if (empty($subscriber['first_name'])) {
            $subscriber['first_name'] = 'N/A';
        }
        if (empty($subscriber['last_name'])) {
            $subscriber['last_name'] = 'N/A';
        }
    }
    
    // 更新响应数据
    $response['success'] = true;
    $response['subscribers'] = $subscribers;
    $response['total'] = count($subscribers);
    
} catch (PDOException $e) {
    // 数据库连接失败时的处理
    $response['error'] = '数据库连接失败: ' . $e->getMessage();
} catch (Exception $e) {
    // 其他错误处理
    $response['error'] = '获取数据失败: ' . $e->getMessage();
}

// 输出JSON响应
echo json_encode($response);
?><?php
/**
 * AJAX接口：获取订阅者数据
 * 用于实时更新subscribe.php页面的订阅者列表
 */

// 设置响应类型为JSON
header('Content-Type: application/json');

// 初始化响应数据
$response = [
    'success' => false,
    'subscribers' => [],
    'total' => 0,
    'error' => ''
];

try {
    // 连接到数据库
    require_once 'server/Db.php';
    
    // 从wpyg_fc_subscribers表获取用户信息
    $subscribers = Db::query("SELECT 
        id,
        first_name,
        last_name,
        email
    FROM wpyg_fc_subscribers
    ORDER BY id DESC");
    
    // 处理没有填写姓名的用户
    foreach ($subscribers as &$subscriber) {
        if (empty($subscriber['first_name'])) {
            $subscriber['first_name'] = 'N/A';
        }
        if (empty($subscriber['last_name'])) {
            $subscriber['last_name'] = 'N/A';
        }
    }
    
    // 更新响应数据
    $response['success'] = true;
    $response['subscribers'] = $subscribers;
    $response['total'] = count($subscribers);
    
} catch (PDOException $e) {
    // 数据库连接失败时的处理
    $response['error'] = '数据库连接失败: ' . $e->getMessage();
} catch (Exception $e) {
    // 其他错误处理
    $response['error'] = '获取数据失败: ' . $e->getMessage();
}

// 输出JSON响应
echo json_encode($response);
?>