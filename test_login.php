<?php
require 'config/database.php';
require 'models/BaseModel.php';

echo "Testing Database Connection...\n";
$db = new Database();
try {
    $conn = $db->getConnection();
    echo "Connection Successful.\n";
} catch (Exception $e) {
    die("Connection Failed: " . $e->getMessage() . "\n");
}

echo "Checking for admin user...\n";
$stmt = $conn->prepare("SELECT * FROM users WHERE username = 'admin'");
$stmt->execute();
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user) {
    echo "Admin user found.\n";
    echo "Stored Hash: " . $user['password'] . "\n";

    $password = 'admin123';
    if (password_verify($password, $user['password'])) {
        echo "Password '$password' matches via password_verify().\n";
    } else {
        echo "Password '$password' DOES NOT MATCH!\n";
        echo "Generating new hash for 'admin123'...\n";
        echo "New Hash: " . password_hash($password, PASSWORD_BCRYPT) . "\n";
    }
} else {
    echo "Admin user NOT FOUND in database.\n";
}
