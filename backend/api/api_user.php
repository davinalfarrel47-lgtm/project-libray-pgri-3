<?php
session_start();
require_once '../../config/database.php';

header('Content-Type: application/json');

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Please login first']);
    exit();
}

$user_id   = $_SESSION['user_id'];
$user_type = $_SESSION['user_role'] ?? 'student';
$action    = $_POST['action'] ?? $_GET['action'] ?? '';

switch ($action) {

    // ----------------------------------------------------------------
    // GET ALL BOOKS
    // ----------------------------------------------------------------
    case 'get_books':
        try {
            $stmt  = $conn->query("SELECT * FROM books WHERE stock > 0 ORDER BY created_at DESC");
            $books = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode(['success' => true, 'books' => $books]);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Database error']);
        }
        break;

    // ----------------------------------------------------------------
    // GET SINGLE BOOK DETAIL
    // ----------------------------------------------------------------
    case 'get_book_detail':
        $book_id = intval($_GET['id'] ?? 0);
        if ($book_id <= 0) {
            echo json_encode(['success' => false, 'message' => 'Invalid book ID']);
            exit();
        }
        try {
            $stmt = $conn->prepare("SELECT * FROM books WHERE id = :id");
            $stmt->execute([':id' => $book_id]);
            $book = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($book) {
                $checkStmt = $conn->prepare(
                    "SELECT id FROM loans WHERE user_id = :uid AND user_type = :utype AND book_id = :bid AND status IN ('pending','borrowed')"
                );
                $checkStmt->execute([':uid' => $user_id, ':utype' => $user_type, ':bid' => $book_id]);
                $book['already_requested'] = $checkStmt->fetch() ? true : false;
                echo json_encode(['success' => true, 'book' => $book]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Book not found']);
            }
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Database error']);
        }
        break;

    // ----------------------------------------------------------------
    // BORROW A BOOK
    // ----------------------------------------------------------------
    case 'borrow_book':
        $book_id   = intval($_POST['book_id'] ?? 0);
        $duration  = intval($_POST['duration'] ?? 7);
        if ($duration < 1)  $duration = 1;
        if ($duration > 14) $duration = 14;

        if ($book_id <= 0) {
            echo json_encode(['success' => false, 'message' => 'Invalid Request']);
            exit();
        }

        try {
            // 1. Check stock
            $stmt = $conn->prepare("SELECT stock, title FROM books WHERE id = :id");
            $stmt->execute([':id' => $book_id]);
            $book = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$book || $book['stock'] <= 0) {
                echo json_encode(['success' => false, 'message' => 'Book out of stock']);
                exit();
            }

            // 2. Check existing active/pending loan for this user + this book
            $stmt = $conn->prepare(
                "SELECT id FROM loans WHERE user_id = :uid AND user_type = :utype AND book_id = :bid AND status IN ('pending','borrowed')"
            );
            $stmt->execute([':uid' => $user_id, ':utype' => $user_type, ':bid' => $book_id]);
            if ($stmt->rowCount() > 0) {
                echo json_encode(['success' => false, 'message' => 'You already have a request or active loan for this book']);
                exit();
            }

            // 3. Insert loan record
            $return_time = $_POST['return_time'] ?? '12:00';
            $return_date = date('Y-m-d', strtotime("+$duration days"));
            $return_datetime = $return_date . ' ' . $return_time . ':00';

            $stmt = $conn->prepare(
                "INSERT INTO loans (user_id, user_type, book_id, borrow_date, return_date, status)
                 VALUES (:uid, :utype, :bid, CURDATE(), :rdate, 'pending')"
            );
            $stmt->execute([
                ':uid'   => $user_id,
                ':utype' => $user_type,
                ':bid'   => $book_id,
                ':rdate' => $return_datetime,
            ]);

            // 4. Deduct stock
            $conn->prepare("UPDATE books SET stock = stock - 1 WHERE id = :id")->execute([':id' => $book_id]);

            echo json_encode(['success' => true, 'message' => 'Loan request submitted']);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
        }
        break;

    // ----------------------------------------------------------------
    // GET MY ACTIVE LOANS
    // ----------------------------------------------------------------
    case 'get_my_loans':
        try {
            $stmt = $conn->prepare(
                "SELECT l.*, b.title, b.category, b.description, b.cover_image
                 FROM loans l
                 JOIN books b ON l.book_id = b.id
                 WHERE l.user_id = :uid AND l.user_type = :utype
                   AND l.status IN ('pending','borrowed','pending_return')
                 ORDER BY l.borrow_date DESC"
            );
            $stmt->execute([':uid' => $user_id, ':utype' => $user_type]);
            $loans = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode(['success' => true, 'loans' => $loans]);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Database error']);
        }
        break;

    // ----------------------------------------------------------------
    // CANCEL A PENDING LOAN
    // ----------------------------------------------------------------
    case 'cancel_loan':
        $loan_id = intval($_POST['loan_id'] ?? 0);
        if ($loan_id <= 0) {
            echo json_encode(['success' => false, 'message' => 'Invalid loan ID']);
            exit();
        }
        try {
            $stmt = $conn->prepare(
                "SELECT book_id FROM loans WHERE id = :id AND user_id = :uid AND user_type = :utype AND status = 'pending'"
            );
            $stmt->execute([':id' => $loan_id, ':uid' => $user_id, ':utype' => $user_type]);
            $loan = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$loan) {
                echo json_encode(['success' => false, 'message' => 'Cannot cancel this request']);
                exit();
            }

            $conn->prepare("DELETE FROM loans WHERE id = :id")->execute([':id' => $loan_id]);
            $conn->prepare("UPDATE books SET stock = stock + 1 WHERE id = :id")->execute([':id' => $loan['book_id']]);

            echo json_encode(['success' => true, 'message' => 'Request cancelled']);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Database error']);
        }
        break;

    // ----------------------------------------------------------------
    // REQUEST BOOK RETURN
    // ----------------------------------------------------------------
    case 'return_book':
        $loan_id = intval($_POST['loan_id'] ?? 0);
        if ($loan_id <= 0) {
            echo json_encode(['success' => false, 'message' => 'Invalid loan ID']);
            exit();
        }
        try {
            $stmt = $conn->prepare(
                "SELECT book_id, status FROM loans WHERE id = :id AND user_id = :uid AND user_type = :utype"
            );
            $stmt->execute([':id' => $loan_id, ':uid' => $user_id, ':utype' => $user_type]);
            $loan = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$loan) {
                echo json_encode(['success' => false, 'message' => 'Peminjaman tidak ditemukan']);
                exit();
            }
            if ($loan['status'] === 'pending_return') {
                echo json_encode(['success' => false, 'message' => 'Request pengembalian sudah dikirim, menunggu konfirmasi admin']);
                exit();
            }
            if ($loan['status'] !== 'borrowed') {
                echo json_encode(['success' => false, 'message' => 'Buku tidak dalam status dipinjam']);
                exit();
            }

            $conn->prepare("UPDATE loans SET status = 'pending_return' WHERE id = :id")->execute([':id' => $loan_id]);
            echo json_encode(['success' => true, 'message' => 'Request pengembalian berhasil dikirim. Tunggu konfirmasi admin.']);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Database error']);
        }
        break;

    // ----------------------------------------------------------------
    // CANCEL A PENDING RETURN
    // ----------------------------------------------------------------
    case 'cancel_return':
        $loan_id = intval($_POST['loan_id'] ?? 0);
        if ($loan_id <= 0) {
            echo json_encode(['success' => false, 'message' => 'Invalid loan ID']);
            exit();
        }
        try {
            $stmt = $conn->prepare(
                "UPDATE loans SET status = 'borrowed' WHERE id = :id AND user_id = :uid AND user_type = :utype AND status = 'pending_return'"
            );
            $stmt->execute([':id' => $loan_id, ':uid' => $user_id, ':utype' => $user_type]);

            if ($stmt->rowCount() > 0) {
                echo json_encode(['success' => true, 'message' => 'Pengajuan pengembalian dibatalkan. Status kembali "Dipinjam".']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Gagal membatalkan pengajuan.']);
            }
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Database error']);
        }
        break;

    // ----------------------------------------------------------------
    // GET LOAN HISTORY
    // ----------------------------------------------------------------
    case 'get_history':
        try {
            $stmt = $conn->prepare(
                "SELECT l.*, b.title, b.cover_image
                 FROM loans l
                 JOIN books b ON l.book_id = b.id
                 WHERE l.user_id = :uid AND l.user_type = :utype
                 ORDER BY l.borrow_date DESC"
            );
            $stmt->execute([':uid' => $user_id, ':utype' => $user_type]);
            $history = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode(['success' => true, 'history' => $history]);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Database error']);
        }
        break;

    // ----------------------------------------------------------------
    // GET WARNINGS
    // ----------------------------------------------------------------
    case 'get_warnings':
        try {
            $stmt = $conn->prepare(
                "SELECT w.*, b.title as book_title, l.return_date
                 FROM warnings w
                 JOIN loans l ON w.loan_id = l.id
                 JOIN books b ON l.book_id = b.id
                 WHERE w.user_id = :uid AND w.is_read = 0
                 ORDER BY w.created_at DESC"
            );
            $stmt->execute([':uid' => $user_id]);
            $warnings = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode(['success' => true, 'warnings' => $warnings, 'count' => count($warnings)]);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
        }
        break;

    // ----------------------------------------------------------------
    // GET POPULAR BOOKS
    // ----------------------------------------------------------------
    case 'get_popular_books':
        try {
            $stmt = $conn->query(
                "SELECT b.*, COUNT(l.id) as borrow_count
                 FROM books b
                 LEFT JOIN loans l ON b.id = l.book_id AND l.status != 'rejected'
                 GROUP BY b.id
                 ORDER BY borrow_count DESC, b.title ASC
                 LIMIT 10"
            );
            $books = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode(['success' => true, 'books' => $books]);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Database error']);
        }
        break;

    // ----------------------------------------------------------------
    // DISMISS WARNING
    // ----------------------------------------------------------------
    case 'dismiss_warning':
        $warning_id = intval($_POST['warning_id'] ?? 0);
        if ($warning_id <= 0) {
            echo json_encode(['success' => false, 'message' => 'Invalid warning ID']);
            exit();
        }
        try {
            $stmt = $conn->prepare("UPDATE warnings SET is_read = 1 WHERE id = :id AND user_id = :uid");
            $stmt->execute([':id' => $warning_id, ':uid' => $user_id]);
            echo json_encode(['success' => true, 'message' => 'Warning dismissed']);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Database error']);
        }
        break;

    // ----------------------------------------------------------------
    // DEFAULT
    // ----------------------------------------------------------------
    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
}
