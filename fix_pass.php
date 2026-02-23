<?php
require 'config/database.php';
require 'models/BaseModel.php';

$db = new Database();
$conn = $db->getConnection();

$newHash = password_hash('admin123', PASSWORD_BCRYPT);

try {
    $stmt = $conn->prepare("UPDATE users SET password = :pass WHERE username = 'admin'");
    $stmt->bindParam(':pass', $newHash);
    $stmt->execute();
    echo "Admin password has been reset to: admin123\n";
} catch (Exception $e) {
    echo "Error updating password: " . $e->getMessage();
}
