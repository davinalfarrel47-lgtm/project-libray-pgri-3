<?php
require 'config/database.php';
$stmt = $conn->query("SELECT id, title, category FROM books WHERE id IN (6, 28, 175)");
print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
?>
