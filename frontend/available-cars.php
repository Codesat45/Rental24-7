<?php
require_once '../backend/config.php';
require_once '../backend/cars.php';

$cars = getAvailableCars();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'book') {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit();
    }
    
    if (!isCustomer()) {
        $message = 'Only customers can book cars';
        $message_type = 'danger';
    } else {
        // Validate inputs
        if (empty($_POST['car_id']) || empty($_POST['start_date']) || empty($_POST['number_of_days'])) {
            $message = 'Please fill in all required fields';
            $message_type = 'danger';
        } else {
            $result = bookCar($_POST['car_id'], $_SESSION['user_id'], $_POST['start_date'], $_POST['number_of_days']);
            $message = $result['message'];
            $message_type = $result['success'] ? 'success' : 'danger';
            
            // Refresh car list after booking
            $cars = getAvailableCars();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Available Cars - Car Rental</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/animations.css">
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    
    <div class="container mt-4">
        <h2 class="mb-4">Available Cars for Rent 🚗</h2>
        
        <?php if (isset($message)): ?>
            <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show" role="alert">
                <strong><?php echo $message_type === 'success' ? '✅ Success!' : '❌ Error!'; ?></strong> <?php echo $message; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <div class="row mt-4">
            <?php if (empty($cars)): ?>
                <div class="col-12">
                    <div class="alert alert-info">No cars available at the moment.</div>
                </div>
            <?php else: ?>
                <?php foreach ($cars as $car): ?>
                    <div class="col-md-6 col-lg-4 mb-4 stagger-animation">
                        <div class="card h-100 shadow-sm card-glow card-3d">
                            <div class="card-3d-inner">
                            <?php if (!empty($car['image_url'])): ?>
                                <img src="<?php echo htmlspecialchars($car['image_url']); ?>" 
                                     class="card-img-top" 
                                     alt="<?php echo htmlspecialchars($car['vehicle_model']); ?>" 
                                     style="height: 200px; object-fit: cover; background-color: #0d6efd;"
                                     onerror="this.onerror=null; this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%22400%22 height=%22300%22%3E%3Crect fill=%22%230d6efd%22 width=%22400%22 height=%22300%22/%3E%3Ctext fill=%22white%22 font-family=%22Arial%22 font-size=%2224%22 x=%2250%25%22 y=%2250%25%22 text-anchor=%22middle%22 dy=%22.3em%22%3E<?php echo urlencode($car['vehicle_model']); ?>%3C/text%3E%3C/svg%3E';">
                            <?php else: ?>
                                <div style="height: 200px; background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%); display: flex; align-items: center; justify-content: center; color: white; font-size: 1.5rem;">
                                    🚗 <?php echo htmlspecialchars($car['vehicle_model']); ?>
                                </div>
                            <?php endif; ?>
                            <div class="card-body">
                                <h5 class="card-title"><?php echo htmlspecialchars($car['vehicle_model']); ?></h5>
                                <p class="card-text">
                                    <strong>Vehicle Number:</strong> <?php echo htmlspecialchars($car['vehicle_number']); ?><br>
                                    <strong>Seating Capacity:</strong> <?php echo $car['seating_capacity']; ?> seats<br>
                                    <strong>Rent Per Day:</strong> $<?php echo number_format($car['rent_per_day'], 2); ?><br>
                                    <strong>Agency:</strong> <?php echo htmlspecialchars($car['agency_name']); ?>
                                </p>
                                
                                <?php if (isLoggedIn() && isCustomer()): ?>
                                    <form method="POST" action="">
                                        <input type="hidden" name="action" value="book">
                                        <input type="hidden" name="car_id" value="<?php echo $car['id']; ?>">
                                        
                                        <div class="mb-2">
                                            <label for="start_date_<?php echo $car['id']; ?>" class="form-label">Start Date</label>
                                            <input type="date" class="form-control" id="start_date_<?php echo $car['id']; ?>" name="start_date" min="<?php echo date('Y-m-d'); ?>" required>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label for="days_<?php echo $car['id']; ?>" class="form-label">Number of Days</label>
                                            <select class="form-select" id="days_<?php echo $car['id']; ?>" name="number_of_days" required>
                                                <?php for ($i = 1; $i <= 30; $i++): ?>
                                                    <option value="<?php echo $i; ?>"><?php echo $i; ?> day<?php echo $i > 1 ? 's' : ''; ?></option>
                                                <?php endfor; ?>
                                            </select>
                                        </div>
                                        
                                        <button type="submit" class="btn btn-primary w-100 ripple">Rent Car 🚗</button>
                                    </form>
                                <?php else: ?>
                                    <a href="login.php" class="btn btn-primary w-100 ripple">Login to Rent 🔐</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Add form validation and feedback
        document.addEventListener('DOMContentLoaded', function() {
            const forms = document.querySelectorAll('form');
            forms.forEach(form => {
                form.addEventListener('submit', function(e) {
                    const startDate = form.querySelector('input[name="start_date"]');
                    const numDays = form.querySelector('select[name="number_of_days"]');
                    
                    if (startDate && !startDate.value) {
                        e.preventDefault();
                        alert('Please select a start date');
                        startDate.focus();
                        return false;
                    }
                    
                    if (numDays && !numDays.value) {
                        e.preventDefault();
                        alert('Please select number of days');
                        numDays.focus();
                        return false;
                    }
                    
                    // Show loading state
                    const submitBtn = form.querySelector('button[type="submit"]');
                    if (submitBtn) {
                        submitBtn.innerHTML = 'Processing... ⏳';
                        submitBtn.disabled = true;
                    }
                });
            });
        });
    </script>
</body>
</html>
