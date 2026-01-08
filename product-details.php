<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';

if (!isset($_GET['id'])) {
    redirect('shop.php');
}

$id = $_GET['id'];

// Fetch Product Details
$stmt = $pdo->prepare("SELECT p.*, c.name as category_name FROM products p JOIN categories c ON p.category_id = c.id WHERE p.id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    redirect('shop.php');
}

// Fetch Related Products
$stmt = $pdo->prepare("SELECT p.*, c.name as category_name FROM products p JOIN categories c ON p.category_id = c.id WHERE p.category_id = ? AND p.id != ? LIMIT 4");
$stmt->execute([$product['category_id'], $id]);
$related_products = $stmt->fetchAll();

include 'includes/header.php';
?>

<div class="container py-5">
    <div class="row g-5">
        <!-- Product Image -->
        <div class="col-md-6">
            <div class="zoom-container shadow-sm bg-white rounded">
                <img src="assets/images/products/<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>"
                    class="img-fluid w-100">
            </div>
        </div>

        <!-- Product Details -->
        <div class="col-md-6">
            <nav aria-label="breadcrumb" class="mb-3">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item"><a href="category.php?id=<?php echo $product['category_id']; ?>">
                            <?php echo $product['category_name']; ?>
                        </a></li>
                    <li class="breadcrumb-item active">
                        <?php echo $product['name']; ?>
                    </li>
                </ol>
            </nav>
            <h1 class="fw-bold mb-3">
                <?php echo $product['name']; ?>
            </h1>
            <div class="h3 fw-bold text-primary-color mb-4">
                <?php if ($product['discount_price']): ?>
                    <span class="text-decoration-line-through text-muted h5 me-2">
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

            <p class="text-secondary mb-4">
                <?php echo $product['description']; ?>
            </p>

            <form action="cart.php" method="POST" class="mb-5">
                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">Quantity</label>
                        <input type="number" name="quantity" value="1" min="1" max="<?php echo $product['stock']; ?>"
                            class="form-control">
                    </div>
                    <div class="col-md-9 d-flex align-items-end">
                        <button type="submit" name="add_to_cart"
                            class="btn btn-primary w-100 py-3 rounded-pill fw-bold">
                            <i class="fa-solid fa-cart-plus me-2"></i> ADD TO CART
                        </button>
                    </div>
                </div>
            </form>

            <div class="border-top pt-4">
                <p class="mb-1"><strong>Availability:</strong>
                    <?php echo $product['stock'] > 0 ? '<span class="text-success">In Stock (' . $product['stock'] . ')</span>' : '<span class="text-danger">Out of Stock</span>'; ?>
                </p>
                <p class="mb-1"><strong>Category:</strong>
                    <?php echo $product['category_name']; ?>
                </p>
                <p class="mb-0"><strong>Shipping:</strong> Across Bangladesh (3-5 days)</p>
            </div>
        </div>
    </div>

    <!-- Related Products -->
    <?php if (!empty($related_products)): ?>
        <section class="mt-5 pt-5">
            <h3 class="fw-bold mb-4">You May Also Like</h3>
            <div class="row g-4">
                <?php foreach ($related_products as $rp): ?>
                    <div class="col-6 col-md-3">
                        <div class="product-card">
                            <div class="img-container">
                                <a href="product-details.php?id=<?php echo $rp['id']; ?>">
                                    <img src="assets/images/products/<?php echo $rp['image']; ?>"
                                        alt="<?php echo $rp['name']; ?>">
                                </a>
                            </div>
                            <div class="card-body">
                                <span class="category">
                                    <?php echo $rp['category_name']; ?>
                                </span>
                                <a href="product-details.php?id=<?php echo $rp['id']; ?>" class="product-title">
                                    <?php echo $rp['name']; ?>
                                </a>
                                <div class="price">
                                    <?php echo formatPrice($rp['price']); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>