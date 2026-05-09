<?php
include 'connect.php';
session_start();

if (!isset($_SESSION['uemail'])) {
    header("Location: login.php");
    exit();
}

if (isset($_GET['id'])) {
    $product_id = $_GET['id'];
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id]['quantity'] += 1;
    } else {
        $stmt = $connect->prepare("SELECT id, name, price, image FROM products WHERE id = ?");
        $stmt->bind_param("i", $product_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows > 0) {
            $product = $result->fetch_assoc();
            $_SESSION['cart'][$product_id] = [
                'id' => $product['id'],
                'name' => $product['name'],
                'price' => $product['price'],
                'image' => $product['image'],
                'quantity' => 1
            ];
        }
        $stmt->close();
    }
    header("Location: user_cart.php");
    exit();
}

if (isset($_GET['action']) && isset($_GET['item_id'])) {
    $id = $_GET['item_id'];
    if (isset($_SESSION['cart'][$id])) {
        if ($_GET['action'] == 'inc') {
            $_SESSION['cart'][$id]['quantity'] += 1;
        } elseif ($_GET['action'] == 'dec') {
            $_SESSION['cart'][$id]['quantity'] -= 1;
            if ($_SESSION['cart'][$id]['quantity'] <= 0) {
                unset($_SESSION['cart'][$id]);
            }
        }
    }
    header("Location: user_cart.php");
    exit();
}


if (isset($_GET['clear_cart'])) {
    unset($_SESSION['cart']);
    header("Location: user_cart.php");
    exit();
}

if (isset($_GET['remove_item'])) {
    $id = $_GET['remove_item'];
    unset($_SESSION['cart'][$id]);
    header("Location: user_cart.php");
    exit();
}

?>



<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <title>cart</title>

    <link rel="stylesheet" href="styles.css">


</head>

<body class="d-flex flex-column min-vh-100">

    <nav class="navbar navbar-expand-lg navbar-dark p-3 sticky-top" style="background-color: purple;">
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
                        <a class="nav-link text-white" aria-current="page" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" aria-current="page" href="user_about.php">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active text-white" aria-current="page" href="user_cart.php">Cart</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" aria-current="page" href="order_history.php">Order History</a>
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


    <div class="container py-4">
        <h2 class="mb-4">Your Cart</h2>

        <?php
        if (!empty($_SESSION['cart'])) {
            echo "<table class='table table-bordered align-middle'>";
            echo "<thead class='table-dark'><tr><th>Image</th><th>Name</th><th>Price</th><th>Quantity</th><th>Total</th></tr></thead><tbody>";

            $grandTotal = 0;
            foreach ($_SESSION['cart'] as $item) {
                $total = $item['price'] * $item['quantity'];
                $grandTotal += $total;
                echo "<tr>
                <td><img src='{$item['image']}' width='60'></td>
                <td>{$item['name']}</td>
                <td>BDT " . number_format($item['price'], 2) . "</td>
                
                <td>BDT " . number_format($total, 2) . "</td>
                <td>
                    <a href='?action=dec&item_id={$item['id']}' class='btn btn-sm btn-danger'>-</a>
                    <span class='mx-2'>{$item['quantity']}</span>
                    <a href='?action=inc&item_id={$item['id']}' class='btn btn-sm btn-success'>+</a>
                    <a href='?remove_item={$item['id']}' class='btn btn-sm btn-outline-danger ms-2'>🗑</a>
                </td>

              </tr>";
            }

            echo "</tbody></table>";
            $deliveryCharge = 100;
            $finalTotal = $grandTotal + $deliveryCharge;

            echo "<h5 class='text-end'>Subtotal: BDT " . number_format($grandTotal, 2) . "</h5>";
            echo "<h5 class='text-end'>Delivery Charge: BDT " . number_format($deliveryCharge, 2) . "</h5>";
            echo "<h4 class='text-end text-success'>Total Payable: BDT " . number_format($finalTotal, 2) . "</h4>";
        } else {
            echo "<p>Your cart is empty.</p>";
        }
        ?>

        <?php $cartEmpty = empty($_SESSION['cart']); ?>
        <form method="POST" action="">
            <div class="d-flex justify-content-between mt-4">
                <a href="?clear_cart=1" class="btn btn-warning <?php echo $cartEmpty ? 'disabled' : ''; ?>">Clear Cart</a>
            </div>
        </form>

        <form action="payment.php" method="POST">
            <button type="submit" class="btn btn-success" <?php echo $cartEmpty ? 'disabled' : ''; ?>>Place Order</button>
        </form>



    </div>

    <footer class="mt-auto py-3 text-center" style="background-color: #1a237e; color: white;">
        &copy; <?= date('Y') ?> Stationery Solutions. All rights reserved.
    </footer>




    <!-- Option 1: Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>

    <!-- Option 2: Separate Popper and Bootstrap JS -->
    <!--
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
    -->
</body>

</html>