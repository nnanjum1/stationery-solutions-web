<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: home.php");
    exit();
}

include 'connect.php';



if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id'], $_POST['action'])) {
    $order_id = (int)$_POST['order_id'];
    $action = $_POST['action'];

    if (in_array($action, ['confirm', 'cancel'])) {
        $new_status = $action === 'confirm' ? 'confirmed' : 'cancelled';

        $stmt = $connect->prepare("UPDATE orders SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $new_status, $order_id);
        $stmt->execute();
        $stmt->close();
    }
}

$sql = "SELECT id, user_email, name, address, order_date, status, payment_method, transaction_id FROM orders ORDER BY order_date DESC";
$result = $connect->query($sql);
?>


<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Order Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="styles.css">
    <style>
        .order-products {
            background-color: #f9f9f9;
        }
    </style>
</head>

<body class="d-flex flex-column min-vh-100">
    <nav class="navbar navbar-expand-lg navbar-dark p-3 sticky-top" style="background-color: purple;">
        <div class="container-fluid">
            <a class="navbar-brand text-white d-flex flex-column align-items-center me-3" href="index.php">
                <img src="images/logo.png" alt="Logo" width="60" height="60" class="d-inline-block" />
                <span style="font-size: 14px;">Stationery Solutions</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse justify-content-between" id="navbarSupportedContent">
                <ul class="navbar-nav mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link text-white" href="admin_dashboard.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link text-white" href="admin_about.php">About</a></li>
                    <li class="nav-item"><a class="nav-link active text-white" href="order_dashboard.php">Order Dashboard</a></li>
                </ul>
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a href="logout.php" class="btn btn-danger">Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4 mb-5">
        <h2 class="text-center">All Orders</h2>

        <?php if ($result && $result->num_rows > 0): ?>
            <table class="table table-bordered mt-4">
                <thead class="table-dark">
                    <tr>
                        <th>Order ID</th>
                        <th>User Email</th>
                        <th>Name</th>
                        <th>Address</th>
                        <th>Date</th>
                        <th>Payment</th>
                        <th>Transaction ID</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($order = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($order['id']) ?></td>
                            <td><?= htmlspecialchars($order['user_email']) ?></td>
                            <td><?= htmlspecialchars($order['name']) ?></td>
                            <td><?= htmlspecialchars($order['address']) ?></td>
                            <td><?= htmlspecialchars(date("d M Y, H:i", strtotime($order['order_date']))) ?></td>
                            <td><?= htmlspecialchars($order['payment_method']) ?></td>
                            <td><?= htmlspecialchars($order['transaction_id']) ?></td>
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
                        $product_stmt = $connect->prepare("SELECT product_name, quantity, price FROM order_items WHERE order_id = ?");
                        $product_stmt->bind_param("i", $order_id);
                        $product_stmt->execute();
                        $products = $product_stmt->get_result();

                        $product_summary = [];
                        $total_price = 0;
                        while ($item = $products->fetch_assoc()) {
                            $name = $item['product_name'];
                            $qty = (int)$item['quantity'];
                            $unit_price = (float)$item['price'];
                            $line_total = $qty * $unit_price;

                            if (!isset($product_summary[$name])) {
                                $product_summary[$name] = ['quantity' => 0, 'price' => 0];
                            }
                            $product_summary[$name]['quantity'] += $qty;
                            $product_summary[$name]['price'] += $line_total;

                            $total_price += $line_total;
                        }

                        ?>
                        <tr class="order-products">
                            <td colspan="8">
                                <strong>Products:</strong>
                                <ul>
                                    <?php foreach ($product_summary as $name => $data): ?>
                                        <li><?= htmlspecialchars($name) ?> — Qty: <?= $data['quantity'] ?> — Price: BDT <?= number_format($data['price'], 2) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                                <p><strong>Total Amount: BDT <?= number_format($total_price + 100, 2) ?> (including BDT 100 delivery charge)</strong></p>

                                <?php if ($status === 'pending'): ?>
                                    <form method="POST" class="d-flex gap-2">
                                        <input type="hidden" name="order_id" value="<?= $order_id ?>">
                                        <button type="submit" name="action" value="confirm" onclick="return confirm('Are you sure you want to confirm this order?')" class="btn btn-primary btn-sm">Confirm</button>
                                        <button type="submit" name="action" value="cancel" onclick="return confirm('Are you sure you want to cancel this order?')" class="btn btn-danger btn-sm">Cancel</button>
                                    </form>

                                <?php endif; ?>
                            </td>
                        </tr>

                        <?php $product_stmt->close(); ?>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No orders found.</p>
        <?php endif; ?>
    </div>

    <footer class="mt-auto py-3 text-center" style="background-color: #1a237e; color: white;">
        &copy; <?= date('Y') ?> Stationery Solutions. All rights reserved.
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>

<?php
$connect->close();
?>