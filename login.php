<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';

if (isLoggedIn()) {
    redirect('dashboard.php');
}

$error = "";
if (isset($_POST['login'])) {
    $identifier = sanitize($_POST['identifier']);
    $password = $_POST['password'];

    // 1. Check Admin Table First
    $stmt = $pdo->prepare("SELECT * FROM admin WHERE email = ? OR username = ?");
    $stmt->execute([$identifier, $identifier]);
    $admin = $stmt->fetch();

    if ($admin && password_verify($password, $admin['password'])) {
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_username'] = $admin['username'];
        $_SESSION['admin_name'] = "Administrator";
        redirect('admin/dashboard.php');
    }

    // 2. Check Users Table
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? OR username = ?");
    $stmt->execute([$identifier, $identifier]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        redirect('index.php');
    } else {
        $error = "Invalid email/username or password!";
    }
}

include 'includes/header.php';
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card border-0 shadow-sm rounded-0 p-4">
                <h3 class="fw-bold mb-4 text-center">Login</h3>

                <?php if (isset($_SESSION['success_register'])): ?>
                    <div class="alert alert-success">
                        <?php echo $_SESSION['success_register'];
                        unset($_SESSION['success_register']); ?>
                    </div>
                <?php endif; ?>

                <?php if ($error): ?>
                    <div class="alert alert-danger">
                        <?php echo $error; ?>
                    </div>
                <?php endif; ?>

                <form action="login.php" method="POST">
                    <div class="mb-3">
                        <label class="form-label">Email or Username</label>
                        <input type="text" name="identifier" class="form-control" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <button type="submit" name="login"
                        class="btn btn-primary w-100 py-3 rounded-pill fw-bold mb-3">LOGIN</button>
                    <p class="text-center mb-0">Don't have an account? <a href="register.php"
                            class="text-primary-color text-decoration-none fw-bold">Register Now</a></p>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>