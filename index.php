<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechHaven - E-commerce Website</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- Include Header -->
<?php include 'include/header.php'; ?>

<?php
// =====================================
// External API Integration (Featured Electronics)
// Fake Store API - Electronics Category
// =====================================

$apiUrl = "https://fakestoreapi.com/products/category/electronics";
$response = file_get_contents($apiUrl);
$products = json_decode($response, true);

// Limit featured products to first 6
$featuredProducts = array_slice($products, 0, 6);
?>

<main>
    <!-- Hero Section -->
    <section class="hero">
        <h1>Welcome to TechHaven!</h1>
        <p>Your one-stop shop for quality electronics.</p>
        <a href="page/shop.php" class="shop-now">Shop Now</a>
    </section>

    <!-- Featured Products Section -->
    <section class="featured-products">
        <h2>Featured Products</h2>

        <div class="product-grid">
            <?php if (!empty($featuredProducts)): ?>
                <?php foreach ($featuredProducts as $product): ?>
                    <div class="product-item">
                        <img 
                            src="<?php echo htmlspecialchars($product['image']); ?>" 
                            alt="<?php echo htmlspecialchars($product['title']); ?>"
                        >

                        <h3>
                            <?php echo htmlspecialchars(substr($product['title'], 0, 35)) . '...'; ?>
                        </h3>

                        <p>
                            $<?php echo number_format($product['price'], 2); ?>
                        </p>

                        <a 
                            href="page/product-detail.php?product=<?php echo $product['id']; ?>" 
                            class="view-product"
                        >
                            View Product
                        </a>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>Featured products are currently unavailable.</p>
            <?php endif; ?>
        </div>
    </section>
</main>

<!-- Include Footer -->
<?php include 'include/footer.php'; ?>

</body>
</html>
