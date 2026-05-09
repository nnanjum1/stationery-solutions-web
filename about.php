<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>About Us - Stationery Solutions</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="styles.css">
    <style>
        body {
            background-color: #f8f9fa;
        }

        .about-section {

            padding: 60px 20px;
            text-align: center;
        }

        .content-section {
            padding: 40px 20px;
            max-width: 900px;
            margin: auto;
        }
    </style>
</head>

<body class="d-flex flex-column min-vh-100">
    <nav class="navbar navbar-expand-lg navbar-dark p-3">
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
                        <a class="nav-link text-white" aria-current="page" href="home.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active text-white" aria-current="page" href="about.php">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" aria-current="page" href="user_cart.php">Cart</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" aria-current="page" href="order_history.php">Order History</a>
                    </li>
                </ul>

                <ul class="navbar-nav ms-auto">
                    <li class="nav-item me-2">
                        <a href="login.php" class="btn btn-outline-light">Login</a>
                    </li>
                    <li class="nav-item">
                        <a href="register.php" class="btn btn-light">Register</a>
                    </li>
                </ul>

            </div>
        </div>
    </nav>

    <section class="about-section">
        <h1>About Stationery Solutions</h1>
        <p>Your trusted partner for quality stationery products, serving students, offices, and professionals since 2010.</p>
    </section>

    <section class="content-section">
        <h2>Our Mission</h2>
        <p>
            At Stationery Solutions, our mission is to provide top-quality stationery items with excellent customer service.
            We strive to make stationery shopping easy, affordable, and accessible to everyone.
        </p>

        <h2>Our Vision</h2>
        <p>
            We envision a world where everyone has access to the tools they need to succeed, whether in school, work, or creativity.
            Through continuous innovation and commitment, we aim to be the leading stationery supplier in the region.
        </p>

        <h2>Why Choose Us?</h2>
        <ul>
            <li>Wide range of stationery products including pens, notebooks, art supplies, and office essentials.</li>
            <li>Competitive prices with regular discounts and offers.</li>
            <li>Fast and reliable delivery service.</li>
            <li>Friendly and knowledgeable customer support.</li>
        </ul>

        <h2>Contact Us</h2>
        <p>
            Have questions or want to know more? Reach out to us at <a href="mailto:najmunnanjum121@gmail.com">najmunnanjum121@gmail.com</a>
            or call us at +8801234567890.
        </p>
    </section>

    <footer class="mt-auto py-3 text-center" style="background-color: #1a237e; color: white;">
        &copy; <?= date('Y') ?> Stationery Solutions. All rights reserved.
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>