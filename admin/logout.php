<?php
require_once '../includes/functions.php';
unset($_SESSION['admin_id']);
unset($_SESSION['admin_username']);
unset($_SESSION['admin_name']);
redirect('login.php');
?>