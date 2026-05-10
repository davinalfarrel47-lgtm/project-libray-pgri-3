<?php
require '../config/database.php';
$stmt = $conn->query("SELECT b.category, COUNT(l.id) as count FROM loans l JOIN books b ON l.book_id = b.id WHERE l.status != 'rejected' GROUP BY b.category");
print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
?>
