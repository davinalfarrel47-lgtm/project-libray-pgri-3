<?php
session_start();
require_once '../../config/database.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

$user_id = $_SESSION['user_id'];
$user_role = $_POST['user_role'] ?? 'student';
$action = $_POST['action'] ?? '';

if ($action === 'remove') {
    $table = ($user_role === 'teacher') ? 'teachers' : 'users';
    $stmt = $conn->prepare("SELECT avatar FROM $table WHERE id = :id");
    $stmt->execute([':id' => $user_id]);
    $curr = $stmt->fetchColumn();
    
    if ($curr && file_exists("../../frontend/assets/uploads/avatars/" . $curr)) {
        unlink("../../frontend/assets/uploads/avatars/" . $curr);
    }
    
    $stmt = $conn->prepare("UPDATE $table SET avatar = NULL WHERE id = :id");
    $stmt->execute([':id' => $user_id]);
    
    echo json_encode(['success' => true, 'message' => 'Foto profil berhasil dihapus.']);
    exit();
}

if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
    $fileTmpPath = $_FILES['avatar']['tmp_name'];
    $fileName = $_FILES['avatar']['name'];
    $fileNameCmps = explode(".", $fileName);
    $fileExtension = strtolower(end($fileNameCmps));
    $allowedfileExtensions = array('jpg', 'gif', 'png', 'jpeg');

    if (in_array($fileExtension, $allowedfileExtensions)) {
        $uploadFileDir = '../../frontend/assets/uploads/avatars/';
        if (!is_dir($uploadFileDir)) {
            mkdir($uploadFileDir, 0755, true);
        }
        $newFileName = md5(time() . $fileName) . '.' . $fileExtension;
        $dest_path = $uploadFileDir . $newFileName;

        if (move_uploaded_file($fileTmpPath, $dest_path)) {
            if ($user_role === 'teacher') {
                $stmt = $conn->prepare("UPDATE teachers SET avatar = :avatar WHERE id = :id");
            } else {
                $stmt = $conn->prepare("UPDATE users SET avatar = :avatar WHERE id = :id");
            }
            $stmt->execute([':avatar' => $newFileName, ':id' => $user_id]);
            echo json_encode(['success' => true, 'message' => 'Foto profil berhasil diperbarui.', 'filename' => $newFileName]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Ada masalah saat menyimpan foto. Coba lagi ya.']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Tipe file tidak didukung. Upload foto JPG, JPEG, PNG, atau GIF.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Tidak ada file yang diunggah atau terjadi kesalahan.']);
}
