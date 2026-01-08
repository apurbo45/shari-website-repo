<?php include_once 'functions.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shari - Elegant Bangladeshi Shari Brand</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Poppins:wght@300;400;600&display=swap"
        rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <!-- Top Bar -->
    <div class="top-bar py-1 bg-dark text-white text-center small">
        Free shipping on orders above ৳5000 | Cash on Delivery Available
    </div>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">
                <span class="text-primary-color">SHARI</span> BRAND
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="shop.php">Shop</a></li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="catDropdown" role="button"
                            data-bs-toggle="dropdown">Categories</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="category.php?id=1">Jamdani</a></li>
                            <li><a class="dropdown-item" href="category.php?id=2">Silk</a></li>
                            <li><a class="dropdown-item" href="category.php?id=3">Cotton</a></li>
                            <li><a class="dropdown-item" href="category.php?id=4">Bridal</a></li>
                            <li><a class="dropdown-item" href="category.php?id=5">Party Wear</a></li>
                        </ul>
                    </li>
                    <li class="nav-item"><a class="nav-link" href="about.php">About Us</a></li>
                    <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
                    <li class="nav-item ms-lg-3">
                        <a href="cart.php" class="nav-link position-relative">
                            <i class="fa-solid fa-cart-shopping fs-5"></i>
                            <span
                                class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                <?php echo getCartCount(); ?>
                            </span>
                        </a>
                    </li>
                    <li class="nav-item dropdown ms-lg-3">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                            data-bs-toggle="dropdown">
                            <i class="fa-solid fa-user fs-5"></i>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <?php if (isLoggedIn()): ?>
                                <li><span class="dropdown-item-text fw-bold border-bottom pb-2 mb-2">Hello,
                                        <?php echo explode(' ', $_SESSION['user_name'])[0]; ?></span></li>
                                <li><a class="dropdown-item" href="dashboard.php"><i
                                            class="fa-solid fa-bag-shopping me-2"></i> My Orders</a></li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li><a class="dropdown-item text-danger" href="logout.php"><i
                                            class="fa-solid fa-right-from-bracket me-2"></i> Logout</a></li>
                            <?php elseif (isAdminLoggedIn()): ?>
                                <li><span class="dropdown-item-text fw-bold border-bottom pb-2 mb-2">Admin Panel</span></li>
                                <li><a class="dropdown-item" href="admin/dashboard.php"><i
                                            class="fa-solid fa-gauge me-2"></i> Dashboard</a></li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li><a class="dropdown-item text-danger" href="logout.php"><i
                                            class="fa-solid fa-right-from-bracket me-2"></i> Logout</a></li>
                            <?php else: ?>
                                <li><a class="dropdown-item" href="login.php"><i
                                            class="fa-solid fa-right-to-bracket me-2"></i> Login</a></li>
                                <li><a class="dropdown-item" href="register.php"><i class="fa-solid fa-user-plus me-2"></i>
                                        Register</a></li>
                            <?php endif; ?>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>