<?php
// =====================================================
// HALAMAN LOGIN GURU
// =====================================================
session_start();

if (isset($_SESSION['user_id']) && $_SESSION['user_role'] === 'teacher') {
    header("Location: pages/student/dashboard.php");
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

$error = '';
$pending = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username_input = trim($_POST['username'] ?? '');
    $password_input = $_POST['password'] ?? '';

    if (!empty($username_input) && !empty($password_input)) {
        $stmt = $conn->prepare("SELECT * FROM teachers WHERE (username = :u OR email = :u) LIMIT 1");
        $stmt->execute([':u' => $username_input]);
        $teacher = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($teacher && ($teacher['password'] === $password_input || password_verify($password_input, $teacher['password']))) {
            if (!$teacher['is_approved']) {
                $pending = 'Akun Anda sedang menunggu verifikasi dari Admin. Anda belum bisa login sampai Admin menyetujui akun Anda.';
            } else {
                $_SESSION['user_id']   = $teacher['id'];
                $_SESSION['user_name'] = $teacher['full_name'];
                $_SESSION['user_role'] = 'teacher';
                $_SESSION['identifier'] = $teacher['username'];
                logActivity($conn, $teacher['id'], 'teacher', $teacher['full_name'], 'Login', 'Guru login berhasil');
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
?>
<!DOCTYPE html>

<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Guru - Perpustakaan SMP PGRI 3</title>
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
            background: linear-gradient(135deg, #14b8a6 0%, #0d9488 100%);
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #0d9488 0%, #0f766e 100%);
            box-shadow: 0 0 20px rgba(20, 184, 166, 0.8);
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

    <!-- Bagian buat hiasannya nih -->
    <div class="fixed top-10 left-10 floating-books" style="animation-delay: 0s;">
        <span class="material-symbols-outlined text-6xl text-teal-600">menu_book</span>
    </div>
    <div class="fixed top-20 right-20 floating-books" style="animation-delay: 2s;">
        <span class="material-symbols-outlined text-5xl text-green-600">auto_stories</span>
    </div>
    <div class="fixed bottom-20 left-20 floating-books" style="animation-delay: 4s;">
        <span class="material-symbols-outlined text-4xl text-amber-600">bookmark</span>
    </div>

    <div class="card-panel w-full max-w-5xl rounded-2xl sm:rounded-3xl flex overflow-hidden my-4 sm:my-0">

        <!-- Bagian kiri buat sambutan guru -->
        <div
            class="hidden lg:flex w-1/2 bg-gradient-to-br from-teal-500 via-teal-600 to-teal-700 relative flex-col items-center justify-center p-12">
            <!-- Lingkaran pemanisnya -->
            <div class="absolute top-0 right-0 w-64 h-64 bg-white/10 rounded-full -translate-y-1/2 translate-x-1/2">
            </div>
            <div class="absolute bottom-0 left-0 w-48 h-48 bg-white/10 rounded-full translate-y-1/2 -translate-x-1/2">
            </div>

            <div class="relative z-10 text-center">
                <!-- Ikon logonya nih -->
                <div
                    class="w-24 h-24 bg-gray-900 rounded-2xl flex items-center justify-center mx-auto mb-8 shadow-xl p-2 overflow-hidden">
                    <img src="assets/img/logo.jpeg" alt="Logo Sekolah" class="w-full h-full object-contain rounded-xl">
                </div>

                <h1 class="text-4xl font-extrabold text-white mb-3 tracking-tight">
                    Perpustakaan Digital
                </h1>
                <h2 class="text-2xl font-semibold text-teal-100 mb-6">SMP PGRI 3</h2>

                <p class="text-teal-100 text-base leading-relaxed max-w-xs mx-auto">
                    Selamat datang di sistem perpustakaan digital. Temukan ribuan buku dan sumber belajar untuk
                    mendukung proses belajar mengajar.
                </p>

                <!-- Fitur fiturnya -->
                <div class="mt-10 flex justify-center gap-6">
                    <div class="text-center">
                        <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center mx-auto mb-2">
                            <span class="material-symbols-outlined text-white">auto_stories</span>
                        </div>
                        <span class="text-xs text-teal-100">Katalog Buku</span>
                    </div>
                    <div class="text-center">
                        <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center mx-auto mb-2">
                            <span class="material-symbols-outlined text-white">history</span>
                        </div>
                        <span class="text-xs text-teal-100">Peminjaman</span>
                    </div>
                    <div class="text-center">
                        <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center mx-auto mb-2">
                            <span class="material-symbols-outlined text-white">search</span>
                        </div>
                        <span class="text-xs text-teal-100">Pencarian</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bagian kanan buat ngisi form masuk -->
        <div class="w-full lg:w-1/2 p-6 sm:p-8 md:p-12 flex flex-col justify-center bg-white overflow-y-auto max-h-[100vh] sm:max-h-none">
            <div class="max-w-md mx-auto w-full">
                <!-- Logo buat di hp -->
                <div class="lg:hidden text-center mb-8">
                    <div
                        class="w-16 h-16 bg-gray-900 rounded-2xl flex items-center justify-center mx-auto mb-4 p-2 overflow-hidden">
                        <img src="assets/img/logo.jpeg" alt="Logo Sekolah"
                            class="w-full h-full object-contain rounded-lg">
                    </div>
                    <h1 class="text-xl font-bold text-gray-800">Perpustakaan SMP PGRI 3</h1>
                </div>

                <div class="mb-8">
                    <h2 class="text-2xl font-bold text-gray-800 mb-2">Login Guru</h2>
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
                    <?php if (!empty($pending)): ?>
                    <div class="php-alert-message mb-4 p-4 bg-orange-50 border-l-4 border-orange-500 rounded-r-xl flex items-start gap-3 transform transition-all duration-300">
                        <span class="material-symbols-outlined text-orange-500 mt-0.5">pending_actions</span>
                        <div class="flex-1">
                            <h3 class="text-orange-800 text-sm font-bold mb-1">Menunggu Verifikasi</h3>
                            <p class="text-orange-600 text-sm"><?= htmlspecialchars($pending) ?></p>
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
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            <span class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-lg text-teal-500">person</span>
                                Username atau Email
                            </span>
                        </label>
                        <input type="text" name="username" class="input-field w-full px-4 py-3.5 rounded-xl text-sm"
                            placeholder="Masukkan username atau email">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            <span class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-lg text-teal-500">lock</span>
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
                    </div>

                    <div class="mt-3.5 flex flex-col sm:flex-row sm:justify-between sm:items-center gap-2">
                        <span class="text-[13px] text-gray-500">Apakah Anda lupa sandi akun?</span>
                        <a href="#" onclick="forgotPassword(event)" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-teal-50 text-teal-600 hover:bg-teal-100 hover:text-teal-700 text-[13px] font-bold transition-all border border-teal-100/50 w-max">
                            <span class="material-symbols-outlined text-[16px]">support_agent</span> Lupa Sandi?
                        </a>
                    </div>

                    <button type="submit" id="loginBtn"
                        class="btn-primary w-full py-4 text-white font-bold rounded-xl flex items-center justify-center gap-2 group mt-4">
                        <span id="btnText">Masuk</span>
                        <span class="material-symbols-outlined text-lg group-hover:translate-x-1 transition-transform"
                            id="btnIcon">arrow_forward</span>
                        <div id="btnSpinner"
                            class="hidden w-5 h-5 border-2 border-white/30 border-t-white rounded-full animate-spin">
                        </div>
                    </button>
                </form>

                <div class="mt-8 text-center">
                    <div class="flex flex-row items-center justify-center gap-2 sm:gap-3">
                        <a href="index.php"
                            class="flex-1 flex items-center justify-center gap-1.5 sm:gap-2 px-2 sm:px-5 py-2.5 bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white text-[11px] sm:text-sm font-bold rounded-xl shadow-lg shadow-blue-500/25 transition-all duration-300">
                            <span class="material-symbols-outlined text-base sm:text-lg">person</span>
                            Login Siswa
                        </a>
                        <a href="login_admin.php"
                            class="flex-1 flex items-center justify-center gap-1.5 sm:gap-2 px-2 sm:px-5 py-2.5 bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 text-white text-[11px] sm:text-sm font-bold rounded-xl shadow-lg shadow-purple-500/25 transition-all duration-300">
                            <span class="material-symbols-outlined text-base sm:text-lg">admin_panel_settings</span>
                            Login Admin
                        </a>
                    </div>
                </div>

                <!-- Bagian paling bawah -->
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

            const oldMsg = document.getElementById('forgotPassError');
            if (oldMsg) oldMsg.remove();
            userInput.classList.remove('border-red-500', 'ring-2', 'ring-red-200');

            if (!username) {
                userInput.classList.add('border-red-500', 'ring-2', 'ring-red-200');
                userInput.focus();
                const errorDiv = document.createElement('div');
                errorDiv.id = 'forgotPassError';
                errorDiv.className = 'text-red-500 text-[11px] font-bold mt-2 flex items-start gap-1 animate-bounce';
                errorDiv.innerHTML = '<span class="material-symbols-outlined text-[14px]">error</span> <span>Ketik Username atau Email Anda di kolom atas ini dulu, baru klik tombol Lupa Sandi.</span>';
                userInput.parentNode.appendChild(errorDiv);
                setTimeout(() => {
                    if (document.getElementById('forgotPassError')) {
                        document.getElementById('forgotPassError').remove();
                        userInput.classList.remove('border-red-500', 'ring-2', 'ring-red-200');
                    }
                }, 4000);
                return;
            }

            fetch(`../backend/api/api_public.php?action=lookup_user&username=${encodeURIComponent(username)}&type=teacher`)
                .then(r => r.json())
                .then(data => {
                    const namaLengkap = (data.success && data.full_name) ? data.full_name : username;
                    const message = `Halo Admin Perpustakaan 👋\n\nSaya adalah *Guru* yang lupa sandi akun e-library.\n\n*Nama Lengkap:* ${namaLengkap}\n*Username:* ${username}\n\nMohon bantuannya untuk mereset sandi akun saya. Terima kasih 🙏`;
                    window.open(`https://wa.me/${ADMIN_WA}?text=${encodeURIComponent(message)}`, '_blank');
                })
                .catch(() => {
                    const message = `Halo Admin Perpustakaan 👋\n\nSaya adalah *Guru* yang lupa sandi akun e-library.\n\n*Username:* ${username}\n\nMohon bantuannya untuk mereset sandi akun saya. Terima kasih 🙏`;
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

        // Ngilangin pesan error otomatis nih
        setTimeout(() => {
            const alerts = document.querySelectorAll('[class*="bg-red-50"], [class*="bg-green-50"], [class*="bg-orange-50"]');
            alerts.forEach(el => {
                el.style.transition = "opacity 0.5s ease";
                el.style.opacity = "0";
                setTimeout(() => el.remove(), 500);
            });
        }, 5000);
    </script>
</body>

</html>
