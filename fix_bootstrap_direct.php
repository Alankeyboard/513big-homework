<?php
// 直接修复bootstrap.php文件中的重复代码问题
$bootstrapFile = 'd:\\学校\\外教\\513\\7\\server\\api\\bootstrap.php';

// 正确的文件内容
$fixedContent = '<?php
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

// 写入文件
$success = file_put_contents($bootstrapFile, $fixedContent);

if ($success !== false) {
    echo '✅ bootstrap.php 文件修复成功！';
    echo '<br>已删除重复代码，保留单一完整版本。';
    echo '<br>数据库配置保持不变，仍使用 wp284 数据库。';
} else {
    echo '❌ bootstrap.php 文件修复失败！';
    echo '<br>请检查文件权限或手动修改。';
}
?>