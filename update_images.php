<?php
require_once 'backend/config.php';

$conn = getDBConnection();

// Get all cars
$result = $conn->query("SELECT id, vehicle_model FROM cars");

echo "Updating car images...\n\n";

while ($car = $result->fetch_assoc()) {
    // Use picsum.photos for random car images (more reliable than placeholder)
    // Or use a car-specific image URL
    $imageUrl = "https://picsum.photos/400/300?random=" . $car['id'];
    
    $stmt = $conn->prepare("UPDATE cars SET image_url = ? WHERE id = ?");
    $stmt->bind_param("si", $imageUrl, $car['id']);
    $stmt->execute();
    
    if ($car['id'] % 20 == 0) {
        echo "✓ Updated " . $car['id'] . " cars...\n";
    }
}

echo "\n✅ All car images updated!\n";
echo "Images now use: https://picsum.photos (random photos)\n";
?>
