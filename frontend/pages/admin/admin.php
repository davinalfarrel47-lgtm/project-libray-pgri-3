<?php
session_start();
require_once '../../../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin') {
    header("Location: ../../login_admin.php");
    exit();
}

$pg = 'dashboard';

// Kita ambil data admin yang lagi aktif sekarang dari tabel 'admins' ya
$stmt = $conn->prepare("SELECT * FROM admins WHERE id = :id");
$stmt->execute([':id' => $_SESSION['user_id']]);
$currentUser = $stmt->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - SapphireLib</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />
    <link rel="stylesheet" href="../../assets/css/theme.css">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f1f5f9;
        }

        .sidebar-dark {
            background-color: #0f172a;
            color: #94a3b8;
        }

        .sidebar-dark .active {
            background-color: #3b82f6;
            color: white;
        }

        .sidebar-dark a:hover:not(.active) {
            background-color: #1e293b;
            color: white;
        }

        /* Perbaikan biar tampilan popupnya cantik dan pas */
        .modal-active {
            overflow: hidden;
        }

        .backdrop-blur-sm {
            backdrop-filter: blur(4px);
        }

        /* Atur jarak atas khusus buat kalau dibuka di handphone */
        @media (max-width: 767px) {
            body {
                padding-top: 56px;
            }

            main {
                height: calc(100vh - 56px) !important;
            }
        }

        /* Animasi manis buat tombol garis tiga adminnya */
        .admin-hamburger-active .admin-hamburger-line:nth-child(1) {
            transform: rotate(45deg) translate(3px, 5px);
        }

        .admin-hamburger-active .admin-hamburger-line:nth-child(2) {
            opacity: 0;
            transform: scaleX(0);
        }

        .admin-hamburger-active .admin-hamburger-line:nth-child(3) {
            width: 20px;
            transform: rotate(-45deg) translate(2px, -4px);
        }

        /* Gaya sidebar admin pas lagi dilipet mengecil di layar komputer */
        #adminDesktopSidebar.admin-sidebar-collapsed {
            width: 80px;
        }

        #adminDesktopSidebar.admin-sidebar-collapsed .admin-sidebar-text {
            opacity: 0;
            width: 0;
            overflow: hidden;
            margin: 0;
            padding: 0;
        }

        #adminDesktopSidebar.admin-sidebar-collapsed .admin-sidebar-header {
            padding: 16px 14px;
            justify-content: center;
        }

        #adminDesktopSidebar.admin-sidebar-collapsed .admin-sidebar-header .flex {
            justify-content: center;
        }

        #adminDesktopSidebar.admin-sidebar-collapsed nav {
            padding-left: 10px;
            padding-right: 10px;
        }

        #adminDesktopSidebar.admin-sidebar-collapsed .admin-sidebar-link {
            justify-content: center;
            padding-left: 12px;
            padding-right: 12px;
            gap: 0;
        }

        #adminDesktopSidebar.admin-sidebar-collapsed .admin-sidebar-user {
            justify-content: center;
            padding: 8px;
        }

        #adminDesktopSidebar.admin-sidebar-collapsed .admin-sidebar-user>div:last-child {
            display: none;
        }

        #adminDesktopSidebar.admin-sidebar-collapsed .admin-sidebar-logout {
            padding-left: 8px;
            padding-right: 8px;
        }

        #adminDesktopSidebar.admin-sidebar-collapsed .admin-sidebar-logout .admin-sidebar-text {
            display: none;
        }

        #adminDesktopSidebar.admin-sidebar-collapsed p.admin-sidebar-text {
            display: none;
        }

        /* Tooltip buat menu sidebar admin pas lagi disembunyiin */
        #adminDesktopSidebar.admin-sidebar-collapsed .admin-sidebar-link {
            position: relative;
        }

        #adminDesktopSidebar.admin-sidebar-collapsed .admin-sidebar-link:hover::after {
            content: attr(title);
            position: absolute;
            left: calc(100% + 12px);
            top: 50%;
            transform: translateY(-50%);
            background: #3b82f6;
            color: white;
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
            z-index: 100;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
            pointer-events: none;
        }

        #adminDesktopSidebar.admin-sidebar-collapsed .admin-sidebar-link:hover::before {
            content: '';
            position: absolute;
            left: calc(100% + 6px);
            top: 50%;
            transform: translateY(-50%);
            border: 5px solid transparent;
            border-right-color: #3b82f6;
            z-index: 100;
        }

        /* Overlay sidebar buat tampilan HP */
        #adminMobileOverlay.admin-overlay-visible {
            opacity: 1;
        }
    </style>
</head>

<body class="text-gray-800 flex h-screen overflow-hidden">

    <!-- Mobile Header with Hamburger Toggle -->
    <div id="adminMobileHeader"
        class="md:hidden fixed top-0 left-0 right-0 z-50 bg-[#0f172a] px-4 py-3 flex items-center justify-between shadow-lg">
        <div class="flex items-center gap-2">
            <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center overflow-hidden">
                <img src="../../assets/img/school_logo.png"
                    onerror="this.style.display='none'; this.nextElementSibling.style.display='block'"
                    class="w-full h-full object-cover">
                <span class="material-symbols-outlined text-lg text-white absolute"
                    style="display:none">admin_panel_settings</span>
            </div>
            <h1 class="text-lg font-bold text-white">Admin Panel</h1>
        </div>
        <button id="adminHamburgerBtn" onclick="toggleAdminMobileMenu()"
            class="relative w-10 h-10 flex items-center justify-center rounded-xl hover:bg-white/10 transition-colors">
            <div class="flex flex-col items-center justify-center gap-[5px] w-6 h-6 transition-all duration-300"
                id="adminHamburgerIcon">
                <span
                    class="admin-hamburger-line block w-5 h-[2px] bg-white rounded-full transition-all duration-300 origin-center"></span>
                <span
                    class="admin-hamburger-line block w-5 h-[2px] bg-white rounded-full transition-all duration-300 origin-center"></span>
                <span
                    class="admin-hamburger-line block w-3.5 h-[2px] bg-white rounded-full transition-all duration-300 origin-center self-start ml-[2px]"></span>
            </div>
        </button>
    </div>

    <!-- Mobile Menu Overlay -->
    <div id="adminMobileOverlay"
        class="md:hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-40 hidden opacity-0 transition-opacity duration-300"
        onclick="toggleAdminMobileMenu()"></div>

    <!-- Mobile Admin Sidebar -->
    <aside id="adminMobileSidebar"
        class="md:hidden fixed top-0 left-0 w-72 h-full sidebar-dark z-50 transform -translate-x-full transition-transform duration-300 ease-in-out flex flex-col shadow-2xl">
        <div class="h-20 flex items-center justify-between gap-3 px-6 border-b border-gray-800">
            <div class="flex items-center gap-3">
                <div
                    class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center text-white shadow-lg overflow-hidden">
                    <img src="../../assets/img/school_logo.png"
                        onerror="this.style.display='none'; this.nextElementSibling.style.display='block'"
                        class="w-full h-full object-cover">
                    <span class="material-symbols-outlined absolute" style="display:none">admin_panel_settings</span>
                </div>
                <div>
                    <h1 class="font-bold text-white tracking-tight">Admin Panel</h1>
                    <p class="text-xs text-gray-500">Administrator</p>
                </div>
            </div>
            <button onclick="toggleAdminMobileMenu()"
                class="p-2 text-gray-500 hover:text-white hover:bg-gray-800 rounded-lg transition-colors">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>

        <nav class="flex-1 overflow-y-auto py-6 px-3 space-y-1">
            <p class="px-3 mb-2 text-xs font-bold text-gray-500 uppercase tracking-wider">Main Menu</p>
            <a href="#"
                class="mobile-nav-item nav-item active flex items-center gap-3 px-4 py-3 rounded-xl transition-all"
                data-page="dashboard">
                <span class="material-symbols-outlined">dashboard</span><span class="font-medium">Dashboard</span>
            </a>
            <a href="#" class="mobile-nav-item nav-item flex items-center gap-3 px-4 py-3 rounded-xl transition-all"
                data-page="books">
                <span class="material-symbols-outlined">library_books</span><span class="font-medium">Kelola Buku</span>
            </a>
            <p class="px-3 mt-4 mb-2 text-xs font-bold text-gray-500 uppercase tracking-wider">Peminjaman</p>
            <a href="#" class="mobile-nav-item nav-item flex items-center gap-3 px-4 py-3 rounded-xl transition-all"
                data-page="requests"><span class="material-symbols-outlined">pending_actions</span><span
                    class="font-medium">Request (Siswa)</span></a>
            <a href="#" class="mobile-nav-item nav-item flex items-center gap-3 px-4 py-3 rounded-xl transition-all"
                data-page="requests_teacher"><span class="material-symbols-outlined">pending_actions</span><span
                    class="font-medium">Request (Guru)</span></a>
            <a href="#" class="mobile-nav-item nav-item flex items-center gap-3 px-4 py-3 rounded-xl transition-all"
                data-page="active_loans"><span class="material-symbols-outlined">assignment_turned_in</span><span
                    class="font-medium">Aktif (Siswa)</span>
                <span id="activeStudentBadgeMobile" class="ml-auto bg-blue-500 text-white text-[10px] font-bold px-2 py-0.5 rounded-full hidden">0</span></a>
            <a href="#" class="mobile-nav-item nav-item flex items-center gap-3 px-4 py-3 rounded-xl transition-all"
                data-page="active_loans_teacher"><span
                    class="material-symbols-outlined">assignment_turned_in</span><span class="font-medium">Aktif
                    (Guru)</span>
                <span id="activeTeacherBadgeMobile" class="ml-auto bg-teal-500 text-white text-[10px] font-bold px-2 py-0.5 rounded-full hidden">0</span></a>
            <a href="#" class="mobile-nav-item nav-item flex items-center gap-3 px-4 py-3 rounded-xl transition-all"
                data-page="return_requests"><span class="material-symbols-outlined">assignment_return</span><span
                    class="font-medium">Kembali (Siswa)</span></a>
            <a href="#" class="mobile-nav-item nav-item flex items-center gap-3 px-4 py-3 rounded-xl transition-all"
                data-page="return_requests_teacher"><span
                    class="material-symbols-outlined">assignment_return</span><span class="font-medium">Kembali
                    (Guru)</span></a>

            <p class="px-3 mt-4 mb-2 text-xs font-bold text-gray-500 uppercase tracking-wider">User</p>
            <a href="#" class="mobile-nav-item nav-item flex items-center gap-3 px-4 py-3 rounded-xl transition-all"
                data-page="fines"><span class="material-symbols-outlined">payments</span><span
                    class="font-medium">Denda & Hilang</span>
                <span id="finesBadgeMobile" class="ml-auto bg-red-500 text-white text-[10px] font-bold px-2 py-0.5 rounded-full hidden">0</span></a>
            <a href="#" class="mobile-nav-item nav-item flex items-center gap-3 px-4 py-3 rounded-xl transition-all"
                data-page="students"><span class="material-symbols-outlined">groups</span><span class="font-medium">Data
                    Siswa</span></a>
            <a href="#" class="mobile-nav-item nav-item flex items-center gap-3 px-4 py-3 rounded-xl transition-all"
                data-page="pending_students"><span class="material-symbols-outlined">person_add</span><span
                    class="font-medium">Verifikasi Siswa</span><span id="pendingStudentBadgeMobile"
                    class="ml-auto bg-orange-500 text-white text-[10px] font-bold px-2 py-0.5 rounded-full hidden">0</span></a>
            <a href="#" class="mobile-nav-item nav-item flex items-center gap-3 px-4 py-3 rounded-xl transition-all"
                data-page="teachers"><span class="material-symbols-outlined">badge</span><span class="font-medium">Data
                    Guru</span></a>
            <a href="#" class="mobile-nav-item nav-item flex items-center gap-3 px-4 py-3 rounded-xl transition-all"
                data-page="pending_teachers"><span class="material-symbols-outlined">person_check</span><span
                    class="font-medium">Verifikasi Guru</span><span id="pendingTeacherBadgeMobile"
                    class="ml-auto bg-orange-500 text-white text-[10px] font-bold px-2 py-0.5 rounded-full hidden">0</span></a>
            <a href="#" class="mobile-nav-item nav-item flex items-center gap-3 px-4 py-3 rounded-xl transition-all"
                data-page="associations"><span class="material-symbols-outlined">account_tree</span><span
                    class="font-medium">Asosiasi Guru-Siswa</span></a>
            <p class="px-3 mt-6 mb-2 text-xs font-bold text-gray-500 uppercase tracking-wider">Laporan</p>
            <a href="#" class="mobile-nav-item nav-item flex items-center gap-3 px-4 py-3 rounded-xl transition-all"
                data-page="reports">
                <span class="material-symbols-outlined">picture_as_pdf</span><span class="font-medium">Laporan PDF</span>
            </a>
            <p class="px-3 mt-6 mb-2 text-xs font-bold text-gray-500 uppercase tracking-wider">Settings</p>
            <a href="#" class="mobile-nav-item nav-item flex items-center gap-3 px-4 py-3 rounded-xl transition-all"
                data-page="settings">
                <span class="material-symbols-outlined">settings</span><span class="font-medium">Profile & Logo</span>
            </a>
            <a href="#" class="mobile-nav-item nav-item flex items-center gap-3 px-4 py-3 rounded-xl transition-all"
                data-page="struktur_pengurus">
                <span class="material-symbols-outlined">account_tree</span><span class="font-medium">Struktur Pengurus</span>
            </a>
            <p class="px-3 mt-6 mb-2 text-xs font-bold text-gray-500 uppercase tracking-wider">Log & Pemantauan</p>
            <a href="#" class="mobile-nav-item nav-item flex items-center gap-3 px-4 py-3 rounded-xl transition-all"
                data-page="activity_logs">
                <span class="material-symbols-outlined">history</span><span class="font-medium">Log Aktivitas</span>
            </a>
        </nav>

        <div class="p-4 border-t border-gray-800 mt-auto">
            <div class="flex items-center gap-3 px-3 mb-4 bg-gray-800/40 py-3 rounded-xl border border-gray-800">
                <div
                    class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center text-white shadow-lg overflow-hidden flex-shrink-0">
                    <span class="material-symbols-outlined text-xl">person</span>
                </div>
                <div class="overflow-hidden">
                    <p class="text-sm font-bold text-white truncate">
                        <?php echo htmlspecialchars($_SESSION['user_name']); ?>
                    </p>
                    <p class="text-[10px] text-gray-500 truncate tracking-wider uppercase font-bold">Super Admin</p>
                </div>
            </div>
            <button onclick="showLogoutConfirm()"
                class="w-full flex items-center justify-center gap-2 text-red-400 hover:bg-red-500/10 hover:text-red-300 px-4 py-2.5 rounded-xl text-sm font-bold transition-all border border-red-500/20 hover:border-red-500/50">
                <span class="material-symbols-outlined text-lg">logout</span> Keluar
            </button>
        </div>
    </aside>

    <!-- Desktop Admin Sidebar with Collapse Toggle -->
    <aside id="adminDesktopSidebar"
        class="w-64 sidebar-dark hidden md:flex flex-col flex-shrink-0 transition-all duration-300 relative">
        <!-- Collapse/Expand Arrow Button -->
        <!-- Collapse/Expand Arrow Button (Centered) -->
        <button id="adminSidebarToggleBtn" onclick="toggleAdminDesktopSidebar()"
            class="absolute -right-3 top-1/2 -translate-y-1/2 z-10 w-6 h-12 bg-[#1e293b] border border-gray-700 border-l-0 rounded-r-lg flex items-center justify-center shadow-md hover:bg-blue-600 hover:border-blue-500 transition-all group cursor-pointer">
            <span id="adminSidebarToggleIcon"
                class="material-symbols-outlined text-sm text-gray-400 group-hover:text-white transition-colors group-hover:scale-125 transition-transform">chevron_left</span>
        </button>

        <div class="h-20 flex items-center gap-3 px-6 border-b border-gray-800 admin-sidebar-header">
            <div
                class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center text-white shadow-lg shadow-blue-900/20 overflow-hidden flex-shrink-0">
                <img src="../../assets/img/school_logo.png?v=<?php echo time(); ?>"
                    onerror="this.style.display='none'; this.nextElementSibling.style.display='block'"
                    class="w-full h-full object-cover">
                <span class="material-symbols-outlined absolute" style="display:none">admin_panel_settings</span>
            </div>
            <div class="admin-sidebar-text overflow-hidden transition-all duration-300">
                <h1 class="font-bold text-white tracking-tight whitespace-nowrap">Admin Panel</h1>
                <p class="text-xs text-gray-500 whitespace-nowrap">Administrator</p>
            </div>
        </div>

        <nav class="flex-1 overflow-y-auto py-6 px-3 space-y-1">
            <p
                class="px-3 mb-2 text-xs font-bold text-gray-500 uppercase tracking-wider admin-sidebar-text whitespace-nowrap">
                Main Menu</p>

            <a href="#"
                class="nav-item admin-sidebar-link active flex items-center gap-3 px-4 py-3 rounded-xl transition-all"
                data-page="dashboard" title="Dashboard">
                <span class="material-symbols-outlined flex-shrink-0">dashboard</span>
                <span class="font-medium admin-sidebar-text whitespace-nowrap">Dashboard</span>
            </a>

            <a href="#" class="nav-item admin-sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl transition-all"
                data-page="books" title="Kelola Buku">
                <span class="material-symbols-outlined flex-shrink-0">library_books</span>
                <span class="font-medium admin-sidebar-text whitespace-nowrap">Kelola Buku</span>
            </a>

            <p
                class="px-3 mt-4 mb-2 text-[10px] font-bold text-gray-500 uppercase tracking-wider admin-sidebar-text whitespace-nowrap">
                Peminjaman</p>
            <a href="#" class="nav-item admin-sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl transition-all"
                data-page="requests" title="Request (Siswa)">
                <span class="material-symbols-outlined flex-shrink-0">pending_actions</span>
                <span class="font-medium admin-sidebar-text whitespace-nowrap">Request (Siswa)</span>
                <span id="pendingBadgeSidebar"
                    class="ml-auto bg-red-500 text-white text-[10px] font-bold px-2 py-0.5 rounded-full hidden admin-sidebar-text">0</span>
            </a>
            <a href="#" class="nav-item admin-sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl transition-all"
                data-page="requests_teacher" title="Request (Guru)">
                <span class="material-symbols-outlined flex-shrink-0">pending_actions</span>
                <span class="font-medium admin-sidebar-text whitespace-nowrap">Request (Guru)</span>
                <span id="pendingBadgeTeacher"
                    class="ml-auto bg-red-500 text-white text-[10px] font-bold px-2 py-0.5 rounded-full hidden admin-sidebar-text">0</span>
            </a>

            <a href="#" class="nav-item admin-sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl transition-all"
                data-page="active_loans" title="Aktif (Siswa)">
                <span class="material-symbols-outlined flex-shrink-0">assignment_turned_in</span><span
                    class="font-medium admin-sidebar-text whitespace-nowrap">Aktif (Siswa)</span>
                <span id="activeStudentBadgeSidebar" class="ml-auto bg-blue-500 text-white text-[10px] font-bold px-2 py-0.5 rounded-full hidden admin-sidebar-text">0</span>
            </a>
            <a href="#" class="nav-item admin-sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl transition-all"
                data-page="active_loans_teacher" title="Aktif (Guru)">
                <span class="material-symbols-outlined flex-shrink-0">assignment_turned_in</span><span
                    class="font-medium admin-sidebar-text whitespace-nowrap">Aktif (Guru)</span>
                <span id="activeTeacherBadgeSidebar" class="ml-auto bg-teal-500 text-white text-[10px] font-bold px-2 py-0.5 rounded-full hidden admin-sidebar-text">0</span>
            </a>

            <a href="#" class="nav-item admin-sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl transition-all"
                data-page="return_requests" title="Pengembalian (Siswa)">
                <span class="material-symbols-outlined flex-shrink-0">assignment_return</span><span
                    class="font-medium admin-sidebar-text whitespace-nowrap">Kembali (Siswa)</span>
                <span id="returnBadgeSidebar"
                    class="ml-auto bg-green-500 text-white text-[10px] font-bold px-2 py-0.5 rounded-full hidden admin-sidebar-text">0</span>
            </a>
            <a href="#" class="nav-item admin-sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl transition-all"
                data-page="return_requests_teacher" title="Pengembalian (Guru)">
                <span class="material-symbols-outlined flex-shrink-0">assignment_return</span><span
                    class="font-medium admin-sidebar-text whitespace-nowrap">Kembali (Guru)</span>
                <span id="returnBadgeTeacher"
                    class="ml-auto bg-green-500 text-white text-[10px] font-bold px-2 py-0.5 rounded-full hidden admin-sidebar-text">0</span>
            </a>

            <p
                class="px-3 mt-4 mb-2 text-[10px] font-bold text-gray-500 uppercase tracking-wider admin-sidebar-text whitespace-nowrap">
                User</p>
            <a href="#" class="nav-item admin-sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl transition-all"
                data-page="fines" title="Denda / Buku Hilang">
                <span class="material-symbols-outlined flex-shrink-0">payments</span><span
                    class="font-medium admin-sidebar-text whitespace-nowrap">Denda & Hilang</span>
                <span id="finesBadgeSidebar" class="ml-auto bg-red-500 text-white text-[10px] font-bold px-2 py-0.5 rounded-full hidden admin-sidebar-text">0</span>
            </a>
            <a href="#" class="nav-item admin-sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl transition-all"
                data-page="students" title="Data Siswa">
                <span class="material-symbols-outlined flex-shrink-0">groups</span><span
                    class="font-medium admin-sidebar-text whitespace-nowrap">Data Siswa</span>
            </a>
            <a href="#" class="nav-item admin-sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl transition-all"
                data-page="pending_students" title="Setujui Pendaftaran Siswa">
                <span class="material-symbols-outlined flex-shrink-0">person_add</span>
                <span class="font-medium admin-sidebar-text whitespace-nowrap">Verifikasi Siswa</span>
                <span id="pendingStudentBadgeSidebar"
                    class="ml-auto bg-orange-500 text-white text-[10px] font-bold px-2 py-0.5 rounded-full hidden admin-sidebar-text">0</span>
            </a>
            <a href="#" class="nav-item admin-sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl transition-all"
                data-page="teachers" title="Data Guru">
                <span class="material-symbols-outlined flex-shrink-0">badge</span><span
                    class="font-medium admin-sidebar-text whitespace-nowrap">Data Guru</span>
            </a>
            <a href="#" class="nav-item admin-sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl transition-all"
                data-page="pending_teachers" title="Setujui Pendaftaran Guru">
                <span class="material-symbols-outlined flex-shrink-0">person_check</span>
                <span class="font-medium admin-sidebar-text whitespace-nowrap">Verifikasi Guru</span>
                <span id="pendingTeacherBadgeSidebar"
                    class="ml-auto bg-orange-500 text-white text-[10px] font-bold px-2 py-0.5 rounded-full hidden admin-sidebar-text">0</span>
            </a>
            <a href="#" class="nav-item admin-sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl transition-all"
                data-page="associations" title="Asosiasi Guru-Siswa">
                <span class="material-symbols-outlined flex-shrink-0">account_tree</span>
                <span class="font-medium admin-sidebar-text whitespace-nowrap">Asosiasi Guru-Siswa</span>
            </a>

            <p
                class="px-3 mt-6 mb-2 text-xs font-bold text-gray-500 uppercase tracking-wider admin-sidebar-text whitespace-nowrap">
                Laporan</p>
            <a href="#" class="nav-item admin-sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl transition-all"
                data-page="reports" title="Laporan & Cetak PDF">
                <span class="material-symbols-outlined flex-shrink-0">picture_as_pdf</span>
                <span class="font-medium admin-sidebar-text whitespace-nowrap">Laporan PDF</span>
            </a>

            <p
                class="px-3 mt-6 mb-2 text-xs font-bold text-gray-500 uppercase tracking-wider admin-sidebar-text whitespace-nowrap">
                Settings</p>

            <a href="#" class="nav-item admin-sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl transition-all"
                data-page="settings" title="Profile & Logo">
                <span class="material-symbols-outlined flex-shrink-0">settings</span>
                <span class="font-medium admin-sidebar-text whitespace-nowrap">Profile & Logo</span>
            </a>
            <a href="#" class="nav-item admin-sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl transition-all"
                data-page="struktur_pengurus" title="Struktur Pengurus">
                <span class="material-symbols-outlined flex-shrink-0">account_tree</span>
                <span class="font-medium admin-sidebar-text whitespace-nowrap">Struktur Pengurus</span>
            </a>

            <p
                class="px-3 mt-6 mb-2 text-xs font-bold text-gray-500 uppercase tracking-wider admin-sidebar-text whitespace-nowrap">
                Log & Pemantauan</p>
            <a href="#" class="nav-item admin-sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl transition-all"
                data-page="activity_logs" title="Log Aktivitas">
                <span class="material-symbols-outlined flex-shrink-0">history</span>
                <span class="font-medium admin-sidebar-text whitespace-nowrap">Log Aktivitas</span>
            </a>
        </nav>

        <div class="p-4 border-t border-gray-800 mt-auto">
            <div
                class="admin-sidebar-user flex items-center gap-3 px-3 mb-4 bg-gray-800/40 py-3 rounded-xl border border-gray-800">
                <div
                    class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center text-white shadow-lg overflow-hidden flex-shrink-0">
                    <span class="material-symbols-outlined text-xl">person</span>
                </div>
                <div class="overflow-hidden admin-sidebar-text">
                    <p class="text-sm font-bold text-white truncate whitespace-nowrap">
                        <?php echo htmlspecialchars($_SESSION['user_name']); ?>
                    </p>
                    <p class="text-[10px] text-gray-500 truncate tracking-wider uppercase font-bold whitespace-nowrap">
                        Super Admin
                    </p>
                </div>
            </div>
            <button onclick="showLogoutConfirm()"
                class="admin-sidebar-logout w-full flex items-center justify-center gap-2 text-red-400 hover:bg-red-500/10 hover:text-red-300 px-4 py-2.5 rounded-xl text-sm font-bold transition-all border border-red-500/20 hover:border-red-500/50">
                <span class="material-symbols-outlined text-lg">logout</span>
                <span class="admin-sidebar-text whitespace-nowrap">Keluar</span>
            </button>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 flex flex-col h-screen overflow-hidden bg-gray-100">
        <!-- Header -->
        <header
            class="h-20 bg-white border-b border-gray-200 flex items-center justify-between px-4 sm:px-8 shadow-sm z-10">
            <h2 id="pageTitle" class="text-xl font-bold text-gray-800">Dashboard Overview</h2>
            <div class="flex items-center gap-4">
                <div class="text-right">
                    <p class="text-sm font-bold text-gray-800"><?php echo htmlspecialchars($_SESSION['user_name']); ?>
                    </p>
                    <p class="text-xs text-gray-500">Super Admin</p>
                </div>
                <div class="w-10 h-10 bg-gray-200 rounded-full flex items-center justify-center text-gray-500">
                    <span class="material-symbols-outlined">person</span>
                </div>
            </div>
        </header>

        <!-- Content Area -->
        <div id="contentArea" class="flex-1 overflow-y-auto p-4 sm:p-8 relative">

            <!-- Dashboard View -->
            <section id="dashboard" class="page-section">
                <!-- Stats Cards -->
                <div class="grid grid-cols-3 lg:grid-cols-5 gap-3 sm:gap-6 mb-8">
                    <div class="bg-white p-3 sm:p-5 rounded-xl shadow-sm border border-gray-200 flex flex-col sm:flex-row items-center gap-2 sm:gap-3 text-center sm:text-left">
                        <div class="w-8 h-8 sm:w-12 sm:h-12 bg-blue-50 text-blue-600 rounded-lg flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-lg sm:text-2xl">auto_stories</span>
                        </div>
                        <div class="min-w-0">
                            <p class="text-[10px] sm:text-xs text-gray-500 font-bold uppercase tracking-wide">Total Buku</p>
                            <h3 class="text-sm sm:text-xl font-bold text-gray-800 leading-none mt-1" id="statTotalBooks">-</h3>
                        </div>
                    </div>
                    <div class="bg-white p-3 sm:p-5 rounded-xl shadow-sm border border-gray-200 flex flex-col sm:flex-row items-center gap-2 sm:gap-3 text-center sm:text-left">
                        <div class="w-8 h-8 sm:w-12 sm:h-12 bg-indigo-50 text-indigo-600 rounded-lg flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-lg sm:text-2xl">badge</span>
                        </div>
                        <div class="min-w-0">
                            <p class="text-[10px] sm:text-xs text-gray-500 font-bold uppercase tracking-wide">Total Guru</p>
                            <h3 class="text-sm sm:text-xl font-bold text-gray-800 leading-none mt-1" id="statTotalTeachers">-</h3>
                        </div>
                    </div>
                    <div class="bg-white p-3 sm:p-5 rounded-xl shadow-sm border border-gray-200 flex flex-col sm:flex-row items-center gap-2 sm:gap-3 text-center sm:text-left">
                        <div class="w-8 h-8 sm:w-12 sm:h-12 bg-purple-50 text-purple-600 rounded-lg flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-lg sm:text-2xl">groups</span>
                        </div>
                        <div class="min-w-0">
                            <p class="text-[10px] sm:text-xs text-gray-500 font-bold uppercase tracking-wide">Total Siswa</p>
                            <h3 class="text-sm sm:text-xl font-bold text-gray-800 leading-none mt-1" id="statTotalMembers">-</h3>
                        </div>
                    </div>
                    <div class="bg-white p-3 sm:p-5 rounded-xl shadow-sm border border-gray-200 flex flex-col sm:flex-row items-center gap-2 sm:gap-3 text-center sm:text-left">
                        <div class="w-8 h-8 sm:w-12 sm:h-12 bg-amber-50 text-amber-600 rounded-lg flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-lg sm:text-2xl">pending</span>
                        </div>
                        <div class="min-w-0">
                            <p class="text-[10px] sm:text-xs text-gray-500 font-bold uppercase tracking-wide">Request</p>
                            <h3 class="text-sm sm:text-xl font-bold text-gray-800 leading-none mt-1" id="statPending">-</h3>
                        </div>
                    </div>
                    <div class="bg-white p-3 sm:p-5 rounded-xl shadow-sm border border-gray-200 flex flex-col sm:flex-row items-center gap-2 sm:gap-3 text-center sm:text-left">
                        <div class="w-8 h-8 sm:w-12 sm:h-12 bg-emerald-50 text-emerald-600 rounded-lg flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-lg sm:text-2xl">check_circle</span>
                        </div>
                        <div class="min-w-0">
                            <p class="text-[10px] sm:text-xs text-gray-500 font-bold uppercase tracking-wide">Aktif</p>
                            <h3 class="text-sm sm:text-xl font-bold text-gray-800 leading-none mt-1" id="statActive">-</h3>
                        </div>
                    </div>
                </div>

                <!-- Charts layout - Compact -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
                    <!-- Chart Section -->
                    <div class="lg:col-span-2 bg-white p-5 rounded-xl shadow-sm border border-gray-200 flex flex-col min-h-[300px]">
                        <h3 class="text-base font-bold text-gray-800 mb-4 flex items-center justify-between">
                            <span class="flex items-center gap-2"><span class="material-symbols-outlined text-gray-400">donut_small</span> Statistik Kategori</span>
                        </h3>
                        <div class="flex-1 flex flex-col md:flex-row items-center gap-6">
                            <div class="relative w-full md:w-2/3 h-[250px] md:h-full">
                                <canvas id="categoryChart"></canvas>
                            </div>
                            <!-- Info Kategori Populer -->
                            <div class="w-full md:w-1/3 bg-blue-50/50 p-4 rounded-xl border border-blue-100 flex flex-col justify-center text-center md:text-left">
                                <p class="text-xs text-blue-600 font-bold uppercase tracking-wide mb-1">Paling Banyak Dipinjam</p>
                                <h4 class="text-xl font-black text-gray-800 mb-2" id="mostPopularCategory">-</h4>
                                <p class="text-sm text-gray-500">Mendominasi dari total peminjaman buku.</p>
                            </div>
                        </div>
                    </div>
                    <!-- Buku Populer -->
                    <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-200 flex flex-col h-[300px] lg:h-auto">
                        <h3 class="text-base font-bold text-gray-800 mb-4 flex items-center gap-2">
                            <span class="material-symbols-outlined text-gray-400">trending_up</span> Buku Populer
                        </h3>
                        <div id="popularBooksList" class="space-y-3 overflow-y-auto flex-1 custom-scrollbar pr-2">
                            <!-- Nanti daftarnya bakal muncul sendiri lho kak, ditunggu aja ya -->
                        </div>
                    </div>
                </div>
            </section>

            <!-- Books Manager -->
            <section id="books" class="page-section hidden">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="p-4 sm:p-6 border-b border-gray-200 flex flex-col lg:flex-row gap-4 justify-between items-start lg:items-center">
                        <h3 class="text-lg font-bold text-gray-800">Daftar Katalog Buku</h3>
                        <div class="flex flex-col sm:flex-row w-full lg:w-auto gap-2 sm:gap-3 items-stretch sm:items-center">
                            <div class="relative w-full sm:w-64">
                                <input type="text" id="searchBookInput" placeholder="Cari buku..." class="px-4 py-2 pr-10 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm w-full transition-all">
                                <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 text-lg pointer-events-none">search</span>
                            </div>
                            <div class="flex flex-row gap-2 w-full sm:w-auto">
                                <button onclick="openFastBookModal()"
                                    class="flex-1 sm:flex-none justify-center px-3 sm:px-4 py-2 bg-green-600 text-white font-bold rounded-lg hover:bg-green-700 transition-colors flex items-center gap-1 sm:gap-2 text-xs sm:text-sm shadow-md shadow-green-200">
                                    <span class="material-symbols-outlined text-base sm:text-lg">document_scanner</span> 
                                    <span class="hidden sm:inline">Tambah Buku Cepat</span>
                                    <span class="sm:hidden">Tambah Cepat</span>
                                </button>
                                <button onclick="openBookModal()"
                                    class="flex-1 sm:flex-none justify-center px-3 sm:px-4 py-2 bg-blue-600 text-white font-bold rounded-lg hover:bg-blue-700 transition-colors flex items-center gap-1 sm:gap-2 text-xs sm:text-sm shadow-md shadow-blue-200">
                                    <span class="material-symbols-outlined text-base sm:text-lg">add</span> 
                                    <span class="hidden sm:inline">Tambah Buku</span>
                                    <span class="sm:hidden">Tambah</span>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="p-6">
                        <!-- Fitur cari atau filter bisa ditambahkan di sini nanti -->
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="text-gray-500 border-b border-gray-100 text-sm">
                                        <th class="py-3 px-4 font-bold">Cover</th>
                                        <th class="py-3 px-4 font-bold">Judul Buku</th>
                                        <th class="py-3 px-4 font-bold">Kategori</th>
                                        <th class="py-3 px-4 font-bold text-center">Stok</th>
                                        <th class="py-3 px-4 font-bold text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="booksTableBody" class="text-sm text-gray-700">
                                    <!-- Nanti daftarnya bakal muncul sendiri lho kak, ditunggu aja ya -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Requests Manager -->
            <section id="requests" class="page-section hidden">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="p-6 border-b border-gray-200">
                        <h3 class="text-lg font-bold text-gray-800">Permintaan Peminjaman Masuk</h3>
                    </div>
                    <div class="p-6">
                        <div id="requestsCardContainer" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">
                            <!-- Nanti daftarnya bakal muncul sendiri lho kak, ditunggu aja ya -->
                        </div>
                        <div id="noRequestsMsg" class="hidden text-center py-10 text-gray-400">
                            <span class="material-symbols-outlined text-4xl mb-2">inbox</span>
                            <p>Tidak ada permintaan peminjaman baru.</p>
                        </div>
                    </div>
                </div>
            </section>

            <section id="requests_teacher" class="page-section hidden">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="p-6 border-b border-gray-200">
                        <h3 class="text-lg font-bold text-gray-800">Permintaan Peminjaman Masuk (Khusus Guru)</h3>
                    </div>
                    <div class="p-6">
                        <div id="requestsTeacherCardContainer" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">
                            <!-- Nanti daftarnya bakal muncul sendiri lho kak, ditunggu aja ya -->
                        </div>
                        <div id="noRequestsMsg_Teacher" class="hidden text-center py-10 text-gray-400">
                            <span class="material-symbols-outlined text-4xl mb-2">inbox</span>
                            <p>Tidak ada permintaan peminjaman baru.</p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Active Loans Manager -->
            <section id="active_loans" class="page-section hidden">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="p-4 sm:p-6 border-b border-gray-200">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center flex-shrink-0">
                                <span class="material-symbols-outlined text-blue-500">assignment_turned_in</span>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-gray-800">Daftar Peminjaman Aktif (Siswa)</h3>
                                <p class="text-xs text-gray-500 mt-0.5">Siswa yang sedang meminjam buku</p>
                            </div>
                        </div>
                    </div>
                    <div class="p-3 sm:p-6">
                        <div id="activeLoansCardContainer" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">
                            <!-- Nanti daftarnya bakal muncul sendiri lho kak, ditunggu aja ya -->
                        </div>
                        <div id="noActiveLoansMsg" class="hidden text-center py-10 text-gray-400">
                            <span class="material-symbols-outlined text-4xl mb-2">assignment_turned_in</span>
                            <p>Tidak ada peminjaman aktif.</p>
                        </div>
                    </div>
                </div>
            </section>

            <section id="active_loans_teacher" class="page-section hidden">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="p-4 sm:p-6 border-b border-gray-200">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-teal-100 rounded-xl flex items-center justify-center flex-shrink-0">
                                <span class="material-symbols-outlined text-teal-500">assignment_turned_in</span>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-gray-800">Daftar Peminjaman Aktif (Guru)</h3>
                                <p class="text-xs text-gray-500 mt-0.5">Guru yang sedang meminjam buku</p>
                            </div>
                        </div>
                    </div>
                    <div class="p-3 sm:p-6">
                        <div id="activeLoansTeacherCardContainer" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">
                            <!-- Nanti daftarnya bakal muncul sendiri lho kak, ditunggu aja ya -->
                        </div>
                        <div id="noActiveLoansTeacherMsg" class="hidden text-center py-10 text-gray-400">
                            <span class="material-symbols-outlined text-4xl mb-2">assignment_turned_in</span>
                            <p>Tidak ada peminjaman aktif.</p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Return Requests Manager -->
            <section id="return_requests" class="page-section hidden">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="p-6 border-b border-gray-200">
                        <h3 class="text-lg font-bold text-gray-800">Request Pengembalian Buku</h3>
                        <p class="text-xs text-gray-500 mt-1">Siswa yang sudah selesai membaca dan ingin mengembalikan
                            buku</p>
                    </div>
                    <div class="p-6">
                        <div id="returnRequestsCardContainer" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
                            <!-- Nanti daftarnya bakal muncul sendiri lho kak, ditunggu aja ya -->
                        </div>
                        <div id="noReturnRequestsMsg" class="hidden text-center py-10 text-gray-400">
                            <span class="material-symbols-outlined text-4xl mb-2">inbox</span>
                            <p>Tidak ada request pengembalian buku.</p>
                        </div>
                    </div>
                </div>
            </section>

            <section id="return_requests_teacher" class="page-section hidden">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="p-6 border-b border-gray-200">
                        <h3 class="text-lg font-bold text-gray-800">Request Pengembalian Buku (Khusus Guru)</h3>
                        <p class="text-xs text-gray-500 mt-1">Siswa yang sudah selesai membaca dan ingin mengembalikan
                            buku</p>
                    </div>
                    <div class="p-6">
                        <div id="returnRequestsTeacherCardContainer" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
                            <!-- Nanti daftarnya bakal muncul sendiri lho kak, ditunggu aja ya -->
                        </div>
                        <div id="noReturnRequestsMsg_Teacher" class="hidden text-center py-10 text-gray-400">
                            <span class="material-symbols-outlined text-4xl mb-2">inbox</span>
                            <p>Tidak ada request pengembalian buku.</p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Fines & Lost Books Manager -->
            <section id="fines" class="page-section hidden">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="p-4 sm:p-6 border-b border-gray-200">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-red-100 rounded-xl flex items-center justify-center flex-shrink-0">
                                <span class="material-symbols-outlined text-red-500">payments</span>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-gray-800">Daftar Denda &amp; Buku Hilang</h3>
                                <p class="text-xs text-gray-500 mt-0.5">Kelola denda dan batalkan jika buku ditemukan kembali</p>
                            </div>
                        </div>
                    </div>
                    <div class="p-3 sm:p-6">
                        <div id="finesListContainer" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4 sm:gap-6">
                            <!-- Data denda akan dimuat di sini -->
                        </div>
                    </div>
                </div>
            </section>

            <section id="students" class="page-section hidden">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="p-6 border-b border-gray-200">
                        <h3 class="text-lg font-bold text-gray-800">Database Siswa</h3>
                    </div>
                    <div class="p-6">
                        <div id="studentsCardContainer" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
                            <!-- Nanti daftarnya bakal muncul sendiri lho kak, ditunggu aja ya -->
                        </div>
                        <div id="noStudentsMsg" class="hidden text-center py-10 text-gray-400">
                            <span class="material-symbols-outlined text-4xl mb-2">group</span>
                            <p>Belum ada data siswa.</p>
                        </div>
                    </div>
                </div>
            </section>

            <section id="teachers" class="page-section hidden">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="p-6 border-b border-gray-200">
                        <h3 class="text-lg font-bold text-gray-800">Database Guru</h3>
                    </div>
                    <div class="p-6">
                        <div id="teachersCardContainer" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
                            <!-- Nanti daftarnya bakal muncul sendiri lho kak, ditunggu aja ya -->
                        </div>
                        <div id="noTeachersMsg" class="hidden text-center py-10 text-gray-400">
                            <span class="material-symbols-outlined text-4xl mb-2">person_4</span>
                            <p>Belum ada data guru.</p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Pending Teacher Approvals -->
            <section id="pending_teachers" class="page-section hidden">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="p-6 border-b border-gray-200">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-orange-100 rounded-xl flex items-center justify-center">
                                <span class="material-symbols-outlined text-orange-500">person_check</span>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-gray-800">Verifikasi Akun Guru</h3>
                                <p class="text-xs text-gray-500 mt-0.5">Guru yang mendaftarkan diri dan menunggu verifikasi Admin</p>
                            </div>
                        </div>
                    </div>
                    <div class="p-4 sm:p-6">
                        <div id="pendingTeachersCardContainer" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">
                            <!-- Nanti diisi otomatis sebagai cards -->
                        </div>
                        <div id="noPendingTeachersMsg" class="hidden text-center py-12 text-gray-400">
                            <span class="material-symbols-outlined text-5xl mb-3 text-gray-300">check_circle</span>
                            <p class="font-semibold">Tidak ada pendaftaran guru yang menunggu persetujuan.</p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Pending Student Approvals -->
            <section id="pending_students" class="page-section hidden">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="p-6 border-b border-gray-200">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-orange-100 rounded-xl flex items-center justify-center">
                                <span class="material-symbols-outlined text-orange-500">person_add</span>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-gray-800">Verifikasi Akun Siswa</h3>
                                <p class="text-xs text-gray-500 mt-0.5">Siswa yang mendaftarkan diri dan menunggu verifikasi</p>
                            </div>
                        </div>
                    </div>
                    <div class="p-4 sm:p-6">
                        <div id="pendingStudentsCardContainer" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">
                            <!-- Nanti diisi otomatis sebagai cards -->
                        </div>
                        <div id="noPendingStudentsMsg" class="hidden text-center py-12 text-gray-400">
                            <span class="material-symbols-outlined text-5xl mb-3 text-gray-300">check_circle</span>
                            <p class="font-semibold">Tidak ada pendaftaran siswa yang menunggu persetujuan.</p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Associations -->
            <section id="associations" class="page-section hidden">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="p-6 border-b border-gray-200">
                        <h3 class="text-lg font-bold text-gray-800">Asosiasi Guru & Siswa</h3>
                        <p class="text-sm text-gray-500">Daftar wali kelas dan murid-murid di bawah asuhannya</p>
                    </div>
                    <div class="p-6" id="associationsContainer">
                        <!-- Data akan dibangkitkan secara dinamis -->
                    </div>
                </div>
            </section>

            <!-- Laporan & Cetak PDF -->
            <section id="reports" class="page-section hidden">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden mb-6">
                    <div class="p-6 border-b border-gray-200">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-red-100 rounded-xl flex items-center justify-center">
                                <span class="material-symbols-outlined text-red-500">picture_as_pdf</span>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-gray-800">Laporan & Cetak PDF</h3>
                                <p class="text-xs text-gray-500 mt-0.5">Pilih jenis laporan untuk dicetak. Dokumen akan dilengkapi kop surat dan logo sekolah resmi.</p>
                            </div>
                        </div>
                    </div>
                    <div class="p-6 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        <!-- Card: Laporan Peminjaman Aktif -->
                        <div class="border border-gray-200 rounded-xl p-5 hover:border-red-400 hover:shadow-md transition-all group flex flex-col justify-between">
                            <div>
                                <div class="w-12 h-12 bg-gray-100 text-gray-600 rounded-lg flex items-center justify-center mb-4 group-hover:bg-red-50 group-hover:text-red-500 transition-colors">
                                    <span class="material-symbols-outlined text-2xl">assignment_turned_in</span>
                                </div>
                                <h4 class="font-bold text-gray-800 mb-2">Peminjaman Aktif</h4>
                                <p class="text-sm text-gray-500 mb-4">Daftar buku yang sedang dipinjam saat ini oleh siswa dan guru beserta tanggal jatuh temponya.</p>
                            </div>
                            <a href="print_report.php?type=active_loans" target="_blank" class="w-full text-center px-4 py-2 bg-red-600 text-white font-bold rounded-lg hover:bg-red-700 transition-colors flex justify-center items-center gap-2">
                                <span class="material-symbols-outlined text-sm">print</span> Cetak Laporan
                            </a>
                        </div>
                        
                        <!-- Card: Laporan Riwayat Peminjaman -->
                        <div class="border border-gray-200 rounded-xl p-5 hover:border-red-400 hover:shadow-md transition-all group flex flex-col justify-between">
                            <div>
                                <div class="w-12 h-12 bg-gray-100 text-gray-600 rounded-lg flex items-center justify-center mb-4 group-hover:bg-red-50 group-hover:text-red-500 transition-colors">
                                    <span class="material-symbols-outlined text-2xl">history</span>
                                </div>
                                <h4 class="font-bold text-gray-800 mb-2">Riwayat Peminjaman</h4>
                                <p class="text-sm text-gray-500 mb-4">Laporan seluruh riwayat transaksi peminjaman perpustakaan (Dikembalikan, Dipinjam, Terlambat).</p>
                            </div>
                            <a href="print_report.php?type=loan_history" target="_blank" class="w-full text-center px-4 py-2 bg-red-600 text-white font-bold rounded-lg hover:bg-red-700 transition-colors flex justify-center items-center gap-2">
                                <span class="material-symbols-outlined text-sm">print</span> Cetak Laporan
                            </a>
                        </div>

                        <!-- Card: Laporan Inventaris Buku -->
                        <div class="border border-gray-200 rounded-xl p-5 hover:border-red-400 hover:shadow-md transition-all group flex flex-col justify-between">
                            <div>
                                <div class="w-12 h-12 bg-gray-100 text-gray-600 rounded-lg flex items-center justify-center mb-4 group-hover:bg-red-50 group-hover:text-red-500 transition-colors">
                                    <span class="material-symbols-outlined text-2xl">library_books</span>
                                </div>
                                <h4 class="font-bold text-gray-800 mb-2">Inventaris Buku</h4>
                                <p class="text-sm text-gray-500 mb-4">Daftar lengkap katalog buku perpustakaan beserta sisa stok dan jumlah yang sedang dipinjam.</p>
                            </div>
                            <a href="print_report.php?type=book_inventory" target="_blank" class="w-full text-center px-4 py-2 bg-red-600 text-white font-bold rounded-lg hover:bg-red-700 transition-colors flex justify-center items-center gap-2">
                                <span class="material-symbols-outlined text-sm">print</span> Cetak Laporan
                            </a>
                        </div>
                        
                        <!-- Card: Laporan Data Siswa -->
                        <div class="border border-gray-200 rounded-xl p-5 hover:border-red-400 hover:shadow-md transition-all group flex flex-col justify-between">
                            <div>
                                <div class="w-12 h-12 bg-gray-100 text-gray-600 rounded-lg flex items-center justify-center mb-4 group-hover:bg-red-50 group-hover:text-red-500 transition-colors">
                                    <span class="material-symbols-outlined text-2xl">groups</span>
                                </div>
                                <h4 class="font-bold text-gray-800 mb-2">Data Anggota (Siswa)</h4>
                                <p class="text-sm text-gray-500 mb-4">Laporan daftar seluruh siswa terdaftar yang memiliki akses ke fasilitas e-library.</p>
                            </div>
                            <a href="print_report.php?type=student_data" target="_blank" class="w-full text-center px-4 py-2 bg-red-600 text-white font-bold rounded-lg hover:bg-red-700 transition-colors flex justify-center items-center gap-2">
                                <span class="material-symbols-outlined text-sm">print</span> Cetak Laporan
                            </a>
                        </div>
                        
                        <!-- Card: Laporan Data Guru -->
                        <div class="border border-gray-200 rounded-xl p-5 hover:border-red-400 hover:shadow-md transition-all group flex flex-col justify-between">
                            <div>
                                <div class="w-12 h-12 bg-gray-100 text-gray-600 rounded-lg flex items-center justify-center mb-4 group-hover:bg-red-50 group-hover:text-red-500 transition-colors">
                                    <span class="material-symbols-outlined text-2xl">badge</span>
                                </div>
                                <h4 class="font-bold text-gray-800 mb-2">Data Anggota (Guru)</h4>
                                <p class="text-sm text-gray-500 mb-4">Laporan daftar guru-guru yang terdaftar dalam sistem dan memiliki akses ke perpustakaan.</p>
                            </div>
                            <a href="print_report.php?type=teacher_data" target="_blank" class="w-full text-center px-4 py-2 bg-red-600 text-white font-bold rounded-lg hover:bg-red-700 transition-colors flex justify-center items-center gap-2">
                                <span class="material-symbols-outlined text-sm">print</span> Cetak Laporan
                            </a>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Settings (Redesigned) -->
            <section id="settings" class="page-section hidden">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 lg:gap-8">
                    <!-- Profile Card & Logo -->
                    <div class="lg:col-span-1 flex flex-col sm:flex-row lg:flex-col gap-4 lg:gap-6">
                        <!-- Admin Profile -->
                        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-5 sm:p-6 text-center flex-1">
                            <div
                                class="w-24 h-24 bg-gradient-to-br from-blue-500 to-blue-700 rounded-full flex items-center justify-center text-white text-3xl font-bold mx-auto mb-4 shadow-lg shadow-blue-500/30">
                                <span class="material-symbols-outlined text-4xl">admin_panel_settings</span>
                            </div>
                            <h3 class="text-xl font-bold text-gray-800">
                                <?php echo htmlspecialchars($_SESSION['user_name']); ?>
                            </h3>
                            <p class="text-sm text-gray-500 mb-4">Super Administrator</p>
                            <div
                                class="inline-flex items-center gap-2 px-3 py-1 bg-green-50 text-green-600 rounded-full text-xs font-bold">
                                <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span> Active Now
                            </div>
                        </div>

                        <!-- School Branding -->
                        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-5 sm:p-6 flex-1 flex flex-col">
                            <h4 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                                <span class="material-symbols-outlined text-blue-500">school</span> Branding Sekolah
                            </h4>
                            <div class="text-center">
                                <div class="w-full h-32 bg-gray-50 rounded-xl border-2 border-dashed border-gray-200 flex items-center justify-center mb-4 overflow-hidden relative group cursor-pointer"
                                    onclick="document.getElementById('logoInput').click()">
                                    <img src="../../assets/img/school_logo.png?v=<?php echo time(); ?>"
                                        onerror="this.src='data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIyNCIgaGVpZ2h0PSIyNCIgZmlsbD0ibm9uZSIgc3Ryb2tlPSIjOTRhM2I4IiBzdHJva2Utd2lkdGg9IjIiIHN0cm9rZS1saW5lY2FwPSJyb3VuZCIgc3Ryb2tlLWxpbmVqb2luPSJyb3VuZCI+PHBhdGggZD0iTTEyIDJMMiA3bDEwIDUgMTAtNS0xMC01ek0yIDE3bDEwIDUgMTAtNV0yIDEybDEwIDUgMTAtNXoiLz48L3N2Zz4='"
                                        class="w-full h-full object-contain p-2" id="logoPreview">
                                    <div
                                        class="absolute inset-0 bg-black/50 flex items-center justify-center text-white opacity-0 group-hover:opacity-100 transition-opacity">
                                        <span class="text-xs font-bold">Ganti Logo</span>
                                    </div>
                                </div>
                                <input type="file" id="logoInput" class="hidden" accept="image/*"
                                    onchange="uploadLogo(this)">
                                <p class="text-xs text-gray-400">Klik gambar untuk mengubah logo sekolah. Format:
                                    PNG/JPG (Max 2MB)</p>
                            </div>
                        </div>
                    </div>

                    <!-- Edit Form -->
                    <div class="lg:col-span-2">
                        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-5 sm:p-8">
                            <div class="mb-6 pb-6 border-b border-gray-100">
                                <h3 class="text-xl font-bold text-gray-800 flex items-center gap-2">
                                    <span class="material-symbols-outlined text-gray-400">manage_accounts</span> Edit
                                    Profile
                                </h3>
                                <p class="text-gray-500 text-sm mt-1">Perbarui informasi akun administrator Anda</p>
                            </div>

                            <form id="profileForm" class="space-y-5">
                                <input type="hidden" name="action" value="update_profile">

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                    <div>
                                        <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Nama
                                            Lengkap</label>
                                        <div class="relative">
                                            <span
                                                class="absolute left-4 top-1/2 -translate-y-1/2 material-symbols-outlined text-gray-400">badge</span>
                                            <input type="text" name="full_name"
                                                value="<?php echo htmlspecialchars($_SESSION['user_name']); ?>"
                                                class="w-full pl-12 pr-4 py-3 rounded-xl border border-gray-200 bg-gray-50 text-sm font-medium focus:outline-none focus:border-blue-500 focus:bg-white transition-all">
                                        </div>
                                    </div>
                                    <div>
                                        <label
                                            class="block text-xs font-bold text-gray-500 uppercase mb-2">Username</label>
                                        <div class="relative">
                                            <span
                                                class="absolute left-4 top-1/2 -translate-y-1/2 material-symbols-outlined text-gray-400">person</span>
                                            <input type="text" name="username"
                                                value="<?php echo htmlspecialchars($_SESSION['identifier']); ?>"
                                                class="w-full pl-12 pr-4 py-3 rounded-xl border border-gray-200 bg-gray-50 text-sm font-medium focus:outline-none focus:border-blue-500 focus:bg-white transition-all">
                                        </div>

                                    </div>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                    <div>
                                        <label
                                            class="block text-xs font-bold text-gray-500 uppercase mb-2">Email</label>
                                        <div class="relative">
                                            <span
                                                class="absolute left-4 top-1/2 -translate-y-1/2 material-symbols-outlined text-gray-400">mail</span>
                                            <input type="email" name="email"
                                                value="<?php echo htmlspecialchars($currentUser['email'] ?? ''); ?>"
                                                class="w-full pl-12 pr-4 py-3 rounded-xl border border-gray-200 bg-gray-50 text-sm font-medium focus:outline-none focus:border-blue-500 focus:bg-white transition-all">
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-gray-500 uppercase mb-2">No.
                                            WhatsApp</label>
                                        <div class="relative">
                                            <span
                                                class="absolute left-4 top-1/2 -translate-y-1/2 material-symbols-outlined text-gray-400">call</span>
                                            <input type="text" name="phone"
                                                value="<?php echo htmlspecialchars($currentUser['phone'] ?? ''); ?>"
                                                placeholder="08xxxxxxxxxx"
                                                class="w-full pl-12 pr-4 py-3 rounded-xl border border-gray-200 bg-gray-50 text-sm font-medium focus:outline-none focus:border-blue-500 focus:bg-white transition-all"
                                                oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                                        </div>
                                    </div>
                                </div>

                                <div class="bg-blue-50 p-5 rounded-xl border border-blue-100 mt-2">
                                    <h4 class="text-sm font-bold text-blue-800 mb-4 flex items-center gap-2">
                                        <span class="material-symbols-outlined text-lg">lock_reset</span> Keamanan
                                        (Opsional)
                                    </h4>

                                    <div class="mb-4">
                                        <label class="block text-xs font-bold text-blue-600/70 uppercase mb-2">Password
                                            Lama</label>
                                        <div class="relative">
                                            <span
                                                class="absolute left-4 top-1/2 -translate-y-1/2 material-symbols-outlined text-gray-400">lock</span>
                                            <input type="password" name="old_password" id="oldPassword"
                                                placeholder="Masukkan password lama anda"
                                                class="w-full pl-12 pr-10 py-3 rounded-xl border border-blue-200 bg-white text-sm focus:outline-none focus:border-blue-500">
                                            <button type="button" onclick="toggleAdminPass('oldPassword', 'eyeOld')"
                                                class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 cursor-pointer">
                                                <span class="material-symbols-outlined text-lg"
                                                    id="eyeOld">visibility_off</span>
                                            </button>
                                        </div>
                                        <p class="text-[10px] text-blue-400 mt-1">*Wajib diisi jika ingin mengubah
                                            password baru</p>
                                    </div>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                        <div>
                                            <label
                                                class="block text-xs font-bold text-blue-600/70 uppercase mb-2">Password
                                                Baru</label>
                                            <div class="relative">
                                                <input type="password" name="new_password" id="newPassword"
                                                    placeholder="Kosongkan jika tidak diubah"
                                                    class="w-full px-4 py-3 pr-10 rounded-xl border border-blue-200 bg-white text-sm focus:outline-none focus:border-blue-500">
                                                <button type="button" onclick="toggleAdminPass('newPassword', 'eyeNew')"
                                                    class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 cursor-pointer">
                                                    <span class="material-symbols-outlined text-lg"
                                                        id="eyeNew">visibility_off</span>
                                                </button>
                                            </div>
                                        </div>
                                        <div>
                                            <label
                                                class="block text-xs font-bold text-blue-600/70 uppercase mb-2">Konfirmasi
                                                Password</label>
                                            <div class="relative">
                                                <input type="password" name="confirm_password" id="confirmPassword"
                                                    placeholder="Ulangi password baru"
                                                    class="w-full px-4 py-3 pr-10 rounded-xl border border-blue-200 bg-white text-sm focus:outline-none focus:border-blue-500">
                                                <button type="button"
                                                    onclick="toggleAdminPass('confirmPassword', 'eyeConfirm')"
                                                    class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 cursor-pointer">
                                                    <span class="material-symbols-outlined text-lg"
                                                        id="eyeConfirm">visibility_off</span>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="flex justify-end pt-4">
                                    <button type="submit"
                                        class="px-8 py-3 bg-gradient-to-r from-blue-600 to-blue-700 text-white font-bold rounded-xl shadow-lg shadow-blue-500/30 hover:shadow-blue-500/50 hover:scale-[1.02] transition-all flex items-center gap-2">
                                        <span class="material-symbols-outlined">save</span> Simpan Perubahan
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Struktur Pengurus Manager -->
            <section id="struktur_pengurus" class="page-section hidden">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="p-6 border-b border-gray-200 flex justify-between items-center">
                        <div>
                            <h3 class="text-lg font-bold text-gray-800">Manajemen Struktur Pengurus</h3>
                            <p class="text-xs text-gray-500 mt-1">Kelola data pengurus perpustakaan yang akan ditampilkan di landing page.</p>
                        </div>
                        <button onclick="openPengurusModal()" class="px-4 py-2 bg-blue-600 text-white font-bold rounded-lg hover:bg-blue-700 transition-colors flex items-center gap-2 text-sm shadow-md shadow-blue-200">
                            <span class="material-symbols-outlined text-lg">add</span> Tambah Pengurus
                        </button>
                    </div>
                    <div class="p-6">
                        <div id="pengurusCardContainer" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                            <!-- Pengurus List will be loaded here -->
                        </div>
                    </div>
                </div>
            </section>

            <!-- ==================== LOG AKTIVITAS ==================== -->
            <section id="activity_logs" class="page-section hidden">
                <div class="space-y-6">
                    <!-- Header & Filters -->
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-xl flex items-center justify-center shadow-lg">
                                    <span class="material-symbols-outlined text-white text-2xl">history</span>
                                </div>
                                <div>
                                    <h2 class="text-xl font-bold text-gray-800">Log Aktivitas Sistem</h2>
                                    <p class="text-sm text-gray-500">Pantau semua aktivitas pengguna di sistem perpustakaan</p>
                                </div>
                            </div>
                            <button onclick="loadActivityLogs()" class="flex items-center gap-2 px-4 py-2.5 bg-indigo-50 text-indigo-600 rounded-xl font-semibold text-sm hover:bg-indigo-100 transition-all">
                                <span class="material-symbols-outlined text-lg">refresh</span> Refresh
                            </button>
                        </div>

                        <!-- Filter Bar -->
                        <div class="flex flex-col sm:flex-row gap-3">
                            <div class="flex-1 relative">
                                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-xl">search</span>
                                <input type="text" id="logSearchInput" placeholder="Cari nama, aksi, atau detail..."
                                    class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-400 transition-all"
                                    oninput="filterActivityLogs()">
                            </div>
                            <select id="logRoleFilter" onchange="filterActivityLogs()"
                                class="px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-400 transition-all cursor-pointer">
                                <option value="">Semua Role</option>
                                <option value="admin">Admin</option>
                                <option value="teacher">Guru</option>
                                <option value="student">Siswa</option>
                            </select>
                            <select id="logActionFilter" onchange="filterActivityLogs()"
                                class="px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-400 transition-all cursor-pointer">
                                <option value="">Semua Aksi</option>
                                <option value="Login">Login</option>
                                <option value="Logout">Logout</option>
                                <option value="Tambah Buku">Tambah Buku</option>
                                <option value="Hapus Buku">Hapus Buku</option>
                                <option value="Setujui Peminjaman">Setujui Peminjaman</option>
                                <option value="Tolak Peminjaman">Tolak Peminjaman</option>
                                <option value="Konfirmasi Pengembalian">Konfirmasi Pengembalian</option>
                                <option value="Ajukan Peminjaman">Ajukan Peminjaman</option>
                                <option value="Ajukan Pengembalian">Ajukan Pengembalian</option>
                                <option value="Batalkan Peminjaman">Batalkan Peminjaman</option>
                                <option value="Setujui Guru">Setujui Guru</option>
                                <option value="Tolak Guru">Tolak Guru</option>
                                <option value="Hapus Guru">Hapus Guru</option>
                                <option value="Hapus Siswa">Hapus Siswa</option>
                            </select>
                        </div>
                    </div>

                    <!-- Stats Cards -->
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-blue-50 rounded-lg flex items-center justify-center">
                                    <span class="material-symbols-outlined text-blue-500">query_stats</span>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500 font-medium">Total Log</p>
                                    <p class="text-xl font-bold text-gray-800" id="logStatTotal">0</p>
                                </div>
                            </div>
                        </div>
                        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-green-50 rounded-lg flex items-center justify-center">
                                    <span class="material-symbols-outlined text-green-500">login</span>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500 font-medium">Login Hari Ini</p>
                                    <p class="text-xl font-bold text-gray-800" id="logStatLoginToday">0</p>
                                </div>
                            </div>
                        </div>
                        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-amber-50 rounded-lg flex items-center justify-center">
                                    <span class="material-symbols-outlined text-amber-500">swap_horiz</span>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500 font-medium">Transaksi Hari Ini</p>
                                    <p class="text-xl font-bold text-gray-800" id="logStatTransToday">0</p>
                                </div>
                            </div>
                        </div>
                        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-purple-50 rounded-lg flex items-center justify-center">
                                    <span class="material-symbols-outlined text-purple-500">people</span>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500 font-medium">User Aktif Hari Ini</p>
                                    <p class="text-xl font-bold text-gray-800" id="logStatActiveUsers">0</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Logs Table -->
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-sm">
                                <thead class="bg-gradient-to-r from-gray-50 to-gray-100 text-gray-600 sticky top-0 z-10">
                                    <tr>
                                        <th class="px-6 py-4 font-semibold text-xs uppercase tracking-wider">#</th>
                                        <th class="px-6 py-4 font-semibold text-xs uppercase tracking-wider">Waktu</th>
                                        <th class="px-6 py-4 font-semibold text-xs uppercase tracking-wider">Pengguna</th>
                                        <th class="px-6 py-4 font-semibold text-xs uppercase tracking-wider">Role</th>
                                        <th class="px-6 py-4 font-semibold text-xs uppercase tracking-wider">Aksi</th>
                                        <th class="px-6 py-4 font-semibold text-xs uppercase tracking-wider">Detail</th>
                                    </tr>
                                </thead>
                                <tbody id="activityLogsTableBody" class="divide-y divide-gray-100">
                                    <tr>
                                        <td colspan="6" class="px-6 py-16 text-center">
                                            <div class="flex flex-col items-center">
                                                <span class="material-symbols-outlined text-5xl text-gray-300 mb-3">history</span>
                                                <p class="text-gray-400 font-medium">Klik "Refresh" untuk memuat data log</p>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <!-- Pagination -->
                        <div class="flex items-center justify-between px-6 py-4 border-t border-gray-100 bg-gray-50/50">
                            <p class="text-sm text-gray-500" id="logPaginationInfo">Menampilkan 0 dari 0 data</p>
                            <div class="flex items-center gap-2">
                                <button onclick="changeLogPage(-1)" class="px-3 py-1.5 text-sm font-medium text-gray-600 bg-white border border-gray-200 rounded-lg hover:bg-gray-50 transition-all disabled:opacity-50" id="logPrevBtn" disabled>
                                    <span class="material-symbols-outlined text-base">chevron_left</span>
                                </button>
                                <span class="text-sm font-semibold text-gray-700" id="logPageNum">1</span>
                                <button onclick="changeLogPage(1)" class="px-3 py-1.5 text-sm font-medium text-gray-600 bg-white border border-gray-200 rounded-lg hover:bg-gray-50 transition-all disabled:opacity-50" id="logNextBtn" disabled>
                                    <span class="material-symbols-outlined text-base">chevron_right</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

        </div>
    </main>

    <!-- Book Modal (Add/Edit) -->
    <div id="bookModal" class="fixed inset-0 z-50 hidden items-center justify-center p-4">
        <div class="absolute inset-0 bg-black/50 backdrop-blur-sm"></div>
        <div class="bg-white w-full max-w-2xl rounded-2xl shadow-2xl relative z-10 flex flex-col max-h-[90vh]">
            <div class="p-6 border-b border-gray-100 flex justify-between items-center">
                <h3 class="text-xl font-bold text-gray-800" id="bookModalTitle">Tambah Buku Baru</h3>
                <button onclick="closeBookModal()" class="text-gray-400 hover:text-gray-600"><span
                        class="material-symbols-outlined">close</span></button>
            </div>
            <div class="flex-1 overflow-y-auto p-6 custom-scrollbar">
                <form id="bookForm" class="space-y-4">
                    <input type="hidden" name="action" id="bookAction" value="add_book">
                    <input type="hidden" name="id" id="bookId" value="">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Judul Buku</label>
                            <input type="text" name="title" id="bookTitle" required
                                class="w-full px-4 py-2 rounded-lg border border-gray-200 bg-gray-50 text-sm focus:border-blue-500 focus:bg-white transition-all outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Stok</label>
                            <input type="number" name="stock" id="bookStock" value="1" min="0"
                                class="w-full px-4 py-2 rounded-lg border border-gray-200 bg-gray-50 text-sm focus:border-blue-500 focus:bg-white transition-all outline-none">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Kategori</label>
                        <select name="category" id="bookCategory"
                            class="w-full px-4 py-2 rounded-lg border border-gray-200 bg-gray-50 text-sm focus:border-blue-500 focus:bg-white transition-all outline-none appearance-none">
                            <optgroup label="Mata Pelajaran">
                                <option value="Agama">Agama</option>
                                <option value="Agama Islam">Agama Islam</option>
                                <option value="Agama Kristen">Agama Kristen</option>
                                <option value="Agama Katolik">Agama Katolik</option>
                                <option value="Agama Hindu">Agama Hindu</option>
                                <option value="Agama Buddha">Agama Buddha</option>
                                <option value="Agama Khonghucu">Agama Khonghucu</option>
                                <option value="PKN">Pendidikan Pancasila dan Kewarganegaraan (PKN)</option>
                                <option value="Bahasa Indonesia">Bahasa Indonesia</option>
                                <option value="Bahasa Inggris">Bahasa Inggris</option>
                                <option value="Bahasa Daerah">Bahasa Daerah</option>
                                <option value="Bahasa Asing">Bahasa Asing</option>
                                <option value="Matematika">Matematika</option>
                                <option value="IPA">Ilmu Pengetahuan Alam (IPA)</option>
                                <option value="Biologi">Biologi</option>
                                <option value="Fisika">Fisika</option>
                                <option value="Kimia">Kimia</option>
                                <option value="IPS">Ilmu Pengetahuan Sosial (IPS)</option>
                                <option value="Geografi">Geografi</option>
                                <option value="Sejarah">Sejarah</option>
                                <option value="Sosiologi">Sosiologi</option>
                                <option value="Ekonomi">Ekonomi</option>
                                <option value="Seni Budaya">Seni Budaya</option>
                                <option value="PJOK">Pendidikan Jasmani (PJOK)</option>
                                <option value="Informatika">Informatika</option>
                                <option value="Prakarya">Prakarya</option>
                                <option value="Muatan Lokal">Muatan Lokal</option>
                            </optgroup>
                            <optgroup label="Fiksi & Sastra">
                                <option value="Fiksi">Fiksi</option>
                                <option value="Novel">Novel</option>
                                <option value="Cerpen">Cerita Pendek (Cerpen)</option>
                                <option value="Puisi">Puisi</option>
                                <option value="Drama">Drama / Naskah Teater</option>
                                <option value="Sastra">Sastra</option>
                                <option value="Dongeng">Dongeng & Cerita Rakyat</option>
                                <option value="Fantasi">Fantasi</option>
                                <option value="Fiksi Ilmiah">Fiksi Ilmiah (Sci-Fi)</option>
                                <option value="Misteri">Misteri</option>
                                <option value="Petualangan">Petualangan</option>
                                <option value="Komik">Komik & Novel Grafis</option>
                                <option value="Mitos & Legenda">Mitos & Legenda</option>
                            </optgroup>
                            <optgroup label="Non-Fiksi & Referensi">
                                <option value="Non-Fiksi">Non-Fiksi</option>
                                <option value="Sains">Sains</option>
                                <option value="Referensi">Referensi</option>
                                <option value="Kamus">Kamus</option>
                                <option value="Ensiklopedia">Ensiklopedia</option>
                                <option value="Atlas">Peta & Atlas</option>
                                <option value="Biografi">Biografi</option>
                                <option value="Motivasi">Motivasi & Pengembangan Diri</option>
                                <option value="Psikologi">Psikologi</option>
                                <option value="Filsafat">Filsafat</option>
                                <option value="Sosial">Sosial</option>
                                <option value="Bisnis">Bisnis</option>
                                <option value="Kesehatan">Kesehatan</option>
                                <option value="Pertanian">Pertanian & Perkebunan</option>
                                <option value="Peternakan">Peternakan & Perikanan</option>
                                <option value="Tata Boga">Kuliner & Tata Boga</option>
                                <option value="Tata Busana">Busana & Tata Rias</option>
                                <option value="Lingkungan">Lingkungan Hidup</option>
                                <option value="Teknologi">Teknologi</option>
                                <option value="Jurnalistik">Jurnalistik & Komunikasi</option>
                            </optgroup>
                            <optgroup label="Kategori Lainnya">
                                <option value="Anak-anak">Anak-anak</option>
                                <option value="Remaja">Remaja</option>
                                <option value="Lainnya">Lainnya</option>
                            </optgroup>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Sinopsis / Deskripsi</label>
                        <textarea name="description" id="bookDesc" rows="3"
                            class="w-full px-4 py-2 rounded-lg border border-gray-200 bg-gray-50 text-sm focus:border-blue-500 focus:bg-white transition-all outline-none"></textarea>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Cover Image</label>
                        <div class="flex items-center gap-2 mb-2">
                            <input type="file" name="cover_image" id="bookCoverImage" onchange="toggleClearCoverBtn()"
                                class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                            <button type="button" id="clearCoverBtn" onclick="clearCoverImage()"
                                class="hidden shrink-0 text-red-500 hover:text-red-700 p-2 rounded-full hover:bg-red-50 transition-colors"
                                title="Hapus Gambar Terpilih">
                                <span class="material-symbols-outlined text-lg">close</span>
                            </button>
                        </div>
                        <input type="text" name="cover_url" id="bookCoverUrl" placeholder="Or paste Image URL here"
                            class="w-full px-4 py-2 rounded-lg border border-gray-200 bg-gray-50 text-sm focus:border-blue-500 focus:bg-white transition-all outline-none">
                    </div>
                </form>
            </div>
            <div class="p-6 border-t border-gray-100 flex justify-end gap-3">
                <button onclick="closeBookModal()"
                    class="px-6 py-2.5 rounded-xl bg-gray-100 text-gray-600 font-bold hover:bg-gray-200 transition-colors">Batal</button>
                <button onclick="submitBookForm()"
                    class="px-6 py-2.5 rounded-xl bg-blue-600 text-white font-bold hover:bg-blue-700 transition-colors shadow-lg shadow-blue-500/30">Simpan
                    Buku</button>
            </div>
        </div>
    </div>

    <!-- Fast Book Modal -->
    <div id="fastBookModal" class="fixed inset-0 z-[60] hidden items-center justify-center p-4">
        <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" onclick="closeFastBookModal()"></div>
        <div
            class="bg-white w-full max-w-3xl rounded-2xl shadow-2xl relative z-10 flex flex-col max-h-[90vh] animate-popup">
            <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-gray-50 rounded-t-2xl">
                <div>
                    <h3 class="text-xl font-bold text-gray-800 flex items-center gap-2">
                        <span class="material-symbols-outlined text-green-600">document_scanner</span>
                        Tambah Buku Cepat
                    </h3>
                    <p class="text-xs text-gray-500 mt-1">Sistem otomatis mendeteksi buku dari foto untuk mempercepat
                        input data.</p>
                </div>
                <button onclick="closeFastBookModal()"
                    class="text-gray-400 hover:text-gray-600 p-2 rounded-full hover:bg-gray-200 transition-colors">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>
            <div class="flex-1 overflow-y-auto p-6 custom-scrollbar space-y-6">
                <!-- Upload Area -->
                <div id="fastUploadArea"
                    class="border-2 border-dashed border-gray-300 rounded-2xl p-8 text-center transition-all hover:bg-gray-50 hover:border-green-400 group">
                    <input type="file" id="fastBookImage" accept="image/*" class="hidden"
                        onchange="handleFastBookImage(this)">
                    <div class="flex flex-col items-center justify-center cursor-pointer"
                        onclick="document.getElementById('fastBookImage').click()">
                        <div
                            class="w-16 h-16 bg-green-50 text-green-600 rounded-full flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                            <span class="material-symbols-outlined text-3xl">add_photo_alternate</span>
                        </div>
                        <h4 class="text-gray-700 font-bold mb-1">Klik untuk unggah foto daftar buku</h4>
                        <p class="text-xs text-gray-400">Format: JPG, PNG maksimal 5MB.</p>
                    </div>
                </div>

                <!-- Preview Area -->
                <div id="fastPreviewArea" class="hidden space-y-4">
                    <div class="flex gap-4">
                        <div class="w-1/3 shrink-0 relative rounded-xl overflow-hidden border border-gray-200 bg-gray-100 shadow-sm flex items-center justify-center"
                            style="height: 200px;">
                            <img id="fastPreviewImg" src="" class="w-full h-full object-cover">
                            <div
                                class="absolute inset-0 bg-black/40 flex items-center justify-center gap-2 opacity-0 hover:opacity-100 transition-opacity">
                                <button type="button" onclick="document.getElementById('fastBookImage').click()"
                                    class="p-2 bg-white text-gray-700 rounded-full hover:bg-gray-100"
                                    title="Ganti Foto">
                                    <span class="material-symbols-outlined text-sm">edit</span>
                                </button>
                                <button type="button" onclick="clearFastBookImage()"
                                    class="p-2 bg-red-500 text-white rounded-full hover:bg-red-600" title="Hapus Foto">
                                    <span class="material-symbols-outlined text-sm">delete</span>
                                </button>
                            </div>
                        </div>
                        <div class="flex-1 flex flex-col justify-center">
                            <h4 class="font-bold text-gray-800 text-sm md:text-base">Mendeteksi Buku...</h4>
                            <p class="text-xs text-gray-500 mb-3" id="fastStatusText">Sistem sedang memproses gambar
                                Anda menggunakan OCR. Harap tunggu sebentar.</p>
                            <div class="relative w-full h-2 bg-gray-100 rounded-full overflow-hidden"
                                id="fastProgressBarContainer">
                                <div class="absolute top-0 left-0 h-full bg-green-500 rounded-full w-0"
                                    id="fastProgressBar" style="transition: width 0.1s ease;"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Results Area -->
                <div id="fastResultsArea" class="hidden">
                    <div class="flex items-center justify-between mb-3 border-b border-gray-100 pb-2">
                        <h4 class="font-bold text-gray-800 text-sm flex items-center gap-2">
                            <span class="material-symbols-outlined text-green-500">check_circle</span>
                            Daftar Buku Terdeteksi: <span id="fastResultCount" class="text-green-600 font-bold">0</span>
                        </h4>
                    </div>
                    <div
                        class="border border-gray-200 rounded-xl overflow-hidden shadow-sm max-h-60 overflow-y-auto custom-scrollbar">
                        <table class="w-full text-left text-sm border-collapse bg-white">
                            <thead
                                class="bg-gray-50 text-gray-500 sticky top-0 border-b border-gray-200 shadow-sm z-10">
                                <tr>
                                    <th class="py-2 px-4 font-bold w-12 text-center border-r border-gray-200">No</th>
                                    <th class="py-2 px-4 font-bold border-r border-gray-200">Judul Buku</th>
                                    <th class="py-2 px-4 font-bold border-r border-gray-200 w-40">Kategori</th>
                                    <th class="py-2 px-4 font-bold text-center w-24 border-r border-gray-200">Stok</th>
                                    <th class="py-2 px-4 font-bold text-center w-24">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="fastResultsBody" class="text-gray-700 divide-y divide-gray-100">
                                <!-- Hasil akan di-inject disini via JS -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="p-6 border-t border-gray-100 bg-gray-50 rounded-b-2xl flex justify-between gap-3 items-center">
                <p class="text-[10px] text-gray-400 flex items-center gap-1 w-1/2">
                    <span class="material-symbols-outlined text-[14px]">info</span> Pastikan tidak ada kesalahan sebelum
                    menambah buku ke database.
                </p>
                <div class="flex gap-3">
                    <button onclick="closeFastBookModal()"
                        class="px-5 py-2.5 rounded-xl bg-white border border-gray-300 text-gray-600 font-bold hover:bg-gray-50 transition-colors">Tidak
                        Jadi Tambah Buku</button>
                    <button onclick="submitFastBooks()" id="fastSubmitBtn" disabled
                        class="px-5 py-2.5 rounded-xl bg-green-600 text-white font-bold hover:bg-green-700 transition-colors shadow-lg shadow-green-500/30 disabled:opacity-50 disabled:cursor-not-allowed flex items-center gap-2">
                        <span class="material-symbols-outlined text-sm">cloud_upload</span> Tambah Buku
                    </button>
                </div>
            </div>
        </div>
    </div>



    <!-- Modal Tambah Pengurus -->
    <div id="pengurusModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl w-full max-w-lg shadow-2xl scale-95 opacity-0 transition-all duration-300 transform" id="pengurusModalContent">
            <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-gray-50/50 rounded-t-2xl">
                <div>
                    <h3 class="text-xl font-bold text-gray-800" id="pengurusModalTitle">Tambah Pengurus</h3>
                    <p class="text-sm text-gray-500 mt-1">Isi data diri pengurus perpustakaan</p>
                </div>
                <button onclick="closePengurusModal()" class="w-8 h-8 flex items-center justify-center rounded-lg text-gray-400 hover:text-gray-600 hover:bg-gray-100 transition-colors">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>
            <form id="pengurusForm" class="p-6 space-y-5" onsubmit="event.preventDefault(); submitPengurusForm();" enctype="multipart/form-data">
                <input type="hidden" id="pengurusId" name="id">
                <input type="hidden" id="pengurusAction" name="action" value="add">
                
                <div class="flex gap-6">
                    <div class="w-32 shrink-0">
                        <label class="block text-sm font-bold text-gray-700 mb-2">Foto (Opsional)</label>
                        <div class="relative group cursor-pointer w-full aspect-[3/4] bg-gray-100 rounded-xl overflow-hidden border-2 border-dashed border-gray-300 hover:border-blue-500 transition-colors" onclick="document.getElementById('pengurusPhoto').click()">
                            <img id="pengurusPhotoPreview" src="" class="w-full h-full object-cover hidden">
                            <div id="pengurusPhotoPlaceholder" class="absolute inset-0 flex flex-col items-center justify-center text-gray-400 group-hover:text-blue-500 transition-colors">
                                <span class="material-symbols-outlined text-3xl mb-1">add_photo_alternate</span>
                                <span class="text-[10px] font-bold">Upload</span>
                            </div>
                        </div>
                        <input type="file" id="pengurusPhoto" name="photo" accept="image/*" class="hidden" onchange="previewPengurusPhoto(this)">
                    </div>
                    
                    <div class="flex-1 space-y-4">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Nama Lengkap</label>
                            <input type="text" id="pengurusName" name="name" required class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Jabatan / Posisi</label>
                            <input type="text" id="pengurusPosition" name="position" required class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all text-sm" placeholder="Misal: Kepala Perpustakaan">
                        </div>
                    </div>
                </div>
                
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Nomor WhatsApp</label>
                        <input type="text" id="pengurusPhone" name="phone" class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all text-sm" placeholder="Misal: 08123456789">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Email</label>
                        <input type="email" id="pengurusEmail" name="email" class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all text-sm">
                    </div>
                </div>

                <div class="pt-4 flex justify-end gap-3 border-t border-gray-100">
                    <button type="button" onclick="closePengurusModal()" class="px-5 py-2.5 text-sm font-bold text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-xl transition-colors">Batal</button>
                    <button type="submit" class="px-5 py-2.5 text-sm font-bold text-white bg-blue-600 hover:bg-blue-700 rounded-xl transition-colors shadow-lg shadow-blue-200 flex items-center gap-2">
                        <span class="material-symbols-outlined text-[18px]">save</span> Simpan Pengurus
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Student Edit Modal -->
    <div id="studentModal" class="fixed inset-0 z-50 hidden items-center justify-center p-4">
        <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" onclick="closeStudentModal()"></div>
        <div class="bg-white w-full max-w-md rounded-2xl shadow-2xl relative z-10 animate-popup">
            <div class="p-6 border-b border-gray-100">
                <h3 class="text-xl font-bold text-gray-800">Edit Data Siswa</h3>
            </div>
            <div class="p-6">
                <form id="studentForm" class="space-y-4">
                    <input type="hidden" name="action" value="update_student">
                    <input type="hidden" name="id" id="studentId" value="">

                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Nama Lengkap</label>
                        <input type="text" name="full_name" id="studentName"
                            class="w-full px-4 py-2 rounded-lg border border-gray-200 bg-gray-50 text-sm">
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Username</label>
                            <input type="text" name="username" id="studentNisn"
                                class="w-full px-4 py-2 rounded-lg border border-gray-200 bg-gray-50 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Kelas</label>
                            <input type="text" name="class" id="studentClass"
                                class="w-full px-4 py-2 rounded-lg border border-gray-200 bg-gray-50 text-sm">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Email</label>
                        <input type="email" name="email" id="studentEmail"
                            class="w-full px-4 py-2 rounded-lg border border-gray-200 bg-gray-50 text-sm">
                    </div>
                    <div class="bg-blue-50 p-4 rounded-xl border border-blue-100">
                        <h4 class="text-xs font-bold text-blue-800 uppercase mb-3 flex items-center gap-2">
                            <span class="material-symbols-outlined text-sm">lock_reset</span> Keamanan Akun
                        </h4>

                        <!-- Password Siswa -->
                        <div class="mb-4">
                            <label class="block text-[10px] font-bold text-blue-600/70 uppercase mb-1">Password
                                Siswa</label>
                            <div class="relative">
                                <span
                                    class="absolute left-3 top-1/2 -translate-y-1/2 material-symbols-outlined text-gray-400 text-lg">key</span>
                                <input type="password" id="studentPasswordHash" value="" readonly
                                    class="w-full pl-10 pr-10 py-2 rounded-lg border border-blue-200 bg-white text-gray-800 text-sm font-medium focus:outline-none">
                                <button type="button"
                                    onclick="toggleStudentPass('studentPasswordHash', 'studentEyeHash')"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 transition-colors cursor-pointer">
                                    <span class="material-symbols-outlined text-lg"
                                        id="studentEyeHash">visibility_off</span>
                                </button>
                            </div>
                            <p class="text-[10px] text-gray-500 mt-1 flex items-start gap-1">
                                <span class="material-symbols-outlined text-[10px] mt-0.5">info</span>
                                <span>Jika password terlihat seperti kode acak ($2y$...), berarti siswa ini mendaftar
                                    dengan sistem lama. Silakan "Ganti Password" di bawah agar bisa dilihat
                                    normal.</span>
                            </p>
                        </div>

                        <div class="space-y-3 pt-2 border-t border-blue-200/50">
                            <p class="text-[10px] text-blue-600 font-bold mb-2">Ganti Password (Opsional)</p>
                            <div class="relative">
                                <input type="password" name="password" id="studentPassword"
                                    placeholder="Masukkan password baru jika ingin mengubah"
                                    class="w-full px-4 py-2 pr-10 rounded-lg border border-blue-200 bg-white text-sm focus:outline-none focus:border-blue-500 placeholder-blue-300">
                                <button type="button" onclick="toggleStudentPass('studentPassword', 'studentEye1')"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 text-blue-400 hover:text-blue-600 transition-colors cursor-pointer">
                                    <span class="material-symbols-outlined text-lg"
                                        id="studentEye1">visibility_off</span>
                                </button>
                            </div>
                            <div class="relative">
                                <input type="password" name="confirm_password" id="studentConfirmPassword"
                                    placeholder="Konfirmasi password baru"
                                    class="w-full px-4 py-2 pr-10 rounded-lg border border-blue-200 bg-white text-sm focus:outline-none focus:border-blue-500 placeholder-blue-300">
                                <button type="button"
                                    onclick="toggleStudentPass('studentConfirmPassword', 'studentEye2')"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 text-blue-400 hover:text-blue-600 transition-colors cursor-pointer">
                                    <span class="material-symbols-outlined text-lg"
                                        id="studentEye2">visibility_off</span>
                                </button>
                            </div>
                            <p class="text-[10px] text-blue-500 italic flex items-start gap-1">
                                <span class="material-symbols-outlined text-[10px] mt-0.5">info</span>
                                <span>Biarkan kolom password baru kosong jika Anda hanya ingin mengubah data profil
                                    (Nama, Kelas, dll).</span>
                            </p>
                        </div>
                    </div>
                </form>
            </div>
            <div class="p-6 border-t border-gray-100 flex justify-end gap-3">
                <button onclick="closeStudentModal()"
                    class="px-5 py-2 rounded-xl bg-gray-100 text-gray-600 font-bold">Batal</button>
                <button onclick="submitStudentForm()"
                    class="px-5 py-2 rounded-xl bg-blue-600 text-white font-bold">Update Siswa</button>
            </div>
        </div>
    </div>

    <!-- Custom Alert Modal -->
    <div id="customAlertModal" class="hidden fixed inset-0 z-[60] flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-black/40 backdrop-blur-sm transition-opacity" onclick="closeAlert()"></div>
        <div
            class="bg-white w-full max-w-sm rounded-2xl shadow-xl relative z-10 p-6 text-center transform transition-all scale-100">
            <div id="alertIcon"
                class="w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4 bg-green-100 text-green-600">
                <span class="material-symbols-outlined text-3xl">check_circle</span>
            </div>
            <h3 id="alertTitle" class="text-xl font-bold text-gray-800 mb-2">Success</h3>
            <p id="alertMessage" class="text-gray-500 text-sm mb-6">Operation completed successfully.</p>
            <button onclick="closeAlert()"
                class="w-full py-2.5 bg-gray-900 text-white rounded-xl font-bold hover:bg-gray-800 transition-colors">OK</button>
        </div>
    </div>

    <!-- Custom Confirm Modal -->
    <div id="customConfirmModal" class="hidden fixed inset-0 z-[60] flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-black/40 backdrop-blur-sm transition-opacity" onclick="closeConfirm(false)">
        </div>
        <div
            class="bg-white w-full max-w-sm rounded-2xl shadow-xl relative z-10 p-6 text-center transform transition-all scale-100">
            <div id="confirmIcon"
                class="w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4 bg-amber-100 text-amber-600">
                <span class="material-symbols-outlined text-3xl">help</span>
            </div>
            <h3 id="confirmTitle" class="text-xl font-bold text-gray-800 mb-2">Are you sure?</h3>
            <p id="confirmMessage" class="text-gray-500 text-sm mb-6">This action cannot be undone.</p>
            <div class="flex gap-3">
                <button id="confirmCancelBtn" onclick="closeConfirm(false)"
                    class="flex-1 py-2.5 bg-gray-100 text-gray-600 rounded-xl font-bold hover:bg-gray-200 transition-colors">Batal</button>
                <button id="confirmBtn" onclick="confirmAction()"
                    class="flex-1 py-2.5 bg-blue-600 text-white rounded-xl font-bold hover:bg-blue-700 transition-colors shadow-lg shadow-blue-500/30">Ya,
                    Lanjutkan</button>
            </div>
        </div>
    </div>

    <!-- Custom Prompt Modal -->
    <div id="customPromptModal" class="hidden fixed inset-0 z-[60] flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-black/40 backdrop-blur-sm transition-opacity" onclick="closePrompt(false)">
        </div>
        <div
            class="bg-white w-full max-w-md rounded-2xl shadow-xl relative z-10 p-6 transform transition-all scale-100">
            <div class="flex items-center gap-4 mb-6">
                <div class="w-12 h-12 rounded-xl flex items-center justify-center bg-blue-100 text-blue-600 shrink-0">
                    <span class="material-symbols-outlined text-2xl">edit_note</span>
                </div>
                <div>
                    <h3 id="promptTitle" class="text-lg font-bold text-gray-800">Input Needed</h3>
                    <p id="promptMessage" class="text-xs text-gray-500">Please enter details below</p>
                </div>
            </div>
            <div class="mb-6" id="promptInputContainer">
                <textarea id="promptInput" rows="3"
                    class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50 text-sm focus:border-blue-500 focus:bg-white transition-all outline-none resize-none"
                    placeholder="Type here..."></textarea>
            </div>
            <div class="flex justify-end gap-3">
                <button onclick="closePrompt(false)"
                    class="px-5 py-2.5 bg-gray-100 text-gray-600 rounded-xl font-bold hover:bg-gray-200 transition-colors">Batal</button>
                <button onclick="promptAction()"
                    class="px-5 py-2.5 bg-blue-600 text-white rounded-xl font-bold hover:bg-blue-700 transition-colors shadow-lg shadow-blue-500/30">Kirim</button>
            </div>
        </div>
    </div>

    <?php include '../../components/logout_modal.php'; ?>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        // Init
        document.addEventListener('DOMContentLoaded', () => {
            loadStats();
            loadRequests();
            loadReturnRequests();
            loadPendingTeachers(); // Cek pendaftaran guru yang menunggu ACC
            loadPendingStudents(); // Cek pendaftaran siswa
            loadFines();           // Init badge denda/hilang
            loadActiveLoans();     // Init badge Aktif Siswa & Guru
            // Auto-refresh every 30s
            setInterval(() => {
                loadRequests();
                loadReturnRequests();
                loadPendingTeachers();
                loadPendingStudents();
                loadFines();
                loadActiveLoans();  // Refresh badge aktif siswa/guru
            }, 30000);
        });

        // Navigation
        const navItems = document.querySelectorAll('.nav-item');
        const sections = document.querySelectorAll('.page-section');
        const pageTitle = document.getElementById('pageTitle');

        navItems.forEach(item => {
            item.addEventListener('click', (e) => {
                e.preventDefault();
                const page = item.dataset.page;

                // Update UI
                navItems.forEach(n => n.classList.remove('active'));
                item.classList.add('active');

                sections.forEach(s => s.classList.add('hidden'));
                document.getElementById(page).classList.remove('hidden');

                // Update Title
                const titles = {
                    'dashboard': 'Dashboard Overview',
                    'books': 'Manajemen Katalog Buku',
                    'requests': 'Persetujuan Peminjaman (Siswa)',
                    'requests_teacher': 'Persetujuan Peminjaman (Guru)',
                    'active_loans': 'Monitoring Peminjaman Aktif (Siswa)',
                    'active_loans_teacher': 'Monitoring Peminjaman Aktif (Guru)',
                    'return_requests': 'Konfirmasi Pengembalian Buku (Siswa)',
                    'return_requests_teacher': 'Konfirmasi Pengembalian Buku (Guru)',
                    'students': 'Database Siswa Terdaftar',
                    'pending_students': 'Persetujuan Pendaftaran Siswa',
                    'teachers': 'Database Guru Terdaftar',
                    'pending_teachers': 'Persetujuan Pendaftaran Guru Baru',
                    'associations': 'Asosiasi Wali Kelas & Siswa',
                    'reports': 'Laporan & Cetak PDF',
                    'settings': 'Pengaturan Admin',
                    'struktur_pengurus': 'Manajemen Struktur Pengurus',
                    'activity_logs': 'Log Aktivitas Sistem',
                    'fines': 'Manajemen Denda & Buku Hilang'
                };
                pageTitle.innerText = titles[page];

                // Load Data
                if (page === 'books') loadBooks();
                if (page === 'requests' || page === 'requests_teacher') loadRequests();
                if (page === 'students') loadStudents();
                if (page === 'pending_students') loadPendingStudents();
                if (page === 'teachers') loadTeachers();
                if (page === 'pending_teachers') loadPendingTeachers();
                if (page === 'associations') loadAssociations();
                if (page === 'active_loans' || page === 'active_loans_teacher') loadActiveLoans();
                if (page === 'return_requests' || page === 'return_requests_teacher') loadReturnRequests();
                if (page === 'dashboard') loadStats();
                if (page === 'fines') loadFines();
                if (page === 'activity_logs') loadActivityLogs();
            });
        });

        // --- Helper Functions for Modals ---
        let confirmCallback = null;
        let promptCallback = null;

        function showAlert(title, message, type = 'success') {
            $('#alertTitle').text(title);
            $('#alertMessage').text(message);

            const icon = $('#alertIcon');
            const iconSpan = icon.find('span');

            if (type === 'success') {
                icon.removeClass('bg-red-100 text-red-600').addClass('bg-green-100 text-green-600');
                iconSpan.text('check_circle');
            } else {
                icon.removeClass('bg-green-100 text-green-600').addClass('bg-red-100 text-red-600');
                iconSpan.text('error');
            }

            $('#customAlertModal').removeClass('hidden');
        }

        function closeAlert() {
            $('#customAlertModal').addClass('hidden');
        }

        function showConfirm(title, message, callback, yesText = 'Ya, Lanjutkan', noText = 'Batal') {
            $('#confirmTitle').text(title);
            $('#confirmMessage').text(message);
            $('#confirmBtn').text(yesText);
            $('#confirmCancelBtn').text(noText);
            confirmCallback = callback;
            $('#customConfirmModal').removeClass('hidden');
        }

        function closeConfirm(status) {
            $('#customConfirmModal').addClass('hidden');
            if (status && confirmCallback) confirmCallback();
            confirmCallback = null;
        }

        function confirmAction() {
            closeConfirm(true);
        }

        function showPrompt(title, message, defaultValue, callback, type = 'textarea', placeholder = 'Type here...') {
            $('#promptTitle').text(title);
            $('#promptMessage').text(message);
            
            const container = $('#promptInputContainer');
            if (type === 'number') {
                container.html(`<input type="text" inputmode="numeric" pattern="[0-9]*" id="promptInput" class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50 text-sm focus:border-blue-500 focus:bg-white transition-all outline-none" placeholder="${placeholder}" oninput="this.value = this.value.replace(/[^0-9]/g, '')">`);
            } else {
                container.html(`<textarea id="promptInput" rows="3" class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50 text-sm focus:border-blue-500 focus:bg-white transition-all outline-none resize-none" placeholder="${placeholder}"></textarea>`);
            }
            
            $('#promptInput').val(defaultValue);
            promptCallback = callback;
            $('#customPromptModal').removeClass('hidden');
        }

        function closePrompt(status) {
            const val = $('#promptInput').val();
            $('#customPromptModal').addClass('hidden');
            if (status && promptCallback) promptCallback(val);
            promptCallback = null;
        }

        function promptAction() {
            closePrompt(true);
        }

        // --- Functions ---

        // 1. Stats
        function loadStats() {
            $.get('../../../backend/api/api_admin.php?action=get_stats', (res) => {
                if (res.success) {
                    $('#statTotalBooks').text(res.stats.total_books);
                    $('#statTotalMembers').text(res.stats.total_members);
                    $('#statTotalTeachers').text(res.stats.total_teachers);
                    $('#statPending').text(res.stats.pending_loans);
                    $('#statActive').text(res.stats.active_loans);

                    // removed badge override. loadRequests() handles badges.

                    // Popular List
                    let popHtml = '';
                    res.stats.popular_books.forEach((b, i) => {
                        popHtml += `<div class="flex items-center justify-between border-b border-gray-50 pb-2 last:border-0 last:pb-0">
                            <div class="flex items-center gap-3">
                                <span class="font-bold text-gray-400 text-lg">#${i + 1}</span>
                                <span class="text-sm font-semibold text-gray-700 truncate w-48" title="${b.title}">${b.title}</span>
                            </div>
                            <span class="text-xs font-bold text-blue-600 bg-blue-50 px-2 py-1 rounded">${b.count} Pinjam</span>
                        </div>`;
                    });
                    $('#popularBooksList').html(popHtml);

                    // Chart
                    renderChart(res.stats.categories);
                    
                    if (res.stats.categories && res.stats.categories.length > 0) {
                        $('#mostPopularCategory').text(res.stats.categories[0].label);
                    } else {
                        $('#mostPopularCategory').text('-');
                    }
                }
            });
        }

        let statsChart = null;
        function renderChart(data) {
            const ctx = document.getElementById('categoryChart').getContext('2d');
            if (statsChart) statsChart.destroy();

            // Generate dynamic colors
            const baseColors = ['#3b82f6', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6', '#ec4899', '#6366f1', '#14b8a6', '#f43f5e', '#84cc16'];
            const bgColors = data.map((_, i) => baseColors[i % baseColors.length]);

            statsChart = new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: data.map(d => d.label),
                    datasets: [{
                        data: data.map(d => d.percent),
                        backgroundColor: bgColors,
                        borderWidth: 2,
                        borderColor: '#ffffff'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'right' }
                    }
                }
            });
        }

        // 2. Books
        let allBooksList = [];

        function loadBooks() {
            $.get('../../../backend/api/api_admin.php?action=get_books', (res) => {
                allBooksList = res.books || [];
                const query = $('#searchBookInput').val().toLowerCase();
                if (query) {
                    const filtered = allBooksList.filter(b => b.title.toLowerCase().includes(query) || b.category.toLowerCase().includes(query));
                    renderBooksTable(filtered);
                } else {
                    renderBooksTable(allBooksList);
                }
            });
        }

        function renderBooksTable(booksData) {
            let html = '';
            if (booksData.length === 0) html = '<tr><td colspan="5" class="p-4 text-center text-gray-400">Belum ada buku</td></tr>';
            else {
                booksData.forEach(b => {
                    html += `<tr class="border-b border-gray-50 hover:bg-gray-50 transition-colors">
                        <td class="p-3">
                            <div class="w-10 h-14 bg-gray-200 rounded overflow-hidden shadow-sm">
                                <img src="${b.cover_image && !b.cover_image.startsWith('http') ? '../../assets/uploads/covers/' + b.cover_image : (b.cover_image || '../../assets/default_book.png')}" class="w-full h-full object-cover">
                            </div>
                        </td>
                        <td class="p-3 font-medium text-gray-800">${b.title}</td>
                        <td class="p-3"><span class="bg-gray-100 text-gray-600 text-xs px-2 py-1 rounded font-bold">${b.category}</span></td>
                        <td class="p-3 text-center font-bold ${b.stock > 0 ? 'text-green-600' : 'text-red-500'}">${b.stock}</td>
                        <td class="p-3 text-center">
                            <button onclick="editBook(${b.id})" class="text-blue-500 hover:text-blue-700 mx-1"><span class="material-symbols-outlined text-lg">edit</span></button>
                            <button onclick="deleteBook(${b.id})" class="text-red-500 hover:text-red-700 mx-1"><span class="material-symbols-outlined text-lg">delete</span></button>
                        </td>
                    </tr>`;
                });
            }
            $('#booksTableBody').html(html);
        }

        $(document).on('input', '#searchBookInput', function() {
            const query = $(this).val().toLowerCase();
            const filtered = allBooksList.filter(b => b.title.toLowerCase().includes(query) || b.category.toLowerCase().includes(query));
            renderBooksTable(filtered);
        });

        function openBookModal() {
            $('#bookForm')[0].reset();
            $('#bookAction').val('add_book');
            $('#bookId').val('');
            $('#bookModalTitle').text('Tambah Buku Baru');
            $('#bookModal').removeClass('hidden').addClass('flex');
            $('#clearCoverBtn').addClass('hidden');
        }

        function editBook(id) {
            const book = allBooksList.find(b => b.id == id);
            if (!book) return;

            $('#bookForm')[0].reset();
            $('#bookAction').val('update_book');
            $('#bookId').val(book.id);
            $('#bookTitle').val(book.title);
            $('#bookStock').val(book.stock);
            $('#bookCategory').val(book.category);
            $('#bookDesc').val(book.description);
            $('#bookCoverUrl').val(book.cover_image && book.cover_image.startsWith('http') ? book.cover_image : '');
            $('#clearCoverBtn').addClass('hidden');

            $('#bookModalTitle').text('Edit Buku');
            $('#bookModal').removeClass('hidden').addClass('flex');
        }

        function closeBookModal() {
            $('#bookModal').addClass('hidden').removeClass('flex');
        }

        function toggleClearCoverBtn() {
            const fileInput = document.getElementById('bookCoverImage');
            if (fileInput.files.length > 0) {
                $('#clearCoverBtn').removeClass('hidden');
            } else {
                $('#clearCoverBtn').addClass('hidden');
            }
        }

        function clearCoverImage() {
            document.getElementById('bookCoverImage').value = '';
            toggleClearCoverBtn();
        }

        // --- Fast Book Functions ---

        let fastDetectedBooks = [];

        function openFastBookModal() {
            clearFastBookImage();
            $('#fastBookModal').removeClass('hidden').addClass('flex');
        }

        function closeFastBookModal() {
            $('#fastBookModal').addClass('hidden').removeClass('flex');
        }

        function clearFastBookImage() {
            document.getElementById('fastBookImage').value = '';
            $('#fastUploadArea').removeClass('hidden');
            $('#fastPreviewArea').addClass('hidden');
            $('#fastResultsArea').addClass('hidden');
            $('#fastSubmitBtn').prop('disabled', true);
            fastDetectedBooks = [];
        }

        function handleFastBookImage(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    $('#fastPreviewImg').attr('src', e.target.result);
                    $('#fastUploadArea').addClass('hidden');
                    $('#fastPreviewArea').removeClass('hidden');
                    $('#fastResultsArea').addClass('hidden');
                    $('#fastSubmitBtn').prop('disabled', true);
                    simulateOCRProcess();
                }
                reader.readAsDataURL(input.files[0]);
            }
        }

        function simulateOCRProcess() {
            let progress = 0;
            const bar = document.getElementById('fastProgressBar');
            const status = document.getElementById('fastStatusText');
            bar.style.width = '0%';
            bar.classList.add('animate-pulse');

            const interval = setInterval(() => {
                progress += Math.floor(Math.random() * 10) + 5;
                if (progress > 90) progress = 90;
                bar.style.width = progress + '%';
            }, 200);

            status.innerText = 'Mengirim dan menganalisis foto otomatis (tanpa kunci API)... Harap tunggu.';

            const fileInput = document.getElementById('fastBookImage');
            const file = fileInput.files[0];
            const reader = new FileReader();

            reader.onload = async function () {
                const base64Image = reader.result;
                let formData = new FormData();
                formData.append("action", "fast_parse_ocr");
                formData.append("base64Image", base64Image);

                try {
                    const response = await fetch("../../../backend/api/api_admin.php", {
                        method: "POST",
                        body: formData
                    });

                    clearInterval(interval);
                    bar.style.width = '100%';
                    bar.classList.remove('animate-pulse');

                    if (!response.ok) {
                        throw new Error('Error layanan OCR.');
                    }

                    const data = await response.json();
                    if (data.IsErroredOnProcessing) {
                        throw new Error(data.ErrorMessage ? data.ErrorMessage[0] : 'Gagal membaca gambar secara teknis.');
                    }

                    let rawText = '';
                    if (data.ParsedResults && data.ParsedResults.length > 0) {
                        rawText = data.ParsedResults[0].ParsedText;
                    }

                    if (!rawText || !rawText.trim()) {
                        throw new Error('Maaf, teks atau buku tidak terlihat jelas dalam gambar.');
                    }

                    let parsedBooks = parseOCRText(rawText);

                    if (parsedBooks.length > 0) {
                        status.innerText = `Selesai! Sebanyak ${parsedBooks.length} buku terdeteksi.`;
                        fastDetectedBooks = parsedBooks;
                        renderFastResults();
                    } else {
                        throw new Error('Teks ditemukan, tapi tidak berformat buku/daftar.');
                    }
                } catch (error) {
                    clearInterval(interval);
                    bar.classList.remove('animate-pulse');
                    status.innerText = 'Gagal memindai: ' + error.message;
                }
            };

            reader.readAsDataURL(file);
        }

        function parseOCRText(text) {
            const books = [];

            // ---- Summary / header detection ----
            // Returns true if this line should be SKIPPED (it's a total row, header, etc.)
            const isSummary = (line) => {
                const l = line.toLowerCase().trim();
                if (!l) return true;
                // Pure number only (e.g. "79", "200")
                if (/^\d+$/.test(l)) return true;
                
                // Aggressive check for common summary words
                if (/\b(jumlah|total|subtotal|rekap|grand total|jml)\b/.test(l)) return true;

                // Known summary/header keywords at start or as the whole line
                const kws = [
                    'no ', 'no.', 'no urut', 'nomor',
                    'judul', 'judul buku', 'nama buku',
                    'kategori', 'stok', 'stock', 'eksemplar', 'qty',
                    'keterangan', 'ket.', 'ket', 'daftar buku', 'jumlah semua buku'
                ];
                for (const kw of kws) {
                    if (l === kw) return true;
                    if (l.startsWith(kw + ' ') || l.startsWith(kw + ':') || l.startsWith(kw + '\t')) return true;
                }
                return false;
            };

            // ---- Category guesser ----
            const categorize = (title) => {
                const t = title.toLowerCase();
                if (t.includes('kamus') || t.includes('ensiklopedia') || t.includes('atlas') || t.includes('peta')) return 'Referensi';
                if (t.includes('sejarah') || t.includes('peradaban') || t.includes('indonesia') || t.includes('dunia')) return 'Sejarah';
                if (t.includes('biologi') || t.includes('kimia') || t.includes('sains') || t.includes('fauna') || t.includes('flora') || t.includes('ipa')) return 'IPA';
                if (t.includes('geografi') || t.includes('sosial') || t.includes('ips')) return 'IPS';
                if (t.includes('matematika') || t.includes('math')) return 'Matematika';
                if (t.includes('islam') || t.includes('juz') || t.includes('quran') || t.includes('al-quran') || t.includes('hadis') || t.includes('fikih') || t.includes('agama')) return 'Agama';
                if (t.includes('seni') || t.includes('budaya') || t.includes('lagu') || t.includes('warisan')) return 'Seni Budaya';
                if (t.includes('undang') || t.includes('peraturan') || t.includes('perizinan') || t.includes('otonomi')) return 'PKN';
                if (t.includes('kesehatan') || t.includes('kepalangmerahan') || t.includes('medis')) return 'Kesehatan';
                if (t.includes('sastra') || t.includes('puisi') || t.includes('paribasa') || t.includes('cerpen') || t.includes('novel') || t.includes('mozaik') || t.includes('detektif') || t.includes('petualangan') || t.includes('menelusuri') || t.includes('friends')) return 'Sastra';
                if (t.includes('inggris') || t.includes('sunda') || t.includes('arab') || t.includes('mandari') || t.includes('bahasa')) return 'Referensi';
                if (t.includes('praja') || t.includes('pramuka') || t.includes('karana') || t.includes('diseminasi')) return 'Lainnya';
                return 'Lainnya';
            };

            const rawLines = text.split('\n');

            for (let i = 0; i < rawLines.length; i++) {
                let raw = rawLines[i].trim();
                if (!raw || raw.length < 3) continue;

                // Cek ringkasan di awal, dengan mengabaikan tab (ganti dengan spasi)
                let rawSpace = raw.replace(/\t/g, ' ').trim();
                if (isSummary(rawSpace)) continue;

                // Split by tab if available (karena kita pakai isTable=true di API)
                let cols = raw.split('\t').map(c => c.trim()).filter(c => c.length > 0);
                
                let title = '';
                let stock = 1;

                if (cols.length >= 2) {
                    // Cari kolom judul (biasanya string terpanjang yang berisi huruf)
                    let titleColIndex = -1;
                    for(let j=0; j<cols.length; j++) {
                        if (/[a-zA-Z]{3,}/.test(cols[j]) && titleColIndex === -1) {
                            titleColIndex = j;
                        }
                    }

                    if (titleColIndex !== -1) {
                        title = cols[titleColIndex];
                        
                        // Cari stok di kolom-kolom SETELAH judul
                        let stockColIndex = -1;
                        for(let j=cols.length-1; j>titleColIndex; j--) {
                            // Cek jika hanya angka, atau angka dengan spasi (seperti " 10 ")
                            if (/^\s*\d+\s*$/.test(cols[j])) {
                                stockColIndex = j;
                                break;
                            }
                        }
                        
                        if (stockColIndex !== -1) {
                            stock = parseInt(cols[stockColIndex], 10);
                        } else {
                            // Jika tak ada kolom terpisah untuk stok, cek di dalam kolom judul (di akhir teks)
                            const stockMatch = title.match(/^([\s\S]+?)\s+(\d{1,4})\s*$/);
                            if (stockMatch) {
                                title = stockMatch[1].trim();
                                stock = parseInt(stockMatch[2], 10);
                            }
                        }
                    }
                }

                // Fallback jika tab tidak banyak membantu
                if (!title) {
                    let stripped = rawSpace;

                    // Buang nomor urut di awal teks (contoh: "1. ", "1) ", "01 ", "12. ")
                    stripped = stripped.replace(/^\s*\d{1,4}\s*[\.\:\)]\s+/, '');
                    
                    // Buang nomor urut yang tidak ada titik tapi diikuti spasi dan huruf (contoh: "1 Kamus")
                    if (/^\s*\d{1,4}\s+[a-zA-Z]/.test(stripped)) {
                        stripped = stripped.replace(/^\s*\d{1,4}\s+/, '');
                    }

                    // Buang karakter pembatas tabel yang mungkin terbaca
                    stripped = stripped.replace(/^[\s\|\[\]\{\}\-\_]+/, '');
                    
                    if (!stripped || stripped.length < 2) continue;

                    title = stripped;
                    
                    // Ekstrak stok dari angka di akhir kalimat
                    const stockMatch = stripped.match(/^([\s\S]+?)\s+(\d{1,4})\s*$/);
                    if (stockMatch) {
                        const potTitle = stockMatch[1].trim();
                        const potStock = parseInt(stockMatch[2], 10);
                        if (/[a-zA-Z]/.test(potTitle) && potTitle.length >= 2) {
                            title = potTitle;
                            stock = potStock;
                        }
                    }
                }

                // Bersihkan judul dari karakter aneh sisa OCR, biarkan huruf, angka, spasi, dash, koma, dsb
                title = title.replace(/[^a-zA-Z0-9\s\(\)\-\'\,\.\/]/g, ' ').trim();
                title = title.replace(/\s{2,}/g, ' ').trim();

                // Langkah terakhir: buang jika judul masih berawalan angka+spasi (misal OCR gagal pisah nomor urut)
                // "1 BUKU A" -> "BUKU A"
                if (/^\d{1,4}\s+[a-zA-Z]/.test(title)) {
                    title = title.replace(/^\d{1,4}\s+/, '').trim();
                }

                // Harus ada setidaknya satu huruf dan minimal 3 karakter untuk disebut judul
                if (title.length < 3 || !/[a-zA-Z]/.test(title)) continue;
                
                // Pastikan bukan baris jumlah (setelah dibersihkan)
                if (isSummary(title)) continue;

                books.push({
                    title: title,
                    stock: stock,
                    category: categorize(title)
                });
            }

            return books;
        }


        function renderFastResults() {
            let html = '';
            const categories = ['Fiksi', 'Non-Fiksi', 'Sains', 'Matematika', 'Bahasa Indonesia', 'Bahasa Inggris', 'IPA', 'IPS', 'PKN', 'Seni Budaya', 'PJOK', 'Informatika', 'Prakarya', 'Teknologi', 'Sejarah', 'Sosial', 'Biografi', 'Sastra', 'Fantasi', 'Misteri', 'Petualangan', 'Agama', 'Bisnis', 'Kesehatan', 'Referensi', 'Anak-anak', 'Remaja', 'Lainnya'];
            fastDetectedBooks.forEach((b, index) => {
                let catOptions = categories.map(cat => `<option value="${cat}" ${b.category === cat ? 'selected' : ''}>${cat}</option>`).join('');
                html += `<tr class="border-b border-gray-100 hover:bg-gray-50 group" id="fast-book-${index}">
                    <td class="py-2 px-4 text-center font-bold text-gray-400 border-r border-gray-100">${index + 1}</td>
                    <td class="py-2 px-4 font-semibold text-gray-800 border-r border-gray-100">
                        <input type="text" value="${b.title}" class="w-full bg-transparent outline-none border-b border-transparent focus:border-green-400" onchange="updateFastBook(${index}, 'title', this.value)">
                    </td>
                    <td class="py-2 px-4 border-r border-gray-100">
                        <select class="w-full bg-transparent outline-none border-b border-transparent focus:border-green-400 text-sm p-1 appearance-none cursor-pointer" onchange="updateFastBook(${index}, 'category', this.value)">
                            ${catOptions}
                        </select>
                    </td>
                    <td class="py-2 px-4 text-center border-r border-gray-100">
                        <input type="number" value="${b.stock}" min="1" class="w-16 text-center bg-transparent outline-none border-b border-transparent focus:border-green-400 font-bold" onchange="updateFastBook(${index}, 'stock', this.value)">
                    </td>
                    <td class="py-2 px-4 text-center">
                        <button onclick="removeFastBook(${index})" class="text-red-400 hover:text-red-600 opacity-50 group-hover:opacity-100 transition-opacity" title="Hapus Baris Ini">
                            <span class="material-symbols-outlined text-sm">delete</span>
                        </button>
                    </td>
                </tr>`;
            });
            $('#fastResultsBody').html(html);
            $('#fastResultCount').text(fastDetectedBooks.length);
            $('#fastResultsArea').removeClass('hidden');
            $('#fastSubmitBtn').prop('disabled', fastDetectedBooks.length === 0);
        }

        function updateFastBook(index, field, value) {
            fastDetectedBooks[index][field] = value;
        }

        function removeFastBook(index) {
            fastDetectedBooks.splice(index, 1);
            renderFastResults();
        }

        function submitFastBooks() {
            if (fastDetectedBooks.length === 0) return;

            $('#fastSubmitBtn').prop('disabled', true).html('<span class="material-symbols-outlined animate-spin text-sm">sync</span> Menyimpan...');

            $.post('../../../backend/api/api_admin.php', {
                action: 'fast_save_books',
                books: JSON.stringify(fastDetectedBooks)
            }, (res) => {
                $('#fastSubmitBtn').html('<span class="material-symbols-outlined text-sm">cloud_upload</span> Tambah Buku');
                if (res.success) {
                    closeFastBookModal();
                    showAlert('Berhasil', res.message, 'success');
                    loadBooks(); // refresh list
                    loadStats();
                } else {
                    $('#fastSubmitBtn').prop('disabled', false);
                    showAlert('Error', res.message, 'error');
                }
            }).fail(() => {
                $('#fastSubmitBtn').prop('disabled', false).html('<span class="material-symbols-outlined text-sm">cloud_upload</span> Tambah Buku');
                showAlert('Error', 'Terjadi kesalahan sistem.', 'error');
            });
        }


        function submitBookForm() {
            const formData = new FormData(document.getElementById('bookForm'));
            $.ajax({
                url: '../../../backend/api/api_admin.php',
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function (res) {
                    if (res.success) {
                        closeBookModal();
                        showAlert('Berhasil', 'Buku berhasil disimpan', 'success');
                        loadBooks();
                        loadStats(); // Update count
                    } else {
                        showAlert('Error', res.message, 'error');
                    }
                }
            });
        }

        function deleteBook(id) {
            showConfirm('Hapus Buku', 'Apakah Anda yakin ingin menghapus buku ini secara permanen?', () => {
                $.post('../../../backend/api/api_admin.php', { action: 'delete_book', id: id }, (res) => {
                    if (res.success) {
                        loadBooks();
                        showAlert('Berhasil', 'Buku berhasil dihapus', 'success');
                    } else {
                        showAlert('Error', res.message, 'error');
                    }
                }, 'json');
            }, 'Hapus', 'Tidak');
        }

        // 3. Loan Requests
        function loadRequests() {
            $.get('../../../backend/api/api_admin.php?action=get_loan_requests', (res) => {
                let htmlS = '', htmlT = '';
                let countS = 0, countT = 0;
                res.requests.forEach(r => {
                    const initial = r.user_name.charAt(0).toUpperCase();
                    let card = `
                    <div class="bg-white border border-gray-100 rounded-2xl p-5 shadow-sm hover:shadow-md transition-shadow flex flex-col gap-4">
                        <div class="flex items-start gap-3">
                            <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-lg shrink-0">${initial}</div>
                            <div class="flex-1 min-w-0">
                                <div class="font-bold text-gray-800 text-base truncate" title="${r.user_name}">${r.user_name}</div>
                                <div class="text-xs text-gray-500 font-mono mt-0.5">${r.user_role === 'teacher' ? 'Guru' : 'Kelas: ' + (r.user_class || '-')}</div>
                            </div>
                        </div>
                        <div class="bg-gray-50 rounded-xl p-3 border border-gray-100 flex-1">
                            <p class="text-gray-400 font-bold uppercase tracking-wide text-[10px] mb-1">Buku yang dipinjam</p>
                            <p class="text-gray-700 font-semibold text-sm line-clamp-2" title="${r.book_title}">${r.book_title}</p>
                            <div class="flex items-center gap-1 mt-2 text-xs text-gray-500">
                                <span class="material-symbols-outlined text-[14px]">calendar_today</span> ${r.borrow_date}
                            </div>
                        </div>
                        <div class="flex gap-2 pt-1 mt-auto">
                            <button onclick="approveLoan(${r.id})" class="flex-1 py-2.5 bg-green-500 text-white rounded-xl text-xs font-bold hover:bg-green-600 transition-colors shadow-sm flex items-center justify-center gap-1">
                                <span class="material-symbols-outlined text-sm">check_circle</span> Setujui
                            </button>
                            <button onclick="rejectLoan(${r.id})" class="flex-1 py-2.5 bg-red-100 text-red-600 border border-red-200 rounded-xl text-xs font-bold hover:bg-red-200 transition-colors flex items-center justify-center gap-1">
                                <span class="material-symbols-outlined text-sm">close</span> Tolak
                            </button>
                        </div>
                    </div>`;
                    if (r.user_role === 'teacher') { htmlT += card; countT++; } else { htmlS += card; countS++; }
                });

                $('#requestsCardContainer').html(htmlS);
                if (countS === 0) $('#noRequestsMsg').removeClass('hidden'); else $('#noRequestsMsg').addClass('hidden');

                $('#requestsTeacherCardContainer').html(htmlT);
                if (countT === 0) $('#noRequestsMsg_Teacher').removeClass('hidden'); else $('#noRequestsMsg_Teacher').addClass('hidden');

                if (countS > 0) $('#pendingBadgeSidebar').text(countS).removeClass('hidden'); else $('#pendingBadgeSidebar').addClass('hidden');
                if (countT > 0) $('#pendingBadgeTeacher').text(countT).removeClass('hidden'); else $('#pendingBadgeTeacher').addClass('hidden');
            });
        }

        function approveLoan(id) {
            $.post('../../../backend/api/api_admin.php', { action: 'approve_loan', loan_id: id }, (res) => {
                if (res.success) { loadRequests(); loadStats(); showAlert('Berhasil', 'Peminjaman disetujui', 'success'); }
                else showAlert('Error', res.message, 'error');
            }, 'json');
        }

        function rejectLoan(id) {
            showConfirm('Tolak Peminjaman', 'Apakah Anda yakin ingin menolak permintaan ini?', () => {
                $.post('../../../backend/api/api_admin.php', { action: 'reject_loan', loan_id: id }, (res) => {
                    if (res.success) { loadRequests(); loadStats(); showAlert('Berhasil', 'Peminjaman ditolak', 'success'); }
                    else showAlert('Error', res.message, 'error');
                }, 'json');
            });
        }

        // 4. Active Loans

function editFine(id, currentAmount) {
    showPrompt('Ubah Nominal Denda', 'Masukkan nominal denda baru (hanya angka):', currentAmount, (newAmount) => {
        if (newAmount === null) return;
        const amt = parseInt(newAmount);
        if (isNaN(amt) || amt < 0) {
            showAlert('Error', 'Nominal harus berupa angka valid', 'error');
            return;
        }
        $.post('../../../backend/api/api_admin.php', { action: 'update_fine_amount', denda_id: id, amount: amt }, (res) => {
            if (res.success) {
                showAlert('Berhasil', res.message, 'success');
                loadFines();
            } else {
                showAlert('Gagal', res.message, 'error');
            }
        }, 'json');
    });
}

function payFine(id) {
    showConfirm('Pelunasan Denda', 'Tandai denda sebagai LUNAS? Pastikan peminjam sudah membayar secara tunai sesuai nominal yang tertera.', () => {
        $.post('../../../backend/api/api_admin.php', { action: 'pay_fine', denda_id: id }, (res) => {
            if (res.success) {
                showAlert('Berhasil', res.message, 'success');
                loadFines();
            } else {
                showAlert('Gagal', res.message, 'error');
            }
        }, 'json');
    });
}

function reportLost(loan_id) {
    showConfirm('Lapor Buku Hilang', 'Buku ini akan ditandai HILANG dan denda akan otomatis masuk ke tagihan peminjam. Lanjutkan?', () => {
        $.post('../../../backend/api/api_admin.php', { action: 'report_lost_book', loan_id: loan_id }, (res) => {
            if (res.success) {
                showAlert('Berhasil', res.message, 'success');
                loadActiveLoans();
            } else {
                showAlert('Gagal', res.message, 'error');
            }
        }, 'json');
    });
}
function loadActiveLoans() {
            $.get('../../../backend/api/api_admin.php?action=get_active_borrowers&_t=' + new Date().getTime(), (res) => {
                let htmlS = '', htmlT = '';
                let countS = 0, countT = 0;
                (res.borrowers || []).forEach(b => {
                    const today = new Date();
                    const due = new Date(b.return_date);
                    const isLate = today > due;
                    const initial = b.user_name.charAt(0).toUpperCase();
                    let card = `
                    <div class="bg-white border ${isLate ? 'border-red-200 shadow-red-100' : 'border-gray-100'} rounded-2xl p-4 sm:p-5 shadow-sm hover:shadow-md transition-shadow flex flex-col gap-3">
                        <div class="flex items-start gap-3">
                            <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-lg shrink-0">${initial}</div>
                            <div class="flex-1 min-w-0">
                                <div class="font-bold text-gray-800 text-base truncate" title="${b.user_name}">${b.user_name}</div>
                                <div class="text-xs text-gray-500 font-mono mt-0.5">Username: ${b.username}</div>
                                ${isLate ? '<span class="inline-flex items-center gap-1 mt-1 px-2 py-0.5 bg-red-100 text-red-600 text-[10px] font-bold rounded-full"><span class="w-1.5 h-1.5 bg-red-500 rounded-full animate-pulse"></span>Terlambat</span>' : ''}
                            </div>
                        </div>
                        <div class="bg-gray-50 rounded-xl p-3 border border-gray-100 flex-1">
                            <p class="text-gray-400 font-bold uppercase tracking-wide text-[10px] mb-1">Buku yang dipinjam</p>
                            <p class="text-gray-700 font-semibold text-sm line-clamp-2" title="${b.book_title}">${b.book_title}</p>
                            <div class="mt-3 flex justify-between items-center text-xs gap-2">
                                <div>
                                    <p class="text-gray-400 text-[10px] uppercase font-bold">Tgl Pinjam</p>
                                    <p class="text-gray-600 font-medium">${b.borrow_date}</p>
                                </div>
                                <div class="text-right">
                                    <p class="text-gray-400 text-[10px] uppercase font-bold">Jatuh Tempo</p>
                                    <p class="font-bold ${isLate ? 'text-red-500' : 'text-green-600'}">${b.return_date || '-'}</p>
                                </div>
                            </div>
                        </div>
                        <div class="flex gap-2 pt-1 mt-auto items-center">
                            <button onclick="sendWarning(${b.loan_id}, ${b.user_id})" class="flex-1 py-2.5 bg-amber-100 text-amber-700 border border-amber-200 rounded-xl text-xs font-bold hover:bg-amber-200 transition-colors flex items-center justify-center gap-1">
                                <span class="material-symbols-outlined text-sm">notifications</span> Ingatkan ${b.warning_count > 0 ? `<span class="ml-1 text-[10px] bg-red-500 text-white px-1.5 py-0.5 rounded-full">${b.warning_count}</span>` : ''}
                            </button>
                            <button onclick="confirmReturn(${b.loan_id}, ${b.book_id})" class="flex-1 py-2.5 bg-green-500 text-white rounded-xl text-xs font-bold hover:bg-green-600 transition-colors shadow-sm flex items-center justify-center gap-1">
                                <span class="material-symbols-outlined text-sm">check_circle</span> Selesai
                            </button>
                        </div>
                        <div class="flex gap-2 pt-1 items-center w-full">
                            <button onclick="reportLost(${b.loan_id})" class="w-full py-2.5 bg-red-50 text-red-600 border border-red-200 rounded-xl text-xs font-bold hover:bg-red-500 hover:text-white transition-colors shadow-sm flex items-center justify-center gap-1">
                                <span class="material-symbols-outlined text-sm">warning</span> Lapor Buku Hilang
                            </button>
                        </div>
                    </div>`;
                    if (b.user_role === 'teacher') { htmlT += card; countT++; } else { htmlS += card; countS++; }
                });

                $('#activeLoansCardContainer').html(htmlS);
                if (countS === 0) $('#noActiveLoansMsg').removeClass('hidden'); else $('#noActiveLoansMsg').addClass('hidden');

                $('#activeLoansTeacherCardContainer').html(htmlT);
                if (countT === 0) $('#noActiveLoansTeacherMsg').removeClass('hidden'); else $('#noActiveLoansTeacherMsg').addClass('hidden');

                // Update badge Aktif Siswa
                if (countS > 0) {
                    $('#activeStudentBadgeSidebar').text(countS).removeClass('hidden');
                    $('#activeStudentBadgeMobile').text(countS).removeClass('hidden');
                } else {
                    $('#activeStudentBadgeSidebar').addClass('hidden');
                    $('#activeStudentBadgeMobile').addClass('hidden');
                }

                // Update badge Aktif Guru
                if (countT > 0) {
                    $('#activeTeacherBadgeSidebar').text(countT).removeClass('hidden');
                    $('#activeTeacherBadgeMobile').text(countT).removeClass('hidden');
                } else {
                    $('#activeTeacherBadgeSidebar').addClass('hidden');
                    $('#activeTeacherBadgeMobile').addClass('hidden');
                }
            });
        }

        function sendWarning(loanId, userId) {
            showPrompt("Kirim Peringatan", "Masukkan pesan peringatan untuk siswa:", "Harap segera mengembalikan buku Anda, terima kasih.", (msg) => {
                if (msg) {
                    $.post('../../../backend/api/api_admin.php', { action: 'send_warning', loan_id: loanId, user_id: userId, message: msg }, (res) => {
                        showAlert('Berhasil', res.message, 'success');
                        loadActiveLoans();
                    }, 'json');
                }
            });
        }

        function confirmReturn(loanId, bookId) {
            showConfirm('Konfirmasi Pengembalian', 'Apakah Anda yakin siswa sudah mengembalikan buku ini?', () => {
                $.post('../../../backend/api/api_admin.php', { action: 'confirm_return', loan_id: loanId, book_id: bookId }, (res) => {
                    if (res.success) {
                        loadActiveLoans();
                        loadReturnRequests();
                        loadStats();
                        showAlert('Berhasil', 'Pengembalian buku berhasil dikonfirmasi', 'success');
                    } else {
                        showAlert('Error', res.message, 'error');
                    }
                }, 'json');
            });
        }

        // Return Requests (Pending Return)
        function loadReturnRequests() {
            $.get('../../../backend/api/api_admin.php?action=get_pending_returns&t=' + new Date().getTime(), (res) => {
                let htmlS = '', htmlT = '';
                let countS = 0, countT = 0;

                res.pending_returns.forEach(r => {
                    const initial = r.user_name.charAt(0).toUpperCase();
                    let cardHtml = `
                    <div class="bg-white border border-green-100 rounded-2xl p-5 shadow-sm hover:shadow-md transition-shadow flex flex-col gap-4">
                        <div class="flex items-start gap-3">
                            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-green-400 to-green-600 flex items-center justify-center font-bold text-lg text-white shrink-0">${initial}</div>
                            <div class="flex-1 min-w-0">
                                <div class="font-bold text-gray-800 text-base truncate" title="${r.user_name}">${r.user_name}</div>
                                <div class="text-xs text-blue-600 font-mono mt-0.5">Username: ${r.username}</div>
                                <div class="text-xs text-gray-500 mt-0.5">${r.user_role === 'teacher' ? 'Guru' : 'Kelas: ' + (r.user_class || '-')}</div>
                            </div>
                        </div>
                        <div class="bg-gray-50 rounded-xl p-3 border border-gray-100 flex-1">
                            <p class="text-gray-400 font-bold uppercase tracking-wide text-[10px] mb-1">Buku yang dikembalikan</p>
                            <p class="text-gray-700 font-semibold text-sm line-clamp-2" title="${r.book_title}">${r.book_title}</p>
                            <div class="mt-2 flex justify-between items-center text-xs">
                                <div>
                                    <p class="text-gray-400 text-[10px] uppercase font-bold">Tgl Pinjam</p>
                                    <p class="text-gray-600 font-medium">${r.borrow_date}</p>
                                </div>
                            </div>
                        </div>
                        <div class="flex gap-2 pt-1 mt-auto">
                            <button onclick="confirmReturn(${r.loan_id}, ${r.book_id})" class="flex-1 py-2.5 bg-green-500 text-white rounded-xl text-xs font-bold hover:bg-green-600 transition-colors shadow-sm flex items-center justify-center gap-1">
                                <span class="material-symbols-outlined text-sm">check_circle</span> Selesai
                            </button>
                            <button onclick="rejectReturn(${r.loan_id})" class="flex-1 py-2.5 bg-red-100 text-red-600 border border-red-200 rounded-xl text-xs font-bold hover:bg-red-200 transition-colors flex items-center justify-center gap-1">
                                <span class="material-symbols-outlined text-sm">close</span> Tolak
                            </button>
                        </div>
                    </div>`;
                    if (r.user_role === 'teacher') {
                        htmlT += cardHtml;
                        countT++;
                    } else {
                        htmlS += cardHtml;
                        countS++;
                    }
                });

                $('#returnRequestsCardContainer').html(htmlS);
                if (countS === 0) $('#noReturnRequestsMsg').removeClass('hidden'); else $('#noReturnRequestsMsg').addClass('hidden');

                $('#returnRequestsTeacherCardContainer').html(htmlT);
                if (countT === 0) $('#noReturnRequestsMsg_Teacher').removeClass('hidden'); else $('#noReturnRequestsMsg_Teacher').addClass('hidden');

                if (countS > 0) $('#returnBadgeSidebar').text(countS).removeClass('hidden'); else $('#returnBadgeSidebar').addClass('hidden');
                if (countT > 0) $('#returnBadgeTeacher').text(countT).removeClass('hidden'); else $('#returnBadgeTeacher').addClass('hidden');
            });
        }

        function rejectReturn(loanId) {
            showConfirm('Tolak Pengembalian', 'Kembalikan status ke "Dipinjam"? Gunakan jika siswa belum mengembalikan buku secara fisik.', () => {
                $.post('../../../backend/api/api_admin.php', { action: 'reject_return', loan_id: loanId }, (res) => {
                    if (res.success) {
                        loadReturnRequests();
                        showAlert('Berhasil', res.message, 'success');
                    } else {
                        showAlert('Error', res.message, 'error');
                    }
                }, 'json');
            });
        }

        // 5. Students
        function loadStudents() {
            $.get('../../../backend/api/api_admin.php?action=get_students', (res) => {
                let html = '';
                if (res.students.length === 0) {
                    $('#studentsCardContainer').html('');
                    $('#noStudentsMsg').removeClass('hidden');
                    return;
                }
                $('#noStudentsMsg').addClass('hidden');
                res.students.forEach(s => {
                    const initial = s.full_name.charAt(0).toUpperCase();
                    const avatarHTML = s.avatar ? 
                        `<img src="../../assets/uploads/avatars/${s.avatar}" class="w-12 h-12 rounded-xl object-cover shrink-0 border border-gray-100">` : 
                        `<div class="w-12 h-12 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-xl shrink-0">${initial}</div>`;
                    html += `
                    <div class="bg-white border border-gray-100 rounded-2xl p-5 shadow-sm hover:shadow-md transition-shadow flex flex-col gap-4">
                        <div class="flex items-start gap-3">
                            ${avatarHTML}
                            <div class="flex-1 min-w-0">
                                <div class="font-bold text-gray-800 text-base truncate" title="${s.full_name}">${s.full_name}</div>
                                <div class="text-xs text-gray-500 font-mono mt-0.5">Username: ${s.username}</div>
                                <div class="text-xs text-blue-600 font-medium mt-0.5">Kelas: ${s.class}</div>
                            </div>
                            <div class="shrink-0">
                                ${s.is_online == 1
                                ? '<span class="inline-flex items-center gap-1 px-2 py-1 bg-green-100 text-green-700 text-[10px] font-bold rounded-full"><span class="w-1.5 h-1.5 bg-green-500 rounded-full animate-pulse"></span>Online</span>'
                                : '<span class="inline-flex items-center gap-1 px-2 py-1 bg-gray-100 text-gray-500 text-[10px] font-bold rounded-full"><span class="w-1.5 h-1.5 bg-gray-400 rounded-full"></span>Offline</span>'}
                            </div>
                        </div>
                        <div class="bg-gray-50 rounded-xl p-3 border border-gray-100 text-xs text-gray-600 flex flex-col gap-1.5">
                            <div class="flex items-center gap-2"><span class="material-symbols-outlined text-[14px] text-gray-400">mail</span> ${s.email || '-'}</div>
                            <div class="flex items-center gap-2"><span class="material-symbols-outlined text-[14px] text-gray-400">call</span> ${s.phone || '-'}</div>
                        </div>
                        <div class="flex gap-2 pt-1 mt-auto">
                            <button onclick='editStudent(${JSON.stringify(s).replace(/'/g, "&#39;")})' class="flex-1 py-2 bg-blue-50 text-blue-600 rounded-xl text-xs font-bold hover:bg-blue-100 transition-colors flex items-center justify-center gap-1">
                                <span class="material-symbols-outlined text-sm">edit</span> Edit
                            </button>
                            <button onclick="deleteStudent(${s.id})" class="flex-1 py-2 bg-red-50 text-red-600 rounded-xl text-xs font-bold hover:bg-red-100 transition-colors flex items-center justify-center gap-1">
                                <span class="material-symbols-outlined text-sm">delete</span> Hapus
                            </button>
                        </div>
                    </div>`;
                });
                $('#studentsCardContainer').html(html);
            });
        }

        function editStudent(student) {
            $('#studentId').val(student.id);
            $('#studentName').val(student.full_name);
            $('#studentNisn').val(student.username);
            $('#studentEmail').val(student.email);
            $('#studentClass').val(student.class);

            // Set hash password
            $('#studentPasswordHash').val(student.password); // Display hash
            $('#studentEyeHash').text('visibility_off');
            $('#studentPasswordHash').attr('type', 'password');

            // Clear new password fields
            $('#studentPassword').val('');
            $('#studentConfirmPassword').val('');
            // Reset eye icons
            $('#studentEye1').text('visibility_off');
            $('#studentEye2').text('visibility_off');
            $('#studentPassword').attr('type', 'password');
            $('#studentConfirmPassword').attr('type', 'password');

            $('#studentModal').removeClass('hidden').addClass('flex');
        }

        function closeStudentModal() {
            $('#studentModal').addClass('hidden').removeClass('flex');
            // Clear password fields on close
            $('#studentPassword').val('');
            $('#studentConfirmPassword').val('');
        }

        function toggleStudentPass(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);
            if (input.type === 'password') {
                input.type = 'text';
                icon.innerText = 'visibility';
            } else {
                input.type = 'password';
                icon.innerText = 'visibility_off';
            }
        }


        function loadTeachers() {
            $.get('../../../backend/api/api_admin.php?action=get_teachers', (res) => {
                let html = '';
                if (res.teachers.length === 0) {
                    $('#teachersCardContainer').html('');
                    $('#noTeachersMsg').removeClass('hidden');
                    return;
                }
                $('#noTeachersMsg').addClass('hidden');
                res.teachers.forEach(t => {
                    const isApproved = t.is_approved == 1;
                    const statusBadge = isApproved
                        ? `<span class="inline-flex items-center gap-1 px-2 py-1 bg-green-100 text-green-700 text-[10px] font-bold rounded-full"><span class="w-1.5 h-1.5 bg-green-500 rounded-full"></span>Aktif</span>`
                        : `<span class="inline-flex items-center gap-1 px-2 py-1 bg-orange-100 text-orange-700 text-[10px] font-bold rounded-full"><span class="w-1.5 h-1.5 bg-orange-500 rounded-full animate-pulse"></span>Menunggu</span>`;
                    const initial = t.full_name.charAt(0).toUpperCase();
                    const avatarHTML = t.avatar ? 
                        `<img src="../../assets/uploads/avatars/${t.avatar}" class="w-12 h-12 rounded-xl object-cover shrink-0 border border-gray-100">` : 
                        `<div class="w-12 h-12 rounded-xl bg-purple-100 text-purple-600 flex items-center justify-center font-bold text-xl shrink-0">${initial}</div>`;
                    html += `
                    <div class="bg-white border border-gray-100 rounded-2xl p-5 shadow-sm hover:shadow-md transition-shadow flex flex-col gap-4">
                        <div class="flex justify-between items-start">
                            <div class="flex items-start gap-3">
                                ${avatarHTML}
                                <div class="flex-1 min-w-0">
                                    <div class="font-bold text-gray-800 text-base truncate" title="${t.full_name}">${t.full_name}</div>
                                    <div class="text-xs text-gray-500 font-mono mt-0.5">Username: ${t.username || '-'}</div>
                                    <div class="text-xs text-purple-600 font-medium mt-0.5">Mapel: ${t.subject || '-'}</div>
                                </div>
                            </div>
                            <div class="flex flex-col items-end gap-1 shrink-0">
                                ${statusBadge}
                                ${t.is_online == 1
                                ? '<span class="inline-flex items-center gap-1 px-2 py-1 bg-green-50 text-green-600 text-[9px] font-bold rounded-full border border-green-100"><span class="w-1.5 h-1.5 bg-green-500 rounded-full animate-pulse"></span>Online</span>'
                                : '<span class="inline-flex items-center gap-1 px-2 py-1 bg-gray-50 text-gray-400 text-[9px] font-bold rounded-full border border-gray-100"><span class="w-1.5 h-1.5 bg-gray-300 rounded-full"></span>Offline</span>'}
                            </div>
                        </div>
                        <div class="bg-gray-50 rounded-xl p-3 border border-gray-100 text-xs text-gray-600 flex flex-col gap-1.5">
                            <div class="flex items-center gap-2"><span class="material-symbols-outlined text-[14px] text-gray-400">mail</span> <span class="truncate">${t.email || '-'}</span></div>
                            <div class="flex items-center gap-2"><span class="material-symbols-outlined text-[14px] text-gray-400">call</span> ${t.phone || '-'}</div>
                        </div>
                        <div class="flex gap-2 pt-1 mt-auto">
                            ${!isApproved ? `<button onclick="approveTeacher(${t.id})" class="flex-1 py-2 bg-green-500 text-white rounded-xl text-xs font-bold hover:bg-green-600 transition-colors flex items-center justify-center gap-1 shadow-sm"><span class="material-symbols-outlined text-sm">check</span> Setujui</button>` : ''}
                            <button onclick='editTeacher(${JSON.stringify(t).replace(/'/g, "&#39;")})' class="flex-1 py-2 bg-blue-50 text-blue-600 rounded-xl text-xs font-bold hover:bg-blue-100 transition-colors flex items-center justify-center gap-1"><span class="material-symbols-outlined text-sm">edit</span> Edit</button>
                            <button onclick="deleteTeacher(${t.id})" class="flex-1 py-2 bg-red-50 text-red-600 rounded-xl text-xs font-bold hover:bg-red-100 transition-colors flex items-center justify-center gap-1"><span class="material-symbols-outlined text-sm">delete</span> Hapus</button>
                        </div>
                    </div>`;
                });
                $('#teachersCardContainer').html(html);
            });
        }

        function loadPendingStudents() {
            $.get('../../../backend/api/api_admin.php?action=get_pending_students', (res) => {
                const count = res.students ? res.students.length : 0;

                if (count > 0) {
                    $('#pendingStudentBadgeSidebar').text(count).removeClass('hidden');
                    $('#pendingStudentBadgeMobile').text(count).removeClass('hidden');
                } else {
                    $('#pendingStudentBadgeSidebar').addClass('hidden');
                    $('#pendingStudentBadgeMobile').addClass('hidden');
                }

                let html = '';
                if (count === 0) {
                    $('#pendingStudentsCardContainer').html('');
                    $('#noPendingStudentsMsg').removeClass('hidden');
                    return;
                }
                $('#noPendingStudentsMsg').addClass('hidden');
                res.students.forEach(s => {
                    const tglDaftar = new Date(s.created_at).toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' });
                    const initial = s.full_name.charAt(0).toUpperCase();
                    html += `
                    <div class="bg-white border border-orange-100 rounded-2xl p-5 shadow-sm hover:shadow-md transition-shadow flex flex-col gap-4">
                        <div class="flex items-start gap-3">
                            <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center text-white text-xl font-bold shrink-0">${initial}</div>
                            <div class="flex-1 min-w-0">
                                <div class="font-bold text-gray-800 text-base truncate" title="${s.full_name}">${s.full_name}</div>
                                <div class="text-xs text-gray-500 font-mono mt-0.5">Username: ${s.username}</div>
                                <div class="inline-flex items-center gap-1 mt-1.5 px-2 py-0.5 bg-orange-100 text-orange-700 text-[10px] font-bold rounded-full">
                                    <span class="w-1.5 h-1.5 bg-orange-500 rounded-full animate-pulse"></span> Menunggu Verifikasi
                                </div>
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-2 text-xs">
                            <div class="bg-gray-50 rounded-xl p-3">
                                <p class="text-gray-400 font-bold uppercase tracking-wide mb-1">Kelas</p>
                                <p class="text-gray-700 font-semibold">${s.class || '-'}</p>
                            </div>
                            <div class="bg-gray-50 rounded-xl p-3">
                                <p class="text-gray-400 font-bold uppercase tracking-wide mb-1">Wali Kelas</p>
                                <p class="text-gray-700 font-semibold truncate" title="${s.teacher_name || '-'}">${s.teacher_name || '-'}</p>
                            </div>
                            <div class="bg-gray-50 rounded-xl p-3">
                                <p class="text-gray-400 font-bold uppercase tracking-wide mb-1">Email</p>
                                <p class="text-gray-700 font-semibold truncate" title="${s.email || '-'}">${s.email || '-'}</p>
                            </div>
                            <div class="bg-gray-50 rounded-xl p-3">
                                <p class="text-gray-400 font-bold uppercase tracking-wide mb-1">WhatsApp</p>
                                <p class="text-gray-700 font-semibold">${s.phone || '-'}</p>
                            </div>
                        </div>
                        <div class="flex gap-2 pt-1">
                            <button onclick="approveStudent(${s.id})" class="flex-1 py-2.5 bg-green-500 text-white rounded-xl text-xs font-bold hover:bg-green-600 transition-colors shadow-sm flex items-center justify-center gap-1.5">
                                <span class="material-symbols-outlined text-sm">check_circle</span> Setujui
                            </button>
                            <button onclick="rejectStudentReg(${s.id})" class="flex-1 py-2.5 bg-red-100 text-red-600 border border-red-200 rounded-xl text-xs font-bold hover:bg-red-200 transition-colors flex items-center justify-center gap-1.5">
                                <span class="material-symbols-outlined text-sm">close</span> Tolak
                            </button>
                        </div>
                    </div>`;
                });
                $('#pendingStudentsCardContainer').html(html);
            });
        }

        function approveStudent(id) {
            showConfirm('Setujui Pendaftaran Siswa', `Setujui pendaftaran siswa ini?`, () => {
                $.post('../../../backend/api/api_admin.php', { action: 'approve_student', id: id }, (res) => {
                    if (res.success) {
                        loadPendingStudents();
                        loadStudents(); // Refresh users table just in case they switch pages
                        if (document.getElementById('associationsContainer')) loadAssociations();
                        showAlert('Berhasil', res.message, 'success');
                    } else {
                        showAlert('Error', res.message, 'error');
                    }
                }, 'json');
            }, 'Setujui', 'Batal');
        }

        function rejectStudentReg(id) {
            showConfirm('Tolak Pendaftaran Siswa', `Tolak dan hapus data pendaftaran siswa ini secara permanen?`, () => {
                $.post('../../../backend/api/api_admin.php', { action: 'reject_student', id: id }, (res) => {
                    if (res.success) {
                        loadPendingStudents();
                        showAlert('Berhasil', res.message, 'success');
                    } else {
                        showAlert('Error', res.message, 'error');
                    }
                }, 'json');
            }, 'Ya, Tolak', 'Batal');
        }

        function loadAssociations() {
            $.get('../../../backend/api/api_admin.php?action=get_teacher_student_association', (res) => {
                let html = '';
                if (!res.association || res.association.length === 0) {
                    html = '<div class="text-center py-8 text-gray-400">Belum ada data asosiasi wali kelas dan siswa.</div>';
                } else {
                    res.association.forEach(assoc => {
                        const t = assoc.teacher;
                        const students = assoc.students;

                        html += `
                        <div class="mb-6 bg-gray-50 rounded-2xl border border-gray-100 overflow-hidden">
                            <div class="p-4 bg-gray-100 border-b border-gray-200 flex items-center gap-4">
                                <div class="w-10 h-10 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-lg">
                                    ${t.full_name.charAt(0).toUpperCase()}
                                </div>
                                <div>
                                    <h4 class="font-bold text-gray-800 text-lg">${t.full_name}</h4>
                                    <p class="text-xs text-gray-500">Wali Kelas/Mata Pelajaran: <span class="font-medium">${t.subject || '-'}</span></p>
                                </div>
                                <div class="ml-auto bg-white px-3 py-1 rounded-full text-xs font-bold text-gray-600 border border-gray-200 shadow-sm">
                                    ${students.length} Siswa
                                </div>
                            </div>
                            <div class="p-4">
                                ${students.length === 0 ? '<p class="text-xs text-center text-gray-400 py-2">Belum ada siswa yang diverifikasi di bawah asuhan guru ini.</p>' : ''}
                                ${students.length > 0 ? `
                                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-3">
                                    ${students.map(s => `
                                    <div class="flex items-center gap-3 p-3 bg-white border border-gray-100 rounded-xl hover:shadow-md transition-shadow">
                                        <div class="w-8 h-8 rounded-full bg-blue-50 text-blue-500 flex items-center justify-center font-bold text-xs shrink-0">
                                            ${s.full_name.charAt(0).toUpperCase()}
                                        </div>
                                        <div class="overflow-hidden">
                                            <div class="font-bold text-gray-700 text-sm truncate" title="${s.full_name}">${s.full_name}</div>
                                            <div class="text-[10px] text-gray-400 mt-0.5">Kelas: ${s.class} | Username: ${s.username}</div>
                                        </div>
                                    </div>
                                    `).join('')}
                                </div>
                                ` : ''}
                            </div>
                        </div>
                        `;
                    });
                }
                $('#associationsContainer').html(html);
            });
        }

        // Muat daftar guru yang menunggu verifikasi
        function loadPendingTeachers() {
            $.get('../../../backend/api/api_admin.php?action=get_pending_teachers', (res) => {
                const count = res.teachers ? res.teachers.length : 0;

                // Update badge di sidebar
                if (count > 0) {
                    $('#pendingTeacherBadgeSidebar').text(count).removeClass('hidden');
                    $('#pendingTeacherBadgeMobile').text(count).removeClass('hidden');
                } else {
                    $('#pendingTeacherBadgeSidebar').addClass('hidden');
                    $('#pendingTeacherBadgeMobile').addClass('hidden');
                }

                // Render cards
                if (count === 0) {
                    $('#pendingTeachersCardContainer').html('');
                    $('#noPendingTeachersMsg').removeClass('hidden');
                    return;
                }
                $('#noPendingTeachersMsg').addClass('hidden');
                let html = '';
                res.teachers.forEach(t => {
                    const tglDaftar = new Date(t.created_at).toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' });
                    const initial = t.full_name.charAt(0).toUpperCase();
                    html += `
                    <div class="bg-white border border-orange-100 rounded-2xl p-5 shadow-sm hover:shadow-md transition-shadow flex flex-col gap-4">
                        <div class="flex items-start gap-3">
                            <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-orange-400 to-orange-600 flex items-center justify-center text-white text-xl font-bold shrink-0">${initial}</div>
                            <div class="flex-1 min-w-0">
                                <div class="font-bold text-gray-800 text-base truncate" title="${t.full_name}">${t.full_name}</div>
                                <div class="text-xs text-gray-500 font-mono mt-0.5">${t.username}</div>
                                <div class="inline-flex items-center gap-1 mt-1.5 px-2 py-0.5 bg-orange-100 text-orange-700 text-[10px] font-bold rounded-full">
                                    <span class="w-1.5 h-1.5 bg-orange-500 rounded-full animate-pulse"></span> Menunggu Verifikasi
                                </div>
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-2 text-xs">
                            <div class="bg-gray-50 rounded-xl p-3">
                                <p class="text-gray-400 font-bold uppercase tracking-wide mb-1">Mata Pelajaran</p>
                                <p class="text-gray-700 font-semibold">${t.subject || '-'}</p>
                            </div>
                            <div class="bg-gray-50 rounded-xl p-3">
                                <p class="text-gray-400 font-bold uppercase tracking-wide mb-1">Tgl. Daftar</p>
                                <p class="text-gray-700 font-semibold">${tglDaftar}</p>
                            </div>
                            <div class="bg-gray-50 rounded-xl p-3">
                                <p class="text-gray-400 font-bold uppercase tracking-wide mb-1">Email</p>
                                <p class="text-gray-700 font-semibold truncate" title="${t.email || '-'}">${t.email || '-'}</p>
                            </div>
                            <div class="bg-gray-50 rounded-xl p-3">
                                <p class="text-gray-400 font-bold uppercase tracking-wide mb-1">WhatsApp</p>
                                <p class="text-gray-700 font-semibold">${t.phone || '-'}</p>
                            </div>
                        </div>
                        <div class="flex gap-2 pt-1">
                            <button onclick="approveTeacher(${t.id}, '${t.full_name}')" class="flex-1 py-2.5 bg-green-500 text-white rounded-xl text-xs font-bold hover:bg-green-600 transition-colors shadow-sm flex items-center justify-center gap-1.5">
                                <span class="material-symbols-outlined text-sm">check_circle</span> Setujui
                            </button>
                            <button onclick="rejectTeacherReg(${t.id}, '${t.full_name}')" class="flex-1 py-2.5 bg-red-100 text-red-600 border border-red-200 rounded-xl text-xs font-bold hover:bg-red-200 transition-colors flex items-center justify-center gap-1.5">
                                <span class="material-symbols-outlined text-sm">close</span> Tolak
                            </button>
                        </div>
                    </div>`;
                });
                $('#pendingTeachersCardContainer').html(html);
            });
        }

        function approveTeacher(id, name) {
            showConfirm('Setujui Pendaftaran Guru', `Setujui pendaftaran guru ini? Guru akan langsung bisa login setelah disetujui.`, () => {
                $.post('../../../backend/api/api_admin.php', { action: 'approve_teacher', id: id }, (res) => {
                    if (res.success) {
                        loadPendingTeachers();
                        loadTeachers();
                        showAlert('Berhasil', res.message, 'success');
                    } else {
                        showAlert('Error', res.message, 'error');
                    }
                }, 'json');
            }, 'Setujui', 'Batal');
        }

        function rejectTeacherReg(id, name) {
            showConfirm('Tolak Pendaftaran Guru', `Tolak dan hapus pendaftaran guru ini secara permanen?`, () => {
                $.post('../../../backend/api/api_admin.php', { action: 'reject_teacher', id: id }, (res) => {
                    if (res.success) {
                        loadPendingTeachers();
                        loadTeachers();
                        showAlert('Berhasil', res.message, 'success');
                    } else {
                        showAlert('Error', res.message, 'error');
                    }
                }, 'json');
            }, 'Ya, Tolak & Hapus', 'Batal');
        }

        function deleteTeacher(id) {
            showConfirm('Hapus Guru', 'Yakin ingin menghapus guru ini?', () => {
                $.post('../../../backend/api/api_admin.php', { action: 'delete_teacher', id: id }, (res) => {
                    if (res.success) { loadTeachers(); showAlert('Berhasil', res.message, 'success'); }
                    else showAlert('Error', res.message, 'error');
                }, 'json');
            });
        }

        function editTeacher(t) {
            // we borrow student modal since the UI is similar (can modify later)
            $('#studentForm')[0].reset();
            $('#studentAction').val('update_teacher');
            $('#studentId').val(t.id);
            $('#studentName').val(t.full_name);
            $('#studentUsername').val(t.username);
            $('#studentEmail').val(t.email);
            $('#studentClass').val(t.teacher_subject); // reuse class input for teacher subject
            document.querySelector('#studentClass').previousElementSibling.innerText = "Guru Pelajaran";

            $('#studentModalTitle').text('Edit Data Guru');
            const btn = document.querySelector('button[onclick="submitStudentForm()"]');
            btn.innerText = "Update Guru";
            // change onclick attribute to submitTeacherForm if we want, or handle inside submitStudentForm based on action
            $('#studentModal').removeClass('hidden').addClass('flex');
        }
        function submitStudentForm() {
            // Validate password confirmation
            const password = $('#studentPassword').val();
            const confirmPassword = $('#studentConfirmPassword').val();

            if (password && password !== confirmPassword) {
                showAlert('Error', 'Password dan Konfirmasi Password tidak sama!', 'error');
                return;
            }

            $.post('../../../backend/api/api_admin.php', $('#studentForm').serialize(), (res) => {
                if (res.success) {
                    closeStudentModal();
                    loadStudents(); if (document.getElementById('teachersTableBody')) loadTeachers();
                    showAlert('Berhasil', 'Data siswa berhasil diperbarui', 'success');
                } else {
                    showAlert('Error', res.message, 'error');
                }
            }, 'json');
        }

        function deleteStudent(id) {
            showConfirm('Hapus Siswa', 'Apakah Anda yakin ingin menghapus siswa ini? Semua data peminjaman akan hilang.', () => {
                $.post('../../../backend/api/api_admin.php', { action: 'delete_student', id: id }, (res) => {
                    if (res.success) {
                        loadStudents(); if (document.getElementById('teachersTableBody')) loadTeachers();
                        showAlert('Berhasil', 'Siswa berhasil dihapus', 'success');
                    } else {
                        showAlert('Error', res.message, 'error');
                    }
                }, 'json');
            });
        }

        function toggleAdminPass(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);
            if (input.type === 'password') {
                input.type = 'text';
                icon.innerText = 'visibility';
            } else {
                input.type = 'password';
                icon.innerText = 'visibility_off';
            }
        }

        // Settings
        $('#profileForm').on('submit', function (e) {
            e.preventDefault();
            $.post('../../../backend/api/api_admin.php', $(this).serialize(), (res) => {
                showAlert(res.success ? 'Berhasil' : 'Error', res.message, res.success ? 'success' : 'error');
                if (res.success && res.new_name) setTimeout(() => location.reload(), 1500);
            }, 'json');
        });

        function uploadLogo(input) {
            if (input.files && input.files[0]) {
                const formData = new FormData();
                formData.append('logo', input.files[0]);
                formData.append('action', 'upload_logo');

                $.ajax({
                    url: '../../../backend/api/api_admin.php',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function (res) {
                        try {
                            const data = typeof res === 'string' ? JSON.parse(res) : res;
                            if (data.success) {
                                // Update preview with cache busting
                                const reader = new FileReader();
                                reader.onload = function (e) {
                                    $('#logoPreview').attr('src', e.target.result);
                                }
                                reader.readAsDataURL(input.files[0]);
                                showAlert('Berhasil', "Logo sekolah berhasil diperbarui!", 'success');
                            } else {
                                showAlert('Error', data.message || 'Upload gagal', 'error');
                            }
                        } catch (e) {
                            console.error(e);
                        }
                    },
                    error: function () {
                        showAlert('Error', 'Terjadi kesalahan saat mengupload logo.', 'error');
                    }
                });
            }
        }

        // ==========================================
        // ADMIN MOBILE SIDEBAR (Hamburger Toggle)
        // ==========================================
        let adminMobileMenuOpen = false;

        function toggleAdminMobileMenu() {
            const sidebar = document.getElementById('adminMobileSidebar');
            const overlay = document.getElementById('adminMobileOverlay');
            const hamburgerIcon = document.getElementById('adminHamburgerIcon');

            if (!adminMobileMenuOpen) {
                sidebar.classList.remove('-translate-x-full');
                sidebar.classList.add('translate-x-0');
                overlay.classList.remove('hidden');
                setTimeout(() => overlay.classList.add('admin-overlay-visible'), 10);
                hamburgerIcon.classList.add('admin-hamburger-active');
                document.body.style.overflow = 'hidden';
                adminMobileMenuOpen = true;
            } else {
                sidebar.classList.add('-translate-x-full');
                sidebar.classList.remove('translate-x-0');
                overlay.classList.remove('admin-overlay-visible');
                setTimeout(() => overlay.classList.add('hidden'), 300);
                hamburgerIcon.classList.remove('admin-hamburger-active');
                document.body.style.overflow = '';
                adminMobileMenuOpen = false;
            }
        }

        // Mobile nav items should also close the mobile menu
        document.querySelectorAll('.mobile-nav-item').forEach(item => {
            item.addEventListener('click', () => {
                if (adminMobileMenuOpen) {
                    toggleAdminMobileMenu();
                }
            });
        });

        // ==========================================
        // ADMIN DESKTOP SIDEBAR (Arrow Collapse/Expand)
        // ==========================================
        let adminSidebarCollapsed = localStorage.getItem('adminSidebarCollapsed') === 'true';

        function toggleAdminDesktopSidebar() {
            const sidebar = document.getElementById('adminDesktopSidebar');
            const icon = document.getElementById('adminSidebarToggleIcon');

            adminSidebarCollapsed = !adminSidebarCollapsed;

            if (adminSidebarCollapsed) {
                sidebar.classList.add('admin-sidebar-collapsed');
                icon.innerText = 'chevron_right';
            } else {
                sidebar.classList.remove('admin-sidebar-collapsed');
                icon.innerText = 'chevron_left';
            }

            localStorage.setItem('adminSidebarCollapsed', adminSidebarCollapsed);
        }

        // Apply saved state on load
        if (adminSidebarCollapsed) {
            const sidebar = document.getElementById('adminDesktopSidebar');
            const icon = document.getElementById('adminSidebarToggleIcon');
            if (sidebar) {
                sidebar.classList.add('admin-sidebar-collapsed');
                icon.innerText = 'chevron_right';
            }
        }

        // ==========================================
        // STRUKTUR PENGURUS
        // ==========================================
        let allPengurusData = [];

        function loadPengurus() {
            $.get('../../../backend/api/api_pengurus.php?action=get', (res) => {
                let html = '';
                if (res.data && res.data.length > 0) {
                    allPengurusData = res.data;
                    res.data.forEach((p, index) => {
                        let photoUrl = p.photo ? `../../../uploads/pengurus/${p.photo}` : '../../assets/img/default_avatar.png';
                        html += `
                        <div class="bg-white border border-gray-100 rounded-2xl p-5 shadow-sm hover:shadow-md transition-shadow flex flex-col gap-4">
                            <div class="flex items-center gap-4">
                                <div class="w-16 h-16 rounded-full overflow-hidden bg-gray-100 border-2 border-blue-100 shrink-0">
                                    <img src="${photoUrl}" class="w-full h-full object-cover">
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="font-bold text-gray-800 text-lg truncate">${p.name}</div>
                                    <div class="text-xs text-blue-600 font-bold mt-0.5 uppercase tracking-wide">${p.position}</div>
                                </div>
                            </div>
                            <div class="bg-gray-50 rounded-xl p-3 border border-gray-100 text-xs text-gray-600 flex flex-col gap-2">
                                <div class="flex items-center gap-2"><span class="material-symbols-outlined text-[14px] text-gray-400">call</span> ${p.phone || '-'}</div>
                                <div class="flex items-center gap-2"><span class="material-symbols-outlined text-[14px] text-gray-400">mail</span> ${p.email || '-'}</div>
                            </div>
                            <div class="flex gap-2 mt-auto pt-2 border-t border-gray-50">
                                <button onclick="editPengurus(${p.id})" class="flex-1 py-2 bg-blue-50 text-blue-600 rounded-xl text-xs font-bold hover:bg-blue-100 transition-colors flex items-center justify-center gap-1" title="Edit">
                                    <span class="material-symbols-outlined text-sm">edit</span> Edit
                                </button>
                                <button onclick="deletePengurus(${p.id})" class="flex-1 py-2 bg-red-50 text-red-600 rounded-xl text-xs font-bold hover:bg-red-100 transition-colors flex items-center justify-center gap-1" title="Hapus">
                                    <span class="material-symbols-outlined text-sm">delete</span> Hapus
                                </button>
                            </div>
                        </div>
                        `;
                    });
                } else {
                    allPengurusData = [];
                    html = '<div class="col-span-full text-center py-8 text-gray-400"><span class="material-symbols-outlined text-4xl mb-2">group_off</span><p>Belum ada data pengurus. Silakan tambah data baru.</p></div>';
                }
                $('#pengurusCardContainer').html(html);
            }, 'json');
        }

        function openPengurusModal() {
            $('#pengurusForm')[0].reset();
            $('#pengurusId').val('');
            $('#pengurusAction').val('add');
            $('#pengurusPhotoPreview').addClass('hidden').attr('src', '');
            $('#pengurusPhotoPlaceholder').removeClass('hidden');
            $('#pengurusModalTitle').text('Tambah Pengurus');
            
            const modal = document.getElementById('pengurusModal');
            const modalContent = document.getElementById('pengurusModalContent');
            modal.classList.remove('hidden');
            setTimeout(() => {
                modalContent.classList.remove('scale-95', 'opacity-0');
            }, 10);
        }

        function editPengurus(id) {
            const p = allPengurusData.find(x => x.id == id);
            if (!p) return;

            $('#pengurusForm')[0].reset();
            $('#pengurusId').val(p.id);
            $('#pengurusAction').val('edit');
            
            // Populate fields
            $('#pengurusForm input[name="name"]').val(p.name);
            $('#pengurusForm input[name="position"]').val(p.position);
            $('#pengurusForm input[name="phone"]').val(p.phone);
            $('#pengurusForm input[name="email"]').val(p.email);

            if (p.photo) {
                $('#pengurusPhotoPreview').attr('src', `../../../uploads/pengurus/${p.photo}`).removeClass('hidden');
                $('#pengurusPhotoPlaceholder').addClass('hidden');
            } else {
                $('#pengurusPhotoPreview').addClass('hidden').attr('src', '');
                $('#pengurusPhotoPlaceholder').removeClass('hidden');
            }

            $('#pengurusModalTitle').text('Edit Pengurus');
            
            const modal = document.getElementById('pengurusModal');
            const modalContent = document.getElementById('pengurusModalContent');
            modal.classList.remove('hidden');
            setTimeout(() => {
                modalContent.classList.remove('scale-95', 'opacity-0');
            }, 10);
        }

        function closePengurusModal() {
            const modal = document.getElementById('pengurusModal');
            const modalContent = document.getElementById('pengurusModalContent');
            modalContent.classList.add('scale-95', 'opacity-0');
            setTimeout(() => {
                modal.classList.add('hidden');
            }, 300);
        }

        function previewPengurusPhoto(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    $('#pengurusPhotoPreview').attr('src', e.target.result).removeClass('hidden');
                    $('#pengurusPhotoPlaceholder').addClass('hidden');
                }
                reader.readAsDataURL(input.files[0]);
            }
        }

        function submitPengurusForm() {
            const formData = new FormData(document.getElementById('pengurusForm'));
            $.ajax({
                url: '../../../backend/api/api_pengurus.php',
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(res) {
                    try {
                        const data = typeof res === 'string' ? JSON.parse(res) : res;
                        if (data.success) {
                            showAlert('Berhasil', data.message, 'success');
                            closePengurusModal();
                            loadPengurus();
                        } else {
                            showAlert('Error', data.message, 'error');
                        }
                    } catch (e) {
                        showAlert('Error', 'Terjadi kesalahan sistem.', 'error');
                    }
                }
            });
        }

        function deletePengurus(id) {
            showConfirm('Hapus Pengurus', 'Yakin ingin menghapus data pengurus ini?', () => {
                $.post('../../../backend/api/api_pengurus.php', { action: 'delete', id: id }, (res) => {
                    if (res.success) {
                        showAlert('Berhasil', res.message, 'success');
                        loadPengurus();
                    } else {
                        showAlert('Error', res.message, 'error');
                    }
                }, 'json');
            });
        }
        
        // Initial load check for struktur_pengurus
        document.querySelectorAll('.nav-item').forEach(link => {
            link.addEventListener('click', () => {
                const target = link.getAttribute('data-page');
                if (target === 'struktur_pengurus') {
                    loadPengurus();
                }
            });
        });

        // ==================== LOG AKTIVITAS ====================
        let allActivityLogs = [];
        let filteredLogs = [];
        let logCurrentPage = 1;
        const logsPerPage = 20;

        function loadActivityLogs() {
            const tbody = document.getElementById('activityLogsTableBody');
            tbody.innerHTML = `<tr><td colspan="6" class="px-6 py-16 text-center">
                <div class="flex flex-col items-center">
                    <div class="w-10 h-10 border-3 border-indigo-200 border-t-indigo-600 rounded-full animate-spin mb-3"></div>
                    <p class="text-gray-400 font-medium">Memuat data log...</p>
                </div></td></tr>`;

            fetch('../../../backend/api/api_logs.php?limit=500')
                .then(r => r.json())
                .then(data => {
                    if (data.success) {
                        allActivityLogs = data.logs || [];
                        logCurrentPage = 1;
                        updateLogStats();
                        filterActivityLogs();
                    } else {
                        tbody.innerHTML = `<tr><td colspan="6" class="px-6 py-16 text-center">
                            <div class="flex flex-col items-center">
                                <span class="material-symbols-outlined text-5xl text-red-300 mb-3">error</span>
                                <p class="text-red-400 font-medium">${data.message || 'Gagal memuat data'}</p>
                            </div></td></tr>`;
                    }
                })
                .catch(err => {
                    tbody.innerHTML = `<tr><td colspan="6" class="px-6 py-16 text-center">
                        <div class="flex flex-col items-center">
                            <span class="material-symbols-outlined text-5xl text-red-300 mb-3">wifi_off</span>
                            <p class="text-red-400 font-medium">Gagal terhubung ke server</p>
                        </div></td></tr>`;
                });
        }

        function updateLogStats() {
            const today = new Date().toISOString().split('T')[0];
            const todayLogs = allActivityLogs.filter(l => l.created_at && l.created_at.startsWith(today));
            
            document.getElementById('logStatTotal').textContent = allActivityLogs.length;
            document.getElementById('logStatLoginToday').textContent = todayLogs.filter(l => l.action === 'Login').length;
            document.getElementById('logStatTransToday').textContent = todayLogs.filter(l => 
                ['Ajukan Peminjaman', 'Setujui Peminjaman', 'Tolak Peminjaman', 'Konfirmasi Pengembalian', 'Ajukan Pengembalian', 'Batalkan Peminjaman'].includes(l.action)
            ).length;
            const uniqueUsers = new Set(todayLogs.map(l => l.user_id));
            document.getElementById('logStatActiveUsers').textContent = uniqueUsers.size;
        }

        function filterActivityLogs() {
            const search = (document.getElementById('logSearchInput').value || '').toLowerCase();
            const roleFilter = document.getElementById('logRoleFilter').value;
            const actionFilter = document.getElementById('logActionFilter').value;

            filteredLogs = allActivityLogs.filter(log => {
                const matchSearch = !search || 
                    (log.user_name || '').toLowerCase().includes(search) ||
                    (log.action || '').toLowerCase().includes(search) ||
                    (log.details || '').toLowerCase().includes(search);
                const matchRole = !roleFilter || log.user_role === roleFilter;
                const matchAction = !actionFilter || log.action === actionFilter;
                return matchSearch && matchRole && matchAction;
            });

            logCurrentPage = 1;
            renderLogTable();
        }

        function renderLogTable() {
            const tbody = document.getElementById('activityLogsTableBody');
            const totalPages = Math.max(1, Math.ceil(filteredLogs.length / logsPerPage));
            const start = (logCurrentPage - 1) * logsPerPage;
            const end = start + logsPerPage;
            const pageData = filteredLogs.slice(start, end);

            if (pageData.length === 0) {
                tbody.innerHTML = `<tr><td colspan="6" class="px-6 py-16 text-center">
                    <div class="flex flex-col items-center">
                        <span class="material-symbols-outlined text-5xl text-gray-300 mb-3">search_off</span>
                        <p class="text-gray-400 font-medium">Tidak ada data log yang ditemukan</p>
                    </div></td></tr>`;
            } else {
                tbody.innerHTML = pageData.map((log, i) => {
                    const date = new Date(log.created_at);
                    const timeStr = date.toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' }) + 
                        ' ' + date.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
                    return `<tr class="hover:bg-gray-50/80 transition-colors">
                        <td class="px-6 py-3.5 text-gray-400 font-mono text-xs">${start + i + 1}</td>
                        <td class="px-6 py-3.5 whitespace-nowrap">
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-gray-400 text-base">schedule</span>
                                <span class="text-gray-700 text-xs font-medium">${timeStr}</span>
                            </div>
                        </td>
                        <td class="px-6 py-3.5">
                            <span class="font-semibold text-gray-800">${escapeHtml(log.user_name || '-')}</span>
                        </td>
                        <td class="px-6 py-3.5">${getRoleBadge(log.user_role)}</td>
                        <td class="px-6 py-3.5">${getActionBadge(log.action)}</td>
                        <td class="px-6 py-3.5 text-gray-500 text-xs max-w-[250px] truncate" title="${escapeHtml(log.details || '-')}">${escapeHtml(log.details || '-')}</td>
                    </tr>`;
                }).join('');
            }

            // Update pagination
            document.getElementById('logPaginationInfo').textContent = 
                `Menampilkan ${Math.min(start + 1, filteredLogs.length)}-${Math.min(end, filteredLogs.length)} dari ${filteredLogs.length} data`;
            document.getElementById('logPageNum').textContent = `${logCurrentPage} / ${totalPages}`;
            document.getElementById('logPrevBtn').disabled = logCurrentPage <= 1;
            document.getElementById('logNextBtn').disabled = logCurrentPage >= totalPages;
        }

        function changeLogPage(dir) {
            const totalPages = Math.max(1, Math.ceil(filteredLogs.length / logsPerPage));
            logCurrentPage = Math.max(1, Math.min(totalPages, logCurrentPage + dir));
            renderLogTable();
        }

        function getRoleBadge(role) {
            const styles = {
                'admin': 'bg-purple-100 text-purple-700 border-purple-200',
                'teacher': 'bg-teal-100 text-teal-700 border-teal-200',
                'student': 'bg-blue-100 text-blue-700 border-blue-200'
            };
            const labels = { 'admin': 'Admin', 'teacher': 'Guru', 'student': 'Siswa' };
            const icons = { 'admin': 'shield_person', 'teacher': 'school', 'student': 'person' };
            const s = styles[role] || 'bg-gray-100 text-gray-700 border-gray-200';
            return `<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-bold border ${s}">
                <span class="material-symbols-outlined text-sm">${icons[role] || 'person'}</span>${labels[role] || role}
            </span>`;
        }

        function getActionBadge(action) {
            const map = {
                'Login': { bg: 'bg-green-100 text-green-700', icon: 'login' },
                'Logout': { bg: 'bg-gray-100 text-gray-600', icon: 'logout' },
                'Tambah Buku': { bg: 'bg-blue-100 text-blue-700', icon: 'add_circle' },
                'Hapus Buku': { bg: 'bg-red-100 text-red-700', icon: 'delete' },
                'Setujui Peminjaman': { bg: 'bg-emerald-100 text-emerald-700', icon: 'check_circle' },
                'Tolak Peminjaman': { bg: 'bg-red-100 text-red-700', icon: 'cancel' },
                'Konfirmasi Pengembalian': { bg: 'bg-indigo-100 text-indigo-700', icon: 'assignment_return' },
                'Ajukan Peminjaman': { bg: 'bg-amber-100 text-amber-700', icon: 'send' },
                'Ajukan Pengembalian': { bg: 'bg-orange-100 text-orange-700', icon: 'assignment_return' },
                'Batalkan Peminjaman': { bg: 'bg-rose-100 text-rose-700', icon: 'undo' },
                'Setujui Guru': { bg: 'bg-emerald-100 text-emerald-700', icon: 'person_check' },
                'Tolak Guru': { bg: 'bg-red-100 text-red-700', icon: 'person_remove' },
                'Hapus Guru': { bg: 'bg-red-100 text-red-700', icon: 'person_remove' },
                'Hapus Siswa': { bg: 'bg-red-100 text-red-700', icon: 'person_remove' }
            };
            const style = map[action] || { bg: 'bg-gray-100 text-gray-600', icon: 'info' };
            return `<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-bold ${style.bg}">
                <span class="material-symbols-outlined text-sm">${style.icon}</span>${escapeHtml(action || '-')}
            </span>`;
        }

        function escapeHtml(str) {
            const div = document.createElement('div');
            div.appendChild(document.createTextNode(str));
            return div.innerHTML;
        }

        // =========================================================
        // FINES & LOST BOOKS MANAGEMENT
        // =========================================================
        function loadFines() {
            const container = document.getElementById('finesListContainer');
            container.innerHTML = `<div class="col-span-full text-center py-12 text-gray-400">
                <span class="material-symbols-outlined text-5xl mb-3 text-gray-300 block animate-pulse">hourglass_top</span>
                <p class="font-semibold">Memuat data...</p></div>`;

            $.get('../../../backend/api/api_admin.php?action=get_fines&_t=' + new Date().getTime(), (res) => {
                if (res.success) {
                    renderFines(res.fines);
                } else {
                    container.innerHTML = `<div class="col-span-full text-center py-12 text-red-400"><p>${res.message || 'Gagal memuat data.'}</p></div>`;
                }
            });
        }

        function renderFines(fines) {
            const count = fines ? fines.length : 0;
            if (count > 0) {
                $('#finesBadgeSidebar').text(count).removeClass('hidden');
                $('#finesBadgeMobile').text(count).removeClass('hidden');
            } else {
                $('#finesBadgeSidebar').addClass('hidden');
                $('#finesBadgeMobile').addClass('hidden');
            }

            const container = document.getElementById('finesListContainer');
            if (count === 0) {
                container.innerHTML = `
                    <div class="col-span-full text-center py-16 text-gray-400">
                        <span class="material-symbols-outlined text-6xl mb-4 text-gray-300 block">check_circle</span>
                        <p class="font-bold text-lg text-gray-500">Tidak ada kasus buku hilang aktif</p>
                        <p class="text-sm mt-1">Semua denda sudah diselesaikan.</p>
                    </div>`;
                return;
            }

            container.innerHTML = fines.map(f => {
                const dendaAmount = parseFloat(f.jumlah_denda) || 0;
                const payStatus = f.status_pembayaran;
                const roleLabel = f.user_role === 'student' ? 'Siswa' : 'Guru';
                const roleColor = f.user_role === 'student' ? 'bg-blue-100 text-blue-700' : 'bg-teal-100 text-teal-700';

                let statusBadge = '';
                let actionHtml = '';

                if (payStatus === 'Menunggu Konfirmasi') {
                    // Student has confirmed payment → admin needs to verify
                    statusBadge = `<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-green-100 text-green-700 border border-green-200">
                        <span class="material-symbols-outlined text-sm animate-pulse">payments</span> Siswa Sudah Bayar
                    </span>`;
                    actionHtml = `
                        <button onclick="adminConfirmPayment(${f.id_denda})"
                            class="w-full py-2.5 rounded-xl bg-green-600 text-white font-bold hover:bg-green-700 transition-colors text-sm flex items-center justify-center gap-2 shadow-md shadow-green-200">
                            <span class="material-symbols-outlined text-base">verified</span> Konfirmasi Sudah Bayar Denda
                        </button>`;
                } else if (dendaAmount > 0) {
                    // Fine set, waiting for student to pay
                    statusBadge = `<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-700 border border-amber-200">
                        <span class="material-symbols-outlined text-sm animate-pulse">schedule</span> Menunggu Siswa Membayar
                    </span>`;
                    actionHtml = `
                        <div class="w-full py-2.5 rounded-xl bg-amber-50 text-amber-700 border border-amber-200 text-sm font-bold flex items-center justify-center gap-2">
                            <span class="material-symbols-outlined text-base">hourglass_top</span> Menunggu Siswa Membayar
                        </div>
                        <button onclick="openSetFineModal(${f.id_denda}, ${dendaAmount})"
                            class="w-full mt-2 py-2 rounded-xl bg-white border border-gray-200 text-gray-600 hover:bg-gray-50 transition-colors text-xs font-bold flex items-center justify-center gap-2">
                            <span class="material-symbols-outlined text-sm">edit</span> Ubah Nominal Denda
                        </button>`;
                } else {
                    // No fine set yet
                    statusBadge = `<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-red-100 text-red-700 border border-red-200">
                        <span class="material-symbols-outlined text-sm">report</span> Belum Ada Denda
                    </span>`;
                    actionHtml = `
                        <button onclick="openSetFineModal(${f.id_denda}, 0)"
                            class="w-full py-2.5 rounded-xl bg-red-600 text-white font-bold hover:bg-red-700 transition-colors text-sm flex items-center justify-center gap-2 shadow-md shadow-red-200">
                            <span class="material-symbols-outlined text-base">gavel</span> Tetapkan Denda
                        </button>`;
                }

                const dendaDisplay = dendaAmount > 0
                    ? `<span class="text-xl font-black text-red-600">Rp ${Number(dendaAmount).toLocaleString('id-ID')}</span>`
                    : `<span class="text-sm font-bold text-gray-400 italic">Belum ditetapkan</span>`;

                return `
                <div class="bg-white rounded-2xl border-2 ${payStatus === 'Menunggu Konfirmasi' ? 'border-green-400' : (dendaAmount > 0 ? 'border-amber-300' : 'border-red-300')} shadow-sm hover:shadow-md transition-all overflow-hidden">
                    <div class="${payStatus === 'Menunggu Konfirmasi' ? 'bg-green-50' : (dendaAmount > 0 ? 'bg-amber-50' : 'bg-red-50')} px-4 py-3 border-b ${payStatus === 'Menunggu Konfirmasi' ? 'border-green-100' : (dendaAmount > 0 ? 'border-amber-100' : 'border-red-100')} flex items-center justify-between gap-2">
                        <span class="material-symbols-outlined text-xl ${payStatus === 'Menunggu Konfirmasi' ? 'text-green-500' : (dendaAmount > 0 ? 'text-amber-500' : 'text-red-500')} flex-shrink-0">
                            ${payStatus === 'Menunggu Konfirmasi' ? 'payments' : 'report'}
                        </span>
                        <div class="flex-1 min-w-0">${statusBadge}</div>
                    </div>
                    <div class="p-3 sm:p-5 space-y-3">
                        <!-- Student Info -->
                        <div class="flex items-start gap-3">
                            <div class="w-10 h-10 rounded-xl bg-gray-100 flex items-center justify-center flex-shrink-0">
                                <span class="material-symbols-outlined text-gray-500">${f.user_role === 'student' ? 'school' : 'badge'}</span>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="font-bold text-gray-800 text-sm truncate">${escapeHtml(f.user_name)}</p>
                                <p class="text-xs text-gray-500">Username: <span class="font-semibold">${escapeHtml(f.user_nisn)}</span></p>
                                <p class="text-xs text-gray-500">Kelas: <span class="font-semibold">${escapeHtml(f.user_class || '-')}</span></p>
                            </div>
                            <span class="text-[10px] font-bold px-2 py-1 rounded-full ${roleColor} flex-shrink-0">${roleLabel}</span>
                        </div>

                        <!-- Book Info -->
                        <div class="bg-gray-50 rounded-xl p-3 flex items-center gap-3 border border-gray-100">
                            <span class="material-symbols-outlined text-gray-400 flex-shrink-0">menu_book</span>
                            <div class="min-w-0 flex-1">
                                <p class="text-xs text-gray-400 font-bold uppercase tracking-wide">Buku Hilang</p>
                                <p class="font-bold text-gray-700 text-sm truncate" title="${escapeHtml(f.book_title)}">${escapeHtml(f.book_title)}</p>
                            </div>
                        </div>

                        <!-- Fine Amount -->
                        <div class="flex items-center justify-between bg-gray-50 rounded-xl p-3 border border-gray-100 gap-2">
                            <span class="text-xs text-gray-500 font-bold uppercase tracking-wide flex-shrink-0">Nominal Denda</span>
                            ${dendaDisplay}
                        </div>

                        <!-- Action -->
                        <div class="space-y-2">
                            ${actionHtml}
                            ${payStatus !== 'Menunggu Konfirmasi' ? `
                            <button onclick="cancelFine(${f.id_denda}, '${f.user_role}')"
                                class="w-full py-2 rounded-xl bg-white border border-rose-200 text-rose-500 hover:bg-rose-50 transition-colors text-xs font-bold flex items-center justify-center gap-2 mt-1">
                                <span class="material-symbols-outlined text-sm">undo</span> Batalkan Denda &amp; Pulihkan Status
                            </button>` : ''}
                        </div>
                    </div>
                </div>`;
            }).join('');
        }

        function openSetFineModal(dendaId, currentAmount) {
            showPrompt(
                'Tetapkan Nominal Denda',
                'Masukkan nominal denda (dalam Rupiah) untuk buku yang hilang ini:',
                currentAmount > 0 ? currentAmount : '',
                function(val) {
                    const amount = parseInt(val);
                    if (isNaN(amount) || amount <= 0) {
                        showAlert('Input Tidak Valid', 'Nominal denda harus berupa angka lebih dari 0.', 'error');
                        return;
                    }
                    submitSetFine(dendaId, amount);
                },
                'number',
                'Contoh: 50000'
            );
        }

        function submitSetFine(dendaId, amount) {
            $.post('../../../backend/api/api_admin.php', {
                action: 'update_fine_amount',
                denda_id: dendaId,
                amount: amount
            }, (res) => {
                if (res.success) {
                    showAlert('Berhasil!', `Nominal denda Rp ${Number(amount).toLocaleString('id-ID')} berhasil ditetapkan. Siswa akan melihat tagihan denda.`, 'success');
                    loadFines();
                } else {
                    showAlert('Gagal', res.message || 'Terjadi kesalahan.', 'error');
                }
            }, 'json');
        }

        function adminConfirmPayment(dendaId) {
            showConfirm(
                'Konfirmasi Pembayaran',
                'Apakah Anda yakin pembayaran denda dari siswa ini sudah diterima secara langsung di perpustakaan?',
                function() {
                    $.post('../../../backend/api/api_admin.php', {
                        action: 'admin_confirm_payment',
                        denda_id: dendaId
                    }, (res) => {
                        if (res.success) {
                            showAlert('Selesai!', 'Pembayaran denda berhasil dikonfirmasi. Kasus buku hilang telah diselesaikan dan stok bertambah.', 'success');
                            loadFines();
                        } else {
                            showAlert('Gagal', res.message || 'Terjadi kesalahan.', 'error');
                        }
                    }, 'json');
                },
                'Konfirmasi',
                'Tidak'
            );
        }

        function cancelFine(dendaId, userRole) {
            showConfirm(
                'Batalkan Denda',
                'Batalkan denda ini dan pulihkan status peminjaman ke "Aktif"? Buku kembali tercatat dipinjam dan terlihat di menu Aktif. Tindakan ini tidak dapat dibatalkan.',
                function() {
                    $.post('../../../backend/api/api_admin.php', {
                        action: 'cancel_fine',
                        denda_id: dendaId
                    }, (res) => {
                        if (res.success) {
                            // Reload fines list
                            loadFines();
                            // Reload active loans (with cache busting) so badge updates
                            loadActiveLoans();
                            // Show success with info about where restored loan appears
                            const role = userRole === 'teacher' ? 'Guru' : 'Siswa';
                            showAlert('Denda Dibatalkan!', `Denda berhasil dibatalkan. Peminjaman kembali aktif dan kini terlihat di menu "Aktif (${role})".`, 'success');
                        } else {
                            showAlert('Gagal', res.message || 'Terjadi kesalahan.', 'error');
                        }
                    }, 'json');
                },
                'Ya, Batalkan Denda',
                'Tidak'
            );
        }

    </script>
</body>

</html>
