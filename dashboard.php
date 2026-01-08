<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$user_id = $_SESSION['user_id'];

// Fetch Orders
$stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$orders = $stmt->fetchAll();

include 'includes/header.php';
?>

<div class="container py-5">
    <div class="row">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-0 p-4 mb-4">
                <div class="text-center mb-4">
                    <div class="bg-primary-color text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                        style="width: 80px; height: 80px; font-size: 2rem;">
                        <?php echo strtoupper(substr($_SESSION['user_name'], 0, 1)); ?>
                    </div>
                    <h5 class="fw-bold mb-0">
                        <?php echo $_SESSION['user_name']; ?>
                    </h5>
                    <p class="text-secondary small">Customer</p>
                </div>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item px-0 d-flex justify-content-between align-items-center border-0 py-3">
                        <a href="dashboard.php" class="text-decoration-none text-primary-color fw-bold"><i
                                class="fa-solid fa-bag-shopping me-2"></i> My Orders</a>
                    </li>
                    <li class="list-group-item px-0 d-flex justify-content-between align-items-center border-0 py-3">
                        <a href="logout.php" class="text-decoration-none text-danger fw-bold"><i
                                class="fa-solid fa-arrow-right-from-bracket me-2"></i> Logout</a>
                    </li>
                </ul>
            </div>
        </div>
        <div class="col-md-8">
            <div class="card border-0 shadow-sm rounded-0 p-4">
                <h4 class="fw-bold mb-4">Order History</h4>

                <?php if (isset($_SESSION['success_order'])): ?>
                    <div class="alert alert-success">
                        <?php echo $_SESSION['success_order'];
                        unset($_SESSION['success_order']); ?>
                    </div>
                <?php endif; ?>

                <?php if (empty($orders)): ?>
                    <div class="text-center py-5">
                        <p class="text-secondary mb-3">You haven't placed any orders yet.</p>
                        <a href="shop.php" class="btn btn-primary rounded-pill px-4">Browse Collection</a>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead class="bg-light">
                                <tr>
                                    <th>Order ID</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                    <th>Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($orders as $order): ?>
                                    <tr>
                                        <td>#
                                            <?php echo $order['id']; ?>
                                        </td>
                                        <td>
                                            <?php echo date('d M Y', strtotime($order['created_at'])); ?>
                                        </td>
                                        <td>
                                            <?php
                                            $badge_class = 'bg-warning';
                                            if ($order['status'] == 'Delivered')
                                                $badge_class = 'bg-success';
                                            if ($order['status'] == 'Cancelled')
                                                $badge_class = 'bg-danger';
                                            ?>
                                            <span class="badge <?php echo $badge_class; ?>">
                                                <?php echo $order['status']; ?>
                                            </span>
                                        </td>
                                        <td><strong>
                                                <?php echo formatPrice($order['total_amount']); ?>
                                            </strong></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>