<?php
// ============================================
// DATABASE CONFIGURATION
// ============================================
// Untuk LOKAL (XAMPP) - aktif sekarang:
$host = 'localhost';
$db_name = 'perpus_db';
$username = 'root';
$password = '';

// Untuk HOSTING (InfinityFree) - uncomment jika deploy:
// $host = 'sql309.byetcluster.com';
// $db_name = 'if0_41095054_perpusPGRI3';
// $username = 'if0_41095054';
// $password = 'vinz192009';

try {
    $conn = new PDO("mysql:host=$host;dbname=$db_name;charset=utf8mb4", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
    die();
}

// Auto-migrasi: Pastikan skema database selalu up-to-date
try {
    $conn->exec("ALTER TABLE loans MODIFY COLUMN status ENUM('pending', 'borrowed', 'returned', 'rejected', 'overdue', 'pending_return') DEFAULT 'pending'");
} catch (Exception $e) {
    // Abaikan jika kolom sudah ada
}

// Tambah kolom is_approved di tabel teachers kalau belum ada
try {
    $conn->exec("ALTER TABLE teachers ADD COLUMN IF NOT EXISTS is_approved TINYINT(1) NOT NULL DEFAULT 1");
} catch (Exception $e) {
    // Abaikan jika kolom sudah ada
}
?>