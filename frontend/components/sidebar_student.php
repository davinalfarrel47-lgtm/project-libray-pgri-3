<?php
if (isset($conn) && isset($_SESSION['user_id']) && isset($_SESSION['user_role'])) {
    if ($_SESSION['user_role'] === 'student') {
        $conn->query("UPDATE users SET last_active = NOW() WHERE id = " . intval($_SESSION['user_id']));
    } else if ($_SESSION['user_role'] === 'teacher') {
        $conn->query("UPDATE teachers SET last_active = NOW() WHERE id = " . intval($_SESSION['user_id']));
    }
}
?>
<!-- Bagian atas buat nampilin menu di hp nih -->
<div id="mobileHeader"
    class="md:hidden fixed top-0 left-0 right-0 z-[60] bg-white/95 backdrop-blur-lg border-b border-gray-200 px-4 py-3 flex items-center justify-between shadow-sm">
    <div class="flex items-center gap-2">
        <div class="w-8 h-8 bg-gray-900 rounded-lg flex items-center justify-center overflow-hidden">
            <img src="../../assets/img/logo.jpeg"
                onerror="this.style.display='none'; this.nextElementSibling.style.display='block'"
                class="w-full h-full object-cover">
            <span class="material-symbols-outlined text-lg text-white absolute"
                style="display:none">local_library</span>
        </div>
        <h1 class="text-lg font-bold text-gray-800">Perpustakaan</h1>
    </div>
    <!-- Tombol menu ato panah -->
    <button id="hamburgerBtn" onclick="toggleMobileMenu()"
        class="relative w-10 h-10 flex items-center justify-center rounded-xl hover:bg-gray-100 transition-colors group">
        <span id="mobileMenuIcon"
            class="material-symbols-outlined text-2xl text-gray-700 transition-transform duration-300">menu</span>
    </button>
</div>

<!-- Latar item di belakang menu hp -->
<div id="mobileMenuOverlay"
    class="md:hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-40 hidden opacity-0 transition-opacity duration-300"
    onclick="toggleMobileMenu()"></div>

<!-- Menu samping buat di hp -->
<aside id="mobileSidebar"
    class="md:hidden fixed top-0 left-0 w-72 h-full bg-white z-50 transform -translate-x-full transition-transform duration-300 ease-in-out flex flex-col shadow-2xl pt-[60px]">
    <!-- Tambah padding atas biar ga ketutup header ya -->

    <div class="p-6 flex items-center justify-between border-b border-gray-100 flex-shrink-0">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-gray-900 rounded-xl flex items-center justify-center overflow-hidden relative">
                <img src="../../assets/img/logo.jpeg"
                    onerror="this.style.display='none'; this.nextElementSibling.style.display='block'"
                    class="w-full h-full object-cover">
                <span class="material-symbols-outlined text-xl text-white absolute"
                    style="display:none">local_library</span>
            </div>
            <div>
                <h1 class="font-bold text-gray-800">Perpustakaan</h1>
                <p class="text-xs text-gray-500">SMP PGRI 3</p>
            </div>
        </div>
    </div>

    <?php $pg = basename($_SERVER['PHP_SELF']); ?>
    <nav class="mt-4 px-4 space-y-1 flex-1 overflow-y-auto">
        <a href="../student/dashboard.php"
            class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm transition-all <?php echo $pg == 'dashboard.php' ? 'bg-blue-50 text-blue-600 font-semibold border border-blue-100' : 'text-gray-600 hover:text-gray-800 hover:bg-gray-50 font-medium'; ?>">
            <span class="material-symbols-outlined">dashboard</span> Beranda
        </a>
        <a href="../student/catalog.php"
            class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm transition-all <?php echo $pg == 'catalog.php' ? 'bg-blue-50 text-blue-600 font-semibold border border-blue-100' : 'text-gray-600 hover:text-gray-800 hover:bg-gray-50 font-medium'; ?>">
            <span class="material-symbols-outlined">search</span> Katalog Buku
        </a>
        <a href="../student/borrowbook.php"
            class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm transition-all <?php echo $pg == 'borrowbook.php' ? 'bg-blue-50 text-blue-600 font-semibold border border-blue-100' : 'text-gray-600 hover:text-gray-800 hover:bg-gray-50 font-medium'; ?>">
            <span class="material-symbols-outlined">bookmarks</span> Pinjaman Saya
        </a>
        <a href="../student/history.php"
            class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm transition-all <?php echo $pg == 'history.php' ? 'bg-blue-50 text-blue-600 font-semibold border border-blue-100' : 'text-gray-600 hover:text-gray-800 hover:bg-gray-50 font-medium'; ?>">
            <span class="material-symbols-outlined">history</span> Riwayat
        </a>
        <a href="../student/profile.php"
            class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm transition-all <?php echo $pg == 'profile.php' ? 'bg-blue-50 text-blue-600 font-semibold border border-blue-100' : 'text-gray-600 hover:text-gray-800 hover:bg-gray-50 font-medium'; ?>">
            <span class="material-symbols-outlined">person</span> Profil Saya
        </a>
        <?php if(isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'teacher'): ?>
        <a href="../teacher/add_student.php"
            class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm transition-all <?php echo $pg == 'add_student.php' ? 'bg-blue-50 text-blue-600 font-semibold border border-blue-100' : 'text-gray-600 hover:text-gray-800 hover:bg-gray-50 font-medium'; ?>">
            <span class="material-symbols-outlined">person_add</span> Tambahkan Murid
        </a>
        <a href="../teacher/my_students.php"
            class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm transition-all <?php echo $pg == 'my_students.php' ? 'bg-blue-50 text-blue-600 font-semibold border border-blue-100' : 'text-gray-600 hover:text-gray-800 hover:bg-gray-50 font-medium'; ?>">
            <span class="material-symbols-outlined">groups</span> Siswa Kelas Saya
        </a>
        <?php endif; ?>
    </nav>

    <div class="p-4 border-t border-gray-100 flex-shrink-0">
        <a href="../student/profile.php"
            class="flex items-center gap-3 px-2 mb-3 bg-gray-50 p-2.5 rounded-xl border border-gray-100 hover:bg-gray-100 transition-colors group">
            <div
                class="w-9 h-9 rounded-full bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center text-white font-bold shadow group-hover:shadow-md transition-all flex-shrink-0">
                <span class="material-symbols-outlined text-sm">person</span>
            </div>
            <div class="overflow-hidden flex-1 min-w-0">
                <p class="text-sm font-semibold text-gray-800 truncate group-hover:text-blue-600 transition-colors">
                    <?php echo htmlspecialchars($_SESSION['user_name'] ?? 'User'); ?>
                </p>
                <p class="text-xs text-gray-500 truncate">
                    <?php echo htmlspecialchars($_SESSION['identifier'] ?? 'N/A'); ?>
                </p>
            </div>
        </a>
        <button onclick="showLogoutConfirm()"
            class="w-full flex items-center justify-center gap-2 text-red-500 hover:bg-red-50 px-4 py-2.5 rounded-xl text-sm font-semibold transition-colors border border-red-200 hover:border-red-300">
            <span class="material-symbols-outlined text-lg">logout</span> Keluar
        </button>
    </div>
</aside>

<!-- Menu samping buat tampilan komputer -->
<aside id="desktopSidebar"
    class="w-64 bg-white border-r border-gray-200 hidden md:flex flex-col flex-shrink-0 shadow-sm transition-all duration-300 relative">
    <!-- Tombol panah buat ngecilin ato gedein menu -->
    <!-- Tombol panahnya ditaroh di tengah -->
    <button id="sidebarToggleBtn" onclick="toggleDesktopSidebar()"
        class="absolute -right-3 top-1/2 -translate-y-1/2 z-10 w-6 h-12 bg-white border border-gray-200 border-l-0 rounded-r-lg flex items-center justify-center shadow-md hover:bg-gray-50 hover:text-blue-600 transition-all group cursor-pointer text-gray-400">
        <span id="sidebarToggleIcon"
            class="material-symbols-outlined text-sm group-hover:scale-125 transition-transform">chevron_left</span>
    </button>

    <!-- Bagian logonya -->
    <div class="p-6 border-b border-gray-100 sidebar-header">
        <div class="flex items-center gap-3">
            <div
                class="w-12 h-12 bg-gray-900 rounded-xl flex items-center justify-center shadow-lg overflow-hidden relative flex-shrink-0">
                <img src="../../assets/img/logo.jpeg"
                    onerror="this.style.display='none'; this.nextElementSibling.style.display='block'"
                    class="w-full h-full object-cover">
                <span class="material-symbols-outlined text-2xl text-white absolute"
                    style="display:none">local_library</span>
            </div>
            <div class="sidebar-text overflow-hidden transition-all duration-300">
                <h1 class="font-bold text-gray-800 text-lg whitespace-nowrap">Perpustakaan</h1>
                <p class="text-xs text-gray-500 whitespace-nowrap">SMP PGRI 3</p>
            </div>
        </div>
    </div>

    <?php $pg = basename($_SERVER['PHP_SELF']); ?>
    <nav class="mt-4 px-4 space-y-1 flex-1 overflow-y-auto">
        <p
            class="px-3 mb-2 text-xs font-semibold text-gray-400 uppercase tracking-wider sidebar-text whitespace-nowrap">
            Menu Utama</p>
        <a href="../student/dashboard.php" title="Beranda"
            class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl text-sm transition-all <?php echo $pg == 'dashboard.php' ? 'bg-blue-50 text-blue-600 font-semibold border border-blue-100 shadow-sm' : 'text-gray-600 hover:text-gray-800 hover:bg-gray-50 font-medium'; ?>">
            <span
                class="material-symbols-outlined flex-shrink-0 <?php echo $pg == 'dashboard.php' ? 'text-blue-500' : ''; ?>">dashboard</span>
            <span class="sidebar-text whitespace-nowrap">Beranda</span>
        </a>
        <a href="../student/catalog.php" title="Katalog Buku"
            class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl text-sm transition-all <?php echo $pg == 'catalog.php' ? 'bg-blue-50 text-blue-600 font-semibold border border-blue-100 shadow-sm' : 'text-gray-600 hover:text-gray-800 hover:bg-gray-50 font-medium'; ?>">
            <span
                class="material-symbols-outlined flex-shrink-0 <?php echo $pg == 'catalog.php' ? 'text-blue-500' : ''; ?>">search</span>
            <span class="sidebar-text whitespace-nowrap">Katalog Buku</span>
        </a>
        <a href="../student/borrowbook.php" title="Pinjaman Saya"
            class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl text-sm transition-all <?php echo $pg == 'borrowbook.php' ? 'bg-blue-50 text-blue-600 font-semibold border border-blue-100 shadow-sm' : 'text-gray-600 hover:text-gray-800 hover:bg-gray-50 font-medium'; ?>">
            <span
                class="material-symbols-outlined flex-shrink-0 <?php echo $pg == 'borrowbook.php' ? 'text-blue-500' : ''; ?>">bookmarks</span>
            <span class="sidebar-text whitespace-nowrap">Pinjaman Saya</span>
        </a>
        <a href="../student/history.php" title="Riwayat"
            class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl text-sm transition-all <?php echo $pg == 'history.php' ? 'bg-blue-50 text-blue-600 font-semibold border border-blue-100 shadow-sm' : 'text-gray-600 hover:text-gray-800 hover:bg-gray-50 font-medium'; ?>">
            <span
                class="material-symbols-outlined flex-shrink-0 <?php echo $pg == 'history.php' ? 'text-blue-500' : ''; ?>">history</span>
            <span class="sidebar-text whitespace-nowrap">Riwayat</span>
        </a>
        <a href="../student/profile.php" title="Profil Saya"
            class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl text-sm transition-all <?php echo $pg == 'profile.php' ? 'bg-blue-50 text-blue-600 font-semibold border border-blue-100 shadow-sm' : 'text-gray-600 hover:text-gray-800 hover:bg-gray-50 font-medium'; ?>">
            <span
                class="material-symbols-outlined flex-shrink-0 <?php echo $pg == 'profile.php' ? 'text-blue-500' : ''; ?>">person</span>
            <span class="sidebar-text whitespace-nowrap">Profil Saya</span>
        </a>
        <?php if(isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'teacher'): ?>
        <a href="../teacher/add_student.php" title="Tambahkan Murid"
            class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl text-sm transition-all <?php echo $pg == 'add_student.php' ? 'bg-blue-50 text-blue-600 font-semibold border border-blue-100 shadow-sm' : 'text-gray-600 hover:text-gray-800 hover:bg-gray-50 font-medium'; ?>">
            <span
                class="material-symbols-outlined flex-shrink-0 <?php echo $pg == 'add_student.php' ? 'text-blue-500' : ''; ?>">person_add</span>
            <span class="sidebar-text whitespace-nowrap">Tambahkan Murid</span>
        </a>
        <a href="../teacher/my_students.php" title="Siswa Kelas Saya"
            class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl text-sm transition-all <?php echo $pg == 'my_students.php' ? 'bg-blue-50 text-blue-600 font-semibold border border-blue-100 shadow-sm' : 'text-gray-600 hover:text-gray-800 hover:bg-gray-50 font-medium'; ?>">
            <span
                class="material-symbols-outlined flex-shrink-0 <?php echo $pg == 'my_students.php' ? 'text-blue-500' : ''; ?>">groups</span>
            <span class="sidebar-text whitespace-nowrap">Siswa Kelas Saya</span>
        </a>
        <?php endif; ?>
    </nav>

    <div class="p-4 border-t border-gray-100">
        <a href="../student/profile.php"
            class="sidebar-user flex items-center gap-3 px-2 mb-4 bg-gray-50 p-3 rounded-xl border border-gray-100 hover:bg-gray-100 transition-colors group">
            <div
                class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center text-white font-bold shadow group-hover:shadow-md transition-all flex-shrink-0">
                <span class="material-symbols-outlined">person</span>
            </div>
            <div class="overflow-hidden sidebar-text">
                <p
                    class="text-sm font-semibold text-gray-800 truncate group-hover:text-blue-600 transition-colors whitespace-nowrap">
                    <?php echo htmlspecialchars($_SESSION['user_name'] ?? 'User'); ?>
                </p>
                <p class="text-xs text-gray-500 truncate whitespace-nowrap">
                    NISN: <?php echo htmlspecialchars($_SESSION['identifier'] ?? 'N/A'); ?>
                </p>
            </div>
        </a>
        <button onclick="showLogoutConfirm()"
            class="sidebar-logout w-full flex items-center justify-center gap-2 text-red-500 hover:bg-red-50 px-4 py-2.5 rounded-xl text-sm font-semibold transition-colors border border-red-200 hover:border-red-300">
            <span class="material-symbols-outlined text-lg">logout</span>
            <span class="sidebar-text whitespace-nowrap">Keluar</span>
        </button>
    </div>
</aside>

<!-- Gaya sama skrip buat menunya nih -->
<style>
    /* Mobile Header Spacing */
    @media (max-width: 767px) {
        body {
            padding-top: 60px;
        }
    }

    /* Desktop Sidebar Collapsed State */
    #desktopSidebar.sidebar-collapsed {
        width: 80px;
    }

    #desktopSidebar.sidebar-collapsed .sidebar-text {
        opacity: 0;
        width: 0;
        overflow: hidden;
        margin: 0;
        padding: 0;
    }

    #desktopSidebar.sidebar-collapsed .sidebar-header {
        padding: 16px 14px;
        justify-content: center;
    }

    #desktopSidebar.sidebar-collapsed .sidebar-header .flex {
        justify-content: center;
    }

    #desktopSidebar.sidebar-collapsed nav {
        padding-left: 10px;
        padding-right: 10px;
    }

    #desktopSidebar.sidebar-collapsed .sidebar-link {
        justify-content: center;
        padding-left: 12px;
        padding-right: 12px;
        gap: 0;
    }

    #desktopSidebar.sidebar-collapsed .sidebar-user {
        justify-content: center;
        padding: 8px;
    }

    #desktopSidebar.sidebar-collapsed .sidebar-user>div:last-child {
        display: none;
    }

    #desktopSidebar.sidebar-collapsed .sidebar-logout {
        padding-left: 8px;
        padding-right: 8px;
    }

    #desktopSidebar.sidebar-collapsed .sidebar-logout .sidebar-text {
        display: none;
    }

    #desktopSidebar.sidebar-collapsed p.sidebar-text {
        display: none;
    }

    /* Tooltip for collapsed sidebar items */
    #desktopSidebar.sidebar-collapsed .sidebar-link {
        position: relative;
    }

    #desktopSidebar.sidebar-collapsed .sidebar-link:hover::after {
        content: attr(title);
        position: absolute;
        left: calc(100% + 12px);
        top: 50%;
        transform: translateY(-50%);
        background: #1e293b;
        color: white;
        padding: 6px 12px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
        z-index: 100;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        pointer-events: none;
    }

    #desktopSidebar.sidebar-collapsed .sidebar-link:hover::before {
        content: '';
        position: absolute;
        left: calc(100% + 6px);
        top: 50%;
        transform: translateY(-50%);
        border: 5px solid transparent;
        border-right-color: #1e293b;
        z-index: 100;
    }

    /* Mobile sidebar smooth overlay */
    #mobileMenuOverlay.overlay-visible {
        opacity: 1;
    }
</style>

<script>
    // ==========================================
    // Pengaturan Menu Samping HP (Tombol Ikon)
    // ==========================================
    let mobileMenuOpen = false;

    function toggleMobileMenu() {
        const sidebar = document.getElementById('mobileSidebar');
        const overlay = document.getElementById('mobileMenuOverlay');
        const icon = document.getElementById('mobileMenuIcon');

        if (!mobileMenuOpen) {
            // Buka menunya
            sidebar.classList.remove('-translate-x-full');
            sidebar.classList.add('translate-x-0');
            overlay.classList.remove('hidden');
            setTimeout(() => overlay.classList.add('overlay-visible'), 10);

            // Ganti ikonnya jadi panah buat nutup
            icon.innerText = 'chevron_left';

            document.body.style.overflow = 'hidden';
            mobileMenuOpen = true;
        } else {
            // Nutup menunya
            sidebar.classList.add('-translate-x-full');
            sidebar.classList.remove('translate-x-0');
            overlay.classList.remove('overlay-visible');
            setTimeout(() => overlay.classList.add('hidden'), 300);

            // Balikin ikonnya jadi menu lagi
            icon.innerText = 'menu';


            document.body.style.overflow = '';
            mobileMenuOpen = false;
        }
    }

    // ==========================================
    // Pengaturan Menu Komputer (Panahnya)
    // ==========================================
    let sidebarCollapsed = localStorage.getItem('sidebarCollapsed') === 'true';

    function toggleDesktopSidebar() {
        const sidebar = document.getElementById('desktopSidebar');
        const icon = document.getElementById('sidebarToggleIcon');

        sidebarCollapsed = !sidebarCollapsed;

        if (sidebarCollapsed) {
            sidebar.classList.add('sidebar-collapsed');
            icon.innerText = 'chevron_right';
        } else {
            sidebar.classList.remove('sidebar-collapsed');
            icon.innerText = 'chevron_left';
        }

        localStorage.setItem('sidebarCollapsed', sidebarCollapsed);
    }

    // Terapin state yang disimpen pas dimuat
    document.addEventListener('DOMContentLoaded', () => {
        if (sidebarCollapsed) {
            const sidebar = document.getElementById('desktopSidebar');
            const icon = document.getElementById('sidebarToggleIcon');
            sidebar.classList.add('sidebar-collapsed');
            icon.innerText = 'chevron_right';
        }
    });

    // Tutup menu hp kalo layarnya digedein sampe ukuran komputer
    window.addEventListener('resize', () => {
        if (window.innerWidth >= 768 && mobileMenuOpen) {
            toggleMobileMenu();
        }
    });
</script>