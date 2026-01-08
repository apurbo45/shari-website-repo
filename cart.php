<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';

// Initialize cart if not exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Add to Cart Logic
if (isset($_POST['add_to_cart'])) {
    $product_id = $_POST['product_id'];
    $quantity = $_POST['quantity'];

    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id] += $quantity;
    } else {
        $_SESSION['cart'][$product_id] = (int) $quantity;
    }
    $_SESSION['success_msg'] = "Product added to cart!";
    redirect('cart.php');
}

// Remove from Cart Logic
if (isset($_GET['remove'])) {
    $id = $_GET['remove'];
    unset($_SESSION['cart'][$id]);
    redirect('cart.php');
}

// Clear Cart Logic
if (isset($_GET['clear'])) {
    $_SESSION['cart'] = [];
    redirect('cart.php');
}

include 'includes/header.php';
?>

<div class="container py-5">
    <h2 class="fw-bold mb-4">Your Shopping Cart</h2>

    <?php if (isset($_SESSION['success_msg'])): ?>
        <div class="alert alert-success alert-dismissible fade show mb-4">
            <?php echo $_SESSION['success_msg'];
            unset($_SESSION['success_msg']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-0">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 cart-table">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4 py-3">Product</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Total</th>
                                    <th class="pe-4"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $total = 0;
                                if (empty($_SESSION['cart'])): ?>
                                    <tr>
                                        <td colspan="5" class="text-center py-5">
                                            <p class="text-secondary mb-3">Your cart is empty.</p>
                                            <a href="shop.php" class="btn btn-primary rounded-pill px-4">Start Shopping</a>
                                        </td>
                                    </tr>
                                <?php else:
                                    foreach ($_SESSION['cart'] as $pid => $qty):
                                        $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
                                        $stmt->execute([$pid]);
                                        $p = $stmt->fetch();
                                        if (!$p)
                                            continue;
                                        $price = $p['discount_price'] ?: $p['price'];
                                        $subtotal = $price * $qty;
                                        $total += $subtotal;
                                        ?>
                                        <tr>
                                            <td class="ps-4 py-3">
                                                <div class="d-flex align-items-center">
                                                    <img src="assets/images/products/<?php echo $p['image']; ?>"
                                                        class="rounded me-3" alt="">
                                                    <div>
                                                        <h6 class="mb-0 fw-bold">
                                                            <?php echo $p['name']; ?>
                                                        </h6>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <?php echo formatPrice($price); ?>
                                            </td>
                                            <td>
                                                <div class="input-group input-group-sm" style="width: 100px;">
                                                    <input type="text" class="form-control text-center"
                                                        value="<?php echo $qty; ?>" readonly>
                                                </div>
                                            </td>
                                            <td><strong>
                                                    <?php echo formatPrice($subtotal); ?>
                                                </strong></td>
                                            <td class="pe-4">
                                                <a href="cart.php?remove=<?php echo $pid; ?>" class="text-danger"><i
                                                        class="fa-solid fa-trash-can"></i></a>
                                            </td>
                                        </tr>
                                    <?php endforeach; endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <?php if (!empty($_SESSION['cart'])): ?>
                <div class="mt-3">
                    <a href="cart.php?clear=1" class="btn btn-link text-danger text-decoration-none small"><i
                            class="fa-solid fa-xmark me-1"></i> Clear Cart</a>
                </div>
            <?php endif; ?>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-0">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4">Order Summary</h5>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal</span>
                        <span>
                            <?php echo formatPrice($total); ?>
                        </span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Shipping</span>
                        <span>৳100</span>
                    </div>
                    <?php if ($total > 5000): ?>
                        <div class="d-flex justify-content-between mb-2 text-success small">
                            <span>Free Shipping Discount</span>
                            <span>-৳100</span>
                        </div>
                        <?php $shipping = 0; else:
                        $shipping = 100; ?>
                    <?php endif; ?>
                    <hr>
                    <div class="d-flex justify-content-between mb-4">
                        <span class="h5 fw-bold">Grand Total</span>
                        <span class="h5 fw-bold text-primary-color">
                            <?php echo formatPrice($total + $shipping); ?>
                        </span>
                    </div>

                    <a href="checkout.php"
                        class="btn btn-primary w-100 py-3 rounded-pill fw-bold <?php echo empty($_SESSION['cart']) ? 'disabled' : ''; ?>">PROCEED
                        TO CHECKOUT</a>
                </div>
            </div>
            <div class="mt-4 p-4 bg-white shadow-sm small text-secondary">
                <p class="mb-2"><i class="fa-solid fa-truck text-primary-color me-2"></i> Fast & Secure Delivery</p>
                <p class="mb-2"><i class="fa-solid fa-rotate-left text-primary-color me-2"></i> 7 Days Easy Return
                    Policy</p>
                <p class="mb-0"><i class="fa-solid fa-shield-halved text-primary-color me-2"></i> 100% Authentic Product
                    Guarantee</p>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>