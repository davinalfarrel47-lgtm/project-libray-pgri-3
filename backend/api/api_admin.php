<?php
session_start();
require_once '../../config/database.php';

header('Content-Type: application/json');

// Cek dulu apakah yang login beneran admin
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

$action = $_POST['action'] ?? $_GET['action'] ?? '';

switch ($action) {
    case 'add_book':
        $title = trim($_POST['title'] ?? '');
        $category = trim($_POST['category'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $stock = intval($_POST['stock'] ?? 1);
        $harga_buku = floatval($_POST['harga_buku'] ?? 0);

        if (empty($title)) {
            echo json_encode(['success' => false, 'message' => 'Title is required']);
            exit();
        }

        // Proses unggah gambar sampul (file upload) ya
        $cover_image = null;
        if (isset($_FILES['cover_image']) && $_FILES['cover_image']['error'] == 0) {
            $allowed = ['jpg', 'jpeg', 'png', 'webp'];
            $filename = $_FILES['cover_image']['name'];
            $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
            if (in_array($ext, $allowed)) {
                $uploadDir = '../../frontend/assets/uploads/covers/';
                if (!is_dir($uploadDir))
                    mkdir($uploadDir, 0777, true);

                $newFilename = uniqid('cover_') . '.' . $ext;
                if (move_uploaded_file($_FILES['cover_image']['tmp_name'], $uploadDir . $newFilename)) {
                    $cover_image = $newFilename;
                }
            }
        } else if (!empty($_POST['cover_url'])) {
            $cover_image = trim($_POST['cover_url']);
        }

        try {
            $stmt = $conn->prepare("INSERT INTO books (title, category, description, stock, cover_image, harga_buku) VALUES (:title, :category, :description, :stock, :cover, :harga)");
            $stmt->execute([
                ':title' => $title,
                ':category' => $category,
                ':description' => $description,
                ':stock' => $stock,
                ':cover' => $cover_image,
                ':harga' => $harga_buku
            ]);
            echo json_encode(['success' => true, 'message' => 'Book added successfully', 'id' => $conn->lastInsertId()]);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
        }
        break;

    case 'fast_parse_books':
        $detected_books = [
            ["title" => "Kamus Super Lengkap (Inggris-Indonesia, Indonesia-Inggris)", "stock" => 32, "category" => "Referensi"],
            ["title" => "Kamus Inggris-Indonesia", "stock" => 6, "category" => "Bahasa Inggris"],
            ["title" => "Kamus Bahasa Arab-Indonesia", "stock" => 3, "category" => "Agama"],
            ["title" => "Kamus Biologi", "stock" => 4, "category" => "IPA"],
            ["title" => "Kamus Bahasa Inggris-Bahasa Sunda", "stock" => 6, "category" => "Referensi"],
            ["title" => "Atlas Sejarah Indonesia dan Dunia", "stock" => 25, "category" => "Sejarah"],
            ["title" => "Atlas Sejarah dan Dunia", "stock" => 10, "category" => "Sejarah"],
            ["title" => "Ensiklopedia Indonesia", "stock" => 7, "category" => "Referensi"],
            ["title" => "Eksiklopedia Mengenal Sains", "stock" => 6, "category" => "Sains"],
            ["title" => "Ensiklopedia Geografi", "stock" => 9, "category" => "IPS"],
            ["title" => "Ensiklopedia Sejarah dan Budaya", "stock" => 4, "category" => "Sejarah"],
            ["title" => "Ensiklopedia Seri Fauna", "stock" => 8, "category" => "IPA"],
            ["title" => "Muatan Lokal Ensiklopedia Sejarah dan Budaya", "stock" => 4, "category" => "Sejarah"],
            ["title" => "Seni Budaya dan Warisan Indonesia", "stock" => 6, "category" => "Seni Budaya"],
            ["title" => "Artikel Tentang Amerika", "stock" => 1, "category" => "Sosial"],
            ["title" => "Lagu-Lagu Wajib Nasional", "stock" => 3, "category" => "Seni Budaya"],
            ["title" => "Himpunan Peraturan Perundang-Undangan Mengenai Perizinan", "stock" => 1, "category" => "PKN"],
            ["title" => "Kamus Umum Bahasa Sunda", "stock" => 2, "category" => "Referensi"],
            ["title" => "Kamus Umum (Sunda-Inggris, Inggris-Sunda)", "stock" => 3, "category" => "Referensi"],
            ["title" => "Ensiklopedia Praja Muda Karana", "stock" => 5, "category" => "Lainnya"],
            ["title" => "Kamus Kimia", "stock" => 3, "category" => "IPA"],
            ["title" => "Rumpon Paribasa Sunda", "stock" => 2, "category" => "Sastra"],
            ["title" => "Ensiklopedia Matematika dan Peradaban Manusia", "stock" => 2, "category" => "Matematika"],
            ["title" => "Ensiklopedia Islam", "stock" => 5, "category" => "Agama"],
            ["title" => "Peta Geografi", "stock" => 10, "category" => "IPS"],
            ["title" => "Juz'Amma", "stock" => 200, "category" => "Agama"],
            ["title" => "Al-Quran", "stock" => 30, "category" => "Agama"],
            ["title" => "Hadis Qudsi", "stock" => 1, "category" => "Agama"],
            ["title" => "Undang-Undang Otonomi Daerah", "stock" => 1, "category" => "PKN"],
            ["title" => "Kamus Lengkap Bahasa Mandari", "stock" => 1, "category" => "Referensi"],
            ["title" => "Fikih Tharah", "stock" => 1, "category" => "Agama"],
            ["title" => "Manual Diseminasi Kepalangmerahan", "stock" => 1, "category" => "Kesehatan"]
        ];
        echo json_encode(['success' => true, 'books' => $detected_books]);
        break;

    case 'fast_parse_ocr':
        $base64Image = $_POST['base64Image'] ?? '';
        if (empty($base64Image)) {
            echo json_encode(['IsErroredOnProcessing' => true, 'ErrorMessage' => ['Gambar kosong']]);
            exit();
        }

        $post_fields = [
            'apikey' => 'helloworld',
            'language' => 'eng',
            'isTable' => 'true',
            'base64Image' => $base64Image
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, 'https://api.ocr.space/parse/image');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $post_fields);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_TIMEOUT, 60);

        $result = curl_exec($ch);
        $err = curl_error($ch);
        curl_close($ch);

        if ($err) {
            echo json_encode(['IsErroredOnProcessing' => true, 'ErrorMessage' => ['CURL Error: ' . $err]]);
            exit();
        }

        echo $result;
        break;

    case 'fast_save_books':
        $books_json = $_POST['books'] ?? '[]';
        $books = json_decode($books_json, true);
        if (!is_array($books) || empty($books)) {
            echo json_encode(['success' => false, 'message' => 'Tidak ada buku yang valid']);
            exit();
        }

        try {
            $conn->beginTransaction();
            $stmt = $conn->prepare("INSERT INTO books (title, stock, category) VALUES (:title, :stock, :category)");
            foreach ($books as $b) {
                $stmt->execute([
                    ':title' => $b['title'],
                    ':stock' => intval($b['stock']),
                    ':category' => $b['category'] ?? 'Lainnya'
                ]);
            }
            $conn->commit();
            echo json_encode(['success' => true, 'message' => count($books) . ' buku berhasil ditambahkan']);
        } catch (PDOException $e) {
            $conn->rollBack();
            echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
        }
        break;

    case 'get_books':
        try {
            $stmt = $conn->query("SELECT * FROM books ORDER BY created_at DESC");
            $books = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode(['success' => true, 'books' => $books]);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Database error']);
        }
        break;

    case 'update_book':
        $id = intval($_POST['id'] ?? 0);
        $title = trim($_POST['title'] ?? '');
        $category = trim($_POST['category'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $stock = intval($_POST['stock'] ?? 0);
        $harga_buku = floatval($_POST['harga_buku'] ?? 0);

        if ($id <= 0 || empty($title)) {
            echo json_encode(['success' => false, 'message' => 'Valid ID and Title are required']);
            exit();
        }

        // Proses pembaruan gambar sampul buku
        $cover_image = null;
        if (isset($_FILES['cover_image']) && $_FILES['cover_image']['error'] == 0) {
            $allowed = ['jpg', 'jpeg', 'png', 'webp'];
            $filename = $_FILES['cover_image']['name'];
            $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
            if (in_array($ext, $allowed)) {
                $uploadDir = '../../frontend/assets/uploads/covers/';
                if (!is_dir($uploadDir))
                    mkdir($uploadDir, 0777, true);

                $newFilename = uniqid('cover_') . '.' . $ext;
                if (move_uploaded_file($_FILES['cover_image']['tmp_name'], $uploadDir . $newFilename)) {
                    $cover_image = $newFilename;
                }
            }
        } else if (!empty($_POST['cover_url'])) {
            $cover_image = trim($_POST['cover_url']);
        }

        try {
            $query = "UPDATE books SET title = :title, category = :category, description = :description, stock = :stock, harga_buku = :harga";
            $params = [
                ':title' => $title,
                ':category' => $category,
                ':description' => $description,
                ':stock' => $stock,
                ':harga' => $harga_buku,
                ':id' => $id
            ];

            if ($cover_image) {
                $query .= ", cover_image = :cover";
                $params[':cover'] = $cover_image;
            }

            $query .= " WHERE id = :id";

            $stmt = $conn->prepare($query);
            $stmt->execute($params);

            echo json_encode(['success' => true, 'message' => 'Book updated successfully']);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
        }
        break;

    case 'delete_book':
        $id = intval($_POST['id'] ?? 0);
        if ($id <= 0) {
            echo json_encode(['success' => false, 'message' => 'Invalid ID']);
            exit();
        }
        try {
            $conn->beginTransaction();

            // Ambil gambar sampulnya dulu buat persiapan dihapus dari folder
            $stmt = $conn->prepare("SELECT cover_image FROM books WHERE id = :id");
            $stmt->execute([':id' => $id]);
            $book = $stmt->fetch(PDO::FETCH_ASSOC);

            // Hapus peringatan yang mengarah ke riwayat pinjaman buku ini
            $stmt = $conn->prepare("DELETE FROM warnings WHERE loan_id IN (SELECT id FROM loans WHERE book_id = :id)");
            $stmt->execute([':id' => $id]);

            // Hapus data peminjamannya juga biar bersih
            $stmt = $conn->prepare("DELETE FROM loans WHERE book_id = :id");
            $stmt->execute([':id' => $id]);

            // Terakhir, kita hapus buku intinya
            $stmt = $conn->prepare("DELETE FROM books WHERE id = :id");
            $stmt->execute([':id' => $id]);

            $conn->commit();

            // Kalau ada file gambarnya (bukan cuma URL), kita hapus dari folder
            if ($book && !empty($book['cover_image']) && !filter_var($book['cover_image'], FILTER_VALIDATE_URL)) {
                $filePath = '../../frontend/assets/uploads/covers/' . $book['cover_image'];
                if (file_exists($filePath))
                    unlink($filePath);
            }

            echo json_encode(['success' => true, 'message' => 'Book deleted along with its loan records']);
        } catch (PDOException $e) {
            $conn->rollBack();
            echo json_encode(['success' => false, 'message' => 'Cannot delete book: ' . $e->getMessage()]);
        }
        break;

    case 'get_loan_requests':
        try {
            // Ambil data peminjaman yang masih pending buat SISWA (dari tabel users)
            $stmt = $conn->query("
                SELECT l.id, l.borrow_date, l.user_type,
                       b.title as book_title,
                       u.full_name as user_name, u.username, u.class as user_class, 'student' as user_role
                FROM loans l
                JOIN books b ON l.book_id = b.id
                JOIN users u ON l.user_id = u.id
                WHERE l.status = 'pending' AND l.user_type = 'student'

                UNION ALL

                SELECT l.id, l.borrow_date, l.user_type,
                       b.title as book_title,
                       t.full_name as user_name, t.username, t.subject as user_class, 'teacher' as user_role
                FROM loans l
                JOIN books b ON l.book_id = b.id
                JOIN teachers t ON l.user_id = t.id
                WHERE l.status = 'pending' AND l.user_type = 'teacher'

                ORDER BY borrow_date DESC
            ");
            $requests = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode(['success' => true, 'requests' => $requests]);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
        }
        break;

    case 'approve_loan':
        $loan_id = intval($_POST['loan_id'] ?? 0);
        if ($loan_id <= 0) {
            echo json_encode(['success' => false, 'message' => 'Invalid ID']);
            exit();
        }
        try {
            $stmt = $conn->prepare("UPDATE loans SET status = 'borrowed', return_date = DATE_ADD(CURDATE(), INTERVAL 7 DAY) WHERE id = :id AND status = 'pending'");
            $stmt->execute([':id' => $loan_id]);
            echo json_encode(['success' => true, 'message' => 'Loan approved']);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Database error']);
        }
        break;

    case 'reject_loan':
        $loan_id = intval($_POST['loan_id'] ?? 0);
        if ($loan_id <= 0) {
            echo json_encode(['success' => false, 'message' => 'Invalid ID']);
            exit();
        }
        try {
            // Kembalikan stok bukunya nih
            $stmt = $conn->prepare("SELECT book_id FROM loans WHERE id = :id");
            $stmt->execute([':id' => $loan_id]);
            $loan = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($loan) {
                $conn->prepare("UPDATE books SET stock = stock + 1 WHERE id = :id")->execute([':id' => $loan['book_id']]);
            }

            $stmt = $conn->prepare("UPDATE loans SET status = 'rejected' WHERE id = :id AND status = 'pending'");
            $stmt->execute([':id' => $loan_id]);
            echo json_encode(['success' => true, 'message' => 'Loan rejected']);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Database error']);
        }
        break;

    case 'get_stats':
        try {
            $totalBooks = $conn->query("SELECT COUNT(*) FROM books")->fetchColumn();
            $totalMembers = $conn->query("SELECT COUNT(*) FROM users WHERE role = 'student'")->fetchColumn();
            $totalTeachers = $conn->query("SELECT COUNT(*) FROM teachers")->fetchColumn();
            $pendingLoans = $conn->query("SELECT COUNT(*) FROM loans WHERE status = 'pending'")->fetchColumn();
            $activeLoans = $conn->query("SELECT COUNT(*) FROM loans WHERE status = 'borrowed'")->fetchColumn();

            // Buku yang paling populer (diambil 5 teratas)
            $popBooks = $conn->query("SELECT b.title, COUNT(l.id) as count 
                                     FROM loans l 
                                     JOIN books b ON l.book_id = b.id 
                                     WHERE l.status != 'rejected'
                                     GROUP BY l.book_id 
                                     ORDER BY count DESC LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);

            // Kategori buku yang lagi nge-trend di perpustakaan
            $cats = $conn->query("SELECT b.category, COUNT(l.id) as count 
                                 FROM loans l 
                                 JOIN books b ON l.book_id = b.id 
                                 WHERE l.status != 'rejected'
                                 GROUP BY b.category")->fetchAll(PDO::FETCH_ASSOC);

            $totalLoans = array_sum(array_column($cats, 'count'));
            $catStats = [];
            foreach ($cats as $cat) {
                $catStats[] = [
                    'label' => $cat['category'],
                    'percent' => $totalLoans > 0 ? round(($cat['count'] / $totalLoans) * 100) : 0
                ];
            }

            echo json_encode([
                'success' => true,
                'stats' => [
                    'total_books' => $totalBooks,
                    'total_members' => $totalMembers,
                    'total_teachers' => $totalTeachers,
                    'pending_loans' => $pendingLoans,
                    'active_loans' => $activeLoans,
                    'popular_books' => $popBooks,
                    'categories' => $catStats
                ]
            ]);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Database error']);
        }
        break;

    case 'get_teachers':
        try {
            $stmt = $conn->query("SELECT id, username, full_name, email, phone, subject, gender, created_at, password, is_approved, last_active, IF(last_active >= NOW() - INTERVAL 5 MINUTE, 1, 0) as is_online, avatar FROM teachers ORDER BY is_approved ASC, created_at DESC");
            $teachers = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode(['success' => true, 'teachers' => $teachers]);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Database error']);
        }
        break;

    case 'get_pending_teachers':
        try {
            $stmt = $conn->query("SELECT id, username, full_name, email, phone, subject, gender, created_at FROM teachers WHERE is_approved = 0 ORDER BY created_at DESC");
            $teachers = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode(['success' => true, 'teachers' => $teachers]);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Database error']);
        }
        break;

    case 'approve_teacher':
        $id = intval($_POST['id'] ?? 0);
        if ($id <= 0) {
            echo json_encode(['success' => false, 'message' => 'Invalid ID']);
            exit();
        }
        try {
            $stmt = $conn->prepare("UPDATE teachers SET is_approved = 1 WHERE id = :id");
            $stmt->execute([':id' => $id]);
            echo json_encode(['success' => true, 'message' => 'Akun guru berhasil disetujui.']);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
        }
        break;

    case 'reject_teacher':
        $id = intval($_POST['id'] ?? 0);
        if ($id <= 0) {
            echo json_encode(['success' => false, 'message' => 'Invalid ID']);
            exit();
        }
        try {
            $conn->beginTransaction();
            // Hapus loans yang mungkin ada (harusnya belum ada kalau belum diapprove)
            $stmt = $conn->prepare("DELETE FROM loans WHERE user_id = :id AND user_type = 'teacher'");
            $stmt->execute([':id' => $id]);
            // Hapus akunnya dari tabel teachers
            $stmt = $conn->prepare("DELETE FROM teachers WHERE id = :id");
            $stmt->execute([':id' => $id]);
            $conn->commit();
            echo json_encode(['success' => true, 'message' => 'Pendaftaran guru ditolak dan akun dihapus.']);
        } catch (PDOException $e) {
            $conn->rollBack();
            echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
        }
        break;

    case 'delete_teacher':
        $id = intval($_POST['id'] ?? 0);
        if ($id <= 0) {
            echo json_encode(['success' => false, 'message' => 'Invalid ID']);
            exit();
        }
        try {
            $conn->beginTransaction();
            // Hapus warnings terkait guru
            $conn->prepare("DELETE FROM warnings WHERE loan_id IN (SELECT id FROM loans WHERE user_id = :id AND user_type = 'teacher')")->execute([':id' => $id]);
            // Hapus loans terkait guru
            $stmt = $conn->prepare("DELETE FROM loans WHERE user_id = :id AND user_type = 'teacher'");
            $stmt->execute([':id' => $id]);
            // Hapus dari tabel teachers
            $stmt = $conn->prepare("DELETE FROM teachers WHERE id = :id");
            $stmt->execute([':id' => $id]);
            $conn->commit();
            echo json_encode(['success' => true, 'message' => 'Guru berhasil dihapus.']);
        } catch (PDOException $e) {
            $conn->rollBack();
            echo json_encode(['success' => false, 'message' => 'Gagal menghapus guru: ' . $e->getMessage()]);
        }
        break;

    case 'update_teacher':
        $id = intval($_POST['id'] ?? 0);
        $full_name = trim($_POST['full_name'] ?? '');
        $username = trim($_POST['username'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $subject = trim($_POST['subject'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';

        if ($id <= 0 || empty($full_name) || empty($username)) {
            echo json_encode(['success' => false, 'message' => 'Name and Username are required']);
            exit();
        }

        if (!empty($password) && $password !== $confirm_password) {
            echo json_encode(['success' => false, 'message' => 'Password dan Konfirmasi Password tidak sama']);
            exit();
        }

        try {
            $query = "UPDATE users SET full_name = :name, username = :username, email = :email, subject = :subject";
            $params = [
                ':name' => $full_name,
                ':username' => $username,
                ':email' => $email,
                ':subject' => $subject,
                ':id' => $id
            ];

            if (!empty($password)) {
                if (strlen($password) < 6) {
                    echo json_encode(['success' => false, 'message' => 'Password minimal 6 karakter']);
                    exit();
                }
                $query .= ", password = :password";
                $params[':password'] = $password;
            }

            $query .= " WHERE id = :id ";

            $stmt = $conn->prepare($query);
            $stmt->execute($params);

            echo json_encode(['success' => true, 'message' => 'Teacher updated successfully']);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
        }
        break;

    case 'get_pending_students':
        try {
            $stmt = $conn->query("
                SELECT u.id, u.full_name, u.username, u.class, u.email, u.phone, u.created_at, t.full_name as teacher_name
                FROM users u
                LEFT JOIN teachers t ON u.teacher_id = t.id
                WHERE u.role = 'student' AND u.is_approved = 0
                ORDER BY u.created_at DESC
            ");
            $students = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode(['success' => true, 'students' => $students]);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Database error']);
        }
        break;

    case 'approve_student':
        $id = intval($_POST['id'] ?? 0);
        if ($id <= 0) {
            echo json_encode(['success' => false, 'message' => 'Invalid ID']);
            exit();
        }
        try {
            $stmt = $conn->prepare("UPDATE users SET is_approved = 1 WHERE id = :id AND role = 'student'");
            $stmt->execute([':id' => $id]);
            echo json_encode(['success' => true, 'message' => 'Akun murid berhasil diverifikasi.']);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Database error']);
        }
        break;

    case 'reject_student':
        $id = intval($_POST['id'] ?? 0);
        if ($id <= 0) {
            echo json_encode(['success' => false, 'message' => 'Invalid ID']);
            exit();
        }
        try {
            $stmt = $conn->prepare("DELETE FROM users WHERE id = :id AND role = 'student' AND is_approved = 0");
            $stmt->execute([':id' => $id]);
            echo json_encode(['success' => true, 'message' => 'Pendaftaran murid ditolak dan dihapus.']);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Database error']);
        }
        break;

    case 'get_teacher_student_association':
        try {
            $stmt = $conn->query("SELECT id, full_name, subject FROM teachers WHERE is_approved = 1 ORDER BY full_name ASC");
            $teachers = $stmt->fetchAll(PDO::FETCH_ASSOC);

            $association = [];
            foreach ($teachers as $teacher) {
                $stmt2 = $conn->prepare("SELECT id, full_name, username, class FROM users WHERE role = 'student' AND teacher_id = :tid AND is_approved = 1 ORDER BY full_name ASC");
                $stmt2->execute([':tid' => $teacher['id']]);
                $students = $stmt2->fetchAll(PDO::FETCH_ASSOC);

                $association[] = [
                    'teacher' => $teacher,
                    'students' => $students
                ];
            }
            echo json_encode(['success' => true, 'association' => $association]);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Database error']);
        }
        break;

    case 'get_students':
        try {
            $stmt = $conn->query("SELECT id, username, full_name, email, phone, class, gender, created_at, password, last_active, IF(last_active >= NOW() - INTERVAL 5 MINUTE, 1, 0) as is_online, avatar FROM users WHERE role = 'student' ORDER BY created_at DESC");
            $students = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode(['success' => true, 'students' => $students]);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Database error']);
        }
        break;

    case 'delete_student':
        $id = intval($_POST['id'] ?? 0);
        if ($id <= 0) {
            echo json_encode(['success' => false, 'message' => 'Invalid ID']);
            exit();
        }
        try {
            $conn->beginTransaction();

            // 1. Hapus warnings terkait
            $stmt = $conn->prepare("DELETE FROM warnings WHERE user_id = :id AND user_type = 'teacher'");
            $stmt->execute([':id' => $id]);

            // 2. Hapus loans terkait
            $stmt = $conn->prepare("DELETE FROM loans WHERE user_id = :id AND user_type = 'teacher'");
            $stmt->execute([':id' => $id]);

            // 3. Hapus user
            $stmt = $conn->prepare("DELETE FROM users WHERE id = :id AND role = 'student'");
            $stmt->execute([':id' => $id]);

            $conn->commit();
            echo json_encode(['success' => true, 'message' => 'Siswa berhasil dihapus beserta data riwayatnya.']);
        } catch (PDOException $e) {
            $conn->rollBack();
            echo json_encode(['success' => false, 'message' => 'Gagal menghapus siswa: ' . $e->getMessage()]);
        }
        break;

    case 'update_profile':
        $new_name = trim($_POST['full_name'] ?? '');
        $new_username = trim($_POST['username'] ?? '');
        $new_email = trim($_POST['email'] ?? '');
        $new_phone = trim($_POST['phone'] ?? '');
        $new_password = $_POST['new_password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';
        $old_password = $_POST['old_password'] ?? '';

        if (empty($new_name) || empty($new_username)) {
            echo json_encode(['success' => false, 'message' => 'Name and Username are required']);
            exit();
        }

        try {
            // Siapin variabel buat update tabel 'admins'
            $update_fields = "full_name = :name, username = :username, email = :email, phone = :phone";
            $params = [
                ':name' => $new_name,
                ':username' => $new_username,
                ':email' => $new_email,
                ':phone' => $new_phone,
                ':id' => $_SESSION['user_id']
            ];

            // Kalo password barunya diisi, cek dulu keamanannya
            if (!empty($new_password)) {
                if (empty($old_password)) {
                    echo json_encode(['success' => false, 'message' => 'Password lama wajib diisi untuk mengubah password']);
                    exit();
                }

                // Cocokin password lamanya ke tabel admins
                $stmt = $conn->prepare("SELECT password FROM admins WHERE id = :id");
                $stmt->execute([':id' => $_SESSION['user_id']]);
                $currentUser = $stmt->fetch(PDO::FETCH_ASSOC);

                if (!$currentUser) {
                    echo json_encode(['success' => false, 'message' => 'Admin not found']);
                    exit();
                }

                $passwordCorrect = false;
                // Cek pakai teks biasa, ini metode utamanya sekarang
                if ($currentUser['password'] === $old_password) {
                    $passwordCorrect = true;
                }
                // Cek pakai hash, buat support kalau formatnya masih jadul
                else if (password_verify($old_password, $currentUser['password'])) {
                    $passwordCorrect = true;
                }

                if (!$passwordCorrect) {
                    echo json_encode(['success' => false, 'message' => 'Password lama salah/tidak sesuai']);
                    exit();
                }

                // Validasi lagi si password baru ini
                if ($new_password !== $confirm_password) {
                    echo json_encode(['success' => false, 'message' => 'Konfirmasi password baru tidak sesuai']);
                    exit();
                }
                if (strlen($new_password) < 6) {
                    echo json_encode(['success' => false, 'message' => 'Password baru minimal 6 karakter']);
                    exit();
                }

                // Jangan lupa tambahin field password ini buat di-update nanti
                $update_fields .= ", password = :pass";
                $params[':pass'] = $new_password;
            }

            // Eksekusi updatenya cukup sekali query jalan
            $stmt = $conn->prepare("UPDATE admins SET $update_fields WHERE id = :id");
            $stmt->execute($params);

            // Terus perbarui data di sessinya biar langsung berubah
            $_SESSION['user_name'] = $new_name;
            $_SESSION['identifier'] = $new_username;

            echo json_encode(['success' => true, 'message' => 'Profile updated successfully', 'new_name' => $new_name, 'new_username' => $new_username]);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
        }
        break;

    case 'update_student':
        $id = intval($_POST['id'] ?? 0);
        $full_name = trim($_POST['full_name'] ?? '');
        $username = trim($_POST['username'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $class = trim($_POST['class'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';

        if ($id <= 0 || empty($full_name) || empty($username)) {
            echo json_encode(['success' => false, 'message' => 'Name and Username are required']);
            exit();
        }

        // Pastikan konfirmasi password ini sinkron
        if (!empty($password) && $password !== $confirm_password) {
            echo json_encode(['success' => false, 'message' => 'Password dan Konfirmasi Password tidak sama']);
            exit();
        }

        try {
            $query = "UPDATE users SET full_name = :name, username = :username, email = :email, class = :class";
            $params = [
                ':name' => $full_name,
                ':username' => $username,
                ':email' => $email,
                ':class' => $class,
                ':id' => $id
            ];

            if (!empty($password)) {
                if (strlen($password) < 6) {
                    echo json_encode(['success' => false, 'message' => 'Password minimal 6 karakter']);
                    exit();
                }
                $query .= ", password = :password";
                // Nyimpan password langsung nggak pakai hash dulu, sesuai instruksinya
                $params[':password'] = $password;
            }

            $query .= " WHERE id = :id AND role = 'student'";

            $stmt = $conn->prepare($query);
            $stmt->execute($params);

            echo json_encode(['success' => true, 'message' => 'Student updated successfully']);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
        }
        break;

    case 'get_active_borrowers':
        try {
            $stmt = $conn->query("
                SELECT l.id as loan_id, l.borrow_date, l.return_date, l.status,
                       b.id as book_id, b.title as book_title,
                       u.id as user_id, u.full_name as user_name, u.username, u.class as user_class, 'student' as user_role,
                       (SELECT COUNT(*) FROM warnings w WHERE w.loan_id = l.id) as warning_count
                FROM loans l
                JOIN books b ON l.book_id = b.id
                JOIN users u ON l.user_id = u.id
                WHERE l.status = 'borrowed' AND l.user_type = 'student'

                UNION ALL

                SELECT l.id as loan_id, l.borrow_date, l.return_date, l.status,
                       b.id as book_id, b.title as book_title,
                       t.id as user_id, t.full_name as user_name, t.username, t.subject as user_class, 'teacher' as user_role,
                       (SELECT COUNT(*) FROM warnings w WHERE w.loan_id = l.id) as warning_count
                FROM loans l
                JOIN books b ON l.book_id = b.id
                JOIN teachers t ON l.user_id = t.id
                WHERE l.status = 'borrowed' AND l.user_type = 'teacher'

                ORDER BY return_date ASC
            ");
            $borrowers = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode(['success' => true, 'borrowers' => $borrowers]);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
        }
        break;

    case 'send_warning':
        $loan_id = intval($_POST['loan_id'] ?? 0);
        $user_id = intval($_POST['user_id'] ?? 0);
        $message = trim($_POST['message'] ?? 'Please return the book as soon as possible.');

        if ($loan_id <= 0 || $user_id <= 0) {
            echo json_encode(['success' => false, 'message' => 'Invalid loan or user ID']);
            exit();
        }

        try {
            $stmt = $conn->prepare("INSERT INTO warnings (loan_id, user_id, message, user_type) SELECT :loan_id, :user_id, :message, user_type FROM loans WHERE id = :loan_id");
            $stmt->execute([
                ':loan_id' => $loan_id,
                ':user_id' => $user_id,
                ':message' => $message
            ]);
            echo json_encode(['success' => true, 'message' => 'Warning sent successfully']);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
        }
        break;

    case 'confirm_return':
        $loan_id = intval($_POST['loan_id'] ?? 0);
        $book_id = intval($_POST['book_id'] ?? 0);

        if ($loan_id <= 0 || $book_id <= 0) {
            echo json_encode(['success' => false, 'message' => 'Invalid loan or book ID']);
            exit();
        }

        try {
            // Mulai transaksi databasenya
            $conn->beginTransaction();

            // Ganti statusnya jadi udah dibalikin (berlaku buat status borrowed atau pending_return)
            $stmt = $conn->prepare("UPDATE loans SET status = 'returned', actual_return_date = CURDATE() WHERE id = :id AND status IN ('borrowed', 'pending_return')");
            $stmt->execute([':id' => $loan_id]);

            if ($stmt->rowCount() > 0) {
                // Pas buku sudah kembali, kembalikan stoknya juga
                $stmt = $conn->prepare("UPDATE books SET stock = stock + 1 WHERE id = :id");
                $stmt->execute([':id' => $book_id]);

                // Matikan peringatan/warning buat riwayat ini, karena bukunya udah dibalikin
                $conn->prepare("UPDATE warnings SET is_read = 1 WHERE loan_id = :id")->execute([':id' => $loan_id]);

                $conn->commit();
                echo json_encode(['success' => true, 'message' => 'Pengembalian buku berhasil dikonfirmasi']);
            } else {
                $conn->rollBack();
                echo json_encode(['success' => false, 'message' => 'Peminjaman tidak ditemukan atau sudah dikembalikan']);
            }
        } catch (PDOException $e) {
            $conn->rollBack();
            echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
        }
        break;

    case 'get_pending_returns':
        try {
            $stmt = $conn->query("
                SELECT l.id as loan_id, l.borrow_date, l.return_date, l.status,
                       b.id as book_id, b.title as book_title,
                       u.id as user_id, u.full_name as user_name, u.username, u.class as user_class, 'student' as user_role
                FROM loans l
                JOIN books b ON l.book_id = b.id
                JOIN users u ON l.user_id = u.id
                WHERE l.status = 'pending_return' AND l.user_type = 'student'

                UNION ALL

                SELECT l.id as loan_id, l.borrow_date, l.return_date, l.status,
                       b.id as book_id, b.title as book_title,
                       t.id as user_id, t.full_name as user_name, t.username, t.subject as user_class, 'teacher' as user_role
                FROM loans l
                JOIN books b ON l.book_id = b.id
                JOIN teachers t ON l.user_id = t.id
                WHERE l.status = 'pending_return' AND l.user_type = 'teacher'

                ORDER BY borrow_date DESC
            ");
            $pending_returns = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode(['success' => true, 'pending_returns' => $pending_returns]);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
        }
        break;

    case 'reject_return':
        $loan_id = intval($_POST['loan_id'] ?? 0);
        if ($loan_id <= 0) {
            echo json_encode(['success' => false, 'message' => 'Invalid loan ID']);
            exit();
        }
        try {
            // Revert status to borrowed (Admin rejected the return request)
            $stmt = $conn->prepare("UPDATE loans SET status = 'borrowed' WHERE id = :id AND status = 'pending_return'");
            $stmt->execute([':id' => $loan_id]);

            if ($stmt->rowCount() > 0) {
                echo json_encode(['success' => true, 'message' => 'Pengembalian ditolak/dibatalkan. Status kembali dipinjam.']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Gagal menolak pengembalian']);
            }
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
        }
        break;

    case 'upload_logo':
        if (isset($_FILES['logo']) && $_FILES['logo']['error'] == 0) {
            $allowed = ['jpg', 'jpeg', 'png', 'webp'];
            $ext = strtolower(pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION));
            if (in_array($ext, $allowed)) {
                $dir = '../../frontend/assets/img/';
                if (!is_dir($dir))
                    mkdir($dir, 0777, true);

                $target = $dir . 'school_logo.png';
                if (move_uploaded_file($_FILES['logo']['tmp_name'], $target)) {
                    echo json_encode(['success' => true, 'message' => 'Logo updated successfully']);
                } else {
                    echo json_encode(['success' => false, 'message' => 'Failed to move uploaded file']);
                }
            } else {
                echo json_encode(['success' => false, 'message' => 'Invalid file format. Use JPG, PNG, or WEBP']);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'No file uploaded or upload error']);
        }
        break;

    case 'report_lost_book':
        $loan_id = intval($_POST['loan_id'] ?? 0);
        if ($loan_id <= 0) {
            echo json_encode(['success' => false, 'message' => 'Invalid Loan ID']);
            exit();
        }

        try {
            $conn->beginTransaction();

            $stmt = $conn->prepare(
                "SELECT b.id as book_id, b.harga_buku FROM loans l 
                 JOIN books b ON l.book_id = b.id 
                 WHERE l.id = :id AND l.status = 'borrowed'"
            );
            $stmt->execute([':id' => $loan_id]);
            $loanData = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$loanData) {
                $conn->rollBack();
                echo json_encode(['success' => false, 'message' => 'Data peminjaman tidak ditemukan atau status bukan dipinjam.']);
                exit();
            }

            $stmt = $conn->prepare("UPDATE loans SET status = 'Hilang' WHERE id = :id");
            $stmt->execute([':id' => $loan_id]);

            $jumlah_denda = $loanData['harga_buku'] > 0 ? $loanData['harga_buku'] : 0;
            $stmt = $conn->prepare(
                "INSERT INTO denda (id_peminjaman, jumlah_denda, status_pembayaran, tgl_denda) 
                 VALUES (:loan_id, :jumlah, 'Belum Lunas', CURDATE())"
            );
            $stmt->execute([
                ':loan_id' => $loan_id,
                ':jumlah'  => $jumlah_denda
            ]);

            $conn->commit();
            echo json_encode(['success' => true, 'message' => 'Buku berhasil dilaporkan hilang dan denda telah dicatat.']);
        } catch (PDOException $e) {
            $conn->rollBack();
            echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
        }
        break;

    case 'update_fine_amount':
        $denda_id = intval($_POST['denda_id'] ?? 0);
        $amount = intval($_POST['amount'] ?? 0);
        
        if ($denda_id <= 0 || $amount < 0) {
            echo json_encode(['success' => false, 'message' => 'Data tidak valid.']);
            exit();
        }
        
        try {
            $stmt = $conn->prepare("UPDATE denda SET jumlah_denda = :amount WHERE id_denda = :id AND status_pembayaran = 'Belum Lunas'");
            $stmt->execute([':amount' => $amount, ':id' => $denda_id]);
            
            if ($stmt->rowCount() > 0) {
                logActivity($conn, $user_id, $user_role, $user_name, 'Ubah Denda', "Denda ID: $denda_id, Nominal: $amount");
                echo json_encode(['success' => true, 'message' => 'Nominal denda berhasil diperbarui.']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Denda tidak ditemukan atau sudah lunas.']);
            }
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
        }
        break;

    case 'pay_fine':
        $denda_id = intval($_POST['denda_id'] ?? 0);
        if ($denda_id <= 0) {
            echo json_encode(['success' => false, 'message' => 'Invalid Denda ID']);
            exit();
        }

        try {
            $stmt = $conn->prepare("UPDATE denda SET status_pembayaran = 'Lunas' WHERE id_denda = :id");
            $stmt->execute([':id' => $denda_id]);
            echo json_encode(['success' => true, 'message' => 'Denda berhasil dilunasi.']);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
        }
        break;

    case 'get_fines':
        try {
            $stmt = $conn->query("
                SELECT d.id_denda, d.id_peminjaman as loan_id, d.jumlah_denda, d.status_pembayaran, d.tgl_denda,
                       b.title as book_title,
                       u.id as user_id, u.full_name as user_name, u.username as user_nisn, u.class as user_class, 'student' as user_role
                FROM denda d
                JOIN loans l ON d.id_peminjaman = l.id
                JOIN books b ON l.book_id = b.id
                JOIN users u ON l.user_id = u.id
                WHERE l.user_type = 'student'
                  AND d.status_pembayaran != 'Lunas'

                UNION ALL

                SELECT d.id_denda, d.id_peminjaman as loan_id, d.jumlah_denda, d.status_pembayaran, d.tgl_denda,
                       b.title as book_title,
                       t.id as user_id, t.full_name as user_name, t.username as user_nisn, t.subject as user_class, 'teacher' as user_role
                FROM denda d
                JOIN loans l ON d.id_peminjaman = l.id
                JOIN books b ON l.book_id = b.id
                JOIN teachers t ON l.user_id = t.id
                WHERE l.user_type = 'teacher'
                  AND d.status_pembayaran != 'Lunas'

                ORDER BY status_pembayaran DESC, tgl_denda DESC
            ");
            $fines = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode(['success' => true, 'fines' => $fines]);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
        }
        break;

    case 'admin_confirm_payment':
        $denda_id = intval($_POST['denda_id'] ?? 0);
        if ($denda_id <= 0) {
            echo json_encode(['success' => false, 'message' => 'Invalid Denda ID']);
            exit();
        }
        try {
            $conn->beginTransaction();

            $stmt = $conn->prepare("SELECT id_peminjaman FROM denda WHERE id_denda = :id AND status_pembayaran = 'Menunggu Konfirmasi'");
            $stmt->execute([':id' => $denda_id]);
            $denda = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$denda) {
                $conn->rollBack();
                echo json_encode(['success' => false, 'message' => 'Denda tidak ditemukan atau belum dikonfirmasi siswa.']);
                exit();
            }

            // Update denda status to Lunas
            $conn->prepare("UPDATE denda SET status_pembayaran = 'Lunas' WHERE id_denda = :id")
                 ->execute([':id' => $denda_id]);

            // Retrieve book_id from loans to update stock
            $stmt = $conn->prepare("SELECT book_id FROM loans WHERE id = :id");
            $stmt->execute([':id' => $denda['id_peminjaman']]);
            $loan = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($loan) {
                // Mark loan as returned
                $conn->prepare("UPDATE loans SET status = 'returned', actual_return_date = CURDATE() WHERE id = :id")
                     ->execute([':id' => $denda['id_peminjaman']]);

                // Increment book stock
                $conn->prepare("UPDATE books SET stock = stock + 1 WHERE id = :id")
                     ->execute([':id' => $loan['book_id']]);
            }

            $conn->commit();
            echo json_encode(['success' => true, 'message' => 'Pembayaran denda berhasil dikonfirmasi. Kasus buku hilang selesai dan stok telah diperbarui.']);
        } catch (PDOException $e) {
            $conn->rollBack();
            echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
        }
        break;

    case 'cancel_fine':
        $denda_id = intval($_POST['denda_id'] ?? 0);
        if ($denda_id <= 0) {
            echo json_encode(['success' => false, 'message' => 'Invalid Denda ID']);
            exit();
        }
        try {
            $conn->beginTransaction();

            // Ambil loan_id dari denda ini
            $stmt = $conn->prepare("SELECT id_peminjaman FROM denda WHERE id_denda = :id AND status_pembayaran IN ('Belum Lunas', 'Menunggu Konfirmasi')");
            $stmt->execute([':id' => $denda_id]);
            $denda = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$denda) {
                $conn->rollBack();
                echo json_encode(['success' => false, 'message' => 'Denda tidak ditemukan atau sudah lunas.']);
                exit();
            }

            $loan_id = $denda['id_peminjaman'];

            // Hapus data denda
            $conn->prepare("DELETE FROM denda WHERE id_denda = :id")->execute([':id' => $denda_id]);

            // Kembalikan status peminjaman ke 'borrowed' (buku masih di tangan peminjam)
            $conn->prepare("UPDATE loans SET status = 'borrowed' WHERE id = :id AND status = 'Hilang'")->execute([':id' => $loan_id]);

            $conn->commit();
            echo json_encode(['success' => true, 'message' => 'Denda berhasil dibatalkan. Status peminjaman kembali ke "Dipinjam".']);
        } catch (PDOException $e) {
            $conn->rollBack();
            echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
        }
        break;

    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
}
