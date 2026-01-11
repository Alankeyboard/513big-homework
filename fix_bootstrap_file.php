<?php
/**
 * 修复bootstrap.php文件中的重复代码问题
 */

// 定义要修改的文件路径
$bootstrap_file = 'd:\\学校\\外教\\513\\7\\server\\api\\bootstrap.php';

// 正确的文件内容
$new_content = <<<'EOL'
<?php
// 确保没有任何输出之前发送头信息
ob_start();

require_once __DIR__ . '/../Db.php';

// 添加CORS头解决跨域问题
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Credentials: true');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Origin, Content-Type, Accept, Authorization, X-Requested-With');
header('Content-Type: application/json; charset=utf-8');

session_start();

function respond($data, int $code = 200): void {
    // 清除任何可能的缓冲区输出
    if (ob_get_length() > 0) {
        ob_clean();
    }
    
    http_response_code($code);
    
    // 确保输出有效的JSON
    $json = json_encode($data, JSON_UNESCAPED_UNICODE | JSON_NUMERIC_CHECK);
    if ($json === false) {
        // 如果JSON编码失败，输出一个基本的错误响应
        $json = json_encode(['error' => 'JSON编码失败', 'details' => json_last_error_msg()]);
    }
    
    echo $json;
    exit;
}

function require_fields(array $fields): void {
    foreach ($fields as $f) {
        if (!isset($_POST[$f]) || $_POST[$f] === '') {
            respond(['error' => "缺少字段: $f"], 400);
        }
    }
}

function current_user_id(): int {
    return isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : 0;
}

function require_admin(): void {
    $uid = current_user_id();
    if ($uid <= 0) respond(['error' => '未登录'], 401);
    $rows = Db::query('SELECT role, status FROM users WHERE id = ? LIMIT 1', [$uid]);
    if (!$rows || $rows[0]['status'] !== 'active' || $rows[0]['role'] !== 'admin') {
        respond(['error' => '无权限'], 403);
    }
}
EOL;

// 写入新内容
echo "开始修复bootstrap.php文件...\n";
if (file_put_contents($bootstrap_file, $new_content)) {
    echo "✅ bootstrap.php文件修复成功！\n";
    echo "已删除重复代码，保留了单一的正确版本。\n";
    
    // 验证修复结果
    echo "\n验证修复结果：\n";
    $content = file_get_contents($bootstrap_file);
    if (strpos($content, '<?php') === 0 && substr_count($content, '<?php') === 1) {
        echo "✅ 已确认只有一个PHP开始标签\n";
    } else {
        echo "❌ 仍然存在多个PHP标签\n";
    }
    
    if (substr_count($content, 'require_once __DIR__ . \'/../Db.php\';') === 1) {
        echo "✅ 已确认只有一个Db.php导入\n";
    } else {
        echo "❌ 仍然存在多个Db.php导入\n";
    }
    
    if (substr_count($content, 'session_start();') === 1) {
        echo "✅ 已确认只有一个session_start()调用\n";
    } else {
        echo "❌ 仍然存在多个session_start()调用\n";
    }
    
} else {
    echo "❌ bootstrap.php文件修复失败！请检查文件权限。\n";
}

echo "\n修复完成。";
?>