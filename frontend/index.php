<?php
// =====================================================
// BERANDA / Halaman Login Siswa - Perpustakaan SMP PGRI 3
// Kalau sudah login langsung ke dashboard,
// kalau belum tampilkan form login siswa
// =====================================================
session_start();

if (isset($_SESSION['user_id'])) {
    $role = $_SESSION['user_role'] ?? '';
    if ($role === 'admin') {
        header("Location: pages/admin/admin.php");
    } elseif ($role === 'teacher') {
        header("Location: pages/student/dashboard.php");
    } else {
        header("Location: pages/student/dashboard.php");
    }
    exit();
}

require_once '../config/database.php';
require_once '../backend/includes/logger.php';

// Ambil nomor WA admin dari tabel admins untuk fitur Lupa Sandi
$adminPhoneStmt = $conn->query("SELECT phone FROM admins LIMIT 1");
$adminPhoneRow  = $adminPhoneStmt ? $adminPhoneStmt->fetch(PDO::FETCH_ASSOC) : null;
$adminWaNumber  = $adminPhoneRow && !empty($adminPhoneRow['phone'])
    ? preg_replace('/[^0-9]/', '', $adminPhoneRow['phone'])
    : '6281234567890';
if (substr($adminWaNumber, 0, 1) === '0') {
    $adminWaNumber = '62' . substr($adminWaNumber, 1);
}

$mode    = $_GET['mode'] ?? 'login';
$error   = '';
$success = '';

// Ambil daftar guru untuk dropdown wali kelas (mode register)
$teachersStmt = $conn->query("SELECT id, full_name, subject FROM teachers WHERE is_approved = 1 ORDER BY full_name ASC");
$teachers = $teachersStmt->fetchAll(PDO::FETCH_ASSOC);

// --- Proses Login Siswa ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'login') {
    $username_input = trim($_POST['username'] ?? '');
    $password_input = $_POST['password'] ?? '';

    if (!empty($username_input) && !empty($password_input)) {
        $stmt = $conn->prepare("SELECT * FROM users WHERE (username = :u OR email = :u) AND role = 'student' LIMIT 1");
        $stmt->execute([':u' => $username_input]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && ($user['password'] === $password_input || password_verify($password_input, $user['password']))) {
            if (!$user['is_approved']) {
                $error = 'Akun kamu masih menunggu verifikasi dari Admin atau Guru. Sabar ya!';
            } else {
                $_SESSION['user_id']    = $user['id'];
                $_SESSION['user_name']  = $user['full_name'];
                $_SESSION['user_role']  = 'student';
                $_SESSION['identifier'] = $user['username'];
                logActivity($conn, $user['id'], 'student', $user['full_name'], 'Login', 'Siswa login berhasil');
                header("Location: pages/student/dashboard.php");
                exit();
            }
        } else {
            $error = 'Username/email atau password salah.';
        }
    } else {
        $error = 'Username dan password wajib diisi.';
    }
}

// --- Proses Register Siswa ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'register') {
    $mode       = 'register';
    $full_name  = trim($_POST['full_name'] ?? '');
    $username   = trim($_POST['username'] ?? '');
    $email      = trim($_POST['email'] ?? '');
    $phone      = trim($_POST['phone'] ?? '');
    $class      = trim($_POST['class'] ?? '');
    $gender     = $_POST['gender'] ?? '';
    $teacher_id = intval($_POST['teacher_id'] ?? 0);
    $password   = $_POST['password'] ?? '';
    $confirm    = $_POST['confirm_password'] ?? '';

    if (!$full_name || !$username || !$email || !$password || !$class) {
        $error = 'Semua field wajib diisi.';
    } elseif ($password !== $confirm) {
        $error = 'Konfirmasi password tidak cocok.';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter.';
    } else {
        $check = $conn->prepare("SELECT id FROM users WHERE username = :u OR email = :e LIMIT 1");
        $check->execute([':u' => $username, ':e' => $email]);
        if ($check->fetch()) {
            $error = 'NISN atau email sudah terdaftar.';
        } else {
            $insert = $conn->prepare("INSERT INTO users (full_name, username, email, phone, class, gender, teacher_id, password, role, is_approved) VALUES (:n, :u, :e, :p, :c, :g, :t, :pw, 'student', 0)");
            $insert->execute([
                ':n'  => $full_name,
                ':u'  => $username,
                ':e'  => $email,
                ':p'  => $phone,
                ':c'  => $class,
                ':g'  => $gender,
                ':t'  => $teacher_id ?: null,
                ':pw' => $password
            ]);
            $success = 'Pendaftaran berhasil! Akun kamu menunggu verifikasi dari wali kelas / admin.';
            $mode = 'login';
        }
    }
}
?>
<!DOCTYPE html>

<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Siswa - Perpustakaan SMP PGRI 3</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .library-bg {
            background:
                linear-gradient(135deg, rgba(240, 249, 255, 0.1) 0%, rgba(224, 242, 254, 0.1) 50%, rgba(240, 253, 244, 0.1) 100%),
                url("assets/img/bgperpus.jpeg");
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            min-height: 100vh;
        }

        .card-panel {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.1),
                0 0 0 1px rgba(255, 255, 255, 0.8);
        }

        .input-field {
            background: #f8fafc;
            border: 2px solid #e2e8f0;
            color: #1e293b;
            transition: all 0.3s ease;
        }

        .input-field:focus {
            outline: none;
            border-color: #3b82f6;
            background: #ffffff;
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
        }

        .input-field::placeholder {
            color: #94a3b8;
        }

        .btn-primary {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            transform: translateY(-2px);
            box-shadow: 0 10px 30px -10px rgba(37, 99, 235, 0.5);
        }

        .floating-books {
            position: absolute;
            opacity: 0.1;
            animation: float 6s ease-in-out infinite;
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0px) rotate(0deg);
            }

            50% {
                transform: translateY(-20px) rotate(5deg);
            }
        }

        .pattern-bg {
            background-image:
                radial-gradient(circle at 20% 80%, rgba(59, 130, 246, 0.08) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(34, 197, 94, 0.08) 0%, transparent 50%),
                radial-gradient(circle at 40% 40%, rgba(251, 191, 36, 0.05) 0%, transparent 40%);
        }
    </style>
</head>

<body class="library-bg flex items-center justify-center p-2 sm:p-4 min-h-screen">

    <!-- Tombol Kembali -->
    <a href="landing.php" class="fixed top-4 left-4 sm:top-6 sm:left-6 z-50 flex items-center gap-2 text-gray-700 bg-white/90 hover:bg-white hover:text-blue-600 px-4 py-2 rounded-xl backdrop-blur-md shadow-md border border-gray-100 transition-all group">
        <span class="material-symbols-outlined group-hover:-translate-x-1 transition-transform">arrow_back</span>
        <span class="font-bold text-sm">Kembali</span>
    </a>

    <!-- Elemen hiasan aja nih -->
    <div class="fixed top-10 left-10 floating-books pointer-events-none -z-10" style="animation-delay: 0s;">
        <span class="material-symbols-outlined text-6xl text-blue-600">menu_book</span>
    </div>
    <div class="fixed top-20 right-20 floating-books pointer-events-none -z-10" style="animation-delay: 2s;">
        <span class="material-symbols-outlined text-5xl text-green-600">auto_stories</span>
    </div>
    <div class="fixed bottom-20 left-20 floating-books pointer-events-none -z-10" style="animation-delay: 4s;">
        <span class="material-symbols-outlined text-4xl text-amber-600">bookmark</span>
    </div>

    <div class="card-panel w-full max-w-5xl rounded-2xl sm:rounded-3xl flex overflow-hidden my-4 sm:my-0">

        <!-- Sisi kiri buat ucapan selamat datang -->
        <div
            class="hidden lg:flex w-1/2 bg-gradient-to-br from-blue-500 via-blue-600 to-blue-700 relative flex-col items-center justify-center p-12">
            <!-- Lingkaran hiasannya -->
            <div class="absolute top-0 right-0 w-64 h-64 bg-white/10 rounded-full -translate-y-1/2 translate-x-1/2">
            </div>
            <div class="absolute bottom-0 left-0 w-48 h-48 bg-white/10 rounded-full translate-y-1/2 -translate-x-1/2">
            </div>

            <div class="relative z-10 text-center">
                <!-- Ikon logonya -->
                <div
                    class="w-24 h-24 bg-gray-900 rounded-2xl flex items-center justify-center mx-auto mb-8 shadow-xl p-2 overflow-hidden">
                    <img src="assets/img/logo.jpeg" alt="Logo Sekolah" class="w-full h-full object-contain rounded-xl">
                </div>

                <h1 class="text-4xl font-extrabold text-white mb-3 tracking-tight">
                    Perpustakaan Digital
                </h1>
                <h2 class="text-2xl font-semibold text-blue-100 mb-6">SMP PGRI 3</h2>

                <p class="text-blue-100 text-base leading-relaxed max-w-xs mx-auto">
                    Selamat datang di sistem perpustakaan digital. Temukan ribuan buku dan sumber belajar untuk
                    mendukung proses belajar mengajar.
                </p>

                <!-- Fitur fitur yang ada -->
                <div class="mt-10 flex justify-center gap-6">
                    <div class="text-center">
                        <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center mx-auto mb-2">
                            <span class="material-symbols-outlined text-white">auto_stories</span>
                        </div>
                        <span class="text-xs text-blue-100">Katalog Buku</span>
                    </div>
                    <div class="text-center">
                        <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center mx-auto mb-2">
                            <span class="material-symbols-outlined text-white">history</span>
                        </div>
                        <span class="text-xs text-blue-100">Peminjaman</span>
                    </div>
                    <div class="text-center">
                        <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center mx-auto mb-2">
                            <span class="material-symbols-outlined text-white">search</span>
                        </div>
                        <span class="text-xs text-blue-100">Pencarian</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sisi kanan buat form masuknya -->
        <div class="w-full lg:w-1/2 p-6 sm:p-8 md:p-12 flex flex-col justify-center bg-white overflow-y-auto max-h-none sm:max-h-none">
            <div class="max-w-md mx-auto w-full">
                <!-- Logo buat tampilan hape -->
                <div class="lg:hidden text-center mb-8">
                    <div
                        class="w-16 h-16 bg-gray-900 rounded-2xl flex items-center justify-center mx-auto mb-4 p-2 overflow-hidden">
                        <img src="assets/img/logo.jpeg" alt="Logo Sekolah"
                            class="w-full h-full object-contain rounded-lg">
                    </div>
                    <h1 class="text-xl font-bold text-gray-800">Perpustakaan SMP PGRI 3</h1>
                </div>

                <div class="mb-8">
                    <h2 class="text-2xl font-bold text-gray-800 mb-2">Login Siswa</h2>
                    <p class="text-gray-500 text-sm">Silahkan masukkan username dan password Anda</p>
                </div>

                
                    <?php if (!empty($error)): ?>
                    <div class="php-alert-message mb-4 p-4 bg-red-50 border-l-4 border-red-500 rounded-r-xl flex items-start gap-3 transform transition-all duration-300">
                        <span class="material-symbols-outlined text-red-500 mt-0.5">error</span>
                        <div class="flex-1">
                            <h3 class="text-red-800 text-sm font-bold mb-1">Gagal</h3>
                            <p class="text-red-600 text-sm"><?= htmlspecialchars($error) ?></p>
                        </div>
                    </div>
                    <?php endif; ?>
                    <?php if (!empty($success)): ?>
                    <div class="php-alert-message mb-4 p-4 bg-green-50 border-l-4 border-green-500 rounded-r-xl flex items-start gap-3 transform transition-all duration-300">
                        <span class="material-symbols-outlined text-green-500 mt-0.5">check_circle</span>
                        <div class="flex-1">
                            <h3 class="text-green-800 text-sm font-bold mb-1">Berhasil</h3>
                            <p class="text-green-600 text-sm"><?= htmlspecialchars($success) ?></p>
                        </div>
                    </div>
                    <?php endif; ?>

                    <form method="POST" action="" class="space-y-5">
                        <input type="hidden" name="action" value="login">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            <span class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-lg text-blue-500">person</span>
                                Username atau Email
                            </span>
                        </label>
                        <input type="text" name="username" class="input-field w-full px-4 py-3.5 rounded-xl text-sm"
                            placeholder="Masukkan username atau email">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            <span class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-lg text-blue-500">lock</span>
                                Password
                            </span>
                        </label>
                        <div class="relative">
                            <input type="password" name="password" id="passwordInput"
                                class="input-field w-full px-4 py-3.5 pr-12 rounded-xl text-sm"
                                placeholder="Masukkan password">
                            <button type="button" id="togglePassBtn"
                                class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 transition-colors cursor-pointer">
                                <span class="material-symbols-outlined text-xl" id="eyeIcon">visibility_off</span>
                            </button>
                        </div>
                        <div class="mt-3.5 flex flex-col sm:flex-row sm:justify-between sm:items-center gap-2">
                            <span class="text-[13px] text-gray-500">Apakah kamu lupa sandi akun?</span>
                            <a href="#" onclick="forgotPassword(event)" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-100 hover:text-blue-700 text-[13px] font-bold transition-all border border-blue-100/50 w-max">
                                <span class="material-symbols-outlined text-[16px]">support_agent</span> Lupa Sandi?
                            </a>
                        </div>
                    </div>

                    <button type="submit" id="loginBtn"
                        class="btn-primary w-full py-4 text-white font-bold rounded-xl flex items-center justify-center gap-2 group">
                        <span id="btnText">Masuk</span>
                        <span class="material-symbols-outlined text-lg group-hover:translate-x-1 transition-transform"
                            id="btnIcon">arrow_forward</span>
                        <div id="btnSpinner"
                            class="hidden w-5 h-5 border-2 border-white/30 border-t-white rounded-full animate-spin">
                        </div>
                    </button>
                </form>

                <div class="mt-8 text-center">
                    <p class="text-gray-500 text-sm mb-4">
                        Belum punya akun?
                        <a href="register.php"
                            class="text-blue-600 hover:text-blue-700 font-semibold hover:underline transition-all ml-1">
                            Daftar Sekarang
                        </a>
                    </p>
                    <div class="flex flex-row items-center justify-center gap-2 sm:gap-3">
                        <a href="login_teacher.php"
                            class="flex-1 flex items-center justify-center gap-1.5 sm:gap-2 px-2 sm:px-5 py-2.5 bg-gradient-to-r from-teal-500 to-teal-600 hover:from-teal-600 hover:to-teal-700 text-white text-[11px] sm:text-sm font-bold rounded-xl shadow-lg shadow-teal-500/25 hover:shadow-[0_0_20px_rgba(20,184,166,0.8)] transition-all duration-300">
                            <span class="material-symbols-outlined text-base sm:text-lg">school</span>
                            Login Guru
                        </a>
                        <a href="login_admin.php"
                            class="flex-1 flex items-center justify-center gap-1.5 sm:gap-2 px-2 sm:px-5 py-2.5 bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 text-white text-[11px] sm:text-sm font-bold rounded-xl shadow-lg shadow-purple-500/25 hover:shadow-[0_0_20px_rgba(168,85,247,0.8)] transition-all duration-300">
                            <span class="material-symbols-outlined text-base sm:text-lg">admin_panel_settings</span>
                            Login Admin
                        </a>
                    </div>
                </div>

                <!-- Bagian kaki halaman -->
                <div class="mt-10 pt-6 border-t border-gray-100 text-center">
                    <p class="text-xs text-gray-400">
                        &copy; 2026 Perpustakaan SMP PGRI 3. All rights reserved.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <script>
        const ADMIN_WA = '<?= $adminWaNumber ?>';

        function forgotPassword(e) {
            e.preventDefault();
            const userInput = document.querySelector('input[name="username"]');
            const username = userInput.value.trim();
            
            // Hapus pesan error sebelumnya jika ada
            const oldMsg = document.getElementById('forgotPassError');
            if (oldMsg) oldMsg.remove();
            userInput.classList.remove('border-red-500', 'ring-2', 'ring-red-200');

            if (!username) {
                userInput.classList.add('border-red-500', 'ring-2', 'ring-red-200');
                userInput.focus();
                const errorDiv = document.createElement('div');
                errorDiv.id = 'forgotPassError';
                errorDiv.className = 'text-red-500 text-[11px] font-bold mt-2 flex items-start gap-1 animate-bounce';
                errorDiv.innerHTML = '<span class="material-symbols-outlined text-[14px]">error</span> <span>Ketik Username atau Email kamu di kolom atas ini dulu ya, baru klik tombol Lupa Sandi.</span>';
                userInput.parentNode.appendChild(errorDiv);
                setTimeout(() => {
                    if (document.getElementById('forgotPassError')) {
                        document.getElementById('forgotPassError').remove();
                        userInput.classList.remove('border-red-500', 'ring-2', 'ring-red-200');
                    }
                }, 4000);
                return;
            }

            // Cari nama lengkap siswa berdasarkan username yang diketik
            fetch(`../backend/api/api_public.php?action=lookup_user&username=${encodeURIComponent(username)}&type=student`)
                .then(r => r.json())
                .then(data => {
                    const namaLengkap = (data.success && data.full_name) ? data.full_name : username;
                    const message = `Halo Admin Perpustakaan 👋\n\nSaya adalah *Siswa* yang lupa sandi akun e-library.\n\n*Nama Lengkap:* ${namaLengkap}\n*Username:* ${username}\n\nMohon bantuannya untuk mereset sandi akun saya. Terima kasih 🙏`;
                    window.open(`https://wa.me/${ADMIN_WA}?text=${encodeURIComponent(message)}`, '_blank');
                })
                .catch(() => {
                    // Kalau gagal fetch, tetap redirect dengan username saja
                    const message = `Halo Admin Perpustakaan 👋\n\nSaya adalah *Siswa* yang lupa sandi akun e-library.\n\n*Username:* ${username}\n\nMohon bantuannya untuk mereset sandi akun saya. Terima kasih 🙏`;
                    window.open(`https://wa.me/${ADMIN_WA}?text=${encodeURIComponent(message)}`, '_blank');
                });
        }

        document.querySelector('form').addEventListener('submit', function () {
            const btn = document.getElementById('loginBtn');
            const text = document.getElementById('btnText');
            const icon = document.getElementById('btnIcon');
            const spinner = document.getElementById('btnSpinner');

            text.innerText = 'Memproses...';
            icon.classList.add('hidden');
            spinner.classList.remove('hidden');
            btn.classList.add('opacity-80', 'cursor-not-allowed');
        });

        document.getElementById('togglePassBtn').addEventListener('click', function () {
            const pi = document.getElementById('passwordInput');
            const icon = document.getElementById('eyeIcon');
            if (pi.type === 'password') { pi.type = 'text'; icon.innerText = 'visibility'; }
            else { pi.type = 'password'; icon.innerText = 'visibility_off'; }
        });

        // Buat ngilangin pesan otomatis nih
        setTimeout(() => {
            const alerts = document.querySelectorAll('[class*="bg-red-50"], [class*="bg-green-50"]');
            alerts.forEach(el => {
                el.style.transition = "opacity 0.5s ease";
                el.style.opacity = "0";
                setTimeout(() => el.remove(), 500);
            });
        }, 5000);
    </script>
</body>

</html>

