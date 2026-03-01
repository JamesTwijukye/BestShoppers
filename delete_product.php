<?php
include 'config.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $conn->query("DELETE FROM orders WHERE product_id=$id");

    $img = $conn->query("SELECT image FROM products WHERE id=$id")->fetch_assoc();
    if(file_exists("assets/img/".$img['image'])) unlink("assets/img/".$img['image']);

    if ($conn->query("DELETE FROM products WHERE id=$id")) {
        echo "<script>alert('Product deleted successfully along with any associated orders.'); window.location='admin_dashboard.php';</script>";
    } else {
        echo "<script>alert('Error deleting product.'); window.location='admin_dashboard.php';</script>";
    }
} else {
    header("Location: admin_dashboard.php");
    exit;
}
?>
