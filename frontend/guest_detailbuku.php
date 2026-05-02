<?php
session_start();
require_once '../config/database.php';

$book_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($book_id <= 0) {
    header("Location: guest_dashboard.php");
    exit();
}

$stmt = $conn->prepare("SELECT * FROM books WHERE id = :id");
$stmt->execute([':id' => $book_id]);
$book = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$book) {
    header("Location: guest_dashboard.php");
    exit();
}

// Fetch Admin Contact
$adminStmt = $conn->prepare("SELECT email, phone FROM admins LIMIT 1");
$adminStmt->execute();
$admin = $adminStmt->fetch(PDO::FETCH_ASSOC);

$adminEmail = $admin['email'] ?? 'perpustakaan@pgri3.sch.id';
$adminPhone = $admin['phone'] ?? '';
$adminWaLink = '#';

if (!empty($adminPhone)) {
    if (substr($adminPhone, 0, 1) == '0') {
        $cleanPhone = '62' . substr($adminPhone, 1);
    } else {
        $cleanPhone = $adminPhone;
    }
    $adminWaLink = "https://wa.me/" . $cleanPhone;
}

// Fetch Data Stats
$studentCount = $conn->query("SELECT COUNT(*) FROM users WHERE role = 'student'")->fetchColumn();
$teacherCount = $conn->query("SELECT COUNT(*) FROM teachers")->fetchColumn();
$bookCount = $conn->query("SELECT COUNT(*) FROM books")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($book['title']); ?> - Perpustakaan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; }
        .glass-nav {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(226, 232, 240, 0.8);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        }
        .animate-popup {
            animation: popup 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        @keyframes popup {
            from { transform: scale(0.8); opacity: 0; }
            to { transform: scale(1); opacity: 1; }
        }
    </style>
</head>
<body class="flex flex-col min-h-screen">
    <!-- Navbar -->
    <nav class="fixed w-full z-50 glass-nav transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <div class="flex items-center gap-3">
                    <img src="assets/img/logo.jpeg" alt="Logo" class="w-10 h-10 rounded-full">
                    <span class="font-bold text-xl text-gray-800 hidden sm:block">Perpus PGRI 3</span>
                </div>
                
                <div class="hidden md:flex space-x-8 items-center">
                    <a href="landing.php" class="text-gray-600 hover:text-blue-600 font-medium transition-colors">Beranda</a>
                    <a href="landing.php#fitur" class="text-gray-600 hover:text-blue-600 font-medium transition-colors">Fitur</a>
                    <a href="struktur.php" class="text-gray-600 hover:text-blue-600 font-medium transition-colors">Struktur Pengurus</a>
                    
                    <a href="data.php" class="text-gray-600 hover:text-blue-600 font-medium transition-colors">Data</a>
                    
                    <!-- Kontak Dropdown -->
                    <div class="relative group">
                        <button class="text-gray-600 hover:text-blue-600 font-medium flex items-center gap-1 transition-colors">
                            Kontak <span class="material-symbols-outlined text-sm">expand_more</span>
                        </button>
                        <div class="absolute top-full left-0 mt-2 w-56 bg-white rounded-xl shadow-lg border border-gray-100 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 transform origin-top-left">
                            <div class="p-2 space-y-1">
                                <a href="<?= htmlspecialchars($adminWaLink) ?>" target="_blank" class="px-4 py-2 hover:bg-green-50 text-gray-700 hover:text-green-600 rounded-lg flex items-center gap-3 transition-colors">
                                    <span class="material-symbols-outlined text-green-500">chat</span> WhatsApp
                                </a>
                                <a href="mailto:<?= htmlspecialchars($adminEmail) ?>" class="px-4 py-2 hover:bg-blue-50 text-gray-700 hover:text-blue-600 rounded-lg flex items-center gap-3 transition-colors">
                                    <span class="material-symbols-outlined text-blue-500">mail</span> Email
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Hamburger Menu -->
                <div class="relative flex items-center gap-2">
                    <button id="menuBtn" class="p-2 bg-blue-50 text-blue-600 rounded-lg hover:bg-blue-100 transition-colors focus:outline-none">
                        <span class="material-symbols-outlined">menu</span>
                    </button>
                    <!-- Sidebar Menu -->
                    <div id="sideMenu" class="absolute top-full right-0 mt-2 w-64 bg-white rounded-2xl shadow-2xl border border-gray-100 opacity-0 invisible transition-all duration-300 transform origin-top-right scale-95">
                        
                        <div class="md:hidden p-3 border-b border-gray-100 space-y-1">
                            <a href="landing.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-colors">
                                <span class="material-symbols-outlined text-blue-500">home</span> Beranda
                            </a>
                            <a href="landing.php#fitur" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-colors">
                                <span class="material-symbols-outlined text-blue-500">star</span> Fitur
                            </a>
                            <a href="struktur.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-colors">
                                <span class="material-symbols-outlined text-blue-500">account_tree</span> Struktur Pengurus
                            </a>
                            <a href="data.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-colors">
                                <span class="material-symbols-outlined text-blue-500">bar_chart</span> Data
                            </a>
                        </div>

                        <div class="p-3 space-y-1">
                            <a href="index.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-colors">
                                <span class="material-symbols-outlined text-blue-500">login</span> Log in Akun
                            </a>
                            <a href="register.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold text-gray-700 hover:bg-green-50 hover:text-green-600 transition-colors">
                                <span class="material-symbols-outlined text-green-500">person_add</span> Daftar Akun
                            </a>
                            <div class="h-px bg-gray-100 my-2"></div>
                            <a href="guest_dashboard.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold text-gray-700 bg-amber-50 text-amber-600 transition-colors">
                                <span class="material-symbols-outlined text-amber-500">explore</span> Log in Tanpa Akun
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="flex-1 mt-20 p-4 sm:p-8 max-w-5xl mx-auto w-full">
        <!-- Header -->
        <header class="bg-white border-b border-gray-200 px-4 sm:px-8 py-4 flex items-center gap-4 rounded-t-2xl shadow-sm mb-4">
            <a href="guest_dashboard.php" class="p-2 -ml-2 text-gray-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-colors group">
                <span class="material-symbols-outlined text-xl group-hover:-translate-x-1 transition-transform">arrow_back</span>
            </a>
            <div>
                <h2 class="text-lg font-bold text-gray-800">Detail Buku</h2>
                <p class="text-xs text-gray-500">Informasi lengkap tentang koleksi ini</p>
            </div>
        </header>

        <div class="bg-white rounded-b-2xl shadow-sm border border-gray-100 overflow-hidden mb-10">
            <div class="md:flex">
                <!-- Cover Section -->
                <div class="md:w-1/3 p-4 sm:p-8 bg-gray-50 border-r border-gray-100 flex flex-col items-center justify-center">
                    <?php
                    $coverPath = 'assets/default_book.png';
                    if (!empty($book['cover_image'])) {
                        if (filter_var($book['cover_image'], FILTER_VALIDATE_URL)) {
                            $coverPath = $book['cover_image'];
                        } else {
                            $coverPath = "../assets/uploads/covers/" . $book['cover_image'];
                        }
                    }
                    ?>
                    <div class="w-48 md:w-56 shadow-xl rounded-lg overflow-hidden border border-gray-200 mb-6 bg-white relative group">
                        <img src="<?php echo htmlspecialchars($coverPath); ?>" class="w-full h-auto object-cover" onerror="this.src='../assets/default_book.png'">
                        <?php if ($book['stock'] <= 0): ?>
                            <div class="absolute inset-0 bg-black/50 flex items-center justify-center backdrop-blur-sm">
                                <span class="px-3 py-1 bg-red-500 text-white text-xs font-bold rounded shadow-lg uppercase tracking-wider">Stok Habis</span>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="flex flex-col items-center gap-2 w-full max-w-xs">
                        <div class="flex items-center justify-center gap-2 text-sm text-gray-500 font-medium">
                            <span class="material-symbols-outlined text-gray-400">inventory_2</span>
                            Stok Tersedia: <span class="<?php echo $book['stock'] > 0 ? 'text-green-600 font-bold' : 'text-red-500 font-bold'; ?>"><?php echo $book['stock']; ?></span>
                        </div>
                        <div class="h-px w-16 bg-gray-200 my-2"></div>
                        <div class="text-center">
                            <span class="text-[10px] uppercase font-bold text-gray-400 tracking-wider">KATEGORI</span>
                            <p class="text-sm font-bold text-gray-700 bg-gray-200/50 px-3 py-1 rounded-full mt-1 border border-gray-200">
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
                    </div>

                    <div class="mb-8">
                        <h3 class="text-sm font-bold text-gray-900 border-b border-gray-100 pb-2 mb-3 flex items-center gap-2">
                            <span class="material-symbols-outlined text-gray-400">description</span> Sinopsis
                        </h3>
                        <p class="text-gray-600 leading-relaxed text-sm bg-gray-50 p-4 rounded-xl border border-gray-100">
                            <?php echo nl2br(htmlspecialchars($book['description'] ?: 'Tidak ada sinopsis untuk buku ini.')); ?>
                        </p>
                    </div>

                    <div class="mt-auto">
                        <?php if ($book['stock'] > 0): ?>
                            <div class="flex items-end gap-4 mb-4">
                                <div class="flex-1">
                                    <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Durasi Peminjaman</label>
                                    <div class="relative">
                                        <select class="w-full appearance-none bg-gray-50 border border-gray-200 text-gray-700 py-3 px-4 pr-8 rounded-xl leading-tight focus:outline-none focus:bg-white focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition-all font-medium text-sm" onclick="showLoginModal()">
                                            <?php for($i=1; $i<=14; $i++): ?>
                                                <option value="<?= $i ?>" <?= $i==7 ? 'selected' : '' ?>><?= $i ?> Hari <?= $i==7 ? '(Standar)' : ($i==14 ? '(Maksimal)' : '') ?></option>
                                            <?php endfor; ?>
                                        </select>
                                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-gray-500">
                                            <span class="material-symbols-outlined">expand_more</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="flex-1">
                                    <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Jam Pengembalian</label>
                                    <div class="relative">
                                        <input type="time" value="12:00" class="w-full bg-gray-50 border border-gray-200 text-gray-700 py-3 px-4 rounded-xl leading-tight focus:outline-none focus:bg-white focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition-all font-medium text-sm" onclick="showLoginModal()">
                                    </div>
                                </div>
                                <button onclick="showLoginModal()" class="flex-[2] py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl shadow-md shadow-blue-200 transition-all flex items-center justify-center gap-2 transform hover:-translate-y-0.5">
                                    <span class="material-symbols-outlined">bookmark_add</span> Pinjam Buku Ini
                                </button>
                            </div>
                            <p class="text-xs text-gray-400 text-center flex items-center justify-center gap-1">
                                <span class="material-symbols-outlined text-[14px]">info</span> Pastikan mengembalikan buku tepat waktu.
                            </p>
                        <?php else: ?>
                            <button disabled class="w-full py-4 bg-gray-100 text-gray-400 font-bold rounded-xl cursor-not-allowed flex items-center justify-center gap-2 border border-gray-200">
                                <span class="material-symbols-outlined">block</span> Stok Habis - Tidak Dapat Dipinjam
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Login Suggestion Modal -->
    <div id="loginModal" class="fixed inset-0 z-[60] hidden items-center justify-center p-4">
        <div class="absolute inset-0 bg-black/40 backdrop-blur-sm" onclick="closeLoginModal()"></div>
        <div class="bg-white rounded-3xl shadow-2xl w-full max-w-md p-8 relative z-10 animate-popup text-center border border-gray-100">
            <div class="absolute top-4 right-4">
                <button onclick="closeLoginModal()" class="p-2 text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-full transition-colors">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>
            
            <div class="w-20 h-20 bg-blue-50 rounded-full flex items-center justify-center mx-auto mb-6 text-blue-600 border-4 border-blue-100 shadow-inner">
                <span class="material-symbols-outlined text-4xl">lock_person</span>
            </div>
            <h3 class="text-2xl font-extrabold text-gray-800 mb-3 tracking-tight">Butuh Akun</h3>
            <p class="text-gray-500 text-sm mb-8 leading-relaxed px-4">
                Untuk meminjam buku <strong>"<?php echo htmlspecialchars($book['title']); ?>"</strong>, Anda harus masuk ke akun terlebih dahulu.
            </p>

            <div class="flex flex-col gap-3">
                <a href="index.php" class="w-full py-3.5 bg-blue-600 text-white font-bold rounded-xl hover:bg-blue-700 shadow-lg shadow-blue-500/30 transition-all flex items-center justify-center gap-2 transform hover:-translate-y-0.5">
                    <span class="material-symbols-outlined text-lg">login</span> Log in Akun
                </a>
                <a href="register.php" class="w-full py-3.5 bg-green-50 text-green-700 font-bold rounded-xl hover:bg-green-100 border border-green-200 transition-all flex items-center justify-center gap-2">
                    <span class="material-symbols-outlined text-lg">person_add</span> Daftar Akun Baru
                </a>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-8 mt-auto">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <p class="text-sm text-gray-500">© 2026 Perpustakaan SMP PGRI 3. All rights reserved.</p>
        </div>
    </footer>

    <script>
        const menuBtn = document.getElementById('menuBtn');
        const sideMenu = document.getElementById('sideMenu');
        
        menuBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            const isExpanded = sideMenu.classList.contains('opacity-100');
            if (isExpanded) {
                sideMenu.classList.remove('opacity-100', 'visible', 'scale-100');
                sideMenu.classList.add('opacity-0', 'invisible', 'scale-95');
            } else {
                sideMenu.classList.add('opacity-100', 'visible', 'scale-100');
                sideMenu.classList.remove('opacity-0', 'invisible', 'scale-95');
            }
        });

        document.addEventListener('click', (e) => {
            if (!sideMenu.contains(e.target) && !menuBtn.contains(e.target)) {
                sideMenu.classList.remove('opacity-100', 'visible', 'scale-100');
                sideMenu.classList.add('opacity-0', 'invisible', 'scale-95');
            }
        });

        function showLoginModal() {
            const modal = document.getElementById('loginModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeLoginModal() {
            const modal = document.getElementById('loginModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    </script>
</body>
</html>
