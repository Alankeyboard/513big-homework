<?php
// 直接修复bootstrap.php文件中的重复代码问题
$bootstrapFile = __DIR__ . '/server/api/bootstrap.php';

// 读取当前文件内容
$content = file_get_contents($bootstrapFile);
if ($content === false) {
    die('无法读取bootstrap.php文件');
}

// 创建新的文件内容，删除重复代码
$newContent = '<?php
// 确保没有任何输出之前发送头信息
ob_start();

require_once __DIR__ . \'/../Db.php\';

// 添加CORS头解决跨域问题
header(\'Access-Control-Allow-Origin: *\');
header(\'Access-Control-Allow-Credentials: true\');
header(\'Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS\');
header(\'Access-Control-Allow-Headers: Origin, Content-Type, Accept, Authorization, X-Requested-With\');
header(\'Content-Type: application/json; charset=utf-8\');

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
        $json = json_encode([\'error\' => \'JSON编码失败\', \'details\' => json_last_error_msg()]);
    }
    
    echo $json;
    exit;
}

function require_fields(array $fields): void {
    foreach ($fields as $f) {
        if (!isset($_POST[$f]) || $_POST[$f] === \'\') {
            respond([\'error\' => "缺少字段: $f"], 400);
        }
    }
}

function current_user_id(): int {
    return isset($_SESSION[\'user_id\']) ? (int)$_SESSION[\'user_id\'] : 0;
}

function require_admin(): void {
    $uid = current_user_id();
    if ($uid <= 0) respond([\'error\' => \'未登录\'], 401);
    $rows = Db::query(\'SELECT role, status FROM users WHERE id = ? LIMIT 1\', [$uid]);
    if (!$rows || $rows[0][\'status\'] !== \'active\' || $rows[0][\'role\'] !== \'admin\') {
        respond([\'error\' => \'无权限\'], 403);
    }
}
';

// 写入新内容
if (file_put_contents($bootstrapFile, $newContent)) {
    echo 'bootstrap.php文件修复成功！<br>';
    echo '已删除重复代码，添加了正确的错误处理和CORS支持。<br>';
    echo '数据库配置保持不变，仍使用原来的wp数据库。<br>';
    
    // 测试修复效果
    echo '<br>测试修复效果：<br>';
    try {
        require_once __DIR__ . '/server/api/bootstrap.php';
        echo '✓ bootstrap.php文件加载成功<br>';
        
        // 测试数据库连接
        $pdo = Db::conn();
        echo '✓ 数据库连接成功<br>';
        
        // 测试forum_posts表是否存在
        $result = $pdo->query("SHOW TABLES LIKE 'forum_posts'");
        if ($result->rowCount() > 0) {
            echo '✓ forum_posts表存在<br>';
        } else {
            echo '⚠ forum_posts表不存在，请先运行create_forum_tables.html创建表<br>';
        }
        
    } catch (Exception $e) {
        echo '✗ 测试失败：' . $e->getMessage() . '<br>';
    }
    
} else {
    echo 'bootstrap.php文件修复失败，请检查文件权限！<br>';
}
?>