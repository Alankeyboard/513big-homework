<?php
/*
 * User Registration System
 * Created to fix the 500 error issue
 * This file replaces table.php
 */

// Enable error reporting for debugging (remove in production)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Database configuration (original settings)
$db_config = [
    'host' => 'sql101.infinityfree.com',
    'dbname' => 'if0_39896514_wp284',
    'username' => 'if0_39896514',
    'password' => 'Lyy2956522720',
    'charset' => 'utf8mb4'
];

// Initialize variables
$error = '';
$success = '';
$users = [];

// Connect to database
function connect_db($config) {
    try {
        $dsn = sprintf('mysql:host=%s;dbname=%s;charset=%s', 
            $config['host'], 
            $config['dbname'], 
            $config['charset']
        );
        
        $pdo = new PDO($dsn, $config['username'], $config['password'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]);
        
        return $pdo;
    } catch (PDOException $e) {
        // Log error but don't expose details to users
        error_log('Database connection error: ' . $e->getMessage());
        return null;
    }
}

// Process registration form
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register'])) {
    $pdo = connect_db($db_config);
    
    if (!$pdo) {
        $error = 'Database connection failed. Please try again later.';
    } else {
        // Get form data
        $email = $_POST['email'] ?? '';
        $first_name = $_POST['first_name'] ?? '';
        $last_name = $_POST['last_name'] ?? '';
        $password = $_POST['password'] ?? '';
        
        // Get optional fields
        $gender = $_POST['gender'] ?? '';
        $phone = $_POST['phone'] ?? '';
        $country = $_POST['country'] ?? '';
        $date_of_birth = $_POST['date_of_birth'] ?? '';
        
        // Validate required fields
        if (empty($email) || empty($first_name) || empty($last_name) || empty($password)) {
            $error = 'Please fill in all required fields.';
            // Debug: log empty fields
            error_log('Empty fields detected: ' . 
                      (empty($email) ? 'email ' : '') .
                      (empty($first_name) ? 'first_name ' : '') .
                      (empty($last_name) ? 'last_name ' : '') .
                      (empty($password) ? 'password ' : ''));
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Please enter a valid email address.';
        } else {
            try {
                // Check if email already exists
                $stmt = $pdo->prepare('SELECT id FROM wpyg_fc_subscribers WHERE email = ?');
                $stmt->execute([$email]);
                
                if ($stmt->rowCount() > 0) {
                    $error = 'This email is already registered!';
                } else {
                    // Hash password
                    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                    
                    // Try to insert with optional fields first
                        try {
                            // 调试：输出要插入的数据
                            error_log('Attempting to insert user data: ' . print_r([
                                'email' => $email, 
                                'first_name' => $first_name, 
                                'last_name' => $last_name,
                                'gender' => $gender, 
                                'phone' => $phone, 
                                'country' => $country, 
                                'date_of_birth' => $date_of_birth
                            ], true));
                            
                            $stmt = $pdo->prepare('INSERT INTO wpyg_fc_subscribers 
                                (email, first_name, last_name, hash, gender, phone, country, date_of_birth) 
                                VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
                            
                            $result = $stmt->execute([
                                $email, $first_name, $last_name, $hashed_password,
                                $gender, $phone, $country, $date_of_birth
                            ]);
                        
                        if ($result) {
                            $success = 'Registration successful!';
                            // Clear form data
                            $_POST = [];
                        } else {
                            $error = 'Registration failed. Please try again. (Error: execute returned false)';
                            error_log('Execute failed for full insert');
                        }
                    } catch (PDOException $e) {
                        error_log('First insert attempt failed: ' . $e->getMessage());
                        // If optional fields fail, try without them
                        try {
                            $stmt = $pdo->prepare('INSERT INTO wpyg_fc_subscribers 
                                (email, first_name, last_name, hash) 
                                VALUES (?, ?, ?, ?)');
                            
                            $result = $stmt->execute([
                                $email, $first_name, $last_name, $hashed_password
                            ]);
                            
                            if ($result) {
                                $success = 'Registration successful! (Note: Some optional fields were not saved)';
                                // Clear form data
                                $_POST = [];
                            } else {
                                $error = 'Registration failed. Please try again. (Error: minimal execute returned false)';
                                error_log('Execute failed for minimal insert');
                            }
                        } catch (PDOException $e2) {
                            error_log('Registration error: ' . $e2->getMessage());
                            $error = 'Registration failed. Please try again later. (Error: ' . $e2->getMessage() . ')';
                        }
                    }
                }
            } catch (PDOException $e) {
                error_log('Database query error: ' . $e->getMessage());
                $error = 'Database error. Please try again later.';
            }
        }
    }
}

// Fetch registered users
function get_users($pdo) {
    try {
        $stmt = $pdo->query('SELECT id, first_name, last_name, email FROM wpyg_fc_subscribers ORDER BY id DESC');
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log('Error fetching users: ' . $e->getMessage());
        return [];
    }
}

// Connect to database for user list
$pdo = connect_db($db_config);
if ($pdo) {
    $users = get_users($pdo);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Registration System</title>
    <link rel="stylesheet" href="green-style.css">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f4f4f4;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .header h1 {
            color: #28a745;
            margin-bottom: 10px;
        }
        
        .register-form {
            background-color: #fff;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 30px;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }
        
        .register-form h2 {
            color: #333;
            margin-bottom: 20px;
            text-align: center;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #555;
        }
        
        .form-group input[type="text"],
        .form-group input[type="email"],
        .form-group input[type="password"],
        .form-group input[type="tel"],
        .form-group input[type="date"],
        .form-group select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
        }
        
        .form-group select {
            height: 42px;
        }
        
        .submit-btn {
            background-color: #28a745;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            width: 100%;
        }
        
        .submit-btn:hover {
            background-color: #218838;
        }
        
        .success {
            color: green;
            background-color: #d4edda;
            padding: 12px;
            margin-bottom: 20px;
            border-radius: 4px;
            border: 1px solid #c3e6cb;
        }
        
        .error {
            color: red;
            background-color: #f8d7da;
            padding: 12px;
            margin-bottom: 20px;
            border-radius: 4px;
            border: 1px solid #f5c6cb;
        }
        
        .optional {
            color: #666;
            font-size: 14px;
            margin-left: 5px;
        }
        
        h3 {
            margin-bottom: 15px;
            color: #333;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        
        th {
            background-color: #f8f9fa;
            font-weight: bold;
            color: #555;
        }
        
        tr:hover {
            background-color: #f5f5f5;
        }
        
        .no-users {
            text-align: center;
            padding: 30px;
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
                <!-- Logo -->
                <li style="margin-right: 20px;">
                    <a href="indexs.html"><img src="logo.png" alt="Logo" style="height: 30px; width: auto; vertical-align: middle;"></a>
                </li>
                <li><a href="indexs.html">Home</a></li>
                <li><a href="products.html">All Snacks</a></li>
                <li class="about-link"><a href="about.html">About Us</a></li>
                <li><a href="login.html">Login</a></li>
                <li><a href="register_new.php">Register</a></li>
            </ul>
        </div>
    </nav>

    <main class="container">
        <div class="header">
            <h1>User Registration System</h1>
            <p>Create an account to access our services</p>
        </div>

        <!-- Registration Form -->
        <div class="register-form">
            <h2>Register New Account</h2>
            
            <!-- Messages -->
            <?php if (!empty($error)): ?>
                <div class="error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <?php if (!empty($success)): ?>
                <div class="success"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>
            
            <form method="post" action="">
                <div class="form-group">
                    <label for="first_name">First Name *</label>
                    <input type="text" id="first_name" name="first_name" 
                           value="<?php echo htmlspecialchars($_POST['first_name'] ?? ''); ?>" 
                           required placeholder="Enter your first name">
                </div>
                
                <div class="form-group">
                    <label for="last_name">Last Name *</label>
                    <input type="text" id="last_name" name="last_name" 
                           value="<?php echo htmlspecialchars($_POST['last_name'] ?? ''); ?>" 
                           required placeholder="Enter your last name">
                </div>
                
                <div class="form-group">
                    <label for="email">Email *</label>
                    <input type="email" id="email" name="email" 
                           value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" 
                           required placeholder="Enter your email address">
                </div>
                
                <div class="form-group">
                    <label for="password">Password *</label>
                    <input type="password" id="password" name="password"
                           value="<?php echo htmlspecialchars($_POST['password'] ?? ''); ?>"
                           required placeholder="Enter your password">
                </div>
                
                <!-- Optional Fields -->
                <div class="form-group">
                    <label for="gender">Gender <span class="optional">(Optional)</span></label>
                    <select id="gender" name="gender">
                        <option value="">Select gender</option>
                        <option value="male" <?php echo (($_POST['gender'] ?? '') == 'male') ? 'selected' : ''; ?>>Male</option>
                        <option value="female" <?php echo (($_POST['gender'] ?? '') == 'female') ? 'selected' : ''; ?>>Female</option>
                        <option value="other" <?php echo (($_POST['gender'] ?? '') == 'other') ? 'selected' : ''; ?>>Other</option>
                        <option value="prefer_not_to_say" <?php echo (($_POST['gender'] ?? '') == 'prefer_not_to_say') ? 'selected' : ''; ?>>Prefer not to say</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="phone">Phone <span class="optional">(Optional)</span></label>
                    <input type="tel" id="phone" name="phone" 
                           value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>" 
                           placeholder="Enter your phone number">
                </div>
                
                <div class="form-group">
                    <label for="country">Country <span class="optional">(Optional)</span></label>
                    <input type="text" id="country" name="country" 
                           value="<?php echo htmlspecialchars($_POST['country'] ?? ''); ?>" 
                           placeholder="Enter your country">
                </div>
                
                <div class="form-group">
                    <label for="date_of_birth">Date of Birth <span class="optional">(Optional)</span></label>
                    <input type="date" id="date_of_birth" name="date_of_birth" 
                           value="<?php echo htmlspecialchars($_POST['date_of_birth'] ?? ''); ?>">
                </div>
                
                <div class="form-group">
                    <input type="submit" name="register" class="submit-btn" value="Register Account">
                </div>
            </form>
        </div>

        <!-- Registered Users List -->
        <h3>Registered Users (Total: <?php echo count($users); ?>)</h3>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>First Name</th>
                    <th>Last Name</th>
                    <th>Email</th>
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
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" class="no-users">No registered users yet</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </main>

    <footer>
        <div class="container">
            <p>&copy; 2024 GreenSnack. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>