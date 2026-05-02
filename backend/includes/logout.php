<?php
session_start();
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