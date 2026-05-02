<?php
require_once 'config/database.php';
try {
    $conn->exec("CREATE TABLE IF NOT EXISTS library_structure (
        id INT AUTO_INCREMENT PRIMARY KEY, 
        name VARCHAR(255) NOT NULL, 
        position VARCHAR(255) NOT NULL, 
        email VARCHAR(255), 
        phone VARCHAR(50), 
        photo VARCHAR(255), 
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    echo "Table library_structure created successfully";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
