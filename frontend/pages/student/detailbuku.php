<?php
session_start();
require_once '../../../config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../../index.php");
    exit();
}

$book_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($book_id <= 0) {
    header("Location: catalog.php");
    exit();
}

// Ambil detail bukunya dulu dari database
$stmt = $conn->prepare("SELECT * FROM books WHERE id = :id");
$stmt->execute([':id' => $book_id]);
$book = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$book) {
    header("Location: catalog.php");
    exit();
}

// Check if already requested
$checkStmt = $conn->prepare("SELECT id, status FROM loans WHERE user_id = :uid AND book_id = :bid AND status IN ('pending', 'borrowed')");
$checkStmt->execute([':uid' => $_SESSION['user_id'], ':bid' => $book_id]);
$existingLoan = $checkStmt->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($book['title']); ?> - Perpustakaan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />
    <link rel="stylesheet" href="../../assets/css/theme.css">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8fafc;
        }
    </style>
</head>

<body class="text-gray-800 flex h-screen overflow-hidden">
    <?php include '../../components/sidebar_student.php'; ?>

    <main class="flex-1 flex flex-col h-screen overflow-hidden relative bg-gray-50/50">
        <!-- Header -->
        <header class="bg-white border-b border-gray-200 px-4 sm:px-8 py-4 flex items-center gap-4 shrink-0">
            <a href="catalog.php"
                class="p-2 -ml-2 text-gray-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-colors group">
                <span
                    class="material-symbols-outlined text-xl group-hover:-translate-x-1 transition-transform">arrow_back</span>
            </a>
            <div>
                <h2 class="text-lg font-bold text-gray-800">Detail Buku</h2>
                <p class="text-xs text-gray-500">Informasi lengkap tentang koleksi ini</p>
            </div>
        </header>

        <div class="flex-1 overflow-y-auto p-4 sm:p-6 md:p-8 lg:p-10 custom-scrollbar">
            <div class="max-w-6xl mx-auto bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="md:flex">
                    <!-- Cover Section -->
                    <div
                        class="md:w-1/3 p-4 sm:p-8 bg-gray-50 border-r border-gray-100 flex flex-col items-center justify-center">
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
                        <div
                            class="w-48 md:w-56 shadow-xl rounded-lg overflow-hidden border border-gray-200 mb-6 bg-white relative group">
                            <img src="<?php echo htmlspecialchars($coverPath); ?>" class="w-full h-auto object-cover"
                                onerror="this.src='../../assets/default_book.png'">
                            <?php if ($book['stock'] <= 0): ?>
                                <div class="absolute inset-0 bg-black/50 flex items-center justify-center backdrop-blur-sm">
                                    <span
                                        class="px-3 py-1 bg-red-500 text-white text-xs font-bold rounded shadow-lg uppercase tracking-wider">Stok
                                        Habis</span>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="flex flex-col items-center gap-2 w-full max-w-xs">
                            <div class="flex items-center justify-center gap-2 text-sm text-gray-500 font-medium">
                                <span class="material-symbols-outlined text-gray-400">inventory_2</span>
                                Stok Tersedia: <span
                                    class="<?php echo $book['stock'] > 0 ? 'text-green-600 font-bold' : 'text-red-500 font-bold'; ?>"><?php echo $book['stock']; ?></span>
                            </div>
                            <div class="h-px w-16 bg-gray-200 my-2"></div>
                            <div class="text-center">
                                <span
                                    class="text-[10px] uppercase font-bold text-gray-400 tracking-wider">KATEGORI</span>
                                <p
                                    class="text-sm font-bold text-gray-700 bg-gray-200/50 px-3 py-1 rounded-full mt-1 border border-gray-200">
                                    <?php echo htmlspecialchars($book['category'] ?: 'Umum'); ?>
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Details Section -->
                    <div class="md:w-2/3 p-4 sm:p-8 md:p-10 flex flex-col">
                        <div class="mb-6">
                            <h1 class="text-3xl md:text-4xl font-bold text-gray-900 leading-tight mb-2">
                                <?php echo htmlspecialchars($book['title']); ?>
                            </h1>
                            <p class="text-lg text-gray-500 font-medium flex items-center gap-2">
                                <span class="material-symbols-outlined text-gray-400">edit_note</span>
                                
                            </p>
                        </div>

                        <!-- Removed ISBN and Penerbit -->

                        <div class="mb-8">
                            <h3
                                class="text-sm font-bold text-gray-900 border-b border-gray-100 pb-2 mb-3 flex items-center gap-2">
                                <span class="material-symbols-outlined text-gray-400">description</span> Sinopsis
                            </h3>
                            <p
                                class="text-gray-600 leading-relaxed text-sm bg-gray-50 p-4 rounded-xl border border-gray-100">
                                <?php echo nl2br(htmlspecialchars($book['description'] ?: 'Tidak ada sinopsis untuk buku ini.')); ?>
                            </p>
                        </div>

                        <div class="mt-auto">
                            <?php if ($existingLoan): ?>
                                <div
                                    class="p-4 bg-amber-50 border border-amber-100 rounded-xl flex items-center gap-4 mb-4">
                                    <div
                                        class="w-10 h-10 rounded-full bg-amber-100 flex items-center justify-center text-amber-600 shrink-0">
                                        <span
                                            class="material-symbols-outlined"><?php echo $existingLoan['status'] == 'pending' ? 'hourglass_top' : 'bookmark_added'; ?></span>
                                    </div>
                                    <div>
                                        <h4 class="font-bold text-amber-800">
                                            <?php echo $existingLoan['status'] == 'pending' ? 'Menunggu Persetujuan' : 'Sedang Dipinjam'; ?>
                                        </h4>
                                        <p class="text-xs text-amber-600">Anda sudah mengajukan peminjaman untuk buku ini.
                                        </p>
                                    </div>
                                </div>
                                <a href="borrowbook.php"
                                    class="w-full py-3 bg-white border border-gray-200 text-gray-700 font-bold rounded-xl hover:bg-gray-50 transition-all flex items-center justify-center gap-2 shadow-sm">
                                    <span class="material-symbols-outlined">folder_open</span> Cek Peminjaman Saya
                                </a>
                            <?php elseif ($book['stock'] > 0): ?>
                                <div class="grid grid-cols-2 gap-3 mb-4">
                                    <div class="flex flex-col">
                                        <label class="block text-[10px] sm:text-xs font-bold text-gray-500 uppercase mb-1.5">Durasi
                                            Pinjam</label>
                                        <div class="relative">
                                            <select id="loanDuration"
                                                class="w-full appearance-none bg-gray-50 border border-gray-200 text-gray-700 py-2 sm:py-3 px-3 pr-8 rounded-lg sm:rounded-xl focus:outline-none focus:bg-white focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition-all font-medium text-xs sm:text-sm">
                                                <?php for($i=1; $i<=14; $i++): ?>
                                                    <option value="<?= $i ?>" <?= $i==7 ? 'selected' : '' ?>><?= $i ?> Hari</option>
                                                <?php endfor; ?>
                                            </select>
                                            <div
                                                class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 sm:px-4 text-gray-500">
                                                <span class="material-symbols-outlined text-sm sm:text-base">expand_more</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex flex-col">
                                        <label class="block text-[10px] sm:text-xs font-bold text-gray-500 uppercase mb-1.5">Jam Kembali</label>
                                        <div class="relative">
                                            <input type="time" id="returnTime" value="12:00" required
                                                class="w-full bg-gray-50 border border-gray-200 text-gray-700 py-2 sm:py-3 px-3 rounded-lg sm:rounded-xl focus:outline-none focus:bg-white focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition-all font-medium text-xs sm:text-sm">
                                        </div>
                                    </div>
                                </div>
                                <button onclick="confirmBorrow(<?php echo $book['id']; ?>)"
                                    class="w-full py-3.5 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl shadow-md shadow-blue-200 transition-all flex items-center justify-center gap-2 transform hover:-translate-y-0.5 mb-4">
                                    <span class="material-symbols-outlined">bookmark_add</span> Pinjam Buku Ini
                                </button>
                                <p class="text-xs text-gray-400 text-center flex items-center justify-center gap-1">
                                    <span class="material-symbols-outlined text-[14px]">info</span> Pastikan mengembalikan
                                    buku tepat waktu.
                                </p>
                            <?php else: ?>
                                <button disabled
                                    class="w-full py-3 bg-gray-100 text-gray-400 font-bold rounded-xl cursor-not-allowed flex items-center justify-center gap-2 border border-gray-200">
                                    <span class="material-symbols-outlined">block</span> Stok Habis - Tidak Dapat Dipinjam
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Confirmation Modal -->
    <div id="confirmModal" class="fixed inset-0 z-50 hidden items-center justify-center p-4">
        <div class="absolute inset-0 bg-black/40 backdrop-blur-sm" onclick="closeModals()"></div>
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-sm p-6 relative z-10 animate-popup">
            <div class="w-16 h-16 bg-blue-50 rounded-full flex items-center justify-center mx-auto mb-4 text-blue-600">
                <span class="material-symbols-outlined text-3xl">help</span>
            </div>
            <h3 class="text-xl font-bold text-center text-gray-800 mb-2">Konfirmasi Peminjaman</h3>
            <p class="text-center text-gray-500 text-sm mb-6">Ajukan peminjaman buku ini? Permintaan Anda akan dikirim
                ke admin.</p>

            <div class="bg-gray-50 rounded-xl p-4 mb-6 border border-gray-100">
                <p class="font-bold text-gray-800 text-sm line-clamp-1 mb-1">
                    <?php echo htmlspecialchars($book['title']); ?>
                </p>
                <p id="modalDurationText" class="text-xs text-gray-500">Durasi: 7 Hari</p>
            </div>

            <div class="flex gap-3">
                <button onclick="closeModals()"
                    class="flex-1 py-2.5 bg-gray-100 text-gray-700 font-bold rounded-xl hover:bg-gray-200 transition-colors">Batal</button>
                <button onclick="submitLoan()"
                    class="flex-1 py-2.5 bg-blue-600 text-white font-bold rounded-xl hover:bg-blue-700 shadow-lg shadow-blue-500/30 transition-colors">Ya,
                    Pinjam</button>
            </div>
        </div>
    </div>

    <!-- Feedback Modal -->
    <div id="feedbackModal" class="fixed inset-0 z-[60] hidden items-center justify-center p-4">
        <div class="absolute inset-0 bg-black/40 backdrop-blur-sm"></div>
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-sm p-6 relative z-10 animate-popup text-center">
            <div id="feedbackIcon"
                class="w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4 text-white shadow-lg"></div>
            <h3 id="feedbackTitle" class="text-xl font-bold text-gray-800 mb-2"></h3>
            <p id="feedbackMessage" class="text-gray-500 text-sm mb-6"></p>

            <button onclick="handleFeedbackClose()"
                class="w-full py-2.5 bg-gray-100 text-gray-800 font-bold rounded-xl hover:bg-gray-200 transition-colors">Tutup</button>
        </div>
    </div>

    <script>
        let currentBookId = null;

        function confirmBorrow(id) {
            currentBookId = id;
            const days = document.getElementById('loanDuration').value;
            const time = document.getElementById('returnTime').value;
            document.getElementById('modalDurationText').innerText = `Durasi: ${days} Hari, Jam: ${time}`;

            const modal = document.getElementById('confirmModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeModals() {
            document.getElementById('confirmModal').classList.add('hidden');
            document.getElementById('confirmModal').classList.remove('flex');
            document.getElementById('feedbackModal').classList.add('hidden');
            document.getElementById('feedbackModal').classList.remove('flex');
        }

        function submitLoan() {
            if (!currentBookId) return;
            const days = document.getElementById('loanDuration').value;
            const time = document.getElementById('returnTime').value;

            const fd = new FormData();
            fd.append('action', 'borrow_book');
            fd.append('book_id', currentBookId);
            fd.append('duration', days);
            fd.append('return_time', time);

            fetch('../../../backend/api/api_user.php', { method: 'POST', body: fd })
                .then(r => r.json())
                .then(data => {
                    closeModals();
                    showFeedback(data.success, data.message);
                })
                .catch(() => {
                    closeModals();
                    showFeedback(false, "Terjadi kesalahan jaringan.");
                });
        }

        function showFeedback(success, msg) {
            const modal = document.getElementById('feedbackModal');
            const icon = document.getElementById('feedbackIcon');
            const title = document.getElementById('feedbackTitle');
            const message = document.getElementById('feedbackMessage');

            modal.classList.remove('hidden');
            modal.classList.add('flex');

            if (success) {
                icon.className = "w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4 bg-green-500 text-white shadow-green-200";
                icon.innerHTML = '<span class="material-symbols-outlined text-3xl">check_circle</span>';
                title.innerText = "Berhasil";
                message.innerText = msg;
                // Redirect on close
                document.querySelector('#feedbackModal button').onclick = () => window.location.href = 'borrowbook.php';
            } else {
                icon.className = "w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4 bg-red-500 text-white shadow-red-200";
                icon.innerHTML = '<span class="material-symbols-outlined text-3xl">error</span>';
                title.innerText = "Gagal";
                message.innerText = msg;
                // Just close
                document.querySelector('#feedbackModal button').onclick = closeModals;
            }
        }

        function handleFeedbackClose() {
            closeModals();
        }
    </script>
    <?php include '../../components/logout_modal.php'; ?>
</body>

</html>