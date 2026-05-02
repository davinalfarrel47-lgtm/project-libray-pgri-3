<?php
require 'c:\\xampp\\htdocs\\webperpusPGRI3\\config\\database.php';
$conn->exec("ALTER TABLE loans MODIFY return_date DATETIME");
echo "success";
