<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Forgot Password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        form {
            box-shadow: 0 10px 10px 0;
            border-radius: 6px;
            padding: 40px;
            margin-top: 100px;
        }

        h4,
        h5 {
            text-align: center;
        }
    </style>
</head>

<body>
    <div class="container-fluid">
        <div class="row mt-5">
            <div class="col-sm-12 col-lg-4 col-md-6 offset-lg-4">
                <form action="forgotaction.php" method="post">
                    <div class="mb-3">
                        <h4>Forgot Password</h4>
                        <p class="text-muted text-center">Enter your email to reset your password</p>
                    </div>
                    <div class="mb-3">
                        <input type="email" class="form-control" placeholder="Enter your registered email" name="email" required>
                    </div>
                    <button type="submit" class="btn btn-primary col-12">Send Reset Link</button>
                    <h5 class="mt-3"><a href="login.php">Back to Login</a></h5>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>