<?php
session_start();
include 'connect.php';

if (!isset($_SESSION['uemail'])) {
    header("Location: login.php");
    exit();
}

$user_email = $_SESSION['uemail'];

$sql = "SELECT id, order_date, name, address, status FROM orders WHERE user_email = ? ORDER BY order_date DESC";
$stmt = $connect->prepare($sql);
$stmt->bind_param("s", $user_email);
$stmt->execute();
$orders_result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>

<head>
    <title>Order History</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">

    <style>
        .order-products {
            background-color: #f9f9f9;
        }
    </style>
</head>

<body class="d-flex flex-column min-vh-100">

    <nav class="navbar navbar-expand-lg navbar-dark p-3 sticky-top">
        <div class="container-fluid">
            <a class="navbar-brand text-white d-flex flex-column align-items-center me-3" href="index.php" style="text-decoration: none;">
                <img src="images/logo.png" alt="Logo" width="60" height="60" class="d-inline-block">
                <span style="font-size: 14px;">Stationery Solutions</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse justify-content-between" id="navbarSupportedContent">
                <ul class="navbar-nav mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link  text-white" aria-current="page" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" aria-current="page" href="user_about.php">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" aria-current="page" href="user_cart.php">Cart</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active text-white" aria-current="page" href="order_history.php">Order History</a>
                    </li>
                </ul>

                <ul class="navbar-nav ms-auto">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle text-white" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <img src="images/profile.jpeg" alt="Profile" width="40" height="40" class="rounded-circle">
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                            <li><a class="dropdown-item" href="profile.php">View Profile</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li><a class="dropdown-item text-danger" href="logout.php">Logout</a></li>
                        </ul>
                    </li>
                </ul>

            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h2>Your Order History</h2>
        <p class="mt-3">
            <strong>Note:</strong> If your order is <span class="text-success">confirmed</span>, you will receive the product within <strong>7 days</strong>. If your order is <span class="text-danger">cancelled</span>, please contact us for refund or payment-related queries.
        </p>

        <?php if ($orders_result->num_rows > 0): ?>
            <table class="table table-bordered mt-4">
                <thead class="table-dark">
                    <tr>
                        <th>Order ID</th>
                        <th>Date</th>
                        <th>Name</th>
                        <th>Address</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($order = $orders_result->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($order['id']) ?></td>
                            <td><?= htmlspecialchars(date("d M Y, H:i", strtotime($order['order_date']))) ?></td>
                            <td><?= htmlspecialchars($order['name']) ?></td>
                            <td><?= htmlspecialchars($order['address']) ?></td>
                            <td>
                                <?php
                                $status = $order['status'];
                                if ($status == 'pending') echo '<span class="badge bg-warning text-dark">Pending</span>';
                                elseif ($status == 'confirmed') echo '<span class="badge bg-success">Confirmed</span>';
                                elseif ($status == 'cancelled') echo '<span class="badge bg-danger">Cancelled</span>';
                                else echo htmlspecialchars($status);
                                ?>
                            </td>
                        </tr>

                        <?php
                        $order_id = $order['id'];
                        $product_stmt = $connect->prepare("
    SELECT product_name, SUM(quantity) AS quantity, price 
    FROM order_items 
    WHERE order_id = ? 
    GROUP BY product_name, price
");
                        $product_stmt->bind_param("i", $order_id);
                        $product_stmt->execute();
                        $products_result = $product_stmt->get_result();

                        ?>

                        <tr class="order-products">
                            <td colspan="5">
                                <strong>Products:</strong>
                                <ul>
                                    <?php
                                    $total_price = 0;
                                    while ($product = $products_result->fetch_assoc()):
                                        $product_total = $product['quantity'] * $product['price'];
                                        $total_price += $product_total;
                                    ?>
                                        <li>
                                            <?= htmlspecialchars($product['product_name']) ?> — Quantity: <?= htmlspecialchars($product['quantity']) ?> — Price: BDT <?= number_format($product['price'], 2) ?> — Subtotal: BDT <?= number_format($product_total, 2) ?>
                                        </li>
                                    <?php endwhile; ?>
                                </ul>
                                <p><strong>Total Amount: BDT <?= number_format($total_price + 100, 2) ?></strong> (Includes BDT 100 delivery charge)</p>
                            </td>
                        </tr>


                        <?php $product_stmt->close(); ?>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>You have not placed any orders yet.</p>
        <?php endif; ?>
    </div>
    <footer class="mt-auto py-3 text-center" style="background-color: #1a237e; color: white;">
        &copy; <?= date('Y') ?> Stationery Solutions. All rights reserved.
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>

<?php
$stmt->close();
$connect->close();
?>