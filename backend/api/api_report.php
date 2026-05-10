<?php
session_start();
require_once '../../config/database.php';

header('Content-Type: application/json');

// Cek apakah yang akses beneran admin
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

$action = $_GET['action'] ?? '';

switch ($action) {

    // Laporan Peminjaman Aktif
    case 'active_loans':
        try {
            $stmt = $conn->query("
                SELECT l.id, l.borrow_date, l.return_date, l.status,
                       b.title as book_title, b.category,
                       u.full_name as user_name, u.username, u.class as user_class, 'Siswa' as user_role
                FROM loans l
                JOIN books b ON l.book_id = b.id
                JOIN users u ON l.user_id = u.id
                WHERE l.status = 'borrowed' AND l.user_type = 'student'

                UNION ALL

                SELECT l.id, l.borrow_date, l.return_date, l.status,
                       b.title as book_title, b.category,
                       t.full_name as user_name, t.username, t.subject as user_class, 'Guru' as user_role
                FROM loans l
                JOIN books b ON l.book_id = b.id
                JOIN teachers t ON l.user_id = t.id
                WHERE l.status = 'borrowed' AND l.user_type = 'teacher'

                ORDER BY borrow_date DESC
            ");
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode(['success' => true, 'data' => $data, 'total' => count($data)]);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
        }
        break;

    // Riwayat Peminjaman (Semua status)
    case 'loan_history':
        try {
            $stmt = $conn->query("
                SELECT l.id, l.borrow_date, l.return_date, l.actual_return_date, l.status,
                       b.title as book_title, b.category,
                       u.full_name as user_name, u.username, u.class as user_class, 'Siswa' as user_role
                FROM loans l
                JOIN books b ON l.book_id = b.id
                JOIN users u ON l.user_id = u.id
                WHERE l.user_type = 'student'

                UNION ALL

                SELECT l.id, l.borrow_date, l.return_date, l.actual_return_date, l.status,
                       b.title as book_title, b.category,
                       t.full_name as user_name, t.username, t.subject as user_class, 'Guru' as user_role
                FROM loans l
                JOIN books b ON l.book_id = b.id
                JOIN teachers t ON l.user_id = t.id
                WHERE l.user_type = 'teacher'

                ORDER BY borrow_date DESC
            ");
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // Hitung statistik
            $totalBorrowed = 0;
            $totalReturned = 0;
            $totalPending = 0;
            $totalOverdue = 0;
            foreach ($data as $row) {
                if ($row['status'] === 'borrowed') $totalBorrowed++;
                if ($row['status'] === 'returned') $totalReturned++;
                if ($row['status'] === 'pending') $totalPending++;
                if ($row['status'] === 'overdue') $totalOverdue++;
            }

            echo json_encode([
                'success' => true, 
                'data' => $data, 
                'total' => count($data),
                'stats' => [
                    'borrowed' => $totalBorrowed,
                    'returned' => $totalReturned,
                    'pending' => $totalPending,
                    'overdue' => $totalOverdue
                ]
            ]);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
        }
        break;

    // Laporan Inventaris Buku
    case 'book_inventory':
        try {
            $stmt = $conn->query("
                SELECT b.id, b.title, b.category, b.stock, b.created_at,
                       (SELECT COUNT(*) FROM loans l WHERE l.book_id = b.id AND l.status = 'borrowed') as sedang_dipinjam
                FROM books b
                ORDER BY b.title ASC
            ");
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

            $totalBooks = count($data);
            $totalStock = array_sum(array_column($data, 'stock'));
            $totalDipinjam = array_sum(array_column($data, 'sedang_dipinjam'));

            echo json_encode([
                'success' => true, 
                'data' => $data, 
                'total' => $totalBooks,
                'stats' => [
                    'total_judul' => $totalBooks,
                    'total_eksemplar' => $totalStock,
                    'total_dipinjam' => $totalDipinjam
                ]
            ]);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
        }
        break;

    // Laporan Data Siswa
    case 'student_data':
        try {
            $stmt = $conn->query("
                SELECT u.id, u.full_name, u.username, u.class, u.email, u.phone, u.gender, u.created_at,
                       t.full_name as teacher_name,
                       (SELECT COUNT(*) FROM loans l WHERE l.user_id = u.id AND l.user_type = 'student' AND l.status = 'borrowed') as buku_dipinjam
                FROM users u
                LEFT JOIN teachers t ON u.teacher_id = t.id
                WHERE u.role = 'student' AND u.is_approved = 1
                ORDER BY u.class ASC, u.full_name ASC
            ");
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode(['success' => true, 'data' => $data, 'total' => count($data)]);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
        }
        break;

    // Laporan Data Guru
    case 'teacher_data':
        try {
            $stmt = $conn->query("
                SELECT t.id, t.full_name, t.username, t.subject, t.email, t.phone, t.gender, t.created_at,
                       (SELECT COUNT(*) FROM users u WHERE u.teacher_id = t.id AND u.role = 'student' AND u.is_approved = 1) as jumlah_siswa,
                       (SELECT COUNT(*) FROM loans l WHERE l.user_id = t.id AND l.user_type = 'teacher' AND l.status = 'borrowed') as buku_dipinjam
                FROM teachers t
                WHERE t.is_approved = 1
                ORDER BY t.full_name ASC
            ");
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode(['success' => true, 'data' => $data, 'total' => count($data)]);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
        }
        break;

    default:
        echo json_encode(['success' => false, 'message' => 'Invalid report type']);
}
