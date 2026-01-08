<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';

if (isAdminLoggedIn()) {
    redirect('dashboard.php');
}

$error = "";
if (isset($_POST['login'])) {
    $username = sanitize($_POST['username']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM admin WHERE username = ?");
    $stmt->execute([$username]);
    $admin = $stmt->fetch();

    if ($admin && password_verify($password, $admin['password'])) {
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_username'] = $admin['username'];
        $_SESSION['admin_name'] = "Administrator";
        redirect('dashboard.php');
    } else {
        $error = "Invalid username or password!";
    }
}

include 'includes/header.php';
?>

<div class="row justify-content-center align-items-center vh-100 bg-light m-0">
    <div class="col-md-4">
        <div class="card border-0 shadow-lg p-4">
            <div class="text-center mb-4">
                <h2 class="fw-bold">Login</h2>
                <p class="text-secondary">Shari Brand Admin Panel</p>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-danger">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <form action="login.php" method="POST">
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control py-2" required>
                </div>
                <div class="mb-4">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control py-2" required>
                </div>
                <button type="submit" name="login" class="btn btn-primary w-100 py-2 fw-bold">SIGN IN</button>
            </form>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>