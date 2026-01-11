<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Details - GreenSnack</title>
    <link rel="stylesheet" href="green-style.css">
    <style>
        .product-details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            margin-bottom: 2rem;
        }
        
        .product-image {
            background: white;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            text-align: center;
        }
        
        .product-image img {
            max-width: 100%;
            max-height: 400px;
            border-radius: 8px;
        }
        
        .product-info {
            background: white;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }
        
        .product-info h2 {
            color: #2e7d32;
            margin-bottom: 1rem;
            font-size: 1.8rem;
        }
        
        .product-info .description {
            color: #666;
            margin-bottom: 1.5rem;
            font-size: 1.1rem;
            line-height: 1.6;
        }
        
        .product-info .price {
            font-size: 2rem;
            font-weight: bold;
            color: #4caf50;
            margin-bottom: 0.5rem;
        }
        
        .product-info .discount {
            color: #f44336;
            font-size: 0.9rem;
            margin-bottom: 1.5rem;
        }
        
        .product-info .inventory {
            color: #666;
            margin-bottom: 1.5rem;
        }
        
        .product-details-section {
            margin-top: 2rem;
            padding-top: 1.5rem;
            border-top: 1px solid #e0f2f1;
        }
        
        .product-details-section h3 {
            color: #2e7d32;
            margin-bottom: 1rem;
            font-size: 1.3rem;
        }
        
        .product-details-section p {
            color: #666;
            margin-bottom: 0.5rem;
        }
        
        .buy-section {
            margin-top: 2rem;
            padding: 1.5rem;
            background-color: #f8fff8;
            border-radius: 8px;
        }
        
        .buy-section input[type="number"] {
            width: 80px;
            padding: 0.8rem;
            border: 1px solid #ddd;
            border-radius: 5px;
            text-align: center;
            margin-right: 10px;
            margin-bottom: 1rem;
        }
        
        .back-link {
            display: inline-block;
            margin-bottom: 2rem;
            color: #2e7d32;
            text-decoration: none;
            font-weight: 500;
        }
        
        .back-link:hover {
            text-decoration: underline;
        }
        
        @media (max-width: 768px) {
            .product-details {
                grid-template-columns: 1fr;
            }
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
                <li><a href="products.html?category=Nuts">Nuts & Seeds</a></li>
                <li><a href="products.html?category=Fruits">Dried Fruits</a></li>
                <li><a href="products.html?category=Candy">Candy & Sweets</a></li>
                <li><a href="products.html?category=Puffed">Puffed Foods</a></li>
                <li><a href="forum.html">Forum</a></li>
                <li><a href="subscribe.php">Subscribe</a></li>
                <li class="about-link"><a href="about.html">About Us</a></li>
                <li><a href="login.html">Login</a></li>
                <li><a href="https://alan660.infinityfreeapp.com/wordpress/ii/?i=1">Register</a></li>
            </ul>
        </div>
    </nav>

    <main class="container">
        <a href="products.html" class="back-link">&larr; Back to All Products</a>
        
        <div class="product-details" id="product-details">
            <?php
            // Get product ID from URL parameter
            $product_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
            
            if ($product_id <= 0) {
                echo '<div class="product-info">';
                echo '<h2>Product Not Found</h2>';
                echo '<p class="description">Please select a product from our product list.</p>';
                echo '</div>';
            } else {
                // Load product data from JSON file
                $json_file = 'data/products.json';
                $product_data = [];
                
                if (file_exists($json_file)) {
                    $json_content = file_get_contents($json_file);
                    $products = json_decode($json_content, true);
                    
                    // Find the product with the matching ID
                    $product = null;
                    foreach ($products as $p) {
                        if ($p['id'] == $product_id) {
                            $product = $p;
                            break;
                        }
                    }
                    
                    if ($product) {
                        // Calculate discounted price if applicable
                        $discounted_price = $product['price'];
                        if ($product['discount'] > 0) {
                            $discounted_price = $product['price'] - ($product['price'] * $product['discount'] / 100);
                        }
                        
                        // Display product details
                        echo '<div class="product-image">';
                        echo '<img src="' . htmlspecialchars($product['image']) . '" alt="' . htmlspecialchars($product['name']) . '">';
                        echo '</div>';
                        
                        echo '<div class="product-info">';
                        echo '<h2>' . htmlspecialchars($product['name']) . '</h2>';
                        echo '<p class="description">' . htmlspecialchars($product['description']) . '</p>';
                        echo '<p class="price">$' . number_format($discounted_price, 2) . '</p>';
                        
                        if ($product['discount'] > 0) {
                            echo '<p class="discount">Discount: ' . $product['discount'] . '%</p>';
                        }
                        
                        echo '<p class="inventory">Stock: ' . $product['quantity'] . '</p>';
                        
                        echo '<div class="buy-section">';
                        echo '<h3>Buy Now</h3>';
                        echo '<input type="number" id="quantity" name="quantity" value="1" min="1" max="' . $product['quantity'] . '">';
                        echo '<button type="submit" class="btn">Add to Cart</button>';
                        echo '</div>';
                        
                        echo '<div class="product-details-section">';
                        echo '<h3>Product Details</h3>';
                        echo '<p><strong>Category:</strong> ' . htmlspecialchars($product['category']) . '</p>';
                        echo '<p><strong>Supplier:</strong> ' . htmlspecialchars($product['supplier']) . '</p>';
                        echo '<p><strong>Origin:</strong> ' . htmlspecialchars($product['origin_country']) . '</p>';
                        echo '<p><strong>Ingredients:</strong> ' . htmlspecialchars($product['ingredients']) . '</p>';
                        echo '</div>';
                        
                        echo '</div>';
                        
                        // Update page title
                        echo '<script>document.title = "' . htmlspecialchars($product['name']) . ' - GreenSnack";</script>';
                    } else {
                        echo '<div class="product-info">';
                        echo '<h2>Product Not Found</h2>';
                        echo '<p class="description">The requested product could not be found.</p>';
                        echo '</div>';
                    }
                } else {
                    echo '<div class="product-info">';
                    echo '<h2>Error Loading Product</h2>';
                    echo '<p class="description">There was an error loading product data. Please try again later.</p>';
                    echo '</div>';
                }
            }
            ?>
        </div>
    </main>

    <footer>
        <div class="container">
            <p>&copy; 2024 GreenSnack. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>