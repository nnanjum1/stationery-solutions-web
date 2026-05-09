<?php
include 'connect.php';
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: home.php");
    exit();
}

if (isset($_POST['insert_product'])) {
    $name = $_POST['name'];
    $category = $_POST['category'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $image = $_FILES['image'];

    $imagelocation = $_FILES['image']['tmp_name'];
    $imagename = $_FILES['image']['name'];
    $image_final_des = "images/" . $imagename;

    move_uploaded_file($imagelocation, $image_final_des);

    $insertpquery = "INSERT INTO `products`(`name`, `cat_id`, `description`, `price`, `image`) 
    VALUES ('$name', '$category', '$description', '$price', '$image_final_des')";

    if (mysqli_query($connect, $insertpquery)) {
        $_SESSION['success'] = 'Product inserted successfully';
        header('Location: products.php');
        exit();
    } else {
        echo "<script>alert('Error inserting product: " . mysqli_error($connect) . "');</script>";
    }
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
    <title>Admin products</title>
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
        <h1>Insert Products</h1>
    </div>

    <div class="container">
        <div class="row justify-content-center mt-5">
            <div class="col-12 col-md-8 col-lg-6">
                <div class="card shadow-lg">
                    <div class="card-body">
                        <form action="insertproduct.php" method="post" enctype="multipart/form-data">

                            <div class="mb-3">
                                <label for="name" class="form-label fw-bold text-primary">Product Name:</label>
                                <input type="text" class="form-control" name="name" required>
                            </div>


                            <div class="mb-3">
                                <label for="category" class="form-label fw-bold text-primary">Product Category:</label>
                                <select class="form-select" name="category" required>
                                    <option value="" disabled selected>Select a Category</option>
                                    <?php
                                    $select_query = "Select * from `categories`";
                                    $result_query = mysqli_query($connect, $select_query);
                                    while ($row = mysqli_fetch_assoc($result_query)) {
                                        $category = $row['cat_name'];
                                        $category_id = $row['cat_id'];

                                        echo "<option value='$category_id'> $category</option>";
                                    }
                                    ?>
                                </select>
                            </div>




                            <div class="mb-3">
                                <label for="description" class="form-label fw-bold text-primary">Product Description:</label>
                                <input type="text" class="form-control" name="description" required>
                            </div>

                            <div class="mb-3">
                                <label for="price" class="form-label fw-bold text-primary">Product Price:</label>
                                <input type="number" class="form-control" name="price" min="0" step="0.01" required>
                            </div>

                            <div class="mb-3">
                                <label for="image" class="form-label fw-bold text-primary">Product Image:</label>
                                <input type="file" class="form-control" name="image" accept="image/*" onchange="previewImage(event)" required>
                            </div>

                            <div class="mb-4 text-center">
                                <img id="imagePreview" src="#" alt="Image Preview" class="img-fluid rounded shadow-sm d-none" style="max-height: 200px;">
                            </div>

                            <button type="submit" class="btn btn-success w-100" name="insert_product">Insert Product</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function previewImage(event) {
            const input = event.target;
            const preview = document.getElementById('imagePreview');
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.classList.remove('d-none');
                };
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>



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

<?php
if (isset($_SESSION['success'])) {
    echo "<script>alert('" . $_SESSION['success'] . "');</script>";
    unset($_SESSION['success']);
}
?>


</html>