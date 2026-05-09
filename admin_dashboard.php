<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: home.php");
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
    <title>Admin dashboard</title>
    <link rel="stylesheet" href="styles.css">


</head>

<body class="d-flex flex-column min-vh-100">
    <nav class="navbar navbar-expand-lg navbar-dark p-3" style="background-color: purple;">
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
                        <a class="nav-link active text-white" aria-current="page" href="admin_dashboard.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" aria-current="page" href="admin_about.php">About</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link text-white" aria-current="page" href="order_dashboard.php">Order Dashboard</a>
                    </li>
                </ul>


                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a href="logout.php" class="btn btn-danger">Logout</a>
                    </li>
                </ul>

            </div>
        </div>
    </nav>




    <div class="container-fluid text-center mt-5">
        <h1>Admin Dashboard!!</h1>
    </div>



    <div class="flex-grow-1 d-flex align-items-center justify-content-center" style="background-color: pink;">
        <div class="container-fluid">
            <div class="d-flex flex-wrap justify-content-center gap-4 py-5">


                <div class="card text-center shadow-sm" style="width: 200px; border-radius: 12px;">
                    <div class="card-body px-3 py-4">
                        <a href="category.php" class="btn btn-primary text-white w-100">Category</a>
                        <p class="mt-3 mb-0 text-muted" style="font-size: 14px;">View all available product categories</p>
                    </div>
                </div>


                <div class="card text-center shadow-sm" style="width: 200px; border-radius: 12px;">
                    <div class="card-body px-3 py-4">
                        <a href="insert_category.php" class="btn btn-primary text-white w-100">Insert Category</a>
                        <p class="mt-3 mb-0 text-muted" style="font-size: 14px;">Add a new category for products</p>
                    </div>
                </div>


                <div class="card text-center shadow-sm" style="width: 200px; border-radius: 12px;">
                    <div class="card-body px-3 py-4">
                        <a href="products.php" class="btn btn-primary text-white w-100">Products</a>
                        <p class="mt-3 mb-0 text-muted" style="font-size: 14px;">Browse and manage product list</p>
                    </div>
                </div>


                <div class="card text-center shadow-sm" style="width: 200px; border-radius: 12px;">
                    <div class="card-body px-3 py-4">
                        <a href="insertproduct.php" class="btn btn-primary text-white w-100">Insert Products</a>
                        <p class="mt-3 mb-0 text-muted" style="font-size: 14px;">Upload new products with details</p>
                    </div>
                </div>

            </div>
        </div>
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