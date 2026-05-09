<?php
session_start();
include 'connect.php';

if (!isset($_SESSION['uemail']) || empty($_SESSION['cart'])) {
    header("Location: index.php");
    exit();
}

$user_email = $_SESSION['uemail'];
$name = $_POST['name'] ?? '';
$address = $_POST['address'] ?? '';
$mobile_number = $_POST['mobile_number'] ?? '';
$payment_method = $_POST['payment_method'] ?? '';
$transaction_id = $_POST['transaction_id'] ?? '';

if (empty($name) || empty($address) || empty($mobile_number) || empty($payment_method) || empty($transaction_id)) {
    echo "Please fill all required fields.";
    exit();
}

$valid_methods = ['bkash', 'nagad', 'rocket'];
if (!in_array($payment_method, $valid_methods)) {
    echo "Invalid payment method.";
    exit();
}

$cart = $_SESSION['cart'];
$order_date = date('Y-m-d H:i:s');

$stmt = $connect->prepare("INSERT INTO orders (user_email, name, address, mobile_number, payment_method, transaction_id, order_date) VALUES (?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("sssssss", $user_email, $name, $address, $mobile_number, $payment_method, $transaction_id, $order_date);
$stmt->execute();
$order_id = $stmt->insert_id;
$stmt->close();

$stmt = $connect->prepare("INSERT INTO order_items (order_id, product_id, product_name, price, quantity) VALUES (?, ?, ?, ?, ?)");
foreach ($cart as $id => $item) {
    $product_id = $id;
    $product_name = $item['name'];
    $price = $item['price'];
    $quantity = $item['quantity'];

    $stmt->bind_param("iisdi", $order_id, $product_id, $product_name, $price, $quantity);
    $stmt->execute();
}
$stmt->close();

unset($_SESSION['cart']);

header("Location: order_history.php");
exit();
