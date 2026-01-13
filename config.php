<?php
$host = 'localhost';
$dbname = 'sample_website';
$username = 'root';
$password = '';

// First, connect without database to create it if it doesn't exist
try {
    // Connect to MySQL server without database
    $pdo = new PDO("mysql:host=$host", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Create database if not exists
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbname`");
    
    // Select the database
    $pdo->exec("USE `$dbname`");
    
} catch(PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// Create users table if it doesn't exist
$createTable = "
    CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

try {
    $pdo->exec($createTable);
    
    // Create a default admin user (username: admin, password: admin123)
    $checkUser = $pdo->query("SELECT * FROM users WHERE username = 'admin'");
    if ($checkUser->rowCount() == 0) {
        $hashedPassword = password_hash('admin123', PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
        $stmt->execute(['admin', $hashedPassword]);
    }
} catch(PDOException $e) {
    die("Error setting up database: " . $e->getMessage());
}

// Set character set
try {
    $pdo->exec("SET NAMES 'utf8mb4'");
    $pdo->exec("SET CHARACTER SET utf8mb4");
} catch(PDOException $e) {
    // Continue even if character set setting fails
}
?>
