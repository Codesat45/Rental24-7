<?php
require_once 'backend/config.php';

$conn = getDBConnection();

// Real car image URLs from various free sources
$carImages = [
    // Sedans
    'Toyota Camry' => 'https://images.unsplash.com/photo-1621007947382-bb3c3994e3fb?w=400&h=300&fit=crop',
    'Honda Accord' => 'https://images.unsplash.com/photo-1590362891991-f776e747a588?w=400&h=300&fit=crop',
    'Ford Mustang' => 'https://images.unsplash.com/photo-1584345604476-8ec5f5e8e8e0?w=400&h=300&fit=crop',
    'Chevrolet Malibu' => 'https://images.unsplash.com/photo-1552519507-da3b142c6e3d?w=400&h=300&fit=crop',
    'Nissan Altima' => 'https://images.unsplash.com/photo-1605559424843-9e4c228bf1c2?w=400&h=300&fit=crop',
    
    // Luxury Sedans
    'BMW 3 Series' => 'https://images.unsplash.com/photo-1555215695-3004980ad54e?w=400&h=300&fit=crop',
    'Mercedes-Benz C-Class' => 'https://images.unsplash.com/photo-1618843479313-40f8afb4b4d8?w=400&h=300&fit=crop',
    'Audi A4' => 'https://images.unsplash.com/photo-1606664515524-ed2f786a0bd6?w=400&h=300&fit=crop',
    'Tesla Model 3' => 'https://images.unsplash.com/photo-1560958089-b8a1929cea89?w=400&h=300&fit=crop',
    'Lexus ES' => 'https://images.unsplash.com/photo-1563720360172-67b8f3dce741?w=400&h=300&fit=crop',
    
    // Compact Cars
    'Toyota Corolla' => 'https://images.unsplash.com/photo-1549317661-bd32c8ce0db2?w=400&h=300&fit=crop',
    'Honda Civic' => 'https://images.unsplash.com/photo-1568605117036-5fe5e7bab0b7?w=400&h=300&fit=crop',
    'Ford Focus' => 'https://images.unsplash.com/photo-1583267746897-c5df1e0e8c82?w=400&h=300&fit=crop',
    'Chevrolet Cruze' => 'https://images.unsplash.com/photo-1552519507-da3b142c6e3d?w=400&h=300&fit=crop',
    'Nissan Sentra' => 'https://images.unsplash.com/photo-1542362567-b07e54358753?w=400&h=300&fit=crop',
    
    // SUVs
    'Toyota RAV4' => 'https://images.unsplash.com/photo-1519641471654-76ce0107ad1b?w=400&h=300&fit=crop',
    'Honda CR-V' => 'https://images.unsplash.com/photo-1533473359331-0135ef1b58bf?w=400&h=300&fit=crop',
    'Ford Explorer' => 'https://images.unsplash.com/photo-1566024287286-457247b70310?w=400&h=300&fit=crop',
    'Chevrolet Equinox' => 'https://images.unsplash.com/photo-1581540222194-0def2dda95b8?w=400&h=300&fit=crop',
    'Nissan Rogue' => 'https://images.unsplash.com/photo-1609521263047-f8f205293f24?w=400&h=300&fit=crop',
    
    // Luxury SUVs
    'Jeep Grand Cherokee' => 'https://images.unsplash.com/photo-1533473359331-0135ef1b58bf?w=400&h=300&fit=crop',
    'BMW X5' => 'https://images.unsplash.com/photo-1617814076367-b759c7d7e738?w=400&h=300&fit=crop',
    'Mercedes-Benz GLE' => 'https://images.unsplash.com/photo-1617814076367-b759c7d7e738?w=400&h=300&fit=crop',
    'Audi Q5' => 'https://images.unsplash.com/photo-1606664515524-ed2f786a0bd6?w=400&h=300&fit=crop',
    'Tesla Model Y' => 'https://images.unsplash.com/photo-1617788138017-80ad40651399?w=400&h=300&fit=crop',
    'Range Rover Sport' => 'https://images.unsplash.com/photo-1606664515524-ed2f786a0bd6?w=400&h=300&fit=crop',
    'Cadillac Escalade' => 'https://images.unsplash.com/photo-1519641471654-76ce0107ad1b?w=400&h=300&fit=crop',
    'Lincoln Navigator' => 'https://images.unsplash.com/photo-1533473359331-0135ef1b58bf?w=400&h=300&fit=crop',
    'GMC Yukon' => 'https://images.unsplash.com/photo-1581540222194-0def2dda95b8?w=400&h=300&fit=crop',
    'Toyota Highlander' => 'https://images.unsplash.com/photo-1519641471654-76ce0107ad1b?w=400&h=300&fit=crop',
    
    // Sports Cars
    'Porsche 911' => 'https://images.unsplash.com/photo-1503376780353-7e6692767b70?w=400&h=300&fit=crop',
    'Ferrari 488' => 'https://images.unsplash.com/photo-1592198084033-aade902d1aae?w=400&h=300&fit=crop',
    'Lamborghini Huracan' => 'https://images.unsplash.com/photo-1544636331-e26879cd4d9b?w=400&h=300&fit=crop',
    'McLaren 720S' => 'https://images.unsplash.com/photo-1580273916550-e323be2ae537?w=400&h=300&fit=crop',
    'Aston Martin DB11' => 'https://images.unsplash.com/photo-1525609004556-c46c7d6cf023?w=400&h=300&fit=crop',
    
    // Other models
    'Hyundai Sonata' => 'https://images.unsplash.com/photo-1552519507-da3b142c6e3d?w=400&h=300&fit=crop',
    'Kia Optima' => 'https://images.unsplash.com/photo-1542362567-b07e54358753?w=400&h=300&fit=crop',
    'Mazda 6' => 'https://images.unsplash.com/photo-1549317661-bd32c8ce0db2?w=400&h=300&fit=crop',
    'Volkswagen Passat' => 'https://images.unsplash.com/photo-1583267746897-c5df1e0e8c82?w=400&h=300&fit=crop',
    'Subaru Legacy' => 'https://images.unsplash.com/photo-1568605117036-5fe5e7bab0b7?w=400&h=300&fit=crop',
];

// Default fallback image for cars not in the list
$defaultImage = 'https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?w=400&h=300&fit=crop';

echo "Updating cars with real car images from Unsplash...\n\n";

$result = $conn->query("SELECT id, vehicle_model FROM cars");
$updated = 0;

while ($car = $result->fetch_assoc()) {
    $model = $car['vehicle_model'];
    
    // Get image URL for this model, or use default
    $imageUrl = isset($carImages[$model]) ? $carImages[$model] : $defaultImage;
    
    $stmt = $conn->prepare("UPDATE cars SET image_url = ? WHERE id = ?");
    $stmt->bind_param("si", $imageUrl, $car['id']);
    $stmt->execute();
    
    $updated++;
    if ($updated % 25 == 0) {
        echo "✓ Updated $updated cars...\n";
    }
}

echo "\n✅ Successfully updated $updated cars with real images!\n";
echo "Images source: Unsplash (high-quality car photos)\n";
echo "\nRefresh your browser to see the real car images!\n";
?>
