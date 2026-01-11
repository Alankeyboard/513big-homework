<?php
// =============== PHP 代码开始 ===============
// 开启所有错误报告
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// 记录开始执行
error_log("subscribe.php 开始执行");

$users = [];
$error_message = '';

try {
    // 检查配置文件是否存在
    $config_path = 'server/config_wp.php';
    if (!file_exists($config_path)) {
        throw new Exception('配置文件 ' . $config_path . ' 不存在');
    }
    
    // 直接包含配置文件
    $config = require $config_path;
    error_log("配置文件加载成功，数据库: " . $config['dbname']);
    
    // 创建数据库连接
    $dsn = "mysql:host={$config['host']};dbname={$config['dbname']};charset={$config['charset']}";
    error_log("连接DSN: " . $dsn);
    
    $pdo = new PDO($dsn, $config['username'], $config['password'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
    
    error_log("数据库连接成功");
    
    // 查询数据
    $sql = "SELECT 
        id,
        first_name,
        last_name,
        email,
        created_at
    FROM wpyg_fc_subscribers
    ORDER BY id DESC";
    
    error_log("执行SQL: " . $sql);
    
    $stmt = $pdo->query($sql);
    $users = $stmt->fetchAll();
    
    error_log("查询成功，获取到 " . count($users) . " 条记录");
    
    // 处理数据
    foreach ($users as &$user) {
        if (empty($user['first_name'])) {
            $user['first_name'] = 'N/A';
        }
        if (empty($user['last_name'])) {
            $user['last_name'] = 'N/A';
        }
        // 格式化日期
        if (!empty($user['created_at'])) {
            try {
                $date = new DateTime($user['created_at']);
                $user['created_at'] = $date->format('Y-m-d H:i:s');
            } catch (Exception $e) {
                // 如果日期格式无效，保持原样
                $user['created_at'] = $user['created_at'];
            }
        } else {
            $user['created_at'] = 'N/A';
        }
    }
    
} catch (PDOException $e) {
    $error_message = "数据库错误: " . $e->getMessage();
    error_log("数据库错误: " . $e->getMessage());
} catch (Exception $e) {
    $error_message = "错误: " . $e->getMessage();
    error_log("一般错误: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subscribe - GreenSnack</title>
    <link rel="stylesheet" href="green-style.css">
    <style>
        /* 订阅者表格样式 */
        .table-container {
            background: white;
            border-radius: 12px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            border: 1px solid #e0f2f1;
            overflow-x: auto;
        }
        
        h2 {
            color: #2e7d32;
            margin-top: 0;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
        }
        
        th, td {
            padding: 0.75rem 1rem;
            text-align: left;
            border-bottom: 1px solid #e0f2f1;
        }
        
        th {
            background-color: #f1f8e9;
            color: #33691e;
            font-weight: 600;
        }
        
        tr:hover {
            background-color: #f8fff8;
        }
        
        .no-users {
            text-align: center;
            color: #757575;
            font-style: italic;
        }
        
        .welcome-message {
            background-color: #e8f5e9;
            border-left: 4px solid #4caf50;
            padding: 1rem;
            margin-bottom: 1rem;
            border-radius: 4px;
        }
        
        .last-update {
            font-size: 0.9rem;
            color: #666;
            margin-bottom: 1rem;
        }
        
        .success-message {
            background-color: #e8f5e9;
            border-left: 4px solid #4caf50;
            padding: 1rem;
            margin-bottom: 1rem;
            border-radius: 4px;
            display: none;
        }
        
        .refresh-button {
            background: #4caf50;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 4px;
            cursor: pointer;
            margin-left: 10px;
            font-size: 14px;
            vertical-align: middle;
        }
        
        .refresh-button:hover {
            background: #43a047;
        }
        
        .table-info {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }
        
        .error-message {
            background-color: #ffebee;
            border-left: 4px solid #f44336;
            padding: 1rem;
            margin-bottom: 1rem;
            border-radius: 4px;
            color: #c62828;
        }
        
        .stats-container {
            background-color: #f1f8e9;
            border-radius: 8px;
            padding: 1rem;
            margin-bottom: 1rem;
            display: flex;
            justify-content: space-around;
            text-align: center;
        }
        
        .stat-item {
            padding: 0.5rem;
        }
        
        .stat-number {
            font-size: 1.5rem;
            font-weight: bold;
            color: #2e7d32;
        }
        
        .stat-label {
            font-size: 0.9rem;
            color: #666;
        }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <h1><a href="indexs.html">🍃 GreenSnack</a></h1>
        </div>
    </header>

    <nav>
        <div class="container">
            <ul>
                <li><a href="indexs.html">Home</a></li>
                <li><a href="products.html">All Snacks</a></li>
                <li class="about-link"><a href="about.html">About Us</a></li>
                <li><a href="forum.html">Forum</a></li>
                <li><a href="login.html">Login</a></li>
                <li><a href="https://alan660.infinityfreeapp.com/wordpress/ii/?i=1">Register</a></li>
                <li><a href="subscribe.php">Subscribe</a></li>
            </ul>
        </div>
    </nav>

    <main class="container">
        <div class="table-container">
            <h2>Subscription Management</h2>
            
            <?php if (!empty($error_message)): ?>
                <div class="error-message">
                    <strong>错误信息：</strong><br>
                    <?php echo htmlspecialchars($error_message); ?>
                    <br><br>
                    <small>请检查：<br>
                    1. server/config_wp.php 文件是否存在<br>
                    2. 数据库连接信息是否正确<br>
                    3. 表 wpyg_fc_subscribers 是否存在</small>
                </div>
            <?php endif; ?>
            
            <!-- 移除登录检查，直接显示欢迎信息 -->
            <div class="welcome-message">
                <p>Welcome to GreenSnack Subscribers List!</p>
            </div>
            
            <div class="success-message" id="success-message">
                <!-- 成功消息将在这里显示 -->
            </div>
            
            <!-- 统计信息 -->
            <?php if (count($users) > 0): ?>
            <div class="stats-container">
                <div class="stat-item">
                    <div class="stat-number"><?php echo count($users); ?></div>
                    <div class="stat-label">Total Subscribers</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number"><?php 
                        $uniqueEmails = array_unique(array_column($users, 'email'));
                        echo count($uniqueEmails);
                    ?></div>
                    <div class="stat-label">Unique Emails</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number"><?php 
                        $namesProvided = 0;
                        foreach ($users as $user) {
                            if ($user['first_name'] !== 'N/A' || $user['last_name'] !== 'N/A') {
                                $namesProvided++;
                            }
                        }
                        echo $namesProvided;
                    ?></div>
                    <div class="stat-label">Names Provided</div>
                </div>
            </div>
            <?php endif; ?>
            
            <div id="subscribers-table">
                <div class="table-info">
                    <h3>Subscribers (Total: <?php echo count($users); ?>)</h3>
                    <button class="refresh-button" onclick="window.location.reload()">🔄 Refresh</button>
                </div>
                <div class="last-update">Last updated: <?php echo date('Y-m-d H:i:s'); ?></div>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>First Name</th>
                            <th>Last Name</th>
                            <th>Email</th>
                            <th>Registered Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($users) > 0): ?>
                            <?php foreach ($users as $user): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($user['id']); ?></td>
                                    <td><?php echo htmlspecialchars($user['first_name']); ?></td>
                                    <td><?php echo htmlspecialchars($user['last_name']); ?></td>
                                    <td><?php echo htmlspecialchars($user['email']); ?></td>
                                    <td><?php echo htmlspecialchars($user['created_at']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="no-users">No subscribers yet</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <footer>
        <div class="container">
            <p>&copy; 2024 GreenSnack. All rights reserved.</p>
        </div>
    </footer>
    
    <script>
        // 检查URL参数，显示成功消息（当有新注册时）
        function checkURLParams() {
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.has('registered')) {
                const successMessage = document.getElementById('success-message');
                if (successMessage) {
                    successMessage.innerHTML = `
                        <p>✅ New subscriber registered successfully! The table below has been updated.</p>
                    `;
                    successMessage.style.display = 'block';
                    
                    // 5秒后隐藏消息
                    setTimeout(() => {
                        successMessage.style.display = 'none';
                    }, 5000);
                    
                    // 移除URL参数，避免刷新后重复显示
                    const newUrl = window.location.pathname;
                    window.history.replaceState({}, document.title, newUrl);
                }
            }
        }
        
        // 自动刷新功能（可选）
        function setupAutoRefresh() {
            // 每60秒刷新一次页面
            const refreshInterval = 60000; // 60秒
            let refreshTimer = setTimeout(function refreshPage() {
                console.log('Auto-refreshing page for latest data...');
                window.location.reload();
            }, refreshInterval);
            
            // 用户活动时重置定时器
            document.addEventListener('click', function() {
                clearTimeout(refreshTimer);
                refreshTimer = setTimeout(function refreshPage() {
                    console.log('Auto-refreshing page for latest data...');
                    window.location.reload();
                }, refreshInterval);
            });
            
            // 添加手动关闭自动刷新的功能
            const refreshButton = document.querySelector('.refresh-button');
            if (refreshButton) {
                refreshButton.addEventListener('click', function() {
                    clearTimeout(refreshTimer);
                    console.log('Manual refresh, auto-refresh timer reset');
                });
            }
        }
        
        // 页面加载时执行
        document.addEventListener('DOMContentLoaded', function() {
            checkURLParams();
            
            // 可选：启用自动刷新（取消注释下面这行）
            // setupAutoRefresh();
            
            // 添加键盘快捷键：Ctrl+R 刷新
            document.addEventListener('keydown', function(event) {
                if (event.ctrlKey && event.key === 'r') {
                    event.preventDefault();
                    window.location.reload();
                }
            });
            
            // 添加实时时钟显示
            function updateLiveClock() {
                const now = new Date();
                const timeString = now.toLocaleTimeString('en-US', { 
                    hour12: false,
                    hour: '2-digit',
                    minute: '2-digit',
                    second: '2-digit'
                });
                const dateString = now.toLocaleDateString('en-US', {
                    year: 'numeric',
                    month: 'short',
                    day: 'numeric'
                });
                
                const clockElement = document.createElement('div');
                clockElement.style.cssText = `
                    font-size: 0.8rem;
                    color: #666;
                    text-align: right;
                    margin-top: 5px;
                `;
                clockElement.innerHTML = `Live: ${dateString} ${timeString}`;
                
                const lastUpdate = document.querySelector('.last-update');
                if (lastUpdate && !document.getElementById('live-clock')) {
                    clockElement.id = 'live-clock';
                    lastUpdate.appendChild(clockElement);
                }
                
                // 更新时钟显示
                const existingClock = document.getElementById('live-clock');
                if (existingClock) {
                    existingClock.innerHTML = `Live: ${dateString} ${timeString}`;
                }
            }
            
            // 每秒更新一次时钟
            updateLiveClock();
            setInterval(updateLiveClock, 1000);
        });
    </script>
</body>
</html>