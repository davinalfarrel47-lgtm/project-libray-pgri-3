<?php
require 'config/database.php';
try {
    $conn->exec("CREATE TABLE IF NOT EXISTS activity_logs (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT,
        user_role VARCHAR(20),
        user_name VARCHAR(100),
        action VARCHAR(255),
        details TEXT,
        ip_address VARCHAR(45),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    
    // If the table already exists with old column name 'role', rename it
    try {
        $conn->exec("ALTER TABLE activity_logs CHANGE COLUMN `role` `user_role` VARCHAR(20)");
        echo "Column renamed from 'role' to 'user_role'.<br>";
    } catch (PDOException $e) {
        // Column might already be 'user_role', that's fine
    }
    
    echo "Table activity_logs is ready.";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
