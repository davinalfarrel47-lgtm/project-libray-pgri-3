<?php
session_start();
require_once '../../config/database.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'teacher') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

$data = json_decode(file_get_contents('php://input'), true);
if (isset($data['action']) && $data['action'] === 'approve_student') {
    $student_id = $data['student_id'];
    $teacher_id = $_SESSION['user_id'];

    try {
        // Hanya bisa ngacc murid yang pilih walas dia
        $stmt = $conn->prepare("UPDATE users SET is_approved = 1 WHERE id = :sid AND teacher_id = :tid AND role = 'student'");
        if ($stmt->execute([':sid' => $student_id, ':tid' => $teacher_id])) {
            echo json_encode(['success' => true, 'message' => 'Murid berhasil di-ACC']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Gagal mengubah status.']);
        }
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid action']);
}
