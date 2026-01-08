<?php
include 'includes/header.php';

$success = "";
$error = "";

// Add Product
if (isset($_POST['add_product'])) {
    $name = sanitize($_POST['name']);
    $cat_id = $_POST['category_id'];
    $price = $_POST['price'];
    $discount_price = $_POST['discount_price'] ?: NULL;
    $stock = $_POST['stock'];
    $desc = sanitize($_POST['description']);
    $featured = isset($_POST['is_featured']) ? 1 : 0;

    // Image Upload
    $image = $_FILES['image']['name'];
    $target = "../assets/images/products/" . basename($image);

    if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
        $stmt = $pdo->prepare("INSERT INTO products (name, category_id, price, discount_price, stock, description, image, is_featured) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        if ($stmt->execute([$name, $cat_id, $price, $discount_price, $stock, $desc, $image, $featured])) {
            $success = "Product added successfully!";
        } else {
            $error = "Failed to add product to database.";
        }
    } else {
        $error = "Failed to upload image.";
    }
}

// Delete Product
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
    if ($stmt->execute([$id])) {
        $success = "Product deleted successfully!";
    }
}

$products = $pdo->query("SELECT p.*, c.name as category_name FROM products p JOIN categories c ON p.category_id = c.id ORDER BY p.created_at DESC")->fetchAll();
$categories = $pdo->query("SELECT * FROM categories")->fetchAll();
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-4">
    <h1 class="h2 fw-bold">Manage Products</h1>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addProductModal">
        <i class="fas fa-plus me-2"></i> Add New Product
    </button>
</div>

<?php if ($success): ?>
    <div class="alert alert-success">
        <?php echo $success; ?>
    </div>
<?php endif; ?>
<?php if ($error): ?>
    <div class="alert alert-danger">
        <?php echo $error; ?>
    </div>
<?php endif; ?>

<div class="card border-0 shadow-sm p-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle text-center">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $p): ?>
                    <tr>
                        <td><img src="../assets/images/products/<?php echo $p['image']; ?>" width="50" class="rounded"></td>
                        <td class="fw-bold">
                            <?php echo $p['name']; ?>
                        </td>
                        <td>
                            <?php echo $p['category_name']; ?>
                        </td>
                        <td>
                            <?php echo formatPrice($p['price']); ?>
                        </td>
                        <td>
                            <?php echo $p['stock']; ?>
                        </td>
                        <td>
                            <a href="products.php?delete=<?php echo $p['id']; ?>" class="btn btn-sm btn-outline-danger"
                                onclick="return confirm('Are you sure?')">
                                <i class="fas fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Add Product Modal -->
<div class="modal fade" id="addProductModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form action="products.php" method="POST" enctype="multipart/form-data" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Product</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Product Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Category</label>
                        <select name="category_id" class="form-select" required>
                            <?php foreach ($categories as $c): ?>
                                <option value="<?php echo $c['id']; ?>">
                                    <?php echo $c['name']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Price (৳)</label>
                        <input type="number" name="price" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Discount Price (৳)</label>
                        <input type="number" name="discount_price" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Stock Quantity</label>
                        <input type="number" name="stock" class="form-control" required>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3"></textarea>
                    </div>
                    <div class="col-md-8">
                        <label class="form-label">Product Image</label>
                        <input type="file" name="image" class="form-control" required>
                    </div>
                    <div class="col-md-4 d-flex align-items-end">
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" name="is_featured" id="flexCheckDefault">
                            <label class="form-check-label px-2" for="flexCheckDefault">
                                Featured Product
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="submit" name="add_product" class="btn btn-primary">Save Product</button>
            </div>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>