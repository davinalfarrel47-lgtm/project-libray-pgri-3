<?php
session_start();
header('Content-Type: application/json');
require_once '../../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

$action = $_POST['action'] ?? $_GET['action'] ?? '';

try {
    if ($action === 'get') {
        $stmt = $conn->query("SELECT * FROM library_structure ORDER BY created_at ASC");
        echo json_encode(['success' => true, 'data' => $stmt->fetchAll(PDO::FETCH_ASSOC)]);
    } 
    elseif ($action === 'add') {
        $name = $_POST['name'] ?? '';
        $position = $_POST['position'] ?? '';
        $email = $_POST['email'] ?? '';
        $phone = $_POST['phone'] ?? '';
        $photo = '';

        if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = '../../uploads/pengurus/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            $filename = time() . '_' . preg_replace('/[^a-zA-Z0-9.-]/', '', $_FILES['photo']['name']);
            if (move_uploaded_file($_FILES['photo']['tmp_name'], $uploadDir . $filename)) {
                $photo = $filename;
            }
        }

        $stmt = $conn->prepare("INSERT INTO library_structure (name, position, email, phone, photo) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$name, $position, $email, $phone, $photo]);
        
        echo json_encode(['success' => true, 'message' => 'Pengurus berhasil ditambahkan']);
    }
    elseif ($action === 'edit') {
        $id = $_POST['id'] ?? 0;
        $name = $_POST['name'] ?? '';
        $position = $_POST['position'] ?? '';
        $email = $_POST['email'] ?? '';
        $phone = $_POST['phone'] ?? '';
        $photo = '';

        if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = '../../uploads/pengurus/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            $filename = time() . '_' . preg_replace('/[^a-zA-Z0-9.-]/', '', $_FILES['photo']['name']);
            if (move_uploaded_file($_FILES['photo']['tmp_name'], $uploadDir . $filename)) {
                $photo = $filename;
                
                // delete old photo if exists
                $stmt = $conn->prepare("SELECT photo FROM library_structure WHERE id = ?");
                $stmt->execute([$id]);
                $row = $stmt->fetch(PDO::FETCH_ASSOC);
                if ($row && !empty($row['photo'])) {
                    $photoPath = '../../uploads/pengurus/' . $row['photo'];
                    if (file_exists($photoPath)) {
                        unlink($photoPath);
                    }
                }
            }
        }

        if ($photo !== '') {
            $stmt = $conn->prepare("UPDATE library_structure SET name = ?, position = ?, email = ?, phone = ?, photo = ? WHERE id = ?");
            $stmt->execute([$name, $position, $email, $phone, $photo, $id]);
        } else {
            $stmt = $conn->prepare("UPDATE library_structure SET name = ?, position = ?, email = ?, phone = ? WHERE id = ?");
            $stmt->execute([$name, $position, $email, $phone, $id]);
        }
        
        echo json_encode(['success' => true, 'message' => 'Data pengurus berhasil diubah']);
    }
    elseif ($action === 'delete') {
        $id = $_POST['id'] ?? 0;
        
        // delete photo if exists
        $stmt = $conn->prepare("SELECT photo FROM library_structure WHERE id = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row && !empty($row['photo'])) {
            $photoPath = '../../uploads/pengurus/' . $row['photo'];
            if (file_exists($photoPath)) {
                unlink($photoPath);
            }
        }

        $stmt = $conn->prepare("DELETE FROM library_structure WHERE id = ?");
        $stmt->execute([$id]);
        
        echo json_encode(['success' => true, 'message' => 'Pengurus berhasil dihapus']);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>
