<?php
require_once '../backend/config.php';
require_once '../backend/cars.php';

requireAgency();

$cars = getCarsByAgency($_SESSION['user_id']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action']) && $_POST['action'] === 'add') {
        $image_url = !empty($_POST['image_url']) ? $_POST['image_url'] : null;
        $result = addCar($_SESSION['user_id'], $_POST['vehicle_model'], $_POST['vehicle_number'], $_POST['seating_capacity'], $_POST['rent_per_day'], $image_url);
        $message = $result['message'];
        $message_type = $result['success'] ? 'success' : 'danger';
        $cars = getCarsByAgency($_SESSION['user_id']);
    } elseif (isset($_POST['action']) && $_POST['action'] === 'update') {
        $image_url = !empty($_POST['image_url']) ? $_POST['image_url'] : null;
        $result = updateCar($_POST['car_id'], $_SESSION['user_id'], $_POST['vehicle_model'], $_POST['vehicle_number'], $_POST['seating_capacity'], $_POST['rent_per_day'], $image_url);
        $message = $result['message'];
        $message_type = $result['success'] ? 'success' : 'danger';
        $cars = getCarsByAgency($_SESSION['user_id']);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Cars - Car Rental</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/animations.css">
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    
    <div class="container mt-4">
        <h2>Manage Your Cars</h2>
        
        <?php if (isset($message)): ?>
            <div class="alert alert-<?php echo $message_type; ?>"><?php echo $message; ?></div>
        <?php endif; ?>
        
        <div class="card mb-4">
            <div class="card-header">
                <h5>Add New Car</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="">
                    <input type="hidden" name="action" value="add">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="vehicle_model" class="form-label">Vehicle Model</label>
                            <input type="text" class="form-control" id="vehicle_model" name="vehicle_model" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="vehicle_number" class="form-label">Vehicle Number</label>
                            <input type="text" class="form-control" id="vehicle_number" name="vehicle_number" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="seating_capacity" class="form-label">Seating Capacity</label>
                            <input type="number" class="form-control" id="seating_capacity" name="seating_capacity" min="1" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="rent_per_day" class="form-label">Rent Per Day ($)</label>
                            <input type="number" class="form-control" id="rent_per_day" name="rent_per_day" step="0.01" min="0" required>
                        </div>
                        <div class="col-12 mb-3">
                            <label for="image_url" class="form-label">Image URL (optional)</label>
                            <input type="url" class="form-control" id="image_url" name="image_url" placeholder="https://example.com/car-image.jpg">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">Add Car</button>
                </form>
            </div>
        </div>
        
        <h4>Your Cars</h4>
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Vehicle Model</th>
                        <th>Vehicle Number</th>
                        <th>Seating Capacity</th>
                        <th>Rent Per Day</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cars as $car): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($car['vehicle_model']); ?></td>
                            <td><?php echo htmlspecialchars($car['vehicle_number']); ?></td>
                            <td><?php echo $car['seating_capacity']; ?></td>
                            <td>$<?php echo number_format($car['rent_per_day'], 2); ?></td>
                            <td>
                                <span class="badge bg-<?php echo $car['is_available'] ? 'success' : 'danger'; ?>">
                                    <?php echo $car['is_available'] ? 'Available' : 'Booked'; ?>
                                </span>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-warning" onclick="editCar(<?php echo htmlspecialchars(json_encode($car)); ?>)">Edit</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- Edit Modal -->
    <div class="modal fade" id="editModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Car</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="update">
                        <input type="hidden" name="car_id" id="edit_car_id">
                        
                        <div class="mb-3">
                            <label for="edit_vehicle_model" class="form-label">Vehicle Model</label>
                            <input type="text" class="form-control" id="edit_vehicle_model" name="vehicle_model" required>
                        </div>
                        <div class="mb-3">
                            <label for="edit_vehicle_number" class="form-label">Vehicle Number</label>
                            <input type="text" class="form-control" id="edit_vehicle_number" name="vehicle_number" required>
                        </div>
                        <div class="mb-3">
                            <label for="edit_seating_capacity" class="form-label">Seating Capacity</label>
                            <input type="number" class="form-control" id="edit_seating_capacity" name="seating_capacity" min="1" required>
                        </div>
                        <div class="mb-3">
                            <label for="edit_rent_per_day" class="form-label">Rent Per Day ($)</label>
                            <input type="number" class="form-control" id="edit_rent_per_day" name="rent_per_day" step="0.01" min="0" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Update Car</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function editCar(car) {
            document.getElementById('edit_car_id').value = car.id;
            document.getElementById('edit_vehicle_model').value = car.vehicle_model;
            document.getElementById('edit_vehicle_number').value = car.vehicle_number;
            document.getElementById('edit_seating_capacity').value = car.seating_capacity;
            document.getElementById('edit_rent_per_day').value = car.rent_per_day;
            
            new bootstrap.Modal(document.getElementById('editModal')).show();
        }
    </script>
</body>
</html>
