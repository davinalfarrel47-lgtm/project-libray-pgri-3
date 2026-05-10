<?php
require 'config/database.php';
$stmt = $conn->query('DESCRIBE books');
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
foreach($rows as $r) {
    echo $r['Field'] . ' (' . $r['Type'] . ")\n";
}
?>
