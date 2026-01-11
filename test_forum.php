<?php
// 测试论坛功能是否正常工作
require_once __DIR__ . '/server/Db.php';

// 设置页面标题
$title = '论坛功能测试';

// 测试数据库连接
$dbConnected = false;
$tablesExist = false;
$error = '';

try {
    // 测试数据库连接
    $pdo = Db::conn();
    $dbConnected = true;
    
    // 测试表是否存在
    $result = $pdo->query("SHOW TABLES LIKE 'forum_posts'");
    $tablesExist = $result->rowCount() > 0;
    
    // 测试是否有数据
    $postCount = 0;
    if ($tablesExist) {
        $result = $pdo->query("SELECT COUNT(*) FROM forum_posts");
        $postCount = $result->fetchColumn();
    }
    
} catch (PDOException $e) {
    $error = '数据库连接错误: ' . $e->getMessage();
} catch (Exception $e) {
    $error = '错误: ' . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title; ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f5f5f5;
        }
        .container {
            background-color: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        h1 {
            color: #333;
            text-align: center;
        }
        .test-result {
            margin: 20px 0;
            padding: 15px;
            border-radius: 4px;
        }
        .success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .info {
            background-color: #d1ecf1;
            color: #0c5460;
            border: 1px solid #bee5eb;
        }
        .btn {
            display: inline-block;
            padding: 10px 20px;
            margin: 10px 5px;
            background-color: #28a745;
            color: white;
            border: none;
            border-radius: 4px;
            text-decoration: none;
            cursor: pointer;
        }
        .btn:hover {
            background-color: #218838;
        }
        .btn-secondary {
            background-color: #6c757d;
        }
        .btn-secondary:hover {
            background-color: #545b62;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        th, td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1><?php echo $title; ?></h1>
        
        <?php if ($error): ?>
            <div class="test-result error">
                <strong>错误:</strong> <?php echo $error; ?>
            </div>
        <?php else: ?>
            <div class="test-result success">
                <strong>成功:</strong> 数据库连接正常
            </div>
            
            <?php if ($tablesExist): ?>
                <div class="test-result success">
                    <strong>成功:</strong> 论坛表已创建
                </div>
                <div class="test-result info">
                    <strong>帖子数量:</strong> <?php echo $postCount; ?> 条
                </div>
            <?php else: ?>
                <div class="test-result error">
                    <strong>错误:</strong> 论坛表未创建
                </div>
            <?php endif; ?>
        <?php endif; ?>
        
        <div class="test-result info">
            <h3>操作指南:</h3>
            <ol>
                <li><?php if (!$tablesExist): ?><strong>首先，点击"创建论坛表"按钮来创建论坛所需的数据库表</strong><?php else: ?>论坛表已创建<?php endif; ?></li>
                <li>然后，点击"访问论坛"按钮来测试论坛功能</li>
                <li>登录后尝试发布一个帖子，然后刷新页面查看帖子是否显示</li>
                <li>如果遇到问题，请查看此页面的测试结果</li>
            </ol>
        </div>
        
        <div style="text-align: center;">
            <?php if (!$tablesExist): ?>
                <a href="db/create_forum_tables.php" class="btn">创建论坛表</a>
            <?php endif; ?>
            <a href="forum.html" class="btn btn-secondary">访问论坛</a>
            <a href="create_forum_tables.html" class="btn btn-secondary">查看创建指南</a>
        </div>
        
        <?php if ($tablesExist && $postCount > 0): ?>
            <div>
                <h3>现有帖子:</h3>
                <table>
                    <tr>
                        <th>ID</th>
                        <th>标题</th>
                        <th>作者</th>
                        <th>创建时间</th>
                    </tr>
                    <?php
                    // 获取最新的5条帖子
                    $result = $pdo->query("SELECT id, title, author, created_at FROM forum_posts ORDER BY created_at DESC LIMIT 5");
                    while ($row = $result->fetch(PDO::FETCH_ASSOC)): ?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td><?php echo htmlspecialchars($row['title']); ?></td>
                            <td><?php echo htmlspecialchars($row['author']); ?></td>
                            <td><?php echo $row['created_at']; ?></td>
                        </tr>
                    <?php endwhile; ?>
                </table>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>