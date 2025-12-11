<?php
require_once '../includes/db.php'; // Your PDO connection

// Get user coordinates from POST (sent via AJAX)
$userLat = floatval($_POST['lat'] ?? 0);
$userLng = floatval($_POST['lng'] ?? 0);

if ($userLat === 0 || $userLng === 0) {
  echo json_encode(['error' => 'Invalid coordinates']);
  exit;
}

// Query active branches (adjust to your restaurant ID if needed)
$query = "SELECT id, name, latitude, longitude FROM branches WHERE active = 1";
$stmt = $pdo->prepare($query);
$stmt->execute();
$branches = $stmt->fetchAll(PDO::FETCH_ASSOC);

$nearest = null;
$minDistance = PHP_FLOAT_MAX;

foreach ($branches as $branch) {
  $branchLat = floatval($branch['latitude']);
  $branchLng = floatval($branch['longitude']);
  
  // Haversine formula to calculate distance in km
  $earthRadius = 6371; // Earth's radius in km
  $latDiff = deg2rad($branchLat - $userLat);
  $lngDiff = deg2rad($branchLng - $userLng);
  
  $a = sin($latDiff / 2) * sin($latDiff / 2) +
       cos(deg2rad($userLat)) * cos(deg2rad($branchLat)) *
       sin($lngDiff / 2) * sin($lngDiff / 2);
  
  $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
  $distance = $earthRadius * $c;
  
  if ($distance < $minDistance) {
    $minDistance = $distance;
    $nearest = $branch;
  }
}

if ($nearest) {
  // Optionally fetch branch-specific data (e.g., menu, fees)
  echo json_encode([
    'id' => $nearest['id'],
    'name' => $nearest['name'],
    'distance' => round($minDistance, 2) . ' km',
    // Add more: delivery_fee, menu_items, etc.
  ]);
} else {
  echo json_encode(['error' => 'No branches found']);
}
?>