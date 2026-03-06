<?php
require_once 'config.php';

// Add new car
function addCar($agency_id, $vehicle_model, $vehicle_number, $seating_capacity, $rent_per_day, $image_url = null) {
    $conn = getDBConnection();
    
    $stmt = $conn->prepare("INSERT INTO cars (agency_id, vehicle_model, vehicle_number, seating_capacity, rent_per_day, image_url) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("issids", $agency_id, $vehicle_model, $vehicle_number, $seating_capacity, $rent_per_day, $image_url);
    
    if ($stmt->execute()) {
        return ['success' => true, 'message' => 'Car added successfully'];
    } else {
        return ['success' => false, 'message' => 'Failed to add car'];
    }
}

// Update car
function updateCar($car_id, $agency_id, $vehicle_model, $vehicle_number, $seating_capacity, $rent_per_day, $image_url = null) {
    $conn = getDBConnection();
    
    $stmt = $conn->prepare("UPDATE cars SET vehicle_model = ?, vehicle_number = ?, seating_capacity = ?, rent_per_day = ?, image_url = ? WHERE id = ? AND agency_id = ?");
    $stmt->bind_param("ssidsii", $vehicle_model, $vehicle_number, $seating_capacity, $rent_per_day, $image_url, $car_id, $agency_id);
    
    if ($stmt->execute()) {
        return ['success' => true, 'message' => 'Car updated successfully'];
    } else {
        return ['success' => false, 'message' => 'Failed to update car'];
    }
}

// Get all available cars
function getAvailableCars() {
    $conn = getDBConnection();
    
    $query = "SELECT c.*, u.name as agency_name FROM cars c 
              JOIN users u ON c.agency_id = u.id 
              WHERE c.is_available = TRUE 
              ORDER BY c.created_at DESC";
    
    $result = $conn->query($query);
    return $result->fetch_all(MYSQLI_ASSOC);
}

// Get cars by agency
function getCarsByAgency($agency_id) {
    $conn = getDBConnection();
    
    $stmt = $conn->prepare("SELECT * FROM cars WHERE agency_id = ? ORDER BY created_at DESC");
    $stmt->bind_param("i", $agency_id);
    $stmt->execute();
    
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

// Get car by ID
function getCarById($car_id) {
    $conn = getDBConnection();
    
    $stmt = $conn->prepare("SELECT * FROM cars WHERE id = ?");
    $stmt->bind_param("i", $car_id);
    $stmt->execute();
    
    $result = $stmt->get_result();
    return $result->fetch_assoc();
}

// Book a car
function bookCar($car_id, $customer_id, $start_date, $number_of_days) {
    $conn = getDBConnection();
    
    // Get car details
    $car = getCarById($car_id);
    
    if (!$car || !$car['is_available']) {
        return ['success' => false, 'message' => 'Car not available'];
    }
    
    $total_amount = $car['rent_per_day'] * $number_of_days;
    
    // Insert booking
    $stmt = $conn->prepare("INSERT INTO bookings (car_id, customer_id, start_date, number_of_days, total_amount) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("iisid", $car_id, $customer_id, $start_date, $number_of_days, $total_amount);
    
    if ($stmt->execute()) {
        // Mark car as unavailable
        $update_stmt = $conn->prepare("UPDATE cars SET is_available = FALSE WHERE id = ?");
        $update_stmt->bind_param("i", $car_id);
        $update_stmt->execute();
        
        return ['success' => true, 'message' => 'Car booked successfully'];
    } else {
        return ['success' => false, 'message' => 'Booking failed'];
    }
}

// Get bookings for agency
function getAgencyBookings($agency_id) {
    $conn = getDBConnection();
    
    $query = "SELECT b.*, c.vehicle_model, c.vehicle_number, u.name as customer_name, u.email as customer_email, u.phone as customer_phone 
              FROM bookings b 
              JOIN cars c ON b.car_id = c.id 
              JOIN users u ON b.customer_id = u.id 
              WHERE c.agency_id = ? 
              ORDER BY b.booking_date DESC";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $agency_id);
    $stmt->execute();
    
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}
?>
