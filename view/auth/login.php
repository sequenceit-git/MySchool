<?php
// view/auth/login.php
require_once '../../config/config.php';

// If already logged in, redirect to dashboard
if (isset($_SESSION['user_id'])) {
    header('Location: ' . BASE_URL . '/index.php?page=dashboard');
    exit;
}

// Handle login form submission (dummy for now)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    require_once '../../controller/AuthController.php';
    $auth = new AuthController();
    $auth->login($_POST['email'], $_POST['password']);
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <link rel="icon" type="image/svg+xml"
        href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Ccircle cx='50' cy='50' r='50' fill='%231b4332'/%3E%3Ctext x='50%25' y='55%25' dominant-baseline='middle' text-anchor='middle' font-family='sans-serif' font-size='60' font-weight='800' fill='%23ffffff'%3ES%3C/text%3E%3C/svg%3E">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../assets/css/custom.css">
</head>

<body class="bg-light-grey d-flex align-items-center" style="min-height: 100vh;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card shadow-lg border-0 rounded-4 p-4" style="background-color: #ffffff;">
                    <h2 class="text-center mb-4" style="color: #012d1d;">Admin Login</h2>
                    <form method="POST">
                        <div class="mb-3">
                            <label for="email" class="form-label" style="color: #191c1d;">Email address</label>
                            <input type="email" class="form-control" id="email" name="email" required
                                style="border-color: #c1c8c2;">
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label" style="color: #191c1d;">Password</label>
                            <input type="password" class="form-control" id="password" name="password" required
                                style="border-color: #c1c8c2;">
                        </div>
                        <button type="submit" class="btn w-100 py-2 fw-bold"
                            style="background-color: #1b4332; color: white;">Login</button>
                    </form>
                    <div class="text-center mt-3">
                        <a href="../../index.php" style="color: #1b4332;">Back to Home</a> <!-- Olive Green -->
                    </div>
                    <div class="text-center mt-3">
                        <a href="#" class="text-decoration-none" style="color: #1b4332;">Forgot Password?</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>