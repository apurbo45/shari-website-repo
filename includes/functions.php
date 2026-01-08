<?php
// Session check
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Sanitize inputs
function sanitize($data)
{
    return htmlspecialchars(strip_tags(trim($data)));
}

// Redirect helper
function redirect($url)
{
    header("Location: $url");
    exit();
}

// User Auth Check
function isLoggedIn()
{
    return isset($_SESSION['user_id']);
}

// Admin Auth Check
function isAdminLoggedIn()
{
    return isset($_SESSION['admin_id']);
}

// Get Cart Count
function getCartCount()
{
    if (isset($_SESSION['cart'])) {
        return count($_SESSION['cart']);
    }
    return 0;
}

// Format Currency
function formatPrice($price)
{
    return "৳" . number_format($price, 2);
}
?>