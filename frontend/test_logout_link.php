<?php
require_once '../backend/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Logout Link</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    
    <div class="container mt-5">
        <h2>Logout Button Test</h2>
        
        <div class="card mt-4">
            <div class="card-body">
                <h4>Current Status:</h4>
                <?php if (isLoggedIn()): ?>
                    <div class="alert alert-success">
                        <p>✅ You are logged in as: <strong><?php echo $_SESSION['user_name']; ?></strong></p>
                        <p>User Type: <strong><?php echo $_SESSION['user_type']; ?></strong></p>
                    </div>
                    
                    <h5>Test Logout Methods:</h5>
                    
                    <div class="mt-3">
                        <h6>Method 1: Direct Link</h6>
                        <a href="logout.php" class="btn btn-danger">Direct Logout Link</a>
                    </div>
                    
                    <div class="mt-3">
                        <h6>Method 2: Button with Form</h6>
                        <form action="logout.php" method="get">
                            <button type="submit" class="btn btn-warning">Form Logout Button</button>
                        </form>
                    </div>
                    
                    <div class="mt-3">
                        <h6>Method 3: JavaScript Redirect</h6>
                        <button onclick="window.location.href='logout.php'" class="btn btn-info">JS Logout Button</button>
                    </div>
                    
                    <div class="mt-3">
                        <h6>Method 4: Check Navbar</h6>
                        <p>Look at the top navigation bar - there should be a red "🚪 Logout" button</p>
                    </div>
                    
                <?php else: ?>
                    <div class="alert alert-warning">
                        <p>⚠️ You are NOT logged in</p>
                        <a href="login.php" class="btn btn-primary">Go to Login</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
