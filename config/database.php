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

// Tambah kolom harga_buku di tabel books untuk fitur buku hilang
try {
    $conn->exec("ALTER TABLE books ADD COLUMN IF NOT EXISTS harga_buku DECIMAL(10,2) DEFAULT 0");
} catch (Exception $e) {}

// Buat tabel denda jika belum ada
try {
    $conn->exec("CREATE TABLE IF NOT EXISTS denda (
        id_denda INT AUTO_INCREMENT PRIMARY KEY,
        id_peminjaman INT NOT NULL,
        jumlah_denda DECIMAL(10,2) NOT NULL,
        status_pembayaran ENUM('Belum Lunas', 'Lunas') DEFAULT 'Belum Lunas',
        tgl_denda TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (id_peminjaman) REFERENCES loans(id) ON DELETE CASCADE
    )");
} catch (Exception $e) {}

// Update enum status di tabel loans untuk menampung status 'Hilang'
try {
    $conn->exec("ALTER TABLE loans MODIFY COLUMN status ENUM('pending', 'borrowed', 'returned', 'rejected', 'overdue', 'pending_return', 'Hilang') DEFAULT 'pending'");
} catch (Exception $e) {}

// Update enum status_pembayaran di tabel denda untuk menampung status 'Menunggu Konfirmasi'
try {
    $conn->exec("ALTER TABLE denda MODIFY COLUMN status_pembayaran ENUM('Belum Lunas', 'Menunggu Konfirmasi', 'Lunas') DEFAULT 'Belum Lunas'");
} catch (Exception $e) {}
?>