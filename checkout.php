<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';

if (!isLoggedIn()) {
    $_SESSION['redirect_url'] = 'checkout.php';
    redirect('login.php');
}

if (empty($_SESSION['cart'])) {
    redirect('shop.php');
}

$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

$total = 0;
foreach ($_SESSION['cart'] as $pid => $qty) {
    $stmt = $pdo->prepare("SELECT price, discount_price FROM products WHERE id = ?");
    $stmt->execute([$pid]);
    $p = $stmt->fetch();
    $price = $p['discount_price'] ?: $p['price'];
    $total += $price * $qty;
}

$shipping = $total > 5000 ? 0 : 100;
$grand_total = $total + $shipping;

// Place Order Logic
if (isset($_POST['place_order'])) {
    $phone = sanitize($_POST['phone']);
    $address = sanitize($_POST['address']);
    $payment_method = "Cash on Delivery";

    try {
        $pdo->beginTransaction();

        $stmt = $pdo->prepare("INSERT INTO orders (user_id, total_amount, shipping_address, shipping_phone, payment_method) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$user_id, $grand_total, $address, $phone, $payment_method]);
        $order_id = $pdo->lastInsertId();

        foreach ($_SESSION['cart'] as $pid => $qty) {
            $stmt = $pdo->prepare("SELECT price, discount_price FROM products WHERE id = ?");
            $stmt->execute([$pid]);
            $p = $stmt->fetch();
            $price = $p['discount_price'] ?: $p['price'];

            $stmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
            $stmt->execute([$order_id, $pid, $qty, $price]);

            // Update stock
            $stmt = $pdo->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");
            $stmt->execute([$qty, $pid]);
        }

        $pdo->commit();
        $_SESSION['cart'] = [];
        $_SESSION['success_order'] = "Your order has been placed successfully! Order ID: #$order_id";
        redirect('dashboard.php');

    } catch (Exception $e) {
        $pdo->rollBack();
        $error = "Failed to place order. " . $e->getMessage();
    }
}

include 'includes/header.php';
?>

<div class="container py-5">
    <h2 class="fw-bold mb-4 text-center">Checkout</h2>

    <div class="row g-5">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-0 p-4">
                <h5 class="fw-bold mb-4">Shipping Information</h5>
                <form action="checkout.php" method="POST">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Full Name</label>
                            <input type="text" class="form-control" value="<?php echo $user['name']; ?>" readonly>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Phone Number</label>
                            <input type="text" name="phone" class="form-control" value="<?php echo $user['phone']; ?>"
                                required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Shipping Address</label>
                            <textarea name="address" class="form-control" rows="3"
                                required><?php echo $user['address']; ?></textarea>
                        </div>
                        <div class="col-12 mt-4">
                            <h5 class="fw-bold mb-3">Payment Method</h5>
                            <div class="form-check p-3 border rounded">
                                <input class="form-check-input ms-0 me-2" type="radio" checked>
                                <label class="form-check-label fw-bold">
                                    Cash on Delivery (COD)
                                </label>
                                <p class="small text-secondary mb-0 mt-1">Pay with cash when your shari arrives at your
                                    doorstep.</p>
                            </div>
                        </div>
                        <div class="col-12 mt-4">
                            <button type="submit" name="place_order"
                                class="btn btn-primary w-100 py-3 rounded-pill fw-bold">PLACE ORDER</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-0 p-4">
                <h5 class="fw-bold mb-4">Your Order</h5>
                <div class="order-items mb-4">
                    <?php foreach ($_SESSION['cart'] as $pid => $qty):
                        $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
                        $stmt->execute([$pid]);
                        $p = $stmt->fetch();
                        $price = $p['discount_price'] ?: $p['price'];
                        ?>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="d-flex align-items-center">
                                <div class="position-relative me-3">
                                    <img src="assets/images/products/<?php echo $p['image']; ?>" width="50" class="rounded">
                                    <span
                                        class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-secondary">
                                        <?php echo $qty; ?>
                                    </span>
                                </div>
                                <h6 class="mb-0 small fw-bold">
                                    <?php echo $p['name']; ?>
                                </h6>
                            </div>
                            <span class="small fw-bold">
                                <?php echo formatPrice($price * $qty); ?>
                            </span>
                        </div>
                    <?php endforeach; ?>
                </div>
                <hr>
                <div class="d-flex justify-content-between mb-2">
                    <span>Subtotal</span>
                    <span>
                        <?php echo formatPrice($total); ?>
                    </span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span>Shipping</span>
                    <span>
                        <?php echo formatPrice($shipping); ?>
                    </span>
                </div>
                <hr>
                <div class="d-flex justify-content-between mb-0">
                    <span class="h5 fw-bold">Grand Total</span>
                    <span class="h5 fw-bold text-primary-color">
                        <?php echo formatPrice($grand_total); ?>
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>