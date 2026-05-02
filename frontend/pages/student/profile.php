<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../../index.php");
    exit();
}
require_once '../../../config/database.php';

// Ambil data profil berdasarkan perannya nih
if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'teacher') {
    $stmt = $conn->prepare("SELECT id, username, password, full_name, email, phone, subject as class, gender, created_at, avatar FROM teachers WHERE id = :uid");
} else {
    $stmt = $conn->prepare("SELECT id, username, password, full_name, email, phone, class, gender, created_at, avatar FROM users WHERE id = :uid");
}
$stmt->execute([':uid' => $_SESSION['user_id']]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    echo "User not found";
    exit();
}
// Ambil lebih detail untuk perhitungannya
$borrowedStmt = $conn->prepare("SELECT COUNT(*) FROM loans WHERE user_id = :uid AND status = 'borrowed'");
$borrowedStmt->execute([':uid' => $_SESSION['user_id']]);
$totalBorrowed = $borrowedStmt->fetchColumn();

$pendingStmt = $conn->prepare("SELECT COUNT(*) FROM loans WHERE user_id = :uid AND status = 'pending'");
$pendingStmt->execute([':uid' => $_SESSION['user_id']]);
$totalPending = $pendingStmt->fetchColumn();

$returnedStmt = $conn->prepare("SELECT COUNT(*) FROM loans WHERE user_id = :uid AND status = 'returned'");
$returnedStmt->execute([':uid' => $_SESSION['user_id']]);
$totalReturned = $returnedStmt->fetchColumn();
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - Perpustakaan SMP PGRI 3</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 50%, #f0fdf4 100%);
        }
    </style>
</head>

<body class="min-h-screen flex">
    <?php include '../../components/sidebar_student.php'; ?>

    <main class="flex-1 flex flex-col h-screen overflow-hidden">
        <!-- Header -->
        <header class="bg-white border-b border-gray-200 px-4 sm:px-8 py-3 sm:py-5 flex items-center justify-between">
            <div>
                <h2 class="text-lg sm:text-2xl font-bold text-gray-800">Profil Saya</h2>
                <p class="text-xs sm:text-sm text-gray-500 mt-0.5">Kelola informasi akun Anda</p>
            </div>
        </header>

        <div class="flex-1 overflow-y-auto p-4 sm:p-8">
            <div class="max-w-2xl mx-auto bg-white rounded-xl sm:rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="h-24 sm:h-40 bg-gradient-to-r from-blue-600 to-indigo-700 relative">
                    <div class="absolute inset-0 bg-white/10 pattern-dots"></div>
                </div>
                <div class="px-4 sm:px-8 pb-8 sm:pb-10">
                    <div class="relative flex flex-col md:flex-row justify-between items-start md:items-end -mt-12 sm:-mt-16 mb-6 sm:mb-8 gap-3">
                        <div class="flex items-end gap-4">
                            <div class="w-24 h-24 sm:w-32 sm:h-32 bg-white rounded-full p-1.5 sm:p-2 shadow-xl relative z-10 group cursor-pointer" onclick="document.getElementById('avatarUpload').click();">
                                <form id="avatarForm" action="../../../backend/api/api_upload_avatar.php" method="POST" enctype="multipart/form-data" class="hidden">
                                    <input type="file" name="avatar" id="avatarUpload" accept="image/jpeg, image/png, image/jpg" onchange="document.getElementById('avatarForm').submit();">
                                    <input type="hidden" name="user_role" value="<?php echo $_SESSION['user_role']; ?>">
                                </form>
                                <?php if(!empty($user['avatar'])): ?>
                                    <img src="../../assets/uploads/avatars/<?php echo htmlspecialchars($user['avatar']); ?>" class="w-full h-full rounded-full object-cover">
                                <?php else: ?>
                                    <div class="w-full h-full bg-gradient-to-br from-gray-100 to-gray-200 rounded-full flex items-center justify-center text-5xl font-bold text-gray-400">
                                        <?php echo strtoupper(substr($user['full_name'], 0, 1)); ?>
                                    </div>
                                <?php endif; ?>
                                <div class="absolute inset-0 bg-black/40 rounded-full flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                                    <span class="material-symbols-outlined text-white text-3xl">photo_camera</span>
                                </div>
                            </div>
                            <div class="mb-1">
                                <h1 class="text-lg sm:text-3xl font-bold text-gray-800 mb-1">
                                    <?php echo htmlspecialchars($user['full_name']); ?>
                                </h1>
                                <div class="flex items-center gap-2 flex-wrap">
                                    <span
                                        class="bg-blue-100 text-blue-700 text-xs font-bold px-2 py-0.5 rounded-full uppercase tracking-wide"><?php echo isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'teacher' ? 'Guru' : 'Siswa'; ?></span>
                                    <span class="text-gray-500 text-xs flex items-center gap-1">
                                        <span class="material-symbols-outlined text-sm">badge</span>
                                        <?php echo htmlspecialchars($user['username']); ?>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Stats Cards -->
                    <div class="grid grid-cols-3 gap-2 sm:gap-6 mb-6 sm:mb-10">
                        <div class="bg-blue-50 border border-blue-100 p-3 sm:p-5 rounded-xl sm:rounded-2xl flex flex-col sm:flex-row items-center sm:items-center gap-2 sm:gap-4">
                            <div
                                class="w-8 h-8 sm:w-12 sm:h-12 bg-blue-100 rounded-lg sm:rounded-xl flex items-center justify-center text-blue-600 flex-shrink-0">
                                <span class="material-symbols-outlined text-base sm:text-2xl">book</span>
                            </div>
                            <div class="text-center sm:text-left">
                                <p class="text-[9px] sm:text-xs font-bold text-gray-500 uppercase leading-tight">Dipinjam</p>
                                <p class="text-lg sm:text-2xl font-bold text-gray-800"><?php echo $totalBorrowed; ?></p>
                            </div>
                        </div>
                        <div class="bg-green-50 border border-green-100 p-3 sm:p-5 rounded-xl sm:rounded-2xl flex flex-col sm:flex-row items-center sm:items-center gap-2 sm:gap-4">
                            <div
                                class="w-8 h-8 sm:w-12 sm:h-12 bg-green-100 rounded-lg sm:rounded-xl flex items-center justify-center text-green-600 flex-shrink-0">
                                <span class="material-symbols-outlined text-base sm:text-2xl">check_circle</span>
                            </div>
                            <div class="text-center sm:text-left">
                                <p class="text-[9px] sm:text-xs font-bold text-gray-500 uppercase leading-tight">Dikembalikan</p>
                                <p class="text-lg sm:text-2xl font-bold text-gray-800"><?php echo $totalReturned; ?></p>
                            </div>
                        </div>
                        <div class="bg-amber-50 border border-amber-100 p-3 sm:p-5 rounded-xl sm:rounded-2xl flex flex-col sm:flex-row items-center sm:items-center gap-2 sm:gap-4">
                            <div
                                class="w-8 h-8 sm:w-12 sm:h-12 bg-amber-100 rounded-lg sm:rounded-xl flex items-center justify-center text-amber-600 flex-shrink-0">
                                <span class="material-symbols-outlined text-base sm:text-2xl">hourglass_top</span>
                            </div>
                            <div class="text-center sm:text-left">
                                <p class="text-[9px] sm:text-xs font-bold text-gray-500 uppercase leading-tight">Menunggu</p>
                                <p class="text-lg sm:text-2xl font-bold text-gray-800"><?php echo $totalPending; ?></p>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 sm:gap-10">
                        <!-- Personal Info -->
                        <div>
                            <h3 class="text-lg font-bold text-gray-800 mb-6 flex items-center gap-2">
                                <span class="material-symbols-outlined text-blue-500">person</span> Informasi Pribadi
                            </h3>
                            <div class="space-y-5">
                                <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                                    <span class="text-gray-500 font-medium"><?php echo isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'teacher' ? 'Bidang / Mata Pelajaran' : 'Kelas'; ?></span>
                                    <span
                                        class="font-semibold text-gray-800"><?php echo htmlspecialchars($user['class'] ?? '-'); ?></span>
                                </div>
                                <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                                    <span class="text-gray-500 font-medium">Jenis Kelamin</span>
                                    <span
                                        class="font-semibold text-gray-800"><?php echo htmlspecialchars($user['gender'] == 'Male' ? 'Laki-laki' : 'Perempuan'); ?></span>
                                </div>
                                <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                                    <span class="text-gray-500 font-medium">Email</span>
                                    <span
                                        class="font-semibold text-gray-800"><?php echo htmlspecialchars($user['email'] ?? '-'); ?></span>
                                </div>
                                <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                                    <span class="text-gray-500 font-medium">No. WhatsApp</span>
                                    <span
                                        class="font-semibold text-gray-800"><?php echo htmlspecialchars($user['phone'] ?? '-'); ?></span>
                                </div>
                                <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                                    <span class="text-gray-500 font-medium">Bergabung Sejak</span>
                                    <span
                                        class="font-semibold text-gray-800"><?php echo date('d M Y', strtotime($user['created_at'])); ?></span>
                                </div>
                            </div>
                        </div>

                        <!-- Security -->
                        <div>
                            <h3 class="text-lg font-bold text-gray-800 mb-6 flex items-center gap-2">
                                <span class="material-symbols-outlined text-red-500">lock</span> Keamanan
                            </h3>
                            <div class="bg-gray-50 rounded-xl p-6 border border-gray-200">
                                <div class="mb-4">
                                    <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Username</label>
                                    <input type="text" value="<?php echo htmlspecialchars($user['username']); ?>"
                                        readonly onmousedown="return false;"
                                        class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-100 text-gray-600 font-medium focus:outline-none pointer-events-none">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Password</label>
                                    <div class="relative">
                                        <input type="password" id="profilePass"
                                            value="<?php echo htmlspecialchars($user['password']); ?>" readonly
                                            onmousedown="return false;"
                                            class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-100 text-gray-600 font-medium focus:outline-none pointer-events-none">
                                        <button onclick="toggleProfilePass()"
                                            class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 cursor-pointer">
                                            <span class="material-symbols-outlined" id="eyeIcon">visibility_off</span>
                                        </button>
                                    </div>
                                    <p class="text-xs text-gray-400 mt-2 flex items-center gap-1">
                                        <span class="material-symbols-outlined text-sm">info</span>
                                        Hubungi admin untuk mengubah password.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <?php include '../../components/logout_modal.php'; ?>
    <script>
        function toggleProfilePass() {
            const input = document.getElementById('profilePass');
            const icon = document.getElementById('eyeIcon');
            if (input.type === 'password') {
                input.type = 'text';
                icon.innerText = 'visibility';
            } else {
                input.type = 'password';
                icon.innerText = 'visibility_off';
            }
        }
    </script>
</body>

</html>