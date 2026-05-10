<?php
// =====================================================
// HALAMAN DAFTAR GURU (Teacher Registration)
// =====================================================
session_start();
require_once '../config/database.php';

$error   = '';
$success = '';

$full_name = '';
$username  = '';
$email     = '';
$phone     = '';
$subject   = '';
$gender    = '';
$password  = '';
$confirm   = '';

$err_username = false;
$err_email = false;
$err_phone = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $username  = trim($_POST['username'] ?? '');
    $email     = trim($_POST['email'] ?? '');
    $phone     = trim($_POST['phone'] ?? '');
    $subject   = trim($_POST['subject'] ?? '');
    $gender    = $_POST['gender'] ?? '';
    $password  = $_POST['password'] ?? '';
    $confirm   = $_POST['confirm_password'] ?? '';

    if (!$full_name || !$username || !$email || !$password) {
        $error = 'Semua field wajib diisi.';
    } elseif ($password !== $confirm) {
        $error = 'Konfirmasi password tidak cocok.';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter.';
    } else {
        $check = $conn->prepare("SELECT username, email, phone FROM teachers WHERE username = :u OR email = :e OR phone = :p LIMIT 3");
        $check->execute([':u' => $username, ':e' => $email, ':p' => $phone]);
        $existing = $check->fetchAll(PDO::FETCH_ASSOC);

        if (!empty($existing)) {
            foreach ($existing as $row) {
                if ($row['username'] === $username) $err_username = true;
                if ($row['email'] === $email) $err_email = true;
                if ($row['phone'] === $phone) $err_phone = true;
            }
            $error = 'Pendaftaran gagal, beberapa data sudah digunakan.';
        } else {
            $insert = $conn->prepare("INSERT INTO teachers (full_name, username, email, phone, subject, gender, password, is_approved) VALUES (:n, :u, :e, :p, :s, :g, :pw, 0)");
            $insert->execute([
                ':n'  => $full_name,
                ':u'  => $username,
                ':e'  => $email,
                ':p'  => $phone,
                ':s'  => $subject,
                ':g'  => $gender,
                ':pw' => $password
            ]);
            $success = 'Pendaftaran berhasil! Akun Anda menunggu persetujuan Admin.';
        }
    }
}
?>
<!DOCTYPE html>

<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Guru - Perpustakaan SMP PGRI 3</title>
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
                linear-gradient(135deg, rgba(240, 249, 255, 0.7) 0%, rgba(224, 242, 254, 0.6) 50%, rgba(240, 253, 244, 0.7) 100%),
                url('https://images.unsplash.com/photo-1507842217343-583bb7270b66?q=80&w=2690&auto=format&fit=crop');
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

        .gender-option {
            transition: all 0.2s ease;
        }

        .gender-option:hover {
            border-color: #93c5fd;
            background: #f0f9ff;
        }

        .custom-scrollbar::-webkit-scrollbar {
            width: 6px;
        }

        .custom-scrollbar::-webkit-scrollbar-track {
            background: #f1f5f9;
            border-radius: 10px;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 10px;
        }
    </style>
</head>

<body class="library-bg pattern-bg flex items-center justify-center p-2 sm:p-4 min-h-screen">

    <!-- Bagian hiasan nih -->
    <div class="fixed top-20 right-20 floating-books pointer-events-none -z-10" style="animation-delay: 2s;">
        <span class="material-symbols-outlined text-5xl text-teal-600">auto_stories</span>
    </div>
    <div class="fixed bottom-20 left-20 floating-books pointer-events-none -z-10" style="animation-delay: 4s;">
        <span class="material-symbols-outlined text-4xl text-teal-600">bookmark</span>
    </div>

    <div class="card-panel w-full max-w-5xl rounded-2xl sm:rounded-3xl flex overflow-hidden my-4 sm:my-8">

        <!-- Bagian kiri buat ucapan selamat datang -->
        <div
            class="hidden lg:flex w-5/12 bg-gradient-to-br from-teal-500 via-teal-600 to-teal-700 relative flex-col items-center justify-center p-10">
            <!-- Lingkaran buat pemanis -->
            <div class="absolute top-0 right-0 w-64 h-64 bg-white/10 rounded-full -translate-y-1/2 translate-x-1/2">
            </div>
            <div class="absolute bottom-0 left-0 w-48 h-48 bg-white/10 rounded-full translate-y-1/2 -translate-x-1/2">
            </div>

            <div class="relative z-10 text-center flex flex-col items-center">
                <!-- Ikon buku yg dipindah ke dalem -->
                <span class="material-symbols-outlined text-6xl text-teal-100 mb-4 drop-shadow-md floating-books relative" style="opacity:0.8;">menu_book</span>

                <!-- Ikon logonya dong -->
                <div
                    class="w-24 h-24 bg-gray-900 rounded-2xl flex items-center justify-center mx-auto mb-6 shadow-xl p-2 overflow-hidden relative z-20">
                    <img src="assets/img/logo.jpeg" alt="Logo Sekolah" class="w-full h-full object-contain rounded-xl">
                </div>

                <h1 class="text-3xl font-extrabold text-white mb-3 tracking-tight">
                    Daftar Akun Guru
                </h1>
                <p class="text-teal-100 text-sm leading-relaxed max-w-xs mx-auto">
                    Bergabunglah dengan perpustakaan digital SMP PGRI 3. Akses ribuan buku dan sumber belajar dengan
                    mudah.
                </p>

                <!-- Keuntungannya nih -->
                <div class="mt-8 space-y-3 text-left">
                    <div class="flex items-center gap-3 bg-white/10 rounded-xl p-3">
                        <span class="material-symbols-outlined text-white">check_circle</span>
                        <span class="text-sm text-white">Pinjam buku dengan mudah</span>
                    </div>
                    <div class="flex items-center gap-3 bg-white/10 rounded-xl p-3">
                        <span class="material-symbols-outlined text-white">check_circle</span>
                        <span class="text-sm text-white">Akses katalog digital</span>
                    </div>
                    <div class="flex items-center gap-3 bg-white/10 rounded-xl p-3">
                        <span class="material-symbols-outlined text-white">check_circle</span>
                        <span class="text-sm text-white">Riwayat peminjaman lengkap</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bagian kanan buat isi pendaftaran -->
        <div
            class="w-full lg:w-7/12 p-6 sm:p-8 md:p-10 flex flex-col bg-white overflow-y-auto custom-scrollbar max-h-none sm:max-h-[90vh]">
            <div class="max-w-md mx-auto w-full py-4">
                <!-- Logo di tampilan hape -->
                <div class="lg:hidden text-center mb-6">
                    <div
                        class="w-16 h-16 bg-gray-900 rounded-2xl flex items-center justify-center mx-auto mb-4 p-2 overflow-hidden">
                        <img src="assets/img/logo.jpeg" alt="Logo Sekolah"
                            class="w-full h-full object-contain rounded-lg">
                    </div>
                    <h1 class="text-xl font-bold text-gray-800">Daftar Akun Guru</h1>
                </div>

                <div class="mb-6">
                    <h2 class="text-2xl font-bold text-gray-800 mb-2">Buat Akun Guru</h2>
                    <p class="text-gray-500 text-sm">Isi data diri Anda untuk mendaftar</p>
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

                    <form method="POST" action="" class="space-y-4">
                    <!-- Baris buat Nama sama Username -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <span class="flex items-center gap-2">
                                    <span class="material-symbols-outlined text-lg text-teal-500">badge</span>
                                    Nama Lengkap
                                </span>
                            </label>
                            <input type="text" name="full_name" required
                                value="<?= htmlspecialchars($full_name) ?>"
                                class="input-field w-full px-4 py-3 rounded-xl text-sm"
                                placeholder="Nama lengkap guru">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <span class="flex items-center gap-2">
                                    <span class="material-symbols-outlined text-lg text-teal-500">person</span>
                                    Username                                 </span>
                            </label>
                            <input type="text" name="username" required
                                value="<?= htmlspecialchars($username) ?>"
                                class="input-field w-full px-4 py-3 rounded-xl text-sm <?= $err_username ? 'border-red-500 bg-red-50 focus:border-red-500' : '' ?>"
                                placeholder="nama pengguna (username)">
                            <?php if ($err_username): ?><p class="text-xs text-red-500 mt-1 font-bold">Username sudah digunakan!</p><?php endif; ?>
                        </div>
                    </div>

                    <!-- Baris buat Mata Pelajaran sama Jenis Kelamin -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <span class="flex items-center gap-2">
                                    <span class="material-symbols-outlined text-lg text-teal-500">school</span>
                                    Guru Bidang / Mata Pelajaran
                                </span>
                            </label>
                            <select name="subject" required class="input-field w-full px-4 py-3 rounded-xl text-sm">
                                <option value="" disabled <?= empty($subject) ? 'selected' : '' ?>>Pilih Mata Pelajaran...</option>
                                <option value="Matematika" <?= $subject === 'Matematika' ? 'selected' : '' ?>>Matematika</option><option value="PJOK" <?= $subject === 'PJOK' ? 'selected' : '' ?>>PJOK</option><option value="Bahasa Inggris" <?= $subject === 'Bahasa Inggris' ? 'selected' : '' ?>>Bahasa Inggris</option><option value="Seni Budaya" <?= $subject === 'Seni Budaya' ? 'selected' : '' ?>>Seni Budaya</option><option value="IPA" <?= $subject === 'IPA' ? 'selected' : '' ?>>IPA</option><option value="IPS" <?= $subject === 'IPS' ? 'selected' : '' ?>>IPS</option><option value="Sunda" <?= $subject === 'Sunda' ? 'selected' : '' ?>>Sunda</option><option value="PKN" <?= $subject === 'PKN' ? 'selected' : '' ?>>PKN</option><option value="Informatika" <?= $subject === 'Informatika' ? 'selected' : '' ?>>Informatika</option><option value="Agama (PAI)" <?= $subject === 'Agama (PAI)' ? 'selected' : '' ?>>Agama (PAI)</option><option value="Prakarya" <?= $subject === 'Prakarya' ? 'selected' : '' ?>>Prakarya</option>                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <span class="flex items-center gap-2">
                                    <span class="material-symbols-outlined text-lg text-teal-500">wc</span>
                                    Jenis Kelamin
                                </span>
                            </label>
                            <div class="flex gap-2">
                                <label class="cursor-pointer flex-1">
                                    <input type="radio" name="gender" value="Male" class="peer sr-only" required <?= $gender === 'Male' ? 'checked' : '' ?>>
                                    <div
                                        class="gender-option w-full py-3 rounded-xl bg-gray-50 border-2 border-gray-200 peer-checked:bg-teal-50 peer-checked:border-teal-500 text-gray-500 peer-checked:text-teal-600 flex items-center justify-center gap-2">
                                        <span class="material-symbols-outlined text-lg">male</span>
                                        <span class="text-sm font-semibold">Laki-laki</span>
                                    </div>
                                </label>
                                <label class="cursor-pointer flex-1">
                                    <input type="radio" name="gender" value="Female" class="peer sr-only" required <?= $gender === 'Female' ? 'checked' : '' ?>>
                                    <div
                                        class="gender-option w-full py-3 rounded-xl bg-gray-50 border-2 border-gray-200 peer-checked:bg-pink-50 peer-checked:border-pink-500 text-gray-500 peer-checked:text-pink-600 flex items-center justify-center gap-2">
                                        <span class="material-symbols-outlined text-lg">female</span>
                                        <span class="text-sm font-semibold">Perempuan</span>
                                    </div>
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Kolom emailnya -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            <span class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-lg text-teal-500">mail</span>
                                Alamat Email                             </span>
                        </label>
                        <input type="email" name="email" id="emailInput" required
                            value="<?= htmlspecialchars($email) ?>"
                            class="input-field w-full px-4 py-3 rounded-xl text-sm <?= $err_email ? 'border-red-500 bg-red-50 focus:border-red-500' : '' ?>" placeholder="email@contoh.com">
                        <?php if ($err_email): ?><p class="text-xs text-red-500 mt-1 font-bold">Email sudah digunakan!</p><?php endif; ?>
                    </div>

                    <!-- Kolom nomer WhatsApp -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            <span class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-lg text-teal-500">call</span>
                                No. WhatsApp                             </span>
                        </label>
                        <input type="text" name="phone" id="phoneInput" required
                            value="<?= htmlspecialchars($phone) ?>"
                            class="input-field w-full px-4 py-3 rounded-xl text-sm <?= $err_phone ? 'border-red-500 bg-red-50 focus:border-red-500' : '' ?>" placeholder="08xxxxxxxxxx"
                            oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                        <?php if ($err_phone): ?><p class="text-xs text-red-500 mt-1 font-bold">Nomor telepon sudah digunakan!</p><?php endif; ?>
                    </div>

                    <!-- Kolom Sandi -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            <span class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-lg text-teal-500">lock</span>
                                Password
                            </span>
                        </label>
                        <div class="relative mb-3">
                            <input type="password" name="password" id="regPass" required
                                value="<?= htmlspecialchars($password) ?>"
                                class="input-field w-full px-4 py-3 pr-12 rounded-xl text-sm"
                                placeholder="Minimal 6 karakter">
                            <button type="button" onclick="togglePass('regPass', 'eyeIcon1')"
                                class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 transition-colors cursor-pointer">
                                <span class="material-symbols-outlined text-xl" id="eyeIcon1">visibility_off</span>
                            </button>
                        </div>
                        <div class="relative">
                            <input type="password" name="confirm_password" id="confirmPass" required
                                value="<?= htmlspecialchars($confirm) ?>"
                                class="input-field w-full px-4 py-3 pr-12 rounded-xl text-sm"
                                placeholder="Konfirmasi Password">
                            <button type="button" onclick="togglePass('confirmPass', 'eyeIcon2')"
                                class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 transition-colors cursor-pointer">
                                <span class="material-symbols-outlined text-xl" id="eyeIcon2">visibility_off</span>
                            </button>
                        </div>
                    </div>

                    
                    <button type="submit"
                        class="btn-primary w-full py-4 text-white font-bold rounded-xl flex items-center justify-center gap-2 group">
                        <span>Daftar Sekarang</span>
                        <span
                            class="material-symbols-outlined text-lg group-hover:translate-x-1 transition-transform">arrow_forward</span>
                    </button>
                </form>

                <div class="mt-6 text-center">
                    <p class="text-gray-500 text-sm">
                        Sudah punya akun Guru?
                        <a href="login_teacher.php"
                            class="text-teal-600 hover:text-teal-700 font-semibold hover:underline transition-all ml-1">
                            Masuk Disini
                        </a>
                    </p>
                    <a href="register.php"
                        class="inline-flex items-center gap-2 px-5 py-2.5 bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white text-sm font-bold rounded-xl shadow-lg mt-4 transition-all duration-300">
                        <span class="material-symbols-outlined text-lg">person</span>
                        Daftar sebagai Siswa
                    </a>
                </div>

                <!-- Bagian paling bawah -->
                <div class="mt-8 pt-6 border-t border-gray-100 text-center">
                    <p class="text-xs text-gray-400">
                        © 2026 Perpustakaan SMP PGRI 3. All rights reserved.
                    </p>
                </div>
            </div>
        </div>
    </div>



    <script>
        // Buat nampilin atau nyembunyiin sandi
        function togglePass(inputId, iconId) {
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

        // Ngecek formulirnya
        const form = document.querySelector('form');
        form.addEventListener('submit', function (e) {
            // Ngecek sandinya sama ato ngga
            const p1 = document.querySelector('input[name="password"]').value;
            const p2 = document.querySelector('input[name="confirm_password"]').value;

            if (p1 !== p2) {
                e.preventDefault();
                showNotification('Password dan Konfirmasi Password tidak sama!', 'error');
                return;
            }

            // Ngecek panjang sandinya
            if (p1.length < 6) {
                e.preventDefault();
                showNotification('Password minimal 6 karakter!', 'error');
                return;
            }
        });

        // Fungsi buat nampilin notif
        function showNotification(message, type) {
            // Hapus notif yang lama
            const existing = document.querySelectorAll('.notification-toast');
            existing.forEach(el => el.remove());

            const notification = document.createElement('div');
            notification.className = 'notification-toast fixed top-4 right-4 px-6 py-4 rounded-xl shadow-2xl flex items-center gap-3 z-50 transform transition-all';

            if (type === 'error') {
                notification.classList.add('bg-red-500', 'text-white');
                notification.innerHTML = `
                        <span class="material-symbols-outlined">error</span>
                        <span class="font-semibold">${message}</span>
                    `;
            } else {
                notification.classList.add('bg-green-500', 'text-white');
                notification.innerHTML = `
                        <span class="material-symbols-outlined">check_circle</span>
                        <span class="font-semibold">${message}</span>
                    `;
            }

            document.body.appendChild(notification);

            // Animasi munculnya
            setTimeout(() => {
                notification.style.transform = 'translateX(0)';
            }, 10);

            // Otomatis ilang
            setTimeout(() => {
                notification.style.opacity = '0';
                notification.style.transform = 'translateX(100%)';
                setTimeout(() => notification.remove(), 300);
            }, 5000);
        }

        // Ngilangin pesan PHP otomatis
        setTimeout(() => {
            const alerts = document.querySelectorAll('.php-alert-message');
            alerts.forEach(el => {
                el.style.transition = "opacity 0.5s ease";
                el.style.opacity = "0";
                setTimeout(() => el.remove(), 500);
            });
        }, 5000);
    </script>
</body>

</html>