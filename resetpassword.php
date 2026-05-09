<?php
include('connect.php');

if (!isset($_GET['token'])) {
    echo "<script>alert('No token provided'); window.location='login.php';</script>";
    exit;
}

$token = mysqli_real_escape_string($connect, $_GET['token']);

$query  = "SELECT * FROM register WHERE reset_token='$token' LIMIT 1";
$result = mysqli_query($connect, $query);

if (mysqli_num_rows($result) == 0) {
    echo "<script>alert('Invalid or expired token'); window.location='login.php';</script>";
    exit;
}
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reset Password</title>
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css"
        rel="stylesheet">
    <style>
        form {
            box-shadow: 0 10px 10px 0;
            border-radius: 6px;
            padding: 40px;
            margin-top: 100px;
        }

        h4 {
            margin-bottom: 20px;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="row mt-5">
            <div class="col-sm-12 col-lg-4 col-md-6 offset-lg-4">
                <form action="resetaction.php" method="POST">
                    <h4 class="text-center">Reset Your Password</h4>
                    <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">
                    <div class="mb-3">
                        <input type="password" class="form-control" name="newpass"
                            placeholder="New Password" required>
                    </div>
                    <div class="mb-3">
                        <input type="password" class="form-control" name="confirmpass"
                            placeholder="Confirm Password" required>
                    </div>
                    <button type="submit" name="reset" class="btn btn-success col-12">
                        Reset Password
                    </button>
                </form>
            </div>
        </div>
    </div>
</body>

</html>