<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';
include 'includes/header.php';

// Fetch All Products
$stmt = $pdo->query("SELECT p.*, c.name as category_name FROM products p JOIN categories c ON p.category_id = c.id ORDER BY p.created_at DESC");
$products = $stmt->fetchAll();
?>

<div class="container py-5">
    <div class="row mb-4">
        <div class="col-md-6">
            <h2 class="fw-bold">All Collections</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item active">Shop</li>
                </ol>
            </nav>
        </div>
        <div class="col-md-6 text-md-end">
            <p class="text-secondary">
                <?php echo count($products); ?> products found
            </p>
        </div>
    </div>

    <div class="row g-4">
        <?php if (empty($products)): ?>
            <div class="col-12 text-center py-5">
                <p class="text-muted fs-4">Our collections are currently being updated. Check back soon!</p>
            </div>
        <?php else: ?>
            <?php foreach ($products as $product): ?>
                <div class="col-6 col-md-3">
                    <div class="product-card">
                        <div class="img-container">
                            <a href="product-details.php?id=<?php echo $product['id']; ?>">
                                <img src="assets/images/products/<?php echo $product['image']; ?>"
                                    alt="<?php echo $product['name']; ?>">
                            </a>
                            <?php if ($product['discount_price']): ?>
                                <span class="badge-discount">SAVE ৳
                                    <?php echo ($product['price'] - $product['discount_price']); ?>
                                </span>
                            <?php endif; ?>
                        </div>
                        <div class="card-body">
                            <span class="category">
                                <?php echo $product['category_name']; ?>
                            </span>
                            <a href="product-details.php?id=<?php echo $product['id']; ?>" class="product-title">
                                <?php echo $product['name']; ?>
                            </a>
                            <div class="price">
                                <?php if ($product['discount_price']): ?>
                                    <span class="old-price">
                                        <?php echo formatPrice($product['price']); ?>
                                    </span>
                                    <span>
                                        <?php echo formatPrice($product['discount_price']); ?>
                                    </span>
                                <?php else: ?>
                                    <span>
                                        <?php echo formatPrice($product['price']); ?>
                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>