<?php
session_start();
require_once '../config/database.php';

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

// Fetch Books
$stmt = $conn->query("SELECT * FROM books ORDER BY created_at DESC");
$books = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Buku - Perpustakaan SMP PGRI 3</title>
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
        .hide-scrollbar::-webkit-scrollbar {
            display: none;
        }
        .hide-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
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
    <main class="flex-1 mt-20 p-4 sm:p-8 max-w-7xl mx-auto w-full">
        <!-- Bagian Atas -->
        <header class="bg-white rounded-2xl border border-gray-200 px-6 py-6 mb-8 flex flex-col md:flex-row items-center justify-between shadow-sm">
            <div class="mb-4 md:mb-0 text-center md:text-left">
                <h2 class="text-2xl font-bold text-gray-800 tracking-tight">Katalog Buku</h2>
                <p class="text-sm text-gray-500 font-medium mt-1">Jelajahi koleksi perpustakaan sebagai tamu</p>
            </div>
            <div class="flex items-center gap-3 w-full md:w-auto">
                <div class="relative group w-full md:w-auto">
                    <span class="material-symbols-outlined absolute left-3 top-2.5 text-gray-400 group-focus-within:text-blue-500 transition-colors">search</span>
                    <input type="text" id="searchInput" placeholder="Cari judul..."
                        class="pl-10 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm w-full md:w-64 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all placeholder-gray-400 text-gray-700"
                        onkeyup="filterBooks()">
                </div>
            </div>
        </header>

        <!-- Books Grid -->
        <?php if (empty($books)): ?>
            <div class="bg-white rounded-2xl border border-gray-200 flex flex-col items-center justify-center py-20 text-center shadow-sm">
                <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mb-6 text-gray-400">
                    <span class="material-symbols-outlined text-5xl">inventory_2</span>
                </div>
                <h3 class="text-xl font-bold text-gray-800">Katalog Kosong</h3>
                <p class="text-gray-500 mt-2 text-sm max-w-md mx-auto">Belum ada buku yang tersedia saat ini. Silakan cek kembali nanti.</p>
            </div>
        <?php else: ?>
            <div id="booksGrid" class="grid grid-cols-3 sm:grid-cols-4 lg:grid-cols-5 gap-3 sm:gap-6 pb-10">
                <?php foreach ($books as $book): ?>
                    <div class="book-card bg-white rounded-xl overflow-hidden hover:shadow-lg hover:-translate-y-1 transition-all duration-300 border border-gray-100 group cursor-pointer flex flex-col h-full"
                        data-title="<?php echo strtolower(htmlspecialchars($book['title'])); ?>"
                        onclick="window.location.href='guest_detailbuku.php?id=<?php echo $book['id']; ?>'">

                        <!-- Gambar Sampul -->
                        <div class="aspect-[2/3] bg-gray-100 relative overflow-hidden border-b border-gray-50">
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
                            <img src="<?php echo htmlspecialchars($coverPath); ?>"
                                class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-500"
                                onerror="this.src='../assets/default_book.png'">

                            <!-- Kategori dan Label -->
                            <div class="absolute top-2 right-2 flex flex-col gap-1 items-end">
                                <span class="px-1.5 py-0.5 sm:px-2 sm:py-1 bg-white/90 backdrop-blur-sm shadow-sm rounded-md sm:rounded-lg text-[8px] sm:text-[10px] font-bold text-gray-700 uppercase tracking-wide border border-gray-100">
                                    <?php echo htmlspecialchars($book['category'] ?: 'Umum'); ?>
                                </span>
                                <?php if ($book['stock'] <= 0): ?>
                                    <span class="px-1.5 py-0.5 sm:px-2 sm:py-1 bg-red-500/90 backdrop-blur-sm shadow-sm rounded-md sm:rounded-lg text-[8px] sm:text-[10px] font-bold text-white uppercase tracking-wide">
                                        Stok Habis
                                    </span>
                                <?php endif; ?>
                            </div>

                            <!-- Efek sorot -->
                            <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                <span class="px-4 py-2 bg-white/20 backdrop-blur-md rounded-lg text-white text-xs font-bold border border-white/30 transform translate-y-2 group-hover:translate-y-0 transition-transform">
                                    Lihat Detail
                                </span>
                            </div>
                        </div>

                        <!-- Info Bukunya -->
                        <div class="p-2.5 sm:p-4 flex flex-col flex-1">
                            <h3 class="text-xs sm:text-sm font-bold text-gray-800 line-clamp-2 mb-1 group-hover:text-blue-600 transition-colors"
                                title="<?php echo htmlspecialchars($book['title']); ?>">
                                <?php echo htmlspecialchars($book['title']); ?>
                            </h3>
                            <div class="mt-auto pt-3 border-t border-gray-50 flex items-center justify-between">
                                <span></span>
                                <?php if ($book['stock'] > 0): ?>
                                    <span class="text-[8px] sm:text-[10px] font-bold text-emerald-600 bg-emerald-50 px-1.5 sm:px-2 py-0.5 rounded-full">
                                        Tersedia: <?php echo $book['stock']; ?>
                                    </span>
                                <?php else: ?>
                                    <span class="text-[8px] sm:text-[10px] font-bold text-red-500 bg-red-50 px-1.5 sm:px-2 py-0.5 rounded-full">
                                        Kosong
                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>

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

        function filterBooks() {
            const query = document.getElementById('searchInput').value.toLowerCase();
            const cards = document.querySelectorAll('.book-card');

            cards.forEach(card => {
                const title = card.dataset.title;
                if (title.includes(query)) {
                    card.style.display = 'flex';
                } else {
                    card.style.display = 'none';
                }
            });
        }
    </script>
</body>
</html>
