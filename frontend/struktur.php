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

// Fetch Struktur Pengurus
$pengurusStmt = $conn->query("SELECT * FROM library_structure ORDER BY created_at ASC");
$pengurusList = $pengurusStmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struktur Pengurus - Perpustakaan SMP PGRI 3</title>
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
                    <a href="struktur.php" class="text-blue-600 font-bold relative after:absolute after:bottom-0 after:left-0 after:w-full after:h-0.5 after:bg-blue-600 transition-colors">Struktur Pengurus</a>
                    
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
                            <a href="struktur.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold text-blue-700 bg-blue-50 transition-colors">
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
                            <a href="guest_dashboard.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold text-gray-700 hover:bg-amber-50 hover:text-amber-600 transition-colors">
                                <span class="material-symbols-outlined text-amber-500">explore</span> Log in Tanpa Akun
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="flex-1 mt-20 p-4 sm:p-8 max-w-7xl mx-auto w-full flex flex-col items-center">
        
        <div class="text-center mb-12 mt-8">
            <h1 class="text-3xl md:text-4xl font-extrabold text-gray-800 mb-4">Struktur Pengurus</h1>
            <p class="text-lg text-gray-500 max-w-2xl mx-auto">
                Mengenal lebih dekat tim pengurus Perpustakaan SMP PGRI 3 yang berdedikasi melayani dengan sepenuh hati.
            </p>
        </div>

        <?php if (empty($pengurusList)): ?>
        <div class="text-center py-20 px-4 bg-white rounded-3xl shadow-sm border border-gray-100 w-full max-w-4xl">
            <div class="w-24 h-24 bg-blue-50 rounded-full flex items-center justify-center mx-auto mb-6 text-blue-600">
                <span class="material-symbols-outlined text-5xl">account_tree</span>
            </div>
            <h2 class="text-2xl font-bold text-gray-800 mb-2">Belum Ada Data Pengurus</h2>
            <p class="text-gray-500 max-w-lg mx-auto">
                Saat ini belum ada data pengurus perpustakaan yang ditambahkan.
            </p>
        </div>
        <?php else: ?>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 w-full">
            <?php foreach ($pengurusList as $p): 
                $photo = $p['photo'] ? '../uploads/pengurus/' . htmlspecialchars($p['photo']) : 'assets/img/default_avatar.png';
            ?>
            <div class="bg-white rounded-3xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 group flex flex-col">
                <div class="aspect-square bg-gray-100 overflow-hidden relative">
                    <img src="<?= $photo ?>" alt="<?= htmlspecialchars($p['name']) ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                </div>
                <div class="p-6 flex-1 flex flex-col text-center">
                    <h3 class="text-xl font-bold text-gray-800 mb-1"><?= htmlspecialchars($p['name']) ?></h3>
                    <p class="text-sm font-medium text-blue-600 mb-4"><?= htmlspecialchars($p['position']) ?></p>
                    
                    <div class="mt-auto space-y-2 text-sm text-gray-500">
                        <?php if ($p['phone']): ?>
                        <div class="flex items-center justify-center gap-2">
                            <span class="material-symbols-outlined text-[16px] text-green-500">call</span>
                            <?= htmlspecialchars($p['phone']) ?>
                        </div>
                        <?php endif; ?>
                        
                        <?php if ($p['email']): ?>
                        <div class="flex items-center justify-center gap-2 truncate">
                            <span class="material-symbols-outlined text-[16px] text-blue-500">mail</span>
                            <span class="truncate" title="<?= htmlspecialchars($p['email']) ?>"><?= htmlspecialchars($p['email']) ?></span>
                        </div>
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
    </script>
</body>
</html>
