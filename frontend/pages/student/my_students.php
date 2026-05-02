<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'teacher') {
    header("Location: ../../index.php");
    exit();
}
require_once '../../../config/database.php';

$teacher_id = $_SESSION['user_id'];

// Ambil data murid yang SUDAH di ACC (is_approved = 1)
$stmt = $conn->prepare("SELECT id, full_name, username, class, angkatan, gender, email, phone, avatar FROM users WHERE role = 'student' AND teacher_id = :tid AND is_approved = 1 ORDER BY angkatan DESC, class ASC, full_name ASC");
$stmt->execute([':tid' => $teacher_id]);
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Ambil riwayat peminjaman mereka
$book_history = [];
if (!empty($students)) {
    $student_ids = array_column($students, 'id');
    $inKey = str_repeat('?,', count($student_ids) - 1) . '?';
    $loan_stmt = $conn->prepare("SELECT l.*, b.title FROM loans l JOIN books b ON l.book_id = b.id WHERE l.user_id IN ($inKey) ORDER BY l.borrow_date DESC");
    $loan_stmt->execute($student_ids);
    $loans = $loan_stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach($loans as $loan) {
        $book_history[$loan['user_id']][] = $loan;
    }
}

// Kelompokkan berdasarkan angkatan
$grouped_students = [];
foreach($students as $s) {
    $angkt = empty($s['angkatan']) ? 'Tanpa Angkatan' : $s['angkatan'];
    $grouped_students[$angkt][] = $s;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Siswa Kelas Saya - SMP PGRI 3</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />
    <link rel="stylesheet" href="../../assets/css/theme.css">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; }
    </style>
</head>
<body class="text-gray-800 flex h-screen overflow-hidden">
    <?php include '../../components/sidebar_student.php'; ?>

    <main class="flex-1 flex flex-col h-screen overflow-hidden bg-gray-50/50">
        <header class="bg-white border-b border-gray-200 px-4 sm:px-8 py-4 sm:py-5 flex items-center justify-between shrink-0 shadow-sm z-10">
            <div>
                <h2 class="text-2xl font-bold text-gray-800 tracking-tight">Siswa Kelas Saya</h2>
                <p class="text-xs text-gray-500 mt-1">Kelola dan pantau aktivitas membaca anak perwalian Anda</p>
            </div>
            <div class="bg-blue-50 text-blue-600 px-4 py-2 rounded-lg text-xs font-bold border border-blue-100 shadow-sm flex items-center gap-2">
                <span class="material-symbols-outlined text-[16px]">groups</span>
                Total Murid: <?php echo count($students); ?>
            </div>
        </header>

        <div class="flex-1 overflow-y-auto p-4 sm:p-8 custom-scrollbar space-y-8">
            <?php if (empty($grouped_students)): ?>
                <div class="flex flex-col items-center justify-center py-20 text-center">
                    <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mb-6 text-gray-400 shadow-inner">
                        <span class="material-symbols-outlined text-5xl">person_off</span>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800">Belum Ada Siswa</h3>
                    <p class="text-gray-500 text-sm max-w-xs mx-auto mt-2">Anda belum memiliki siswa perwalian yang sudah di-ACC dalam kelas Anda.</p>
                </div>
            <?php else: ?>
                <?php foreach ($grouped_students as $angkatan => $murid_list): ?>
                    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
                        <!-- Judul Grup Angkatan -->
                        <div class="bg-gradient-to-r from-blue-600 to-indigo-600 px-4 sm:px-6 py-4 flex items-center justify-between">
                            <h3 class="text-lg font-bold text-white flex items-center gap-2">
                                <span class="material-symbols-outlined">school</span>
                                Angkatan: <?php echo htmlspecialchars($angkatan); ?>
                            </h3>
                            <span class="bg-white/20 text-white text-xs font-bold px-3 py-1 rounded-full backdrop-blur-sm shadow-sm ring-1 ring-white/30">
                                <?php echo count($murid_list); ?> Siswa
                            </span>
                        </div>

                        <div class="p-4 sm:p-6">
                            <div class="space-y-6">
                                <?php foreach ($murid_list as $s): ?>
                                    <div class="bg-gray-50 border border-gray-200 rounded-xl p-5 hover:bg-gray-100/80 transition-colors">
                                        <!-- Header Siswa -->
                                        <div class="flex flex-col md:flex-row gap-5 items-start">
                                            <!-- Info Dasar -->
                                            <div class="flex items-start gap-4 md:w-1/3 flex-shrink-0">
                                                <div class="w-14 h-14 rounded-full border-2 border-white shadow-md overflow-hidden bg-white flex-shrink-0">
                                                    <?php if(!empty($s['avatar'])): ?>
                                                        <img src="../../assets/uploads/avatars/<?php echo htmlspecialchars($s['avatar']); ?>" class="w-full h-full object-cover">
                                                    <?php else: ?>
                                                        <div class="w-full h-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white font-bold text-xl">
                                                            <?php echo strtoupper(substr($s['full_name'], 0, 1)); ?>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                                <div>
                                                    <h4 class="font-bold text-gray-800 text-base" title="<?php echo htmlspecialchars($s['full_name']); ?>">
                                                        <?php echo htmlspecialchars($s['full_name']); ?>
                                                    </h4>
                                                    <p class="text-xs text-gray-500 font-medium truncate flex items-center gap-1 mt-0.5">
                                                        <span class="material-symbols-outlined text-[12px] text-indigo-400">alternate_email</span>
                                                        <?php echo htmlspecialchars($s['username']); ?>
                                                    </p>
                                                    <div class="mt-2 flex gap-2">
                                                        <span class="text-[10px] bg-white border border-gray-200 text-gray-600 px-2 py-0.5 rounded-full font-semibold">Kls: <?php echo htmlspecialchars($s['class']); ?></span>
                                                        <span class="text-[10px] bg-white border border-gray-200 text-gray-600 px-2 py-0.5 rounded-full font-semibold"><?php echo htmlspecialchars($s['gender'] == 'Male' ? 'L' : 'P'); ?></span>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <!-- Informasi Kontak Singkat -->
                                            <div class="hidden lg:block md:w-1/4 border-l border-gray-200 pl-5">
                                                <p class="text-[10px] uppercase font-bold text-gray-400 mb-2">Kontak</p>
                                                <p class="text-xs text-gray-600 flex items-center gap-1 mb-1 truncate"><span class="material-symbols-outlined text-[14px] text-gray-400">mail</span> <?php echo htmlspecialchars($s['email']); ?></p>
                                                <p class="text-xs text-gray-600 flex items-center gap-1 truncate"><span class="material-symbols-outlined text-[14px] text-gray-400">call</span> <?php echo htmlspecialchars($s['phone']); ?></p>
                                            </div>

                                            <!-- Status Peminjaman -->
                                            <div class="flex-1 w-full mt-4 md:mt-0 lg:border-l border-gray-200 lg:pl-5">
                                                <p class="text-[10px] uppercase font-bold text-gray-400 mb-2">Aktivitas Pinjaman Buku</p>
                                                
                                                <?php if (empty($book_history[$s['id']])): ?>
                                                    <div class="text-xs text-gray-500 italic bg-white px-3 py-2 border border-dashed border-gray-300 rounded-lg text-center">
                                                        Belum/Tidak ada riwayat pinjam buku.
                                                    </div>
                                                <?php else: ?>
                                                    <div class="space-y-2 max-h-32 overflow-y-auto custom-scrollbar pr-2">
                                                        <?php foreach ($book_history[$s['id']] as $hist): 
                                                            $status = $hist['status'];
                                                            $st_color = 'text-gray-500';
                                                            $st_label = 'DIKEMBALIKAN';
                                                            
                                                            if($status == 'borrowed' || $status == 'pending_return') {
                                                                $st_color = 'text-blue-600 bg-blue-50 border-blue-200';
                                                                $st_label = 'DIPINJAM';
                                                                // Cek apakah telat (kembali tepat waktu atau denda)
                                                                $due_date = strtotime($hist['return_date']);
                                                                $now = time();
                                                                if($now > $due_date) {
                                                                    $st_color = 'text-red-600 bg-red-50 border-red-200';
                                                                    $st_label = 'TERLAMBAT';
                                                                }
                                                            } else if($status == 'returned') {
                                                                $st_color = 'text-green-600 bg-green-50 border-green-200';
                                                                $st_label = 'DIKEMBALIKAN';
                                                                if(!empty($hist['fine_amount']) && $hist['fine_amount'] > 0) {
                                                                    $st_label .= ' (Telat)';
                                                                    $st_color = 'text-orange-600 bg-orange-50 border-orange-200';
                                                                }
                                                            } else if($status == 'pending') {
                                                                $st_color = 'text-yellow-600 bg-yellow-50 border-yellow-200';
                                                                $st_label = 'MENUNGGU';
                                                            } else if($status == 'rejected') {
                                                                continue; // Skip history rejected
                                                            }
                                                        ?>
                                                            <div class="text-[11px] flex items-center justify-between bg-white border border-gray-200 p-2 rounded-lg">
                                                                <span class="font-semibold text-gray-700 truncate mr-2" title="<?php echo htmlspecialchars($hist['title']); ?>"><?php echo htmlspecialchars($hist['title']); ?></span>
                                                                <span class="px-2 py-0.5 rounded border <?php echo $st_color; ?> font-bold text-[9px] flex-shrink-0">
                                                                    <?php echo $st_label; ?>
                                                                </span>
                                                            </div>
                                                        <?php endforeach; ?>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </main>

    <?php include '../../components/logout_modal.php'; ?>
</body>
</html>
