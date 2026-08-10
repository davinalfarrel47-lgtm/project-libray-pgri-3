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

?>
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMP PGRI 3 - Perpustakaan Digital</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; overflow-x: hidden; }
        
        .hero-bg {
            background: linear-gradient(180deg, rgba(15, 23, 42, 0.55) 0%, rgba(15, 23, 42, 0.45) 100%), url('assets/img/school_hero_bg.jpg?v=<?= time() ?>');
            background-size: cover;
            background-position: center;
        }

        .custom-shape-divider-bottom {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            overflow: hidden;
            line-height: 0;
            transform: rotate(180deg);
        }

        .custom-shape-divider-bottom svg {
            position: relative;
            display: block;
            width: calc(100% + 1.3px);
            height: 50px;
        }

        .custom-shape-divider-bottom .shape-fill {
            fill: #FFFFFF;
        }

        /* Bubble Pop Text Entrance Animation */
        @keyframes bubblePop {
            0% {
                opacity: 0;
                transform: scale(0.7) translateY(30px);
            }
            60% {
                opacity: 1;
                transform: scale(1.08) translateY(-6px);
            }
            80% {
                transform: scale(0.96) translateY(2px);
            }
            100% {
                opacity: 1;
                transform: scale(1) translateY(0);
            }
        }

        .bubble-pop {
            opacity: 0;
            animation: bubblePop 0.85s cubic-bezier(0.34, 1.56, 0.64, 1) forwards;
        }

        .delay-1 { animation-delay: 150ms; }
        .delay-2 { animation-delay: 350ms; }
        .delay-3 { animation-delay: 550ms; }
        .delay-4 { animation-delay: 750ms; }
    </style>
</head>
<body class="bg-white flex flex-col min-h-screen text-slate-800">
    
    <!-- Navbar Header -->
    <header class="fixed top-0 left-0 w-full z-50 bg-white/95 backdrop-blur-md border-b border-slate-100 shadow-sm transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16 md:h-20">
                
                <!-- Logo & Brand Name -->
                <a href="#beranda" class="flex items-center gap-3">
                    <img src="assets/img/logo.jpeg" alt="Logo SMP PGRI 3" class="w-9 h-9 object-cover rounded-lg shadow-sm">
                    <span class="font-extrabold text-xl tracking-tight text-blue-700">SMP PGRI 3</span>
                </a>

                <!-- Desktop Navigation Links -->
                <nav class="hidden md:flex items-center space-x-8 text-sm font-medium">
                    <a href="#beranda" id="nav-beranda" class="text-blue-600 font-semibold relative py-2 border-b-2 border-blue-600 transition-colors">Beranda</a>
                    <a href="#fitur" id="nav-fitur" class="text-gray-600 hover:text-blue-600 transition-colors py-2">Fitur</a>
                    <a href="struktur.php" class="text-gray-600 hover:text-blue-600 transition-colors py-2">Struktur Pengurus</a>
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
            <a href="#beranda" class="block px-3 py-2 rounded-md text-base font-semibold text-blue-600 bg-blue-50">Beranda</a>
            <a href="#fitur" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:bg-slate-50">Fitur</a>
            <a href="struktur.php" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:bg-slate-50">Struktur Pengurus</a>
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

    <!-- Hero Section -->
    <section id="beranda" class="relative hero-bg min-h-[92vh] flex items-center justify-center pt-24 pb-20 px-4 text-center">
        
        <div class="max-w-4xl mx-auto relative z-10 flex flex-col items-center">
            
            <!-- Pill Badge -->
            <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/20 backdrop-blur-md border border-white/30 text-xs md:text-sm text-slate-800 font-medium mb-8 shadow-sm bubble-pop delay-1">
                <span>✨</span>
                <span>Perpustakaan Digital Generasi Baru</span>
            </div>
            
            <!-- Main Title -->
            <h1 class="text-4xl sm:text-5xl md:text-6xl font-extrabold text-white mb-6 tracking-tight leading-tight drop-shadow-md max-w-3xl bubble-pop delay-2">
                Jelajahi Dunia Bersama <span class="text-blue-500 font-bold inline-block hover:scale-105 transition-transform duration-300">SMP PGRI 3</span>
            </h1>
            
            <!-- Description -->
            <p class="text-white/90 text-sm sm:text-base md:text-lg max-w-2xl mx-auto mb-10 font-normal leading-relaxed drop-shadow bubble-pop delay-3">
                Buka cakrawala pengetahuan melalui koleksi buku terlengkap. Temukan inspirasi, dan cerita menarik yang menanti untuk Anda baca. Ayo mulai petualangan membacamu hari ini!
            </p>
            
            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row items-center gap-4 w-full sm:w-auto bubble-pop delay-4">
                <a href="guest_dashboard.php" class="w-full sm:w-auto px-6 py-3.5 bg-blue-600 hover:bg-blue-700 text-white rounded-md font-medium text-sm transition-all shadow-md hover:scale-105 active:scale-95 flex items-center justify-center gap-2">
                    <span class="material-symbols-outlined text-xl">auto_stories</span>
                    <span>Lihat Koleksi Buku</span>
                </a>
                <a href="index.php" class="w-full sm:w-auto px-6 py-3.5 bg-slate-900/40 hover:bg-slate-900/60 border border-white/30 text-white rounded-md font-medium text-sm transition-all backdrop-blur-md hover:scale-105 active:scale-95 flex items-center justify-center gap-2 shadow-md">
                    <span class="material-symbols-outlined text-xl">login</span>
                    <span>Masuk ke Akun</span>
                </a>
            </div>

        </div>

        <!-- Curvy bottom divider -->
        <div class="custom-shape-divider-bottom">
            <svg data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none">
                <path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V0H0V27.35A600.21,600.21,0,0,0,321.39,56.44Z" class="shape-fill"></path>
            </svg>
        </div>

    </section>

    <!-- Fitur Unggulan Kami Section -->
    <section id="fitur" class="py-20 md:py-28 bg-white relative">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Section Title & Subtitle -->
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="text-2xl md:text-3xl font-bold text-gray-900 mb-3 tracking-tight">
                    Fitur Unggulan Kami
                </h2>
                <p class="text-gray-500 text-sm md:text-base leading-relaxed">
                    Platform perpustakaan digital yang dirancang untuk mendukung proses belajar mengajar dengan koleksi yang relevan dan mudah diakses.
                </p>
            </div>
            
            <!-- 3 Feature Cards Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-8">
                
                <!-- Card 1 -->
                <div class="bg-[#f8fafc] border border-slate-200/80 rounded-xl p-6 md:p-8 hover:-translate-y-2 hover:border-blue-200 hover:bg-white hover:shadow-xl transition-all duration-300 group">
                    <div class="w-12 h-12 rounded-lg bg-blue-100 text-blue-600 flex items-center justify-center mb-6 group-hover:scale-110 group-hover:bg-blue-600 group-hover:text-white transition-all duration-300">
                        <span class="material-symbols-outlined text-2xl">description</span>
                    </div>
                    <h3 class="font-bold text-gray-900 text-lg mb-3 group-hover:text-blue-600 transition-colors">
                        Koleksi Terlengkap
                    </h3>
                    <p class="text-gray-600 text-sm leading-relaxed">
                        Akses ribuan buku digital, modul pembelajaran, dan referensi akademik untuk semua mata pelajaran.
                    </p>
                </div>
                
                <!-- Card 2 -->
                <div class="bg-[#f8fafc] border border-slate-200/80 rounded-xl p-6 md:p-8 hover:-translate-y-2 hover:border-blue-200 hover:bg-white hover:shadow-xl transition-all duration-300 group">
                    <div class="w-12 h-12 rounded-lg bg-blue-100 text-blue-600 flex items-center justify-center mb-6 group-hover:scale-110 group-hover:bg-blue-600 group-hover:text-white transition-all duration-300">
                        <span class="material-symbols-outlined text-2xl">devices</span>
                    </div>
                    <h3 class="font-bold text-gray-900 text-lg mb-3 group-hover:text-blue-600 transition-colors">
                        Akses Kapan Saja
                    </h3>
                    <p class="text-gray-600 text-sm leading-relaxed">
                        Baca koleksi kami melalui perangkat apa saja, baik di sekolah maupun di rumah dengan mudah.
                    </p>
                </div>
                
                <!-- Card 3 -->
                <div class="bg-[#f8fafc] border border-slate-200/80 rounded-xl p-6 md:p-8 hover:-translate-y-2 hover:border-blue-200 hover:bg-white hover:shadow-xl transition-all duration-300 group">
                    <div class="w-12 h-12 rounded-lg bg-blue-100 text-blue-600 flex items-center justify-center mb-6 group-hover:scale-110 group-hover:bg-blue-600 group-hover:text-white transition-all duration-300">
                        <span class="material-symbols-outlined text-2xl">history</span>
                    </div>
                    <h3 class="font-bold text-gray-900 text-lg mb-3 group-hover:text-blue-600 transition-colors">
                        Riwayat Peminjaman
                    </h3>
                    <p class="text-gray-600 text-sm leading-relaxed">
                        Pantau buku yang sedang dan pernah Anda baca melalui dashboard akun personal Anda.
                    </p>
                </div>

            </div>

        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-[#f8fafc] border-t border-slate-200 py-6 mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row items-center justify-between gap-4 text-xs text-gray-600">
            
            <!-- Left: Logo & Brand -->
            <div class="flex items-center gap-2">
                <img src="assets/img/logo.jpeg" alt="Logo" class="w-6 h-6 object-cover rounded-md">
                <span class="font-bold text-blue-700 text-sm">SMP PGRI 3</span>
            </div>

            <!-- Center: Links -->
            <div class="flex items-center flex-wrap justify-center gap-6 text-gray-600">
                <a href="#" class="hover:text-blue-600 transition-colors">Tentang Kami</a>
                <a href="#" class="hover:text-blue-600 transition-colors">Kebijakan Privasi</a>
                <a href="#" class="hover:text-blue-600 transition-colors">Syarat & Ketentuan</a>
                <a href="#" class="hover:text-blue-600 transition-colors">Bantuan</a>
            </div>

            <!-- Right: Copyright -->
            <div class="text-gray-500">
                © <?= date('Y') ?> SMP PGRI 3 Digital Library. All rights reserved.
            </div>

        </div>
    </footer>

    <!-- JavaScript for Mobile Menu & Navbar Active State -->
    <script>
        const menuBtn = document.getElementById('menuBtn');
        const sideMenu = document.getElementById('sideMenu');
        
        if (menuBtn && sideMenu) {
            menuBtn.addEventListener('click', () => {
                sideMenu.classList.toggle('hidden');
            });
        }

        // Navbar Scrollspy logic
        const sections = document.querySelectorAll('section[id]');
        const navBeranda = document.getElementById('nav-beranda');
        const navFitur = document.getElementById('nav-fitur');

        window.addEventListener('scroll', () => {
            let current = 'beranda';
            sections.forEach(section => {
                const sectionTop = section.offsetTop - 100;
                if (window.scrollY >= sectionTop) {
                    current = section.getAttribute('id');
                }
            });

            if (current === 'fitur') {
                navFitur?.classList.add('text-blue-600', 'font-semibold', 'border-b-2', 'border-blue-600');
                navFitur?.classList.remove('text-gray-600');
                
                navBeranda?.classList.remove('text-blue-600', 'font-semibold', 'border-b-2', 'border-blue-600');
                navBeranda?.classList.add('text-gray-600');
            } else {
                navBeranda?.classList.add('text-blue-600', 'font-semibold', 'border-b-2', 'border-blue-600');
                navBeranda?.classList.remove('text-gray-600');
                
                navFitur?.classList.remove('text-blue-600', 'font-semibold', 'border-b-2', 'border-blue-600');
                navFitur?.classList.add('text-gray-600');
            }
        });
    </script>
</body>
</html>
