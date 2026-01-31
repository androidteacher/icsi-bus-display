<?php 
require 'db.php';

// Expect: [{"name": "Roosevelt", "order": "1"}]
$data = json_decode(file_get_contents("php://input"), true);

if (!is_array($data) || count($data) !== 1) {
    http_response_code(400);
    exit("Invalid input");
}

$targetName = $data[0]['name'];
$newPosition = (int)$data[0]['order'];

// Update just this one bus
$stmt = $pdo->prepare("UPDATE bus_status SET display_order = ? WHERE name = ?");
$stmt->execute([$newPosition, $targetName]);
?>
