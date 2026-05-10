<?php
session_start();
require_once '../../config/database.php';
require_once 'logger.php';

// Log the logout action before destroying session
if (isset($_SESSION['user_id'])) {
    logActivity($conn, $_SESSION['user_id'], $_SESSION['user_role'] ?? 'unknown', $_SESSION['user_name'] ?? 'Unknown', 'Logout', 'User logged out');
}

session_unset();
session_destroy();
// Redirect ke halaman login setelah logout
// Deteksi base path secara dinamis supaya bisa jalan di localhost maupun hosting
$scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
// Naik 2 level: backend/includes -> backend -> root
$parts = explode('/', trim($scriptDir, '/'));
// Hapus 2 folder terakhir (includes, backend)
if (count($parts) >= 2) {
    array_pop($parts);
    array_pop($parts);
}
$basePath = '/' . implode('/', $parts);
$basePath = rtrim($basePath, '/') . '/';
header("Location: {$basePath}frontend/index.php");
exit();
?>