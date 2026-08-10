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

// Fetch Struktur Pengurus
$pengurusStmt = $conn->query("SELECT * FROM library_structure ORDER BY created_at ASC");
$pengurusList = $pengurusStmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch Teachers
$teacherStmt = $conn->query("SELECT * FROM teachers ORDER BY created_at ASC");
$teachersList = $teacherStmt->fetchAll(PDO::FETCH_ASSOC);

// Process hierarchical data for pengurus
$kepalaSekolah = null;
$kepalaPerpus = null;
$staffList = [];

if (count($pengurusList) > 0) {
    // Assuming first is Kepala Sekolah/Top Level (or based on position)
    // Actually the mock has: 1. Kepala Sekolah, 2. Kepala Perpustakaan, 3. Staff.
    // In db, we have: Nur Cyntia Aini (pengurus perpustakaan), Wida Agustin (Kepala Perpustakaan).
    // Let's try to map by position name if possible, or just sequential.
    foreach ($pengurusList as $p) {
        $pos = strtolower($p['position']);
        if (strpos($pos, 'kepala sekolah') !== false) {
            $kepalaSekolah = $p;
        } elseif (strpos($pos, 'kepala perpus') !== false) {
            $kepalaPerpus = $p;
        } else {
            $staffList[] = $p;
        }
    }
    
    // Fallback if no specific positions found
    if (!$kepalaSekolah && count($pengurusList) > 0 && !$kepalaPerpus) {
        $kepalaPerpus = array_shift($pengurusList);
        $staffList = $pengurusList;
    }
    
    // If only Wida and Cyntia
    if (!$kepalaSekolah && $kepalaPerpus) {
        // Just use Kepala Perpus and Staff
        // Cyntia is already in staffList
    }
}
?>
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struktur Pengurus - Perpustakaan SMP PGRI 3</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; overflow-x: hidden; }
        
        .tree-line::after {
            content: '';
            position: absolute;
            top: 100%;
            left: 50%;
            width: 2px;
            height: 30px;
            background-color: #cbd5e1;
            transform: translateX(-50%);
        }
        
        .tree-branch-container {
            position: relative;
        }
        
        .tree-branch-container::before {
            content: '';
            position: absolute;
            top: -30px;
            left: 50%;
            width: 2px;
            height: 30px;
            background-color: #cbd5e1;
            transform: translateX(-50%);
        }
        
        .tree-branch-horizontal::before {
            content: '';
            position: absolute;
            top: -30px;
            left: 20%;
            right: 20%;
            height: 2px;
            background-color: #cbd5e1;
        }
        
        @media (min-width: 768px) {
            .tree-branch-horizontal::before {
                left: calc(50% / var(--cards-count, 1) / 2);
                right: calc(50% / var(--cards-count, 1) / 2);
            }
        }
    </style>
</head>
<body class="bg-slate-50 flex flex-col min-h-screen text-slate-800">
    
    <!-- Navbar Header (Matches landing.php) -->
    <header class="fixed top-0 left-0 w-full z-50 bg-white/95 backdrop-blur-md border-b border-slate-100 shadow-sm transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16 md:h-20">
                
                <!-- Logo & Brand Name -->
                <a href="landing.php" class="flex items-center gap-3">
                    <img src="assets/img/logo.jpeg" alt="Logo SMP PGRI 3" class="w-9 h-9 object-cover rounded-lg shadow-sm">
                    <span class="font-extrabold text-xl tracking-tight text-blue-700">SMP PGRI 3</span>
                </a>

                <!-- Desktop Navigation Links -->
                <nav class="hidden md:flex items-center space-x-8 text-sm font-medium">
                    <a href="landing.php" class="text-gray-600 hover:text-blue-600 transition-colors py-2">Beranda</a>
                    <a href="landing.php#fitur" class="text-gray-600 hover:text-blue-600 transition-colors py-2">Fitur</a>
                    <a href="struktur.php" class="text-blue-600 font-semibold relative py-2 border-b-2 border-blue-600 transition-colors">Struktur Pengurus</a>
                    <a href="data.php" class="text-gray-600 hover:text-blue-600 transition-colors py-2">Data</a>
                    
                    <!-- Kontak Dropdown -->
                    <div class="relative group">
                        <button class="text-gray-600 hover:text-blue-600 transition-colors flex items-center gap-1 py-2">
                            Kontak <span class="material-symbols-outlined text-base">expand_more</span>
                        </button>
                        <div class="absolute top-full left-0 mt-1 w-52 bg-white rounded-xl shadow-lg border border-slate-100 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 transform origin-top-left scale-95 group-hover:scale-100 p-2 z-50">
                            <a href="<?= htmlspecialchars($adminWaLink) ?>" target="_blank" class="px-4 py-2.5 hover:bg-green-50 text-gray-700 hover:text-green-600 rounded-lg flex items-center gap-3 transition-colors text-xs font-semibold">
                                <span class="material-symbols-outlined text-green-500 text-lg">chat</span> WhatsApp Admin
                            </a>
                            <a href="mailto:<?= htmlspecialchars($adminEmail) ?>" class="px-4 py-2.5 hover:bg-blue-50 text-gray-700 hover:text-blue-600 rounded-lg flex items-center gap-3 transition-colors text-xs font-semibold">
                                <span class="material-symbols-outlined text-blue-500 text-lg">mail</span> Email Admin
                            </a>
                        </div>
                    </div>
                </nav>

                <!-- Action Buttons (Right) -->
                <div class="hidden md:flex items-center gap-3">
                    <a href="index.php" class="px-4 py-2 text-sm font-medium text-blue-600 border border-blue-600 rounded-md hover:bg-blue-50 transition-colors">
                        Masuk ke Akun
                    </a>
                    <a href="guest_dashboard.php" class="px-4 py-2 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 rounded-md shadow-sm transition-colors">
                        Lihat Koleksi Buku
                    </a>
                </div>

                <!-- Mobile Hamburger Button -->
                <div class="md:hidden flex items-center">
                    <button id="menuBtn" class="p-2 text-slate-600 hover:text-blue-600 focus:outline-none">
                        <span class="material-symbols-outlined text-2xl">menu</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Drawer Menu -->
        <div id="sideMenu" class="hidden md:hidden bg-white border-b border-slate-100 px-4 pt-2 pb-6 space-y-3 shadow-lg">
            <a href="landing.php" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:bg-slate-50">Beranda</a>
            <a href="landing.php#fitur" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:bg-slate-50">Fitur</a>
            <a href="struktur.php" class="block px-3 py-2 rounded-md text-base font-semibold text-blue-600 bg-blue-50">Struktur Pengurus</a>
            <a href="data.php" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:bg-slate-50">Data</a>
            <div class="border-t border-slate-100 pt-3 space-y-2">
                <a href="index.php" class="block text-center w-full px-4 py-2.5 text-sm font-medium text-blue-600 border border-blue-600 rounded-md hover:bg-blue-50">
                    Masuk ke Akun
                </a>
                <a href="guest_dashboard.php" class="block text-center w-full px-4 py-2.5 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 rounded-md shadow-sm">
                    Lihat Koleksi Buku
                </a>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-1 pt-32 pb-20 px-4 w-full">
        <div class="max-w-6xl mx-auto">
            
            <!-- Page Header -->
            <div class="text-center mb-16">
                <h1 class="text-3xl md:text-4xl font-extrabold text-slate-800 tracking-tight mb-4">Struktur Organisasi</h1>
                <p class="text-slate-500 max-w-2xl mx-auto">
                    Mengenal lebih dekat tim pengurus Perpustakaan SMP PGRI 3 yang berdedikasi melayani dengan sepenuh hati.
                </p>
            </div>

            <!-- Org Chart Section -->
            <div class="flex flex-col items-center mb-24">
                
                <?php if ($kepalaSekolah): 
                    $photo = $kepalaSekolah['photo'] ? '../uploads/pengurus/' . htmlspecialchars($kepalaSekolah['photo']) : 'assets/img/default_avatar.png';
                ?>
                <!-- Level 1 (Kepala Sekolah) -->
                <div class="relative mb-[60px] tree-line z-10">
                    <div class="bg-white rounded-2xl shadow-sm hover:shadow-md border border-slate-100 p-6 flex flex-col items-center text-center w-64 transition-all duration-300 hover:-translate-y-1 relative">
                        <div class="absolute top-0 left-0 w-full h-1.5 bg-blue-600 rounded-t-2xl"></div>
                        <img src="<?= $photo ?>" alt="Avatar" class="w-24 h-24 rounded-full object-cover border-4 border-slate-50 shadow-sm mb-4">
                        <h3 class="font-bold text-lg text-slate-800"><?= htmlspecialchars($kepalaSekolah['name']) ?></h3>
                        <p class="text-sm font-semibold text-blue-600 mt-1"><?= htmlspecialchars($kepalaSekolah['position']) ?></p>
                    </div>
                </div>
                <?php endif; ?>

                <?php if ($kepalaPerpus): 
                    $photo = $kepalaPerpus['photo'] ? '../uploads/pengurus/' . htmlspecialchars($kepalaPerpus['photo']) : 'assets/img/default_avatar.png';
                ?>
                <!-- Level 2 (Kepala Perpustakaan) -->
                <div class="relative <?= count($staffList) > 0 ? 'mb-[60px] tree-line' : '' ?> z-10 <?= $kepalaSekolah ? 'tree-branch-container' : '' ?>">
                    <div class="bg-white rounded-2xl shadow-sm hover:shadow-md border border-slate-100 p-6 flex flex-col items-center text-center w-64 transition-all duration-300 hover:-translate-y-1 relative">
                        <div class="absolute top-0 left-0 w-full h-1.5 bg-amber-500 rounded-t-2xl"></div>
                        <img src="<?= $photo ?>" alt="Avatar" class="w-24 h-24 rounded-full object-cover border-4 border-slate-50 shadow-sm mb-4">
                        <h3 class="font-bold text-lg text-slate-800"><?= htmlspecialchars($kepalaPerpus['name']) ?></h3>
                        <p class="text-sm font-semibold text-amber-600 mt-1"><?= htmlspecialchars($kepalaPerpus['position']) ?></p>
                        <?php if ($kepalaPerpus['phone']): ?>
                        <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', $kepalaPerpus['phone']) ?>" target="_blank" class="mt-3 text-xs flex items-center gap-1 text-slate-500 hover:text-green-600">
                            <span class="material-symbols-outlined text-[14px]">call</span> <?= htmlspecialchars($kepalaPerpus['phone']) ?>
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>

                <?php if (count($staffList) > 0): ?>
                <!-- Level 3 (Staff) -->
                <div class="relative tree-branch-container tree-branch-horizontal w-full max-w-4xl pt-8 z-0 flex flex-wrap justify-center gap-6" style="--cards-count: <?= count($staffList) ?>;">
                    <?php foreach ($staffList as $staff): 
                        $photo = $staff['photo'] ? '../uploads/pengurus/' . htmlspecialchars($staff['photo']) : 'assets/img/default_avatar.png';
                    ?>
                    <div class="relative z-10 mt-[-30px]">
                        <!-- Vertical line connecting to horizontal line -->
                        <div class="absolute -top-8 left-1/2 w-0.5 h-8 bg-slate-300 transform -translate-x-1/2"></div>
                        <div class="bg-white rounded-2xl shadow-sm hover:shadow-md border border-slate-100 p-6 flex flex-col items-center text-center w-56 transition-all duration-300 hover:-translate-y-1 relative">
                            <div class="absolute top-0 left-0 w-full h-1.5 bg-emerald-500 rounded-t-2xl"></div>
                            <img src="<?= $photo ?>" alt="Avatar" class="w-20 h-20 rounded-full object-cover border-4 border-slate-50 shadow-sm mb-4">
                            <h3 class="font-bold text-base text-slate-800"><?= htmlspecialchars($staff['name']) ?></h3>
                            <p class="text-xs font-semibold text-emerald-600 mt-1 uppercase tracking-wider"><?= htmlspecialchars($staff['position']) ?></p>
                            <?php if ($staff['phone']): ?>
                            <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', $staff['phone']) ?>" target="_blank" class="mt-3 text-xs flex items-center gap-1 text-slate-500 hover:text-green-600">
                                <span class="material-symbols-outlined text-[14px]">call</span> <?= htmlspecialchars($staff['phone']) ?>
                            </a>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
                
                <?php if (empty($pengurusList)): ?>
                <div class="text-center py-20 px-4 bg-white rounded-3xl shadow-sm border border-slate-100 w-full max-w-2xl">
                    <div class="w-20 h-20 bg-blue-50 rounded-full flex items-center justify-center mx-auto mb-4 text-blue-600">
                        <span class="material-symbols-outlined text-4xl">account_tree</span>
                    </div>
                    <h2 class="text-xl font-bold text-slate-800 mb-2">Belum Ada Data Pengurus</h2>
                    <p class="text-slate-500 text-sm">Data struktur organisasi perpustakaan belum ditambahkan oleh Admin.</p>
                </div>
                <?php endif; ?>
            </div>

            <!-- Wali Kelas / Teachers Section -->
            <div class="pt-10 border-t border-slate-200">
                <div class="text-center mb-10">
                    <h2 class="text-2xl md:text-3xl font-extrabold text-slate-800 mb-2">Daftar Wali Kelas & Guru</h2>
                    <p class="text-slate-500">Mendukung program literasi siswa SMP PGRI 3.</p>
                </div>

                <?php if (empty($teachersList)): ?>
                <div class="text-center py-12 px-4 bg-white rounded-2xl shadow-sm border border-slate-100 w-full max-w-2xl mx-auto">
                    <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-3 text-slate-400">
                        <span class="material-symbols-outlined text-3xl">group</span>
                    </div>
                    <h2 class="text-lg font-semibold text-slate-700 mb-1">Belum Ada Data Guru</h2>
                    <p class="text-slate-500 text-sm">Data wali kelas dan guru belum tersedia.</p>
                </div>
                <?php else: ?>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                    <?php foreach ($teachersList as $teacher): 
                        $photo = $teacher['avatar'] ? '../uploads/avatars/' . htmlspecialchars($teacher['avatar']) : 'assets/img/default_avatar.png';
                    ?>
                    <div class="bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-md border border-slate-100 group transition-all duration-300">
                        <div class="h-24 bg-gradient-to-r from-blue-50 to-indigo-50 relative">
                            <!-- Banner -->
                        </div>
                        <div class="px-6 pb-6 pt-0 relative flex flex-col items-center text-center">
                            <img src="<?= $photo ?>" alt="<?= htmlspecialchars($teacher['full_name']) ?>" class="w-20 h-20 rounded-full object-cover border-4 border-white shadow-sm -mt-10 relative z-10 bg-white">
                            <h3 class="font-bold text-slate-800 mt-3 text-lg"><?= htmlspecialchars($teacher['full_name']) ?></h3>
                            <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-blue-50 text-blue-600 text-xs font-semibold mt-2">
                                <span class="material-symbols-outlined text-[14px]">school</span>
                                <?= htmlspecialchars($teacher['subject'] ?? 'Guru') ?>
                            </div>
                            
                            <div class="mt-4 flex gap-3">
                                <?php if ($teacher['phone']): ?>
                                <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', $teacher['phone']) ?>" target="_blank" class="w-8 h-8 rounded-full bg-green-50 text-green-600 flex items-center justify-center hover:bg-green-100 transition-colors" title="Hubungi via WhatsApp">
                                    <span class="material-symbols-outlined text-[16px]">call</span>
                                </a>
                                <?php endif; ?>
                                <?php if ($teacher['email']): ?>
                                <a href="mailto:<?= htmlspecialchars($teacher['email']) ?>" class="w-8 h-8 rounded-full bg-slate-50 text-slate-600 flex items-center justify-center hover:bg-slate-100 transition-colors" title="Kirim Email">
                                    <span class="material-symbols-outlined text-[16px]">mail</span>
                                </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>

        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-slate-900 text-slate-400 py-8 mt-auto border-t border-slate-800">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <p class="text-sm">© 2026 Perpustakaan SMP PGRI 3. All rights reserved.</p>
        </div>
    </footer>

    <script>
        // Mobile Menu Toggle
        const menuBtn = document.getElementById('menuBtn');
        const sideMenu = document.getElementById('sideMenu');
        
        menuBtn.addEventListener('click', () => {
            sideMenu.classList.toggle('hidden');
        });
    </script>
</body>
</html>
