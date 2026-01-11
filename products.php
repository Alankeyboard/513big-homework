<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Snacks - GreenSnack</title>
    <link rel="stylesheet" href="green-style.css">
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
                <li><a href="products.php">All Snacks</a></li>
                <li><a href="products.php?category=Nuts">Nuts & Seeds</a></li>
                <li><a href="products.php?category=Fruits">Dried Fruits</a></li>
                <li><a href="products.php?category=Candy">Candy & Sweets</a></li>
                <li><a href="products.php?category=Puffed">Puffed Foods</a></li>
                <li><a href="login.html">Login</a></li>
                <li><a href="register_new.php">Register</a></li>
            </ul>
        </div>
    </nav>

    <main class="container">
        <h2>All Snacks</h2>
        
        <?php
        // 读取产品数据
        $json_file = 'data/products.json';
        if (file_exists($json_file)) {
            $products = json_decode(file_get_contents($json_file), true);
            
            // 获取请求的类别
            $category = isset($_GET['category']) ? $_GET['category'] : null;
            
            // 按类别分组产品
            $products_by_category = [];
            foreach ($products as $product) {
                $cat = $product['category'];
                if (!isset($products_by_category[$cat])) {
                    $products_by_category[$cat] = [];
                }
                $products_by_category[$cat][] = $product;
            }
            
            // 显示产品
            foreach ($products_by_category as $cat_name => $cat_products) {
                // 如果指定了类别且不匹配，则跳过
                if ($category && $category != $cat_name) {
                    continue;
                }
                
                echo "<h3 style='margin-top: 2rem;'>" . ucfirst($cat_name) . "</h3>";
                echo "<div class='products-grid'>";
                
                foreach ($cat_products as $product) {
                    $discount_price = $product['price'] * (1 - $product['discount'] / 100);
                    $discount_display = $product['discount'] > 0 ? "<span class='discount'>{$product['discount']}% OFF</span>" : '';
                    
                    echo "<div class='product-card'>";
                    echo "<img src='{$product['image']}' alt='{$product['name']}' class='product-image'>";
                    echo "<h3>{$product['name']}</h3>";
                    echo "<p class='description'>{$product['description']}</p>";
                    echo "<div class='price-container'>";
                    echo "<p class='price'>$" . number_format($discount_price, 2) . "</p>";
                    if ($product['discount'] > 0) {
                        echo "<p class='original-price'>$" . number_format($product['price'], 2) . "</p>";
                    }
                    echo "{$discount_display}";
                    echo "</div>";
                    echo "<p class='inventory'>Stock: {$product['quantity']}</p>";
                    echo "<p class='supplier'>Supplier: {$product['supplier']}</p>";
                    echo "<p class='category'>Category: {$product['category']}</p>";
                    echo "<p class='origin'>Origin: {$product['origin_country']}</p>";
                    echo "<p class='ingredients'>Ingredients: {$product['ingredients']}</p>";
                    echo "<div class='product-actions'>";
                    echo "<a href='{$product['image']}' target='_blank' class='btn'>View Image</a>";
                    echo "<form action='cart.html' method='POST' style='display: inline;'>";
                    echo "<input type='hidden' name='product_id' value='{$product['id']}'>";
                    echo "<input type='hidden' name='product_name' value='{$product['name']}'>";
                    echo "<input type='hidden' name='product_price' value='{$discount_price}'>";
                    echo "<input type='number' name='quantity' value='1' min='1' max='{$product['quantity']}' style='width: 60px;'>";
                    echo "<button type='submit' class='btn'>Add to Cart</button>";
                    echo "</form>";
                    echo "</div>";
                    echo "</div>";
                }
                
                echo "</div>";
            }
        } else {
            echo "<p class='error'>No products found.</p>";
        }
        ?>
        
        <!-- Food Classifier Section -->
        <section class="food-classifier">
            <h2>🍭 Fun Feature: Snack Recognition</h2>
            <p>Upload a snack picture and see if we can recognize it!</p>
            
            <div class="classifier-container">
                <input type="file" id="image-upload" accept="image/*" style="display: none;">
                <button class="btn" id="upload-btn">Select Image</button>
                <div id="image-preview" style="margin: 1rem 0; display: none;">
                    <img id="preview-img" style="max-width: 200px; max-height: 200px; border-radius: 8px;">
                </div>
                <button class="btn btn-primary" id="classify-btn" style="display: none;">Identify Snack</button>
                <div id="classification-result" style="margin-top: 1rem;"></div>
            </div>
        </section>
    </main>

    <footer>
        <div class="container">
            <p>&copy; 2024 GreenSnack. All rights reserved.</p>
        </div>
    </footer>
    
    <!-- Include TensorFlow.js -->
    <script src="https://cdn.jsdelivr.net/npm/@tensorflow/tfjs@3.18.0"></script>
    <script src="https://cdn.jsdelivr.net/npm/@tensorflow-models/mobilenet@2.0.4"></script>
    <script src="app.js"></script>
</body>
</html>