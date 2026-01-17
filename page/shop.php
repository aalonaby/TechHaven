<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechHaven - Shop Our Products</title>
    <link rel="stylesheet" href="/TechHaven/style.css">
</head>
<body>

<!-- Include Header -->
<?php include '../include/header.php'; ?>

<?php
// =====================================
// External API Integration (Electronics)
// Fake Store API - Electronics Category
// =====================================

$apiUrl = "https://fakestoreapi.com/products/category/electronics";
$response = file_get_contents($apiUrl);
$products = json_decode($response, true);
?>

<main>
    <section class="shop-section">
        <h1>Shop Our Products</h1>
        <p>Explore our range of electronics and find exactly what you're looking for.</p>

        <div class="product-grid">

            <?php if (!empty($products)): ?>
                <?php foreach ($products as $product): ?>
                    <div class="product-item">
                        <img 
                            src="<?php echo htmlspecialchars($product['image']); ?>" 
                            alt="<?php echo htmlspecialchars($product['title']); ?>"
                        >

                        <h3>
                            <?php 
                                // Shorten long titles for better UI
                                echo htmlspecialchars(substr($product['title'], 0, 40)) . '...'; 
                            ?>
                        </h3>

                        <p>
                            $<?php echo number_format($product['price'], 2); ?>
                        </p>

                        <a 
                            href="/TechHaven/page/product-detail.php?product=<?php echo $product['id']; ?>" 
                            class="view-product"
                        >
                            View Product
                        </a>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>Unable to load products at this time. Please try again later.</p>
            <?php endif; ?>

        </div>
    </section>
</main>

<!-- Include Footer -->
<?php include '../include/footer.php'; ?>

</body>
</html>
