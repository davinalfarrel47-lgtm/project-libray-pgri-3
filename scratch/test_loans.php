<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
try {
    require 'c:\xampp\htdocs\webperpusPGRI3\config\database.php';
    $stmt = $conn->query("SELECT l.id, l.status, l.user_id, l.user_type, d.id_denda, d.status_pembayaran FROM loans l LEFT JOIN denda d ON l.id = d.id_peminjaman");
    $res = $stmt->fetchAll(PDO::FETCH_ASSOC);
    file_put_contents('c:\xampp\htdocs\webperpusPGRI3\output.txt', print_r($res, true));
} catch (Exception $e) {
    file_put_contents('c:\xampp\htdocs\webperpusPGRI3\output.txt', $e->getMessage());
}
?>
