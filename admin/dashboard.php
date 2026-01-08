<?php
include 'includes/header.php';

// Get Stats
$total_products = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$total_orders = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$total_users = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$total_revenue = $pdo->query("SELECT SUM(total_amount) FROM orders WHERE status != 'Cancelled'")->fetchColumn() ?: 0;

// Recent Orders
$stmt = $pdo->query("SELECT o.*, u.name as user_name FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC LIMIT 5");
$recent_orders = $stmt->fetchAll();
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-4">
    <h1 class="h2 fw-bold">Dashboard Overview</h1>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm p-4 bg-primary text-white">
            <h6 class="text-uppercase small fw-bold">Total Products</h6>
            <h2 class="mb-0 fw-bold">
                <?php echo $total_products; ?>
            </h2>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm p-4 bg-success text-white">
            <h6 class="text-uppercase small fw-bold">Total Orders</h6>
            <h2 class="mb-0 fw-bold">
                <?php echo $total_orders; ?>
            </h2>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm p-4 bg-info text-white">
            <h6 class="text-uppercase small fw-bold">Total Revenue</h6>
            <h2 class="mb-0 fw-bold">
                <?php echo formatPrice($total_revenue); ?>
            </h2>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm p-4 bg-warning text-white">
            <h6 class="text-uppercase small fw-bold">Customers</h6>
            <h2 class="mb-0 fw-bold">
                <?php echo $total_users; ?>
            </h2>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-12">
        <div class="card border-0 shadow-sm p-4">
            <h5 class="fw-bold mb-4">Recent Orders</h5>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Date</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recent_orders as $order): ?>
                            <tr>
                                <td>#
                                    <?php echo $order['id']; ?>
                                </td>
                                <td>
                                    <?php echo $order['user_name']; ?>
                                </td>
                                <td>
                                    <?php echo date('d M Y', strtotime($order['created_at'])); ?>
                                </td>
                                <td>
                                    <?php echo formatPrice($order['total_amount']); ?>
                                </td>
                                <td>
                                    <span class="badge bg-secondary">
                                        <?php echo $order['status']; ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="orders.php?id=<?php echo $order['id']; ?>"
                                        class="btn btn-sm btn-outline-primary">View</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div class="text-end mt-3">
                <a href="orders.php" class="text-decoration-none small">View All Orders <i
                        class="fas fa-arrow-right ms-1"></i></a>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>