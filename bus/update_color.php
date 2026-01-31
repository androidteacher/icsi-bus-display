<?php
require 'db.php';
require 'bus_config.php';
$name = $_POST['name'] ?? '';
$color = $_POST['color'] ?? '';

// Allow red or the specific school color
$isValid = ($color === 'red') || (isset($bus_colors[$name]) && $bus_colors[$name] === $color);

if ($isValid) {
    $stmt = $pdo->prepare("UPDATE bus_status SET color = ? WHERE name = ?");
    $stmt->execute([$color, $name]);
}
// Handle "toggle" action if color is not provided (optional, but good for robustness)
else if (isset($_POST['toggle']) && isset($bus_colors[$name])) {
    // Check current state? simpler to just trust the passed color if valid.
    // Logic kept strictly to input validation for now.
}
?>