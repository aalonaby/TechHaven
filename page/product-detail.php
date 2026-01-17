<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechHaven - Product Detail</title>
    <link rel="stylesheet" href="/TechHaven/style.css">
</head>
<body>

<!-- Include Header -->
<?php include '../include/header.php'; ?>

<?php
// ===============================
// Product Detail via External API
// ===============================

// Get product ID from URL
$product_id = isset($_GET['product']) ? (int)$_GET['product'] : 0;

if ($product_id <= 0) {
    header("Location: shop.php");
    exit;
}

// API URL for single product
$apiUrl = "https://fakestoreapi.com/products/" . $product_id;
$response = file_get_contents($apiUrl);
$product = json_decode($response, true);

// Validate product
if (!$product || !isset($product['title'])) {
    header("Location: shop.php");
    exit;
}
?>

<main>
    <section class="product-detail-section">
        <h1><?php echo htmlspecialchars($product['title']); ?></h1>

        <div class="product-detail">
            <img src="<?php echo htmlspecialchars($product['image']); ?>" 
                 alt="<?php echo htmlspecialchars($product['title']); ?>">

            <div class="product-info">
                <p>
                    <strong>Price:</strong>
                    $<?php echo number_format($product['price'], 2); ?>
                </p>

                <p>
                    <strong>Description:</strong>
                    <?php echo htmlspecialchars($product['description']); ?>
                </p>

                <p>
                    <strong>Category:</strong>
                    <?php echo htmlspecialchars($product['category']); ?>
                </p>

                <button>Add to Cart</button>
            </div>
        </div>
    </section>
</main>

<!-- Include Footer -->
<?php include '../include/footer.php'; ?>

</body>
</html>
