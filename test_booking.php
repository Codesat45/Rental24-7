<?php
require_once 'backend/config.php';
require_once 'backend/cars.php';

echo "<h2>Testing Booking System</h2>";

// Check if user is logged in
echo "<h3>1. Session Check:</h3>";
echo "Logged in: " . (isLoggedIn() ? "YES" : "NO") . "<br>";
if (isLoggedIn()) {
    echo "User ID: " . $_SESSION['user_id'] . "<br>";
    echo "User Type: " . $_SESSION['user_type'] . "<br>";
    echo "User Name: " . $_SESSION['user_name'] . "<br>";
    echo "Is Customer: " . (isCustomer() ? "YES" : "NO") . "<br>";
}

// Check available cars
echo "<h3>2. Available Cars:</h3>";
$cars = getAvailableCars();
echo "Total available cars: " . count($cars) . "<br>";
if (count($cars) > 0) {
    $testCar = $cars[0];
    echo "First car ID: " . $testCar['id'] . "<br>";
    echo "First car model: " . $testCar['vehicle_model'] . "<br>";
    echo "First car rent: $" . $testCar['rent_per_day'] . "<br>";
}

// Test booking (only if logged in as customer)
if (isLoggedIn() && isCustomer() && count($cars) > 0) {
    echo "<h3>3. Test Booking:</h3>";
    echo "<form method='POST' action='frontend/available-cars.php'>";
    echo "<input type='hidden' name='action' value='book'>";
    echo "<input type='hidden' name='car_id' value='" . $cars[0]['id'] . "'>";
    echo "<label>Start Date: <input type='date' name='start_date' value='" . date('Y-m-d', strtotime('+1 day')) . "' required></label><br>";
    echo "<label>Number of Days: <select name='number_of_days'>";
    for ($i = 1; $i <= 7; $i++) {
        echo "<option value='$i'>$i day(s)</option>";
    }
    echo "</select></label><br>";
    echo "<button type='submit'>Test Book Car</button>";
    echo "</form>";
} else {
    echo "<h3>3. Cannot Test Booking:</h3>";
    if (!isLoggedIn()) {
        echo "Please <a href='frontend/login.php'>login</a> first<br>";
    } elseif (!isCustomer()) {
        echo "You must be logged in as a customer<br>";
    } elseif (count($cars) == 0) {
        echo "No cars available<br>";
    }
}
?>
