<?php
require_once 'backend/config.php';

$conn = getDBConnection();

// Sample agency names
$agencyNames = [
    'Premium Car Rentals', 'Elite Auto Hire', 'Luxury Wheels', 'Budget Car Rental', 'Express Auto',
    'City Drive Rentals', 'Highway Car Hire', 'Metro Motors', 'Swift Rentals', 'Royal Cars',
    'Diamond Auto', 'Golden Wheels', 'Silver Star Rentals', 'Platinum Drive', 'Crown Cars',
    'Ace Car Rental', 'Best Drive', 'Choice Auto', 'Dream Cars', 'Easy Rent',
    'Fast Track Rentals', 'Grand Auto', 'Happy Wheels', 'Ideal Cars', 'Joy Ride',
    'King Auto Rental', 'Lucky Drive', 'Magic Cars', 'Noble Rentals', 'Ocean Drive',
    'Prime Auto', 'Quality Cars', 'Rapid Rentals', 'Smart Drive', 'Top Gear',
    'Ultimate Cars', 'Victory Auto', 'Wise Rentals', 'Xpress Drive', 'Zenith Cars',
    'Alpha Rentals', 'Beta Auto', 'Gamma Drive', 'Delta Cars', 'Epsilon Rentals',
    'Zeta Auto', 'Eta Drive', 'Theta Cars', 'Iota Rentals', 'Kappa Auto'
];

// Sample car models
$carModels = [
    'Toyota Camry', 'Honda Accord', 'Ford Mustang', 'Chevrolet Malibu', 'Nissan Altima',
    'BMW 3 Series', 'Mercedes-Benz C-Class', 'Audi A4', 'Tesla Model 3', 'Hyundai Sonata',
    'Kia Optima', 'Mazda 6', 'Volkswagen Passat', 'Subaru Legacy', 'Lexus ES',
    'Toyota Corolla', 'Honda Civic', 'Ford Focus', 'Chevrolet Cruze', 'Nissan Sentra',
    'Toyota RAV4', 'Honda CR-V', 'Ford Explorer', 'Chevrolet Equinox', 'Nissan Rogue',
    'Jeep Grand Cherokee', 'BMW X5', 'Mercedes-Benz GLE', 'Audi Q5', 'Tesla Model Y',
    'Porsche 911', 'Ferrari 488', 'Lamborghini Huracan', 'McLaren 720S', 'Aston Martin DB11',
    'Range Rover Sport', 'Cadillac Escalade', 'Lincoln Navigator', 'GMC Yukon', 'Toyota Highlander'
];

echo "Starting to seed data...\n\n";

// Insert 50 agencies
echo "Adding 50 agencies...\n";
$password = password_hash('password123', PASSWORD_DEFAULT);

for ($i = 1; $i <= 50; $i++) {
    $agencyName = $agencyNames[$i - 1];
    $email = strtolower(str_replace(' ', '', $agencyName)) . '@agency.com';
    $phone = '555-' . str_pad($i, 4, '0', STR_PAD_LEFT);
    
    $stmt = $conn->prepare("INSERT INTO users (email, password, user_type, name, phone) VALUES (?, ?, 'agency', ?, ?)");
    $stmt->bind_param("ssss", $email, $password, $agencyName, $phone);
    
    if ($stmt->execute()) {
        echo "✓ Added agency: $agencyName\n";
    }
}

echo "\n200 cars with images...\n";

// Get all agency IDs
$result = $conn->query("SELECT id FROM users WHERE user_type = 'agency'");
$agencyIds = [];
while ($row = $result->fetch_assoc()) {
    $agencyIds[] = $row['id'];
}

// Insert 200 cars
for ($i = 1; $i <= 200; $i++) {
    $model = $carModels[array_rand($carModels)];
    $vehicleNumber = strtoupper(substr(md5($i), 0, 3)) . '-' . rand(1000, 9999);
    $seatingCapacity = rand(2, 8);
    $rentPerDay = rand(30, 300);
    $agencyId = $agencyIds[array_rand($agencyIds)];
    
    // Use placeholder car image from a free service
    $imageUrl = "https://via.placeholder.com/400x300/0d6efd/ffffff?text=" . urlencode($model);
    
    $stmt = $conn->prepare("INSERT INTO cars (agency_id, vehicle_model, vehicle_number, seating_capacity, rent_per_day, image_url) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("issids", $agencyId, $model, $vehicleNumber, $seatingCapacity, $rentPerDay, $imageUrl);
    
    if ($stmt->execute()) {
        if ($i % 20 == 0) {
            echo "✓ Added $i cars...\n";
        }
    }
}

echo "\n✅ Data seeding completed!\n";
echo "Total agencies: 50\n";
echo "Total cars: 200\n";
echo "\nAll agencies use password: password123\n";
?>
