<?php
// Database configuration - use your existing config
$config = require 'server/config.php';

// Handle form submission
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Simple validation
    if (empty($_POST['full_name']) || empty($_POST['email']) || empty($_POST['desired_position'])) {
        $message = '<div class="error">Please fill in all required fields</div>';
    } else {
        try {
            // Insert application into database
            $dsn = "mysql:host={$config['host']};dbname={$config['database']};charset={$config['charset']}";
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ];
            $pdo = new PDO($dsn, $config['username'], $config['password'], $options);
            
            $stmt = $pdo->prepare("INSERT INTO job_applications (
                full_name, email, phone, desired_position, years_experience, cover_letter, application_date
            ) VALUES (?, ?, ?, ?, ?, ?, NOW())");
            
            $stmt->execute([
                $_POST['full_name'],
                $_POST['email'],
                $_POST['phone'],
                $_POST['desired_position'],
                $_POST['years_experience'],
                $_POST['cover_letter']
            ]);
            
            $message = '<div class="success">Thank you for your application! We will contact you soon.</div>';
        } catch (PDOException $e) {
            $message = '<div class="error">Database error: ' . $e->getMessage() . '</div>';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Careers - Our Company</title>
    <link rel="stylesheet" href="green-style.css">
    <style>
        .job-container { max-width: 1200px; margin: 0 auto; padding: 20px; }
        .job-opening { background: #f5f5f5; padding: 15px; margin-bottom: 20px; border-radius: 8px; }
        .application-form { background: #f9f9f9; padding: 25px; border-radius: 8px; margin-top: 30px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input, select, textarea { width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; }
        .submit-btn { background: #4CAF50; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; }
        .success { color: green; padding: 10px; background: #dff0d8; border-radius: 4px; }
        .error { color: red; padding: 10px; background: #f2dede; border-radius: 4px; }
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
                <!-- Logo -->
                <li style="margin-right: 20px;">
                    <a href="indexs.html"><img src="logo.png" alt="Logo" style="height: 30px; width: auto; vertical-align: middle;"></a>
                </li>
                <li><a href="indexs.html">Home</a></li>
                <li><a href="products.html">All Snacks</a></li>
                <li><a href="products.html?category=Nuts">Nuts & Seeds</a></li>
                <li><a href="products.html?category=Fruits">Dried Fruits</a></li>
                <li><a href="products.html?category=Candy">Candy & Sweets</a></li>
                <li><a href="products.html?category=Puffed">Puffed Foods</a></li>
                <li class="about-link"><a href="about.html">About Us</a></li>
                <li><a href="login.html">Login</a></li>
                <li><a href="https://alan660.infinityfreeapp.com/wordpress/ii/?i=1">Register</a></li>
                <li><a href="forum.html">Forum</a></li>
                <li><a href="subscribe.php">Subscribe</a></li>
                <li><a href="jobs.php">Careers</a></li>
            </ul>
        </div>
    </nav>
    <div class="job-container">
        <h1>Join Our Team</h1>
        
        <div class="job-opening">
            <h2>Game Developer</h2>
            <p>Full-time • Remote</p>
            <p>Develop innovative games using Unity and Unreal Engine.</p>
        </div>
        
        <div class="job-opening">
            <h2>Web Developer</h2>
            <p>Full-time • On-site</p>
            <p>Build and maintain our gaming platform using PHP and JavaScript.</p>
        </div>
        
        <div class="application-form">
            <h2>Application Form</h2>
            
            <?php if ($message): ?>
                <?= $message ?>
            <?php endif; ?>
            
            <form method="POST" action="jobs.php">
                <div class="form-group">
                    <label for="full_name">Full Name *</label>
                    <input type="text" id="full_name" name="full_name" required>
                </div>
                
                <div class="form-group">
                    <label for="email">Email *</label>
                    <input type="email" id="email" name="email" required>
                </div>
                
                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input type="tel" id="phone" name="phone">
                </div>
                
                <div class="form-group">
                    <label for="desired_position">Desired Position *</label>
                    <select id="desired_position" name="desired_position" required>
                        <option value="">Select Position</option>
                        <option value="Game Developer">Game Developer</option>
                        <option value="Web Developer">Web Developer</option>
                        <option value="Customer Support">Customer Support</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="years_experience">Years of Experience</label>
                    <input type="text" id="years_experience" name="years_experience" placeholder="e.g., 3+ years">
                </div>
                
                <div class="form-group">
                    <label for="cover_letter">Cover Letter *</label>
                    <textarea id="cover_letter" name="cover_letter" rows="5" required></textarea>
                </div>
                
                <button type="submit" class="submit-btn">Submit Application</button>
            </form>
        </div>
    </div>
</body>
</html>