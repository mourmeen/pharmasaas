<?php
require __DIR__ . '/../app/config/db.php';

// Create test user
$email = 'test@pharma.com';
$password = 'test123';
$role = 'super_admin';

$stmt = $conn->prepare("INSERT INTO users (email, password, role) VALUES (?, ?, ?)");
if (!$stmt) {
    die("Error: " . $conn->error);
}

$stmt->bind_param('sss', $email, $password, $role);
$result = $stmt->execute();

if ($result) {
    echo "Test user created: $email / $password";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
