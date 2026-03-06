<?php
require_once '../backend/config.php';
require_once '../backend/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = loginUser($_POST['email'], $_POST['password']);
    
    if ($result['success']) {
        if ($result['user_type'] === 'agency') {
            header('Location: manage-cars.php');
        } else {
            header('Location: available-cars.php');
        }
        exit();
    } else {
        $message = $result['message'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Car Rental</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/animations.css">
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card shadow">
                    <div class="card-body">
                        <h2 class="card-title text-center mb-4">Login</h2>
                        
                        <?php if (isset($_SESSION['logout_message'])): ?>
                            <div class="alert alert-success">
                                <?php echo $_SESSION['logout_message']; unset($_SESSION['logout_message']); ?>
                            </div>
                        <?php endif; ?>
                        
                        <?php if (isset($message)): ?>
                            <div class="alert alert-danger"><?php echo $message; ?></div>
                        <?php endif; ?>
                        
                        <form method="POST" action="">
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" class="form-control" id="password" name="password" required>
                            </div>
                            
                            <button type="submit" class="btn btn-primary w-100 ripple">Login 🚀</button>
                        </form>
                        
                        <div class="text-center mt-3">
                            <p>Don't have an account?</p>
                            <a href="register-customer.php" class="btn btn-outline-primary btn-sm">Register as Customer</a>
                            <a href="register-agency.php" class="btn btn-outline-secondary btn-sm">Register as Agency</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
