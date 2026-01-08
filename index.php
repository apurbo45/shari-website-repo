<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';
include 'includes/header.php';

// Fetch Featured Products
$stmt = $pdo->query("SELECT p.*, c.name as category_name FROM products p JOIN categories c ON p.category_id = c.id WHERE p.is_featured = 1 LIMIT 8");
$featured_products = $stmt->fetchAll();

// Fetch Hero Image
$stmt = $pdo->prepare("SELECT setting_value FROM settings WHERE setting_key = 'hero_image'");
$stmt->execute();
$hero_image = $stmt->fetchColumn() ?: 'hero-bg.jpg';
?>

<!-- Hero Slider -->
<section class="hero-section"
    style="background: linear-gradient(rgba(225, 228, 213, 0.3), rgba(0,0,0,0.3)), url('assets/images/<?php echo $hero_image; ?>'); background-size: cover; background-position: center;">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <h6 class="text-uppercase fw-bold mb-3" style="letter-spacing: 3px;">Authentic Bangladeshi Heritage</h6>
                <h1 class="display-3 fw-bold mb-4">Elegant Handcrafted <br> Sharis for You</h1>
                <p class="lead mb-5">Discover the finest collection of Jamdani, Silk, and Cotton sharis, woven with love
                    and tradition.</p>
                <a href="shop.php" class="btn btn-primary btn-lg rounded-pill px-5">Shop Now</a>
            </div>
        </div>
    </div>
</section>

<!-- Category Highlights -->
<section class="py-5 mt-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Shop by Category</h2>
            <div class="mx-auto bg-primary-color mt-2" style="width: 80px; height: 3px;"></div>
        </div>
        <div class="row">
            <div class="col-md-4">
                <a href="category.php?id=1" class="text-decoration-none">
                    <div class="category-box">
                        <img src="https://images.unsplash.com/photo-1583391733956-3750e0ff4e8b?q=80&w=600&auto=format&fit=crop"
                            alt="Jamdani">
                        <div class="overlay">
                            <h3 class="mb-0">Jamdani</h3>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-4">
                <a href="category.php?id=2" class="text-decoration-none">
                    <div class="category-box">
                        <img src="https://images.unsplash.com/photo-1610030469915-9a88e4708703?q=80&w=600&auto=format&fit=crop"
                            alt="Silk">
                        <div class="overlay">
                            <h3 class="mb-0">Pure Silk</h3>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-4">
                <a href="category.php?id=4" class="text-decoration-none">
                    <div class="category-box">
                        <img src="https://images.unsplash.com/photo-1621112904887-419379ce6824?q=80&w=600&auto=format&fit=crop"
                            alt="Bridal">
                        <div class="overlay">
                            <h3 class="mb-0">Bridal</h3>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Featured Products -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Trending Collection</h2>
            <p class="text-secondary">Explore our most loved pieces</p>
            <div class="mx-auto bg-primary-color mt-2" style="width: 80px; height: 3px;"></div>
        </div>

        <div class="row g-4">
            <?php if (empty($featured_products)): ?>
                <div class="col-12 text-center py-5">
                    <p class="text-muted">No featured products yet. Please add products from Admin Panel.</p>
                </div>
            <?php else: ?>
                <?php foreach ($featured_products as $product): ?>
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

        <div class="text-center mt-5">
            <a href="shop.php" class="btn btn-outline-dark rounded-pill px-5">View All Collection</a>
        </div>
    </div>
</section>

<!-- About Brief -->
<section class="py-5">
    <div class="container py-5">
        <div class="row align-items-center">
            <div class="col-md-6 mb-4 mb-md-0">
                <img src="https://images.unsplash.com/photo-1590736704728-f47262603576?q=80&w=800&auto=format&fit=crop"
                    alt="Craftsmanship" class="img-fluid rounded shadow">
            </div>
            <div class="col-md-6 ps-md-5">
                <h2 class="fw-bold mb-4">Our Heritage</h2>
                <p>SHARI Brand is dedicated to preserving the rich textile heritage of Bangladesh. Every piece in our
                    collection is a testament to the skill and dedication of our local weavers.</p>
                <p>We work directly with artisans in Tangail, Narayanganj, and Rajshahi to bring you authentic Jamdanis,
                    Silks, and Tangail sharis that are timeless in their beauty.</p>
                <a href="about.php" class="btn btn-primary rounded-pill mt-3 px-4">Our Story</a>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>