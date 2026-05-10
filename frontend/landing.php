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
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda - Perpustakaan SMP PGRI 3</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; overflow-x: hidden; }
        
        .hero-bg {
            background: linear-gradient(135deg, rgba(15, 23, 42, 0.8) 0%, rgba(30, 58, 138, 0.7) 100%), url('assets/img/bgperpus.jpeg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            position: relative;
            overflow: hidden;
        }

        .glass-nav {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.05);
        }

        /* Animations */
        .fade-in-up {
            opacity: 0;
            transform: translateY(30px);
            animation: fadeInUp 0.8s cubic-bezier(0.2, 0.8, 0.2, 1) forwards;
        }
        
        .delay-100 { animation-delay: 100ms; }
        .delay-300 { animation-delay: 300ms; }
        .delay-500 { animation-delay: 500ms; }
        .delay-700 { animation-delay: 700ms; }

        @keyframes fadeInUp {
            to { opacity: 1; transform: translateY(0); }
        }

        /* Floating elements */
        .floating { animation: float 6s ease-in-out infinite; }
        .floating-delayed { animation: float 6s ease-in-out 3s infinite; }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(5deg); }
        }

        /* Typewriter effect */
        .typewriter h1 {
            overflow: hidden; /* Ensures the content is not revealed until the animation */
            border-right: .15em solid orange; /* The typwriter cursor */
            white-space: nowrap; /* Keeps the content on a single line */
            margin: 0 auto; /* Gives that scrolling effect as the typing happens */
            letter-spacing: .05em; /* Adjust as needed */
            animation: 
                typing 2s steps(40, end),
                blink-caret .75s step-end infinite;
        }

        /* Wave shape bottom */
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
            height: 70px;
        }

        .custom-shape-divider-bottom .shape-fill {
            fill: #FFFFFF;
        }
    </style>
</head>
<body class="bg-gray-50 flex flex-col min-h-screen">
    <!-- Navbar -->
    <nav class="fixed w-full z-50 glass-nav transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <div class="flex items-center gap-3">
                    <img src="assets/img/logo.jpeg" alt="Logo" class="w-10 h-10 rounded-full shadow-sm">
                    <span class="font-extrabold text-xl bg-clip-text text-transparent bg-gradient-to-r from-blue-700 to-blue-500">Perpus PGRI 3</span>
                </div>
                
                <div class="hidden md:flex space-x-8 items-center">
                    <a href="#beranda" id="nav-beranda" class="nav-link text-blue-600 font-bold relative after:absolute after:bottom-0 after:left-0 after:w-full after:h-0.5 after:bg-blue-600 transition-colors">Beranda</a>
                    <a href="#fitur" id="nav-fitur" class="nav-link text-gray-600 hover:text-blue-600 font-medium transition-colors">Fitur</a>
                    <a href="struktur.php" class="text-gray-600 hover:text-blue-600 font-medium transition-colors">Struktur Pengurus</a>
                    <a href="data.php" class="text-gray-600 hover:text-blue-600 font-medium transition-colors">Data</a>
                    
                    <!-- Kontak Dropdown -->
                    <div class="relative group">
                        <button class="text-gray-600 hover:text-blue-600 font-medium flex items-center gap-1 transition-colors">
                            Kontak <span class="material-symbols-outlined text-sm">expand_more</span>
                        </button>
                        <div class="absolute top-full left-0 mt-2 w-56 bg-white rounded-xl shadow-xl border border-gray-100 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 transform origin-top-left scale-95 group-hover:scale-100">
                            <div class="p-2 space-y-1">
                                <a href="<?= htmlspecialchars($adminWaLink) ?>" target="_blank" class="px-4 py-3 hover:bg-green-50 text-gray-700 hover:text-green-600 rounded-lg flex items-center gap-3 transition-colors font-medium">
                                    <span class="material-symbols-outlined text-green-500">chat</span> WhatsApp
                                </a>
                                <a href="mailto:<?= htmlspecialchars($adminEmail) ?>" class="px-4 py-3 hover:bg-blue-50 text-gray-700 hover:text-blue-600 rounded-lg flex items-center gap-3 transition-colors font-medium">
                                    <span class="material-symbols-outlined text-blue-500">mail</span> Email
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Hamburger Menu -->
                <div class="relative">
                    <button id="menuBtn" class="p-2 bg-blue-50 text-blue-600 rounded-lg hover:bg-blue-100 transition-colors focus:outline-none shadow-sm">
                        <span class="material-symbols-outlined">menu</span>
                    </button>
                    <!-- Sidebar Menu -->
                    <div id="sideMenu" class="absolute top-full right-0 mt-3 w-64 bg-white rounded-2xl shadow-2xl border border-gray-100 opacity-0 invisible transition-all duration-300 transform origin-top-right scale-95 z-50">
                        
                        <div class="md:hidden p-3 border-b border-gray-100 space-y-1">
                            <a href="#beranda" id="mobile-nav-beranda" class="mobile-nav-link flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold text-blue-700 bg-blue-50 transition-colors">
                                <span class="material-symbols-outlined text-blue-500">home</span> Beranda
                            </a>
                            <a href="#fitur" id="mobile-nav-fitur" class="mobile-nav-link flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-colors">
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
                            <a href="guest_dashboard.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold text-gray-700 hover:bg-amber-50 hover:text-amber-600 transition-colors">
                                <span class="material-symbols-outlined text-amber-500">explore</span> Log in Tanpa Akun
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div id="beranda" class="relative hero-bg min-h-[100vh] flex items-center justify-center text-center px-4 pt-20">
        <!-- Floating decorative elements -->
        <div class="absolute top-1/4 left-10 md:left-20 text-white/20 floating pointer-events-none -z-10">
            <span class="material-symbols-outlined text-6xl">menu_book</span>
        </div>
        <div class="absolute bottom-1/4 right-10 md:right-32 text-blue-400/30 floating-delayed pointer-events-none -z-10">
            <span class="material-symbols-outlined text-8xl">auto_stories</span>
        </div>
        <div class="absolute top-1/3 right-20 text-amber-400/20 floating pointer-events-none -z-10">
            <span class="material-symbols-outlined text-5xl">lightbulb</span>
        </div>

        <div class="max-w-4xl relative z-10">
            <div class="fade-in-up delay-100 inline-block mb-4 px-4 py-1.5 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-white text-sm font-semibold tracking-wide">
                ✨ Perpustakaan Digital Generasi Baru
            </div>
            
            <h1 class="text-5xl md:text-7xl font-extrabold text-white mb-6 tracking-tight drop-shadow-2xl fade-in-up delay-300 leading-tight">
                Jelajahi Dunia Bersama <br>
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-cyan-300">SMP PGRI 3</span>
            </h1>
            
            <p class="text-lg md:text-xl text-gray-200 mb-10 font-medium drop-shadow-md leading-relaxed fade-in-up delay-500 max-w-2xl mx-auto">
                Buka cakrawala pengetahuan melalui koleksi buku terlengkap. Temukan inspirasi, dan cerita menarik yang menanti untuk Anda baca. Ayo mulai petualangan membacamu hari ini!
            </p>
            
            <div class="flex flex-col sm:flex-row gap-5 justify-center fade-in-up delay-700">
                <a href="guest_dashboard.php" class="px-8 py-4 bg-gradient-to-r from-blue-600 to-blue-500 hover:from-blue-500 hover:to-blue-400 text-white rounded-2xl font-bold text-lg shadow-[0_0_40px_rgba(37,99,235,0.4)] transition-all transform hover:-translate-y-1 hover:scale-105 flex items-center justify-center gap-3">
                    <span class="material-symbols-outlined">auto_stories</span> Lihat Koleksi Buku
                </a>
                <a href="index.php" class="px-8 py-4 bg-white/10 hover:bg-white/20 backdrop-blur-xl border border-white/30 text-white rounded-2xl font-bold text-lg transition-all transform hover:-translate-y-1 hover:scale-105 flex items-center justify-center gap-3 shadow-[0_0_30px_rgba(255,255,255,0.05)]">
                    <span class="material-symbols-outlined">login</span> Masuk ke Akun
                </a>
            </div>
        </div>

        <!-- Curvy bottom divider -->
        <div class="custom-shape-divider-bottom">
            <svg data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none">
                <path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V0H0V27.35A600.21,600.21,0,0,0,321.39,56.44Z" class="shape-fill"></path>
            </svg>
        </div>
    </div>

    <!-- Features / Info Section -->
    <div class="py-24 bg-white relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center mb-20">
                <h2 class="text-4xl font-extrabold text-gray-900 mb-4 tracking-tight">Mengapa Membaca di Sini?</h2>
                <div class="w-24 h-1.5 bg-gradient-to-r from-blue-600 to-cyan-400 mx-auto rounded-full"></div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                <div class="p-10 rounded-[2.5rem] bg-gradient-to-b from-blue-50 to-white border border-blue-100 hover:-translate-y-3 transition-transform duration-500 shadow-xl shadow-blue-900/5 group">
                    <div class="w-20 h-20 bg-blue-100 rounded-3xl flex items-center justify-center mb-8 text-blue-600 group-hover:scale-110 transition-transform duration-300">
                        <span class="material-symbols-outlined text-4xl">library_books</span>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Koleksi Lengkap</h3>
                    <p class="text-gray-600 leading-relaxed text-lg">Tersedia ribuan buku dari berbagai genre dan mata pelajaran untuk mendukung pembelajaranmu sepenuhnya.</p>
                </div>
                
                <div class="p-10 rounded-[2.5rem] bg-gradient-to-b from-green-50 to-white border border-green-100 hover:-translate-y-3 transition-transform duration-500 shadow-xl shadow-green-900/5 group">
                    <div class="w-20 h-20 bg-green-100 rounded-3xl flex items-center justify-center mb-8 text-green-600 group-hover:scale-110 transition-transform duration-300">
                        <span class="material-symbols-outlined text-4xl">touch_app</span>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Akses Mudah</h3>
                    <p class="text-gray-600 leading-relaxed text-lg">Sistem perpustakaan digital memudahkanmu mencari dan meminjam buku secara praktis, kapan saja dimana saja.</p>
                </div>
                
                <div class="p-10 rounded-[2.5rem] bg-gradient-to-b from-amber-50 to-white border border-amber-100 hover:-translate-y-3 transition-transform duration-500 shadow-xl shadow-amber-900/5 group">
                    <div class="w-20 h-20 bg-amber-100 rounded-3xl flex items-center justify-center mb-8 text-amber-600 group-hover:scale-110 transition-transform duration-300">
                        <span class="material-symbols-outlined text-4xl">emoji_events</span>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Tingkatkan Prestasi</h3>
                    <p class="text-gray-600 leading-relaxed text-lg">Dengan membaca buku, perluas wawasanmu dan raih prestasi gemilang di sekolah maupun di luar sekolah.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Fitur Penjelasan Section -->
    <div id="fitur" class="py-24 bg-gray-50 relative border-t border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center mb-16">
                <span class="px-4 py-2 rounded-full bg-blue-100 text-blue-700 text-sm font-bold tracking-wide uppercase mb-4 inline-block">Panduan Pengguna</span>
                <h2 class="text-4xl font-extrabold text-gray-900 mb-4 tracking-tight">Kenali Fitur Perpustakaan Kami</h2>
                <p class="text-lg text-gray-600 max-w-2xl mx-auto">Masih bingung mau mulai dari mana? Berikut adalah penjelasan lengkap mengenai fitur-fitur yang tersedia khusus untuk kamu (Siswa) dan Guru.</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Fitur 1 -->
                <div class="bg-white rounded-3xl p-8 shadow-lg shadow-gray-200/50 border border-gray-100 hover:-translate-y-2 transition-transform duration-300">
                    <div class="w-14 h-14 bg-blue-50 rounded-2xl flex items-center justify-center mb-6 text-blue-600">
                        <span class="material-symbols-outlined text-3xl">person_add</span>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Daftar Akun & Log In</h3>
                    <p class="text-gray-600 leading-relaxed text-sm">Belum punya akun? Kamu bisa mendaftar dengan mengisi biodata diri dan memilih wali kelasmu. Setelah disetujui, kamu bisa langsung <strong>Log In</strong> untuk mengakses semua fitur peminjaman.</p>
                </div>

                <!-- Fitur 2 -->
                <div class="bg-white rounded-3xl p-8 shadow-lg shadow-gray-200/50 border border-gray-100 hover:-translate-y-2 transition-transform duration-300">
                    <div class="w-14 h-14 bg-green-50 rounded-2xl flex items-center justify-center mb-6 text-green-600">
                        <span class="material-symbols-outlined text-3xl">search</span>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Katalog & Pencarian Buku</h3>
                    <p class="text-gray-600 leading-relaxed text-sm">Gunakan fitur pencarian untuk menemukan buku yang kamu cari berdasarkan judul. Kamu bisa melihat detail buku, sinopsis, dan mengecek ketersediaan stok buku secara real-time.</p>
                </div>

                <!-- Fitur 3 -->
                <div class="bg-white rounded-3xl p-8 shadow-lg shadow-gray-200/50 border border-gray-100 hover:-translate-y-2 transition-transform duration-300">
                    <div class="w-14 h-14 bg-amber-50 rounded-2xl flex items-center justify-center mb-6 text-amber-600">
                        <span class="material-symbols-outlined text-3xl">bookmark_add</span>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Peminjaman Buku</h3>
                    <p class="text-gray-600 leading-relaxed text-sm">Jika buku tersedia, kamu bisa menekan tombol "Pinjam Buku Ini". Permintaan peminjamanmu akan dikirimkan ke guru atau admin untuk dikonfirmasi. Sangat mudah dan praktis!</p>
                </div>

                <!-- Fitur 4 -->
                <div class="bg-white rounded-3xl p-8 shadow-lg shadow-gray-200/50 border border-gray-100 hover:-translate-y-2 transition-transform duration-300">
                    <div class="w-14 h-14 bg-purple-50 rounded-2xl flex items-center justify-center mb-6 text-purple-600">
                        <span class="material-symbols-outlined text-3xl">history</span>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Riwayat Peminjaman</h3>
                    <p class="text-gray-600 leading-relaxed text-sm">Kamu dapat memantau buku apa saja yang sedang kamu pinjam, riwayat buku yang sudah dikembalikan, dan status denda apabila kamu terlambat mengembalikan buku.</p>
                </div>

                <!-- Fitur 5 -->
                <div class="bg-white rounded-3xl p-8 shadow-lg shadow-gray-200/50 border border-gray-100 hover:-translate-y-2 transition-transform duration-300">
                    <div class="w-14 h-14 bg-red-50 rounded-2xl flex items-center justify-center mb-6 text-red-600">
                        <span class="material-symbols-outlined text-3xl">explore</span>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Akses Tamu (Guest)</h3>
                    <p class="text-gray-600 leading-relaxed text-sm">Belum ingin mendaftar? Tenang saja, kamu tetap bisa menggunakan fitur "Log in Tanpa Akun" untuk melihat-lihat koleksi buku kami sebagai tamu, namun kamu belum bisa meminjamnya.</p>
                </div>

                <!-- Fitur 6 -->
                <div class="bg-white rounded-3xl p-8 shadow-lg shadow-gray-200/50 border border-gray-100 hover:-translate-y-2 transition-transform duration-300">
                    <div class="w-14 h-14 bg-teal-50 rounded-2xl flex items-center justify-center mb-6 text-teal-600">
                        <span class="material-symbols-outlined text-3xl">school</span>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Fitur Khusus Guru</h3>
                    <p class="text-gray-600 leading-relaxed text-sm">Untuk Bapak/Ibu Guru, tersedia dashboard khusus guna memvalidasi pendaftaran siswa wali kelasnya, menyetujui peminjaman buku, dan memantau aktivitas membaca siswa didiknya.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12 mt-auto border-t border-gray-800">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <div class="flex items-center justify-center gap-4 mb-8">
                <img src="assets/img/logo.jpeg" alt="Logo" class="w-14 h-14 rounded-full border-2 border-gray-700">
                <span class="font-bold text-3xl text-white tracking-tight">Perpus PGRI 3</span>
            </div>
            <p class="text-gray-400 mb-8 max-w-lg mx-auto text-lg">Membaca adalah jendela dunia. Jelajahi pengetahuan tanpa batas bersama kami.</p>
            <div class="h-px bg-gray-800 w-full max-w-3xl mx-auto mb-8"></div>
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

        // Trigger animations when elements come into view (simple version)
        const observerOptions = {
            threshold: 0.1
        };
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.animationPlayState = 'running';
                }
            });
        }, observerOptions);

        // Scroll Spy for Navbar
        const sections = document.querySelectorAll('#beranda, #fitur');
        const navLinks = {
            'beranda': document.getElementById('nav-beranda'),
            'fitur': document.getElementById('nav-fitur')
        };
        const activeClasses = ['text-blue-600', 'font-bold', 'relative', 'after:absolute', 'after:bottom-0', 'after:left-0', 'after:w-full', 'after:h-0.5', 'after:bg-blue-600'];
        const inactiveClasses = ['text-gray-600', 'hover:text-blue-600', 'font-medium'];

        const mobileNavLinks = {
            'beranda': document.getElementById('mobile-nav-beranda'),
            'fitur': document.getElementById('mobile-nav-fitur')
        };
        const mobileActiveClasses = ['text-blue-700', 'bg-blue-50'];
        const mobileInactiveClasses = ['text-gray-700', 'hover:bg-blue-50', 'hover:text-blue-600'];

        // Click events for Navbar to immediately update active state
        const updateNavState = (id) => {
            // Update desktop
            Object.values(navLinks).forEach(link => {
                if(link) {
                    link.classList.remove(...activeClasses);
                    link.classList.add(...inactiveClasses);
                }
            });
            if (navLinks[id]) {
                navLinks[id].classList.remove(...inactiveClasses);
                navLinks[id].classList.add(...activeClasses);
            }

            // Update mobile
            Object.values(mobileNavLinks).forEach(link => {
                if(link) {
                    link.classList.remove(...mobileActiveClasses);
                    link.classList.add(...mobileInactiveClasses);
                }
            });
            if (mobileNavLinks[id]) {
                mobileNavLinks[id].classList.remove(...mobileInactiveClasses);
                mobileNavLinks[id].classList.add(...mobileActiveClasses);
            }
        };

        Object.keys(navLinks).forEach(id => {
            if(navLinks[id]) {
                navLinks[id].addEventListener('click', () => updateNavState(id));
            }
        });

        Object.keys(mobileNavLinks).forEach(id => {
            if(mobileNavLinks[id]) {
                mobileNavLinks[id].addEventListener('click', () => {
                    updateNavState(id);
                    // Also close the mobile menu
                    const sideMenu = document.getElementById('sideMenu');
                    if (sideMenu && !sideMenu.classList.contains('invisible')) {
                        sideMenu.classList.add('opacity-0', 'invisible', 'scale-95');
                        sideMenu.classList.remove('opacity-100', 'visible', 'scale-100');
                    }
                });
            }
        });

        // Scroll Spy for Navbar
        const scrollSpyOptions = {
            rootMargin: '-20% 0px -80% 0px', // Adjusted to trigger earlier
            threshold: 0
        };

        const scrollSpyObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const id = entry.target.getAttribute('id');
                    updateNavState(id);
                }
            });
        }, scrollSpyOptions);

        sections.forEach(section => {
            scrollSpyObserver.observe(section);
        });
    </script>
</body>
</html>
