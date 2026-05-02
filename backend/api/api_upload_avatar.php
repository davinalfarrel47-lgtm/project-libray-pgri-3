<?php
session_start();
require_once '../../config/database.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

$user_id = $_SESSION['user_id'];
$user_role = $_POST['user_role'] ?? 'student';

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
            header("Location: ../pages/student/profile.php");
            exit();
        } else {
            echo "Ada masalah pas upload foto. Coba lagi ya.";
        }
    } else {
        echo "Tipe file ngga didukung. Upload foto yang formatnya jpg, jpeg, png, atau gif ya.";
    }
} else {
    echo "Tidak ada file yang diunggah atau terjadi kesalahan.";
}
