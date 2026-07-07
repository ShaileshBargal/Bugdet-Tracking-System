<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    // Connect to MySQL server without selecting a database first
    $conn = mysqli_connect('localhost', 'root', 'Shailesh19@#');
    
    // Create database
    $sql = "CREATE DATABASE IF NOT EXISTS registration";
    if (mysqli_query($conn, $sql)) {
        echo "Database created successfully.\n";
    }

    // Select the database
    mysqli_select_db($conn, 'registration');

    // Create users table
    $sql = "CREATE TABLE IF NOT EXISTS users (
        id INT(11) AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(100) NOT NULL,
        email VARCHAR(100) NOT NULL,
        password VARCHAR(255) NOT NULL,
        role VARCHAR(50) NOT NULL
    )";
    if (mysqli_query($conn, $sql)) {
        echo "Table 'users' created successfully.\n";
    }

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
