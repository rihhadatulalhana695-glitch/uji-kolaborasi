<?php
include 'config.php';

// Insert default user
$username = 'admin';
$password = 'admin123'; // In production, hash this password

$sql = "INSERT INTO users (username, password) VALUES (?, ?) ON DUPLICATE KEY UPDATE password = VALUES(password)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $username, $password);

if ($stmt->execute()) {
    echo "Default user created successfully!<br>";
    echo "Username: admin<br>";
    echo "Password: admin123<br>";
} else {
    echo "Error: " . $stmt->error . "<br>";
}

$stmt->close();
$conn->close();
?>
