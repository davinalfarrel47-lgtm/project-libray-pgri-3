<?php
// ============================================================
// API Publik - Tidak memerlukan login / session
// Digunakan untuk: lookup username saat Lupa Sandi (WhatsApp)
// Hanya mengembalikan full_name — tidak ada data sensitif
// ============================================================
require_once '../../config/database.php';

header('Content-Type: application/json');

$action = $_GET['action'] ?? '';

switch ($action) {

    case 'lookup_user':
        $username = trim($_GET['username'] ?? '');
        $type     = trim($_GET['type'] ?? 'student'); // student | teacher

        if (empty($username)) {
            echo json_encode(['success' => false, 'message' => 'Username diperlukan']);
            exit();
        }

        try {
            if ($type === 'teacher') {
                $stmt = $conn->prepare(
                    "SELECT full_name FROM teachers WHERE (username = :u OR email = :u) AND is_approved = 1 LIMIT 1"
                );
            } else {
                $stmt = $conn->prepare(
                    "SELECT full_name FROM users WHERE (username = :u OR email = :u) AND role = 'student' LIMIT 1"
                );
            }
            $stmt->execute([':u' => $username]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($row) {
                echo json_encode(['success' => true, 'full_name' => $row['full_name']]);
            } else {
                // Jika tidak ditemukan, kembalikan success=false tapi jangan kasih tau error detail
                echo json_encode(['success' => false]);
            }
        } catch (PDOException $e) {
            echo json_encode(['success' => false]);
        }
        break;

    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
}
