<?php
session_start();
include 'connect.php';


if (!isset($_GET['id'])) {
    header("Location: admin_dashboard.php");
    exit();
}

$product_id = $_GET['id'];

$product_query = "SELECT * FROM products WHERE id = $product_id";
$product_result = mysqli_query($connect, $product_query);
if (mysqli_num_rows($product_result) === 0) {
    echo "Product not found!";
    exit();
}
$product = mysqli_fetch_assoc($product_result);


if (isset($_POST['update_product'])) {
    $name = $_POST['name'];
    $category_id = $_POST['category'];
    $description = $_POST['description'];
    $price = $_POST['price'];


    if ($_FILES['image']['name']) {
        $image_name = $_FILES['image']['name'];
        $image_tmp = $_FILES['image']['tmp_name'];
        $image_path = "images/" . basename($image_name);

        if (move_uploaded_file($image_tmp, $image_path)) {
        } else {
            echo "Image upload failed<br>";
            $image_path = $product['image'];
        }
    } else {
        $image_path = $product['image'];
    }



    $update_query = "UPDATE products SET 
                        name = '$name',
                        cat_id = '$category_id',
                        description = '$description',
                        price = '$price',
                        image = '$image_path'
                    WHERE id = $product_id";

    if (mysqli_query($connect, $update_query)) {
        $_SESSION['success'] = "Product updated successfully!";
        header("Location: products.php");
        exit();
    } else {
        echo "Error updating product: " . mysqli_error($connect);
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Edit Product</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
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


    <div class="container mt-5 mb-5">
        <h2 class="text-center mb-4">Edit Product</h2>
        <div class="card shadow-lg">
            <div class="card-body">
                <form action="" method="POST" enctype="multipart/form-data">

                    <div class="mb-3">
                        <label class="form-label fw-bold text-primary">Product Name:</label>
                        <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($product['name']); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold text-primary">Product Category:</label>
                        <select name="category" class="form-select" required>
                            <option value="" disabled>Select Category</option>
                            <?php
                            $cat_query = "SELECT * FROM categories";
                            $cat_result = mysqli_query($connect, $cat_query);
                            while ($cat = mysqli_fetch_assoc($cat_result)) {
                                $selected = ($cat['cat_id'] == $product['cat_id']) ? 'selected' : '';
                                echo "<option value='{$cat['cat_id']}' $selected>{$cat['cat_name']}</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold text-primary">Product Description:</label>
                        <input type="text" name="description" class="form-control" value="<?php echo htmlspecialchars($product['description']); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold text-primary">Product Price:</label>
                        <input type="number" name="price" class="form-control" value="<?php echo htmlspecialchars($product['price']); ?>" step="0.01" min="0" required>
                    </div>



                    <div class="mb-3">
                        <label for="image" class="form-label fw-bold text-primary">Product Image:</label>
                        <input type="file" class="form-control" name="image" accept="image/*" onchange="previewImage(event)">
                        <small class="text-muted">Leave blank to keep current image.</small>

                        <div class="mt-3">
                            <img id="imagePreview" src="<?php echo $product['image']; ?>" alt="Product Image" class="rounded" style="max-height: 150px;">
                        </div>
                    </div>



                    <button type="submit" name="update_product" class="btn btn-primary w-100">Update Product</button>
                </form>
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

</html>