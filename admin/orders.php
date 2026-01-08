<?php
include 'includes/header.php';

$success = "";

// Update Status
if (isset($_POST['update_status'])) {
    $id = $_POST['order_id'];
    $status = $_POST['status'];
    $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
    if ($stmt->execute([$status, $id])) {
        $success = "Order status updated!";
    }
}

$orders = $pdo->query("SELECT o.*, u.name as user_name FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC")->fetchAll();
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-4">
    <h1 class="h2 fw-bold">Manage Orders</h1>
</div>

<?php if ($success): ?>
    <div class="alert alert-success">
        <?php echo $success; ?>
    </div>
<?php endif; ?>

<div class="card border-0 shadow-sm p-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Date</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $order): ?>
                    <tr>
                        <td>#
                            <?php echo $order['id']; ?>
                        </td>
                        <td>
                            <div class="fw-bold">
                                <?php echo $order['user_name']; ?>
                            </div>
                            <div class="small text-secondary">
                                <?php echo $order['shipping_phone']; ?>
                            </div>
                        </td>
                        <td>
                            <?php echo date('d M Y', strtotime($order['created_at'])); ?>
                        </td>
                        <td>
                            <?php echo formatPrice($order['total_amount']); ?>
                        </td>
                        <td>
                            <form action="orders.php" method="POST" class="d-flex">
                                <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                <select name="status" class="form-select form-select-sm me-2" style="width: 130px;">
                                    <option value="Pending" <?php echo $order['status'] == 'Pending' ? 'selected' : ''; ?>
                                        >Pending</option>
                                    <option value="Confirmed" <?php echo $order['status'] == 'Confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                                    <option value="Processing" <?php echo $order['status'] == 'Processing' ? 'selected' : ''; ?>>Processing</option>
                                    <option value="Shipped" <?php echo $order['status'] == 'Shipped' ? 'selected' : ''; ?>
                                        >Shipped</option>
                                    <option value="Delivered" <?php echo $order['status'] == 'Delivered' ? 'selected' : ''; ?>>Delivered</option>
                                    <option value="Cancelled" <?php echo $order['status'] == 'Cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                </select>
                                <button type="submit" name="update_status" class="btn btn-sm btn-primary">Update</button>
                            </form>
                        </td>
                        <td>
                            <button class="btn btn-sm btn-outline-info" data-bs-toggle="modal"
                                data-bs-target="#viewOrder<?php echo $order['id']; ?>">Details</button>
                        </td>
                    </tr>

                    <!-- View Order Modal -->
                    <div class="modal fade" id="viewOrder<?php echo $order['id']; ?>" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Order Details #
                                        <?php echo $order['id']; ?>
                                    </h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <p><strong>Address:</strong>
                                        <?php echo $order['shipping_address']; ?>
                                    </p>
                                    <p><strong>Payment:</strong>
                                        <?php echo $order['payment_method']; ?>
                                    </p>
                                    <hr>
                                    <h6 class="fw-bold">Items:</h6>
                                    <ul class="list-group list-group-flush">
                                        <?php
                                        $stmt = $pdo->prepare("SELECT oi.*, p.name FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
                                        $stmt->execute([$order['id']]);
                                        $items = $stmt->fetchAll();
                                        foreach ($items as $item):
                                            ?>
                                            <li class="list-group-item d-flex justify-content-between px-0">
                                                <span>
                                                    <?php echo $item['name']; ?> x
                                                    <?php echo $item['quantity']; ?>
                                                </span>
                                                <span>
                                                    <?php echo formatPrice($item['price'] * $item['quantity']); ?>
                                                </span>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>