<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../../index.php");
    exit();
}
require_once '../../../config/database.php';

// Ngambil jumlah data benerannya
$borrowedCount = $conn->prepare("SELECT COUNT(*) FROM loans WHERE user_id = :uid AND status = 'borrowed'");
$borrowedCount->execute([':uid' => $_SESSION['user_id']]);
$myBorrowed = $borrowedCount->fetchColumn();

$pendingCount = $conn->prepare("SELECT COUNT(*) FROM loans WHERE user_id = :uid AND status = 'pending'");
$pendingCount->execute([':uid' => $_SESSION['user_id']]);
$myPending = $pendingCount->fetchColumn();

// Ngambil buku-buku baru nih
$allBooksStmt = $conn->query("SELECT * FROM books ORDER BY created_at DESC"); $recentBooks = $allBooksStmt->fetchAll(PDO::FETCH_ASSOC);
$categories = array_unique(array_filter(array_column($recentBooks, "category")));

// Ngecek ada peringatan ngga
$warningCountStmt = $conn->prepare("SELECT COUNT(*) FROM warnings WHERE user_id = :uid AND is_read = 0");
$warningCountStmt->execute([':uid' => $_SESSION['user_id']]);
$warningCount = $warningCountStmt->fetchColumn();

// Ngambil peringatan yang masih ada
$warningsStmt = $conn->prepare("SELECT w.*, b.title as book_title, l.return_date 
                                FROM warnings w 
                                JOIN loans l ON w.loan_id = l.id 
                                JOIN books b ON l.book_id = b.id 
                                WHERE w.user_id = :uid AND w.is_read = 0 
                                ORDER BY w.created_at DESC");
$warningsStmt->execute([':uid' => $_SESSION['user_id']]);
$warnings = $warningsStmt->fetchAll(PDO::FETCH_ASSOC);
// Dapetin kontak adminnya
$adminStmt = $conn->prepare("SELECT email, phone FROM admins LIMIT 1");
$adminStmt->execute();
$admin = $adminStmt->fetch(PDO::FETCH_ASSOC);

$adminEmail = $admin['email'] ?? 'perpustakaan@pgri3.sch.id';
$adminPhone = $admin['phone'] ?? ''; // Default empty
$adminWaLink = '#';

if (!empty($adminPhone)) {
    // Biar nomer WA nya keformat bener dari 08 jadi 628
    if (substr($adminPhone, 0, 1) == '0') {
        $cleanPhone = '62' . substr($adminPhone, 1);
    } else {
        $cleanPhone = $adminPhone;
    }
    $adminWaLink = "https://wa.me/" . $cleanPhone . "?text=" . urlencode("Halo Admin Perpustakaan, saya " . $_SESSION['user_name'] . " (NISN: " . $_SESSION['identifier'] . ") ingin bertanya...");
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda - Perpustakaan SMP PGRI 3</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 50%, #f0fdf4 100%);
        }
    </style>
</head>

<body class="min-h-screen flex">
    <?php include '../../components/sidebar_student.php'; ?>

    <main class="flex-1 flex flex-col h-screen overflow-hidden">
        <!-- Bagian atas halamannya -->
        <header class="bg-white border-b border-gray-200 px-4 sm:px-8 py-3 sm:py-5 flex items-center justify-between">
            <div>
                <h2 class="text-lg sm:text-2xl font-bold text-gray-800">Selamat Datang!</h2>
                <p class="text-xs sm:text-sm text-gray-500 mt-0.5">Halo, <?php echo htmlspecialchars($_SESSION['user_name']); ?> 👋
                </p>
            </div>
            <div class="flex items-center gap-3">
                <div class="bg-blue-50 text-blue-600 px-3 sm:px-4 py-1.5 sm:py-2 rounded-xl text-xs sm:text-sm font-medium flex items-center gap-1 sm:gap-2">
                    <span class="material-symbols-outlined text-base sm:text-lg">calendar_today</span>
                    <span class="hidden sm:inline"><?php echo date('d M Y'); ?></span>
                    <span class="sm:hidden"><?php echo date('d/m'); ?></span>
                </div>
            </div>
        </header>

        <div class="flex-1 overflow-y-auto p-3 sm:p-8">
            <!-- Bagian jumlah jumlahannya -->
            <div class="grid grid-cols-3 gap-2 sm:gap-6 mb-6 sm:mb-10">
                <div
                    class="bg-white p-3 sm:p-6 rounded-xl sm:rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition-shadow border-l-4 border-l-blue-500">
                    <div class="flex items-center justify-between mb-2 sm:mb-3">
                        <div class="w-8 h-8 sm:w-12 sm:h-12 bg-blue-100 rounded-lg sm:rounded-xl flex items-center justify-center">
                            <span class="material-symbols-outlined text-base sm:text-2xl text-blue-600">auto_stories</span>
                        </div>
                        <span class="hidden sm:inline text-xs font-semibold text-blue-600 bg-blue-50 px-2 py-1 rounded-full">Aktif</span>
                    </div>
                    <p class="text-[10px] sm:text-sm font-medium text-gray-500 mb-0.5 sm:mb-1 leading-tight">Buku Dipinjam</p>
                    <h3 class="text-xl sm:text-3xl font-bold text-gray-800"><?php echo $myBorrowed; ?></h3>
                </div>
                <div
                    class="bg-white p-3 sm:p-6 rounded-xl sm:rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition-shadow border-l-4 border-l-amber-500">
                    <div class="flex items-center justify-between mb-2 sm:mb-3">
                        <div class="w-8 h-8 sm:w-12 sm:h-12 bg-amber-100 rounded-lg sm:rounded-xl flex items-center justify-center">
                            <span class="material-symbols-outlined text-base sm:text-2xl text-amber-600">hourglass_top</span>
                        </div>
                        <span class="hidden sm:inline text-xs font-semibold text-amber-600 bg-amber-50 px-2 py-1 rounded-full">Menunggu</span>
                    </div>
                    <p class="text-[10px] sm:text-sm font-medium text-gray-500 mb-0.5 sm:mb-1 leading-tight">Menunggu Persetujuan</p>
                    <h3 class="text-xl sm:text-3xl font-bold text-gray-800"><?php echo $myPending; ?></h3>
                </div>
                <div
                    class="bg-white p-3 sm:p-6 rounded-xl sm:rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition-shadow border-l-4 border-l-green-500">
                    <div class="flex items-center justify-between mb-2 sm:mb-3">
                        <div class="w-8 h-8 sm:w-12 sm:h-12 bg-green-100 rounded-lg sm:rounded-xl flex items-center justify-center">
                            <span class="material-symbols-outlined text-base sm:text-2xl text-green-600">library_books</span>
                        </div>
                        <span class="hidden sm:inline text-xs font-semibold text-green-600 bg-green-50 px-2 py-1 rounded-full">Tersedia</span>
                    </div>
                    <p class="text-[10px] sm:text-sm font-medium text-gray-500 mb-0.5 sm:mb-1 leading-tight">Koleksi Buku</p>
                    <h3 class="text-xl sm:text-3xl font-bold text-gray-800"><?php echo count($recentBooks); ?>+</h3>
                </div>
            </div>

            <!-- Bagian pemberitahuan penting -->
            <?php if (!empty($warnings)): ?>
                <div class="mb-10">
                    <div class="flex items-center gap-2 mb-4">
                        <span class="material-symbols-outlined text-red-500">notifications_active</span>
                        <h3 class="text-xl font-bold text-gray-800">Pemberitahuan Penting</h3>
                    </div>
                    <div class="space-y-4">
                        <?php foreach ($warnings as $warning): ?>
                            <div id="warning-<?php echo $warning['id']; ?>"
                                class="bg-red-50 border border-red-200 border-l-4 border-l-red-500 p-5 rounded-xl relative">
                                <div class="flex items-start justify-between gap-4">
                                    <div class="flex items-start gap-4">
                                        <div
                                            class="w-10 h-10 rounded-full bg-red-100 flex items-center justify-center flex-shrink-0">
                                            <span class="material-symbols-outlined text-red-500">warning</span>
                                        </div>
                                        <div>
                                            <h4 class="font-bold text-gray-800 mb-1">Segera Kembalikan Buku</h4>
                                            <p class="text-gray-600 text-sm mb-3">
                                                <?php echo htmlspecialchars($warning['message']); ?>
                                            </p>
                                            <div class="flex flex-wrap gap-3 text-xs">
                                                <span
                                                    class="flex items-center gap-1 bg-white px-3 py-1.5 rounded-lg border border-red-100 text-gray-700">
                                                    <span
                                                        class="material-symbols-outlined text-sm text-red-500">menu_book</span>
                                                    <?php echo htmlspecialchars($warning['book_title']); ?>
                                                </span>
                                                <span
                                                    class="flex items-center gap-1 bg-white px-3 py-1.5 rounded-lg border border-red-100 text-gray-700">
                                                    <span class="material-symbols-outlined text-sm text-red-500">event</span>
                                                    Batas: <?php echo htmlspecialchars($warning['return_date']); ?>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    <button onclick="dismissWarning(<?php echo $warning['id']; ?>)"
                                        class="p-2 text-gray-400 hover:text-gray-600 hover:bg-white rounded-lg transition-colors"
                                        title="Tandai sudah dibaca">
                                        <span class="material-symbols-outlined">close</span>
                                    </button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Bagian Denda Buku Hilang -->
            <?php if (!empty($fines)): ?>
                <div class="mb-10">
                    <div class="flex items-center gap-2 mb-4">
                        <span class="material-symbols-outlined text-red-500">payments</span>
                        <h3 class="text-xl font-bold text-gray-800">Denda Buku Hilang</h3>
                    </div>
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse min-w-[600px]">
                                <thead>
                                    <tr class="bg-gray-50 border-b border-gray-100">
                                        <th class="p-4 text-sm font-semibold text-gray-600">Nama Buku</th>
                                        <th class="p-4 text-sm font-semibold text-gray-600">Tanggal Lapor</th>
                                        <th class="p-4 text-sm font-semibold text-gray-600">Nominal Denda</th>
                                        <th class="p-4 text-sm font-semibold text-gray-600">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($fines as $fine): ?>
                                        <tr class="border-b border-gray-50 hover:bg-gray-50 transition-colors">
                                            <td class="p-4 text-sm text-gray-800 font-medium whitespace-nowrap overflow-hidden text-ellipsis max-w-xs" title="<?php echo htmlspecialchars($fine['title']); ?>"><?php echo htmlspecialchars($fine['title']); ?></td>
                                            <td class="p-4 text-sm text-gray-500 whitespace-nowrap"><?php echo htmlspecialchars(date('d M Y', strtotime($fine['tgl_denda']))); ?></td>
                                            <td class="p-4 text-sm font-bold text-gray-800 whitespace-nowrap">Rp <?php echo number_format($fine['jumlah_denda'], 0, ',', '.'); ?></td>
                                            <td class="p-4 text-sm whitespace-nowrap">
                                                <?php if ($fine['status_pembayaran'] == 'Lunas'): ?>
                                                    <span class="bg-green-100 text-green-700 px-3 py-1.5 rounded-full text-xs font-semibold flex items-center gap-1 w-max">
                                                        <span class="material-symbols-outlined text-[14px]">check_circle</span> Lunas
                                                    </span>
                                                <?php else: ?>
                                                    <span class="bg-red-100 text-red-700 px-3 py-1.5 rounded-full text-xs font-semibold flex items-center gap-1 w-max">
                                                        <span class="material-symbols-outlined text-[14px]">pending</span> Belum Lunas
                                                    </span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Bagian buku buku yang lagi ngetren -->
            <div class="mb-10">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-xl font-bold text-gray-800 flex items-center gap-2">
                        <span class="material-symbols-outlined text-amber-500">local_fire_department</span> Buku Populer
                    </h2>
                </div>

                <div class="relative group">
                    <div id="popularBooksContainer"
                        class="flex gap-5 overflow-x-auto pb-4 snap-x snap-mandatory scroll-smooth">
                        <div class="w-full h-48 flex items-center justify-center text-gray-400">Memuat rekomendasi...
                        </div>
                    </div>

                    <!-- Tombol buat geser gesernya -->
                    <button onclick="scrollPopular('left')"
                        class="absolute left-0 top-1/2 -translate-y-1/2 -ml-4 w-10 h-10 rounded-full bg-white shadow-lg text-gray-600 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity z-10 hover:bg-gray-50 border border-gray-200">
                        <span class="material-symbols-outlined">chevron_left</span>
                    </button>
                    <button onclick="scrollPopular('right')"
                        class="absolute right-0 top-1/2 -translate-y-1/2 -mr-4 w-10 h-10 rounded-full bg-white shadow-lg text-gray-600 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity z-10 hover:bg-gray-50 border border-gray-200">
                        <span class="material-symbols-outlined">chevron_right</span>
                    </button>
                </div>
            </div>

            <!-- Cuplikan daftar bukunya -->
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="text-xl font-bold text-gray-800">Buku Terbaru</h3>
                    <p class="text-sm text-gray-500">Koleksi baru di perpustakaan</p>
                </div>
                <a href="catalog.php"
                    class="text-sm text-blue-600 hover:text-blue-700 font-semibold flex items-center gap-1 hover:underline">
                    Lihat Semua <span class="material-symbols-outlined text-sm">arrow_forward</span>
                </a>
            </div>

            <?php if (empty($recentBooks)): ?>
                <div class="bg-white p-8 rounded-2xl text-center border border-gray-100">
                    <span class="material-symbols-outlined text-4xl text-gray-300 mb-2">library_books</span>
                    <p class="text-gray-500">Belum ada buku tersedia. Silahkan cek kembali nanti!</p>
                </div>
            <?php else: ?>
                <div class="grid grid-cols-3 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-2 sm:gap-6 pb-10">
                    <?php foreach ($recentBooks as $book): ?>
                        <div
                            class="bg-white rounded-2xl overflow-hidden hover:-translate-y-2 transition-all duration-300 border border-gray-100 shadow-sm hover:shadow-lg group">
                            <div
                                class="h-40 bg-gradient-to-br from-gray-100 to-gray-50 relative flex items-center justify-center overflow-hidden">
                                <?php
                                $coverPath = '../../assets/default_book.png';
                                if (!empty($book['cover_image'])) {
                                    if (filter_var($book['cover_image'], FILTER_VALIDATE_URL)) {
                                        $coverPath = $book['cover_image'];
                                    } else {
                                        $coverPath = "../../assets/uploads/covers/" . $book['cover_image'];
                                    }
                                }
                                ?>
                                <img src="<?php echo htmlspecialchars($coverPath); ?>"
                                    class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500"
                                    onerror="this.src='../../assets/default_book.png'">

                                <div
                                    class="absolute top-2 right-2 z-10 px-1.5 py-0.5 sm:px-2 sm:py-1 bg-white/90 backdrop-blur rounded-md sm:rounded-full text-[8px] sm:text-[10px] font-bold text-blue-600 shadow-sm">
                                    <?php echo htmlspecialchars($book['category'] ?: 'Umum'); ?>
                                </div>


                            </div>
                            <div class="p-2.5 sm:p-4">
                                <h3 class="text-xs sm:text-sm font-bold text-gray-800 truncate mb-1">
                                    <?php echo htmlspecialchars($book['title']); ?>
                                </h3>
                                <p class="text-[10px] sm:text-xs text-gray-500 mb-2 sm:mb-3">
                                    
                                </p>
                                <a href="detailbuku.php?id=<?php echo $book['id']; ?>"
                                    class="block w-full py-1.5 sm:py-2.5 rounded-lg sm:rounded-xl bg-blue-50 hover:bg-blue-500 text-blue-600 hover:text-white transition-all text-center text-[10px] sm:text-sm font-semibold border border-blue-100 hover:border-blue-500">
                                    Lihat Detail
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <!-- Bagian buat ngehubungin administrator -->
            <div class="mb-10 mt-10">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-xl font-bold text-gray-800 flex items-center gap-2">
                        <span class="material-symbols-outlined text-blue-500">support_agent</span> Pusat Bantuan
                    </h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <a href="<?php echo htmlspecialchars($adminWaLink); ?>" target="_blank"
                        class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition-all group flex items-center gap-4">
                        <div
                            class="w-14 h-14 bg-green-50 rounded-full flex items-center justify-center group-hover:bg-green-100 transition-colors">
                            <span class="material-symbols-outlined text-3xl text-green-600">chat</span>
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-800 text-lg group-hover:text-green-600 transition-colors">
                                Hubungi via WhatsApp</h3>
                            <p class="text-sm text-gray-500">Fast response pada jam kerja</p>
                        </div>
                        <span
                            class="material-symbols-outlined ml-auto text-gray-300 group-hover:translate-x-1 transition-transform">arrow_forward_ios</span>
                    </a>

                    <a href="mailto:<?php echo htmlspecialchars($adminEmail); ?>"
                        class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition-all group flex items-center gap-4">
                        <div
                            class="w-14 h-14 bg-blue-50 rounded-full flex items-center justify-center group-hover:bg-blue-100 transition-colors">
                            <span class="material-symbols-outlined text-3xl text-blue-600">mail</span>
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-800 text-lg group-hover:text-blue-600 transition-colors">
                                Kirim Email</h3>
                            <p class="text-sm text-gray-500"><?php echo htmlspecialchars($adminEmail); ?></p>
                        </div>
                        <span
                            class="material-symbols-outlined ml-auto text-gray-300 group-hover:translate-x-1 transition-transform">arrow_forward_ios</span>
                    </a>
                </div>
            </div>
        </div>
    </main>
    <!-- Kotak pesan atau notif sistem -->
    <div id="sysNotificationModal" class="fixed inset-0 z-[110] hidden items-center justify-center p-4">
        <div class="absolute inset-0 backdrop-blur-sm bg-black/40" onclick="closeSysModals()"></div>
        <div
            class="relative z-20 w-full max-w-sm p-6 rounded-2xl bg-white border border-gray-200 shadow-2xl animate-popup flex flex-col items-center text-center">
            <div id="sysIcon" class="w-16 h-16 rounded-full flex items-center justify-center mb-4 shadow-lg">
                <span class="material-symbols-outlined text-3xl text-white">info</span>
            </div>
            <h3 class="text-xl font-bold text-gray-800 mb-2" id="sysTitle">Notifikasi</h3>
            <p class="text-gray-500 text-sm mb-6" id="sysMessage">Pesan...</p>
            <button onclick="closeSysModals()"
                class="w-full py-2.5 rounded-xl bg-blue-500 hover:bg-blue-600 text-white font-semibold transition-all">
                OK
            </button>
        </div>
    </div>

    <!-- Kotak pesan buat konfirmasi -->
    <div id="sysConfirmModal" class="fixed inset-0 z-[110] hidden items-center justify-center p-4">
        <div class="absolute inset-0 backdrop-blur-sm bg-black/40" onclick="closeSysModals()"></div>
        <div
            class="relative z-20 w-full max-w-sm p-6 rounded-2xl bg-white border border-gray-200 shadow-2xl animate-popup flex flex-col items-center text-center">
            <div
                class="w-16 h-16 rounded-full bg-gradient-to-br from-amber-400 to-orange-500 flex items-center justify-center mb-4 shadow-lg">
                <span class="material-symbols-outlined text-3xl text-white">help</span>
            </div>
            <h3 class="text-xl font-bold text-gray-800 mb-2">Konfirmasi</h3>
            <p class="text-gray-500 text-sm mb-6" id="sysConfirmMessage">Apakah Anda yakin?</p>
            <div class="flex gap-3 w-full">
                <button onclick="closeSysModals()"
                    class="flex-1 py-2.5 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold border border-gray-200 transition-all">
                    Batal
                </button>
                <button id="sysConfirmBtn"
                    class="flex-1 py-2.5 rounded-xl bg-blue-500 hover:bg-blue-600 text-white font-semibold shadow-lg transition-all">
                    Ya
                </button>
            </div>
        </div>
    </div>

    <style>
        .animate-popup {
            animation: popup 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        @keyframes popup {
            from {
                transform: scale(0.8);
                opacity: 0;
            }

            to {
                transform: scale(1);
                opacity: 1;
            }
        }
    </style>

    <script>
        // Nyalain scriptnya pas mulai
        document.addEventListener('DOMContentLoaded', () => {
            // loadBooks(); // yang ini dibikin mati dulu aja ya kak
            loadPopularBooks();
        });

        function scrollPopular(direction) {
            const container = document.getElementById('popularBooksContainer');
            const scrollAmount = 300;
            if (direction === 'left') {
                container.scrollBy({ left: -scrollAmount, behavior: 'smooth' });
            } else {
                container.scrollBy({ left: scrollAmount, behavior: 'smooth' });
            }
        }

        function loadPopularBooks() {
            fetch('../../../backend/api/api_user.php?action=get_popular_books')
                .then(res => res.json())
                .then(data => {
                    if (data.success && data.books.length > 0) {
                        const html = data.books.map((book, index) => {
                            const coverPath = (book.cover_image && (book.cover_image.startsWith('http') || book.cover_image.startsWith('https')))
                                ? book.cover_image
                                : (book.cover_image ? '../../assets/uploads/covers/' + book.cover_image : '../../assets/default_book.png');

                            return `
                            <div class="min-w-[160px] w-[160px] snap-start relative group cursor-pointer" onclick="window.location.href='detailbuku.php?id=${book.id}'">
                                <div class="absolute top-2 left-2 w-8 h-8 rounded-full bg-amber-500 text-white font-bold flex items-center justify-center shadow-lg z-10">
                                    #${index + 1}
                                </div>
                                <div class="aspect-[2/3] rounded-xl overflow-hidden mb-3 shadow-md relative border border-gray-100">
                                    <img src="${coverPath}" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500" onerror="this.src='../../assets/default_book.png'">
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity text-white flex items-end p-3">
                                        <span class="text-xs font-bold flex items-center gap-1">
                                            Lihat Detail <span class="material-symbols-outlined text-sm">arrow_forward</span>
                                        </span>
                                    </div>
                                </div>
                                <h3 class="font-bold text-gray-800 text-sm line-clamp-1 group-hover:text-blue-600 transition-colors">${book.title}</h3>
                                
                            </div>
                            `;
                        }).join('');
                        document.getElementById('popularBooksContainer').innerHTML = html;
                    } else {
                        document.getElementById('popularBooksContainer').innerHTML = '<div class="w-full py-8 text-center text-gray-400">Belum cukup data untuk rekomendasi.</div>';
                    }
                });
        }
        // Sistem buat nampilin notif sistem
        let confirmCallback = null;

        function showSysNote(msg, type = 'success') {
            const modal = document.getElementById('sysNotificationModal');
            const icon = document.getElementById('sysIcon');
            const title = document.getElementById('sysTitle');
            const msgEl = document.getElementById('sysMessage');

            msgEl.innerText = msg;
            modal.classList.remove('hidden');
            modal.classList.add('flex');

            if (type === 'success') {
                icon.className = 'w-16 h-16 rounded-full flex items-center justify-center mb-4 shadow-lg bg-gradient-to-br from-emerald-500 to-green-600 shadow-emerald-500/30';
                icon.innerHTML = '<span class="material-symbols-outlined text-3xl text-white">check_circle</span>';
                title.innerText = 'Success';
                title.className = 'text-xl font-bold text-emerald-400 mb-2';
            } else if (type === 'error') {
                icon.className = 'w-16 h-16 rounded-full flex items-center justify-center mb-4 shadow-lg bg-gradient-to-br from-red-500 to-pink-600 shadow-red-500/30';
                icon.innerHTML = '<span class="material-symbols-outlined text-3xl text-white">error</span>';
                title.innerText = 'Error';
                title.className = 'text-xl font-bold text-red-400 mb-2';
            } else {
                icon.className = 'w-16 h-16 rounded-full flex items-center justify-center mb-4 shadow-lg bg-gradient-to-br from-blue-500 to-cyan-600 shadow-blue-500/30';
                icon.innerHTML = '<span class="material-symbols-outlined text-3xl text-white">info</span>';
                title.innerText = 'Info';
                title.className = 'text-xl font-bold text-cyan-400 mb-2';
            }
        }

        function showSysConfirm(msg, callback, btnText = 'Confirm') {
            const modal = document.getElementById('sysConfirmModal');
            document.getElementById('sysConfirmMessage').innerText = msg;
            document.getElementById('sysConfirmBtn').innerText = btnText;
            confirmCallback = callback;
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        document.getElementById('sysConfirmBtn').onclick = () => {
            if (confirmCallback) confirmCallback();
            closeSysModals();
        };

        function closeSysModals() {
            document.getElementById('sysNotificationModal').classList.add('hidden');
            document.getElementById('sysNotificationModal').classList.remove('flex');
            document.getElementById('sysConfirmModal').classList.add('hidden');
            document.getElementById('sysConfirmModal').classList.remove('flex');
        }

        function dismissWarning(id) {
            showSysConfirm('Mark this warning as read?', () => {
                const formData = new FormData();
                formData.append('action', 'dismiss_warning');
                formData.append('warning_id', id);

                fetch('../../../backend/api/api_user.php', { method: 'POST', body: formData })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            const el = document.getElementById('warning-' + id);
                            el.style.opacity = '0';
                            setTimeout(() => el.remove(), 300);

                            // Ngecek kalo udah gaada peringatan lagi, bungkusnya dihapus sekalian
                            const container = el.parentElement;
                            if (container.children.length <= 1) { // 1 because we haven't removed it yet or just removed it
                                setTimeout(() => {
                                    if (container.children.length === 0) {
                                        container.parentElement.remove();
                                    }
                                }, 350);
                            }
                        } else {
                            showSysNote('Error: ' + data.message, 'error');
                        }
                    })
                    .catch(err => showSysNote('Network error', 'error'));
            });
        }
        // Sistem buat nampilin notif sistem
        function showSysNote(msg, type = 'success') {
            const note = document.getElementById('sysNote');
            const noteMsg = document.getElementById('sysNoteMessage');
            noteMsg.innerText = msg;

            // Ngatur ikonnya
            const icon = note.querySelector('.material-symbols-outlined');
            if (type === 'success') {
                icon.innerText = 'check_circle';
                note.className = 'fixed top-4 right-4 z-[100] bg-[#0f172a] border border-emerald-500/30 text-emerald-400 px-6 py-4 rounded-xl shadow-2xl flex items-center gap-3 animate-slide-in';
            } else {
                icon.innerText = 'error';
                note.className = 'fixed top-4 right-4 z-[100] bg-[#0f172a] border border-red-500/30 text-red-400 px-6 py-4 rounded-xl shadow-2xl flex items-center gap-3 animate-slide-in';
            }

            note.classList.remove('hidden');
            setTimeout(() => {
                note.classList.add('hidden');
            }, 3000);
        }
    </script>
    <?php include '../../components/logout_modal.php'; ?>
    <script>
        function filterDashboardBooks() {
            var search = document.getElementById('dashSearch').value.toLowerCase();
            var category = document.getElementById('dashCategory').value;
            var cards = document.querySelectorAll('.dash-book-card');

            cards.forEach(function(card) {
                var title = card.getAttribute('data-title');
                var cat = card.getAttribute('data-category');
                var matchSearch = title.includes(search);
                var matchCat = category === "" || cat === category;

                if (matchSearch && matchCat) {
                    card.style.display = "block";
                } else {
                    card.style.display = "none";
                }
            });
        }
    </script>
</body>

</html>
