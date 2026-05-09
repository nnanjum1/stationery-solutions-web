<?php
session_start();
include 'connect.php'; // Your DB connection

if (!isset($_GET['id'])) {
    $_SESSION['error'] = "No product ID provided!";
    header("Location: admin_dashboard.php");
    exit();
}

$product_id = intval($_GET['id']);


$delete_query = "DELETE FROM products WHERE id = $product_id";

if (mysqli_query($connect, $delete_query)) {
    $_SESSION['success'] = "Product deleted successfully!";
} else {
    $_SESSION['error'] = "Error deleting product: " . mysqli_error($connect);
}

header("Location: products.php");
exit();
