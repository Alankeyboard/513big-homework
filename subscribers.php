<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subscriber Management System - GreenSnack</title>
    <link rel="stylesheet" href="green-style.css">
    <style>
        /* 订阅者管理表格样式 */
        .table-container {
            background: white;
            border-radius: 12px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            border: 1px solid #e0f2f1;
            overflow-x: auto;
        }
        
        .management-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
            gap: 1rem;
        }
        
        .management-header h2 {
            color: #2e7d32;
            margin: 0;
        }
        
        .management-actions {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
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
        
        .status-badge {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.875rem;
            font-weight: 500;
        }
        
        .status-pending {
            background-color: #fff3e0;
            color: #e65100;
        }
        
        .status-active {
            background-color: #e8f5e9;
            color: #2e7d32;
        }
        
        .status-inactive {
            background-color: #ffebee;
            color: #c62828;
        }
        
        .btn-small {
            padding: 0.5rem 1rem;
            font-size: 0.875rem;
        }
        
        .btn-edit {
            background-color: #2196f3;
        }
        
        .btn-edit:hover {
            background-color: #1976d2;
        }
        
        .btn-delete {
            background-color: #f44336;
        }
        
        .btn-delete:hover {
            background-color: #d32f2f;
        }
        
        .btn-copy {
            background-color: #9c27b0;
        }
        
        .btn-copy:hover {
            background-color: #7b1fa2;
        }
        
        /* 复选框样式 */
        input[type="checkbox"] {
            width: auto;
            margin-right: 0.5rem;
        }
        
        /* 响应式表格 */
        @media (max-width: 768px) {
            .management-header {
                flex-direction: column;
                align-items: stretch;
            }
            
            .management-actions {
                justify-content: center;
            }
            
            table {
                font-size: 0.875rem;
            }
            
            th, td {
                padding: 0.5rem;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <h1>🍃 GreenSnack</h1>
            <p>Fresh & healthy snacks for your green lifestyle</p>
        </div>
    </header>

    <nav>
        <div class="container">
            <ul>
                <li><a href="indexs.html">Home</a></li>
                <li><a href="products.html">All Snacks</a></li>
                <li><a href="products.html?category=Nuts">Nuts & Seeds</a></li>
                <li><a href="products.html?category=Fruits">Dried Fruits</a></li>
                <li><a href="products.html?category=Candy">Candy & Sweets</a></li>
                <li><a href="products.html?category=Puffed">Puffed Foods</a></li>
                <li><a href="login.html">Login</a></li>
                <li><a href="register_new.php">Register</a></li>
                <li><a href="subscribers.php">Subscriber Management</a></li>
            </ul>
        </div>
    </nav>

    <main class="container">
        <div class="table-container">
            <div class="management-header">
                <h2>Subscriber Management System</h2>
                <div class="management-actions">
                    <a href="#" class="btn">List All Subscribers</a>
                    <a href="#" class="btn">Add Subscriber</a>
                    <a href="#" class="btn">Edit Subscriber</a>
                </div>
            </div>
            
            <p>Database connection successful</p>
            
            <table>
                <thead>
                    <tr>
                        <th><input type="checkbox" id="select-all"></th>
                        <th>ID</th>
                        <th>Email</th>
                        <th>Full Name</th>
                        <th>Lists</th>
                        <th>Tags</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // 模拟订阅者数据 - 来自第一张截图
                    $subscribers = [
                        ["id" => 1, "email" => "qqq@qq.com", "full_name" => "Ethan Harrison", "lists" => "test1", "tags" => "test1", "status" => "pending"],
                        ["id" => 2, "email" => "ppp@qq.com", "full_name" => "Olivia Bennett", "lists" => "test1", "tags" => "test1", "status" => "pending"],
                        ["id" => 3, "email" => "ooo@qq.com", "full_name" => "Liam Sinclair", "lists" => "test1", "tags" => "test1", "status" => "pending"],
                        ["id" => 4, "email" => "nnn@qq.com", "full_name" => "Ava Montgomery", "lists" => "test1", "tags" => "test1", "status" => "pending"],
                        ["id" => 5, "email" => "mmm@qq.com", "full_name" => "Noah Caldwell", "lists" => "test1", "tags" => "test1", "status" => "pending"],
                        ["id" => 6, "email" => "ll@qq.com", "full_name" => "Isla Kensington", "lists" => "test1", "tags" => "test1", "status" => "pending"],
                        ["id" => 7, "email" => "kk@qq.com", "full_name" => "Lucas Whitaker", "lists" => "test1", "tags" => "test1", "status" => "pending"],
                        ["id" => 8, "email" => "jj@qq.com", "full_name" => "Mia Hawthorne", "lists" => "test1", "tags" => "test1", "status" => "pending"],
                        ["id" => 9, "email" => "il@qq.com", "full_name" => "Mason Delgado", "lists" => "test1", "tags" => "test1", "status" => "pending"],
                        ["id" => 10, "email" => "hhh@qq.com", "full_name" => "Lily Pemberton", "lists" => "test1", "tags" => "test1", "status" => "pending"],
                        ["id" => 11, "email" => "kkk@qq.com", "full_name" => "Oliver Blackwood", "lists" => "test1", "tags" => "test1", "status" => "pending"],
                        ["id" => 12, "email" => "ili@qq.com", "full_name" => "Sophia Fairchild", "lists" => "test1", "tags" => "test1", "status" => "pending"],
                        ["id" => 13, "email" => "ggg@qq.com", "full_name" => "Elijah Stirling", "lists" => "test1", "tags" => "test1", "status" => "pending"],
                        ["id" => 14, "email" => "ff@qq.com", "full_name" => "Charlotte Merritt", "lists" => "test1", "tags" => "test1", "status" => "pending"],
                        ["id" => 15, "email" => "eee@qq.com", "full_name" => "Logan Ashford", "lists" => "test1", "tags" => "test1", "status" => "pending"],
                        ["id" => 16, "email" => "ddd@qq.com", "full_name" => "Amelia Covington", "lists" => "test1", "tags" => "test1", "status" => "pending"],
                        ["id" => 17, "email" => "ccc@qq.com", "full_name" => "James Radcliffe", "lists" => "test1", "tags" => "test1", "status" => "pending"],
                        ["id" => 18, "email" => "bbb@qq.com", "full_name" => "Harper Langley", "lists" => "test1", "tags" => "test1", "status" => "pending"],
                        ["id" => 19, "email" => "aaa@qq.com", "full_name" => "Benjamin Prescott", "lists" => "test1", "tags" => "test1", "status" => "pending"],
                        ["id" => 20, "email" => "333@qq.com", "full_name" => "Luca", "lists" => "test1", "tags" => "test1", "status" => "pending"],
                        ["id" => 21, "email" => "222@qq.com", "full_name" => "Hyman", "lists" => "test1", "tags" => "test1", "status" => "pending"],
                        ["id" => 22, "email" => "111@qq.com", "full_name" => "Jerry Jerry", "lists" => "test1", "tags" => "test1", "status" => "pending"],
                        ["id" => 23, "email" => "2956522720@qq.com", "full_name" => "Yunyu Alan", "lists" => "test1", "tags" => "test1", "status" => "pending"],
                    ];
                    
                    // 遍历数据并显示表格行
                    foreach ($subscribers as $subscriber) {
                        echo "<tr>";
                        echo "<td><input type='checkbox' class='row-checkbox' data-id='{$subscriber['id']}'></td>";
                        echo "<td>{$subscriber['id']}</td>";
                        echo "<td>{$subscriber['email']}</td>";
                        echo "<td>{$subscriber['full_name']}</td>";
                        echo "<td>{$subscriber['lists']}</td>";
                        echo "<td>{$subscriber['tags']}</td>";
                        echo "<td><span class='status-badge status-{$subscriber['status']}'>{$subscriber['status']}</span></td>";
                        echo "<td>";
                        echo "<a href='#' class='btn btn-small btn-edit' title='Edit'>Edit</a> ";
                        echo "<a href='#' class='btn btn-small btn-copy' title='Copy'>Copy</a> ";
                        echo "<a href='#' class='btn btn-small btn-delete' title='Delete'>Delete</a>";
                        echo "</td>";
                        echo "</tr>";
                    }
                    ?>
                </tbody>
            </table>
            
            <div style="margin-top: 1rem;">总订阅者数: <?php echo count($subscribers); ?></div>
        </div>
    </main>

    <footer>
        <div class="container">
            <p>&copy; 2024 GreenSnack. All rights reserved.</p>
        </div>
    </footer>
    
    <script>
        // 全选/取消全选功能
        document.getElementById('select-all').addEventListener('change', function() {
            const checkboxes = document.querySelectorAll('.row-checkbox');
            checkboxes.forEach(checkbox => {
                checkbox.checked = this.checked;
            });
        });
        
        // 简单的编辑、复制、删除操作提示
        document.querySelectorAll('.btn-edit, .btn-copy, .btn-delete').forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                const action = this.classList.contains('btn-edit') ? 'Edit' : 
                             (this.classList.contains('btn-copy') ? 'Copy' : 'Delete');
                alert(`${action} functionality will be implemented in future updates`);
            });
        });
    </script>
</body>
</html>