<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: home.php");
    exit();
}

include 'connect.php';


if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    $delete_query = "DELETE FROM categories WHERE cat_id = $delete_id";
    mysqli_query($connect, $delete_query);
    header("Location: category.php");
    exit();
}


$query = "SELECT * FROM categories";
$result = mysqli_query($connect, $query);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Categories</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        crossorigin="anonymous" />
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
    <div class="container py-5">
        <h2 class="mb-4 text-center">All Categories</h2>


        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>Category Name</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<tr>
                                <td>{$row['cat_name']}</td>
                                <td>
                                    <a href='category.php?delete_id={$row['cat_id']}' class='btn btn-danger btn-sm'
                                       onclick=\"return confirm('Are you sure you want to delete this category?');\">
                                       Delete
                                    </a>
                                </td>
                              </tr>";
                    }
                } else {
                    echo "<tr><td colspan='3' class='text-center'>No categories found</td></tr>";
                }
                ?>
            </tbody>
        </table>

        <div class="text-center mt-4">
            <a href="insert_category.php" class="btn btn-success">Add New Category</a>
            <a href="admin_dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
        </div>
    </div>


    <footer class="mt-auto py-3 text-center" style="background-color: #1a237e; color: white;">
        &copy; <?= date('Y') ?> Stationery Solutions. All rights reserved.
    </footer>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous">
    </script>
</body>

</html>