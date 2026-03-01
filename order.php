<?php
session_start();  // Start the session
include 'config.php'; // Connect to database

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Check if product ID is provided in URL
if (!isset($_GET['id'])) {
    $_SESSION['order_error'] = "No product selected for order.";
    header("Location: order_error.php");
    exit;
}

$pid = (int)$_GET['id']; // Convert product ID to integer to prevent SQL injection
$uid = (int)$_SESSION['user_id']; // User ID from session

// Check if product exists
$result = $conn->query("SELECT * FROM products WHERE id=$pid");

if (!$result || $result->num_rows == 0) {
    $_SESSION['order_error'] = "The product you are trying to order does not exist.";
    header("Location: order_error.php");
    exit;
}

$product = $result->fetch_assoc(); // Fetch product details (optional, e.g., for email/receipt)

// Insert order into database
$insert = $conn->query("INSERT INTO orders (user_id, product_id) VALUES ($uid, $pid)");

if (!$insert) {
    $_SESSION['order_error'] = "Oops! Could not place your order. " . $conn->error;
    header("Location: order_error.php");
    exit;
}

//  If everything works, redirect to success page
header("Location: success.php");
exit;
?>
