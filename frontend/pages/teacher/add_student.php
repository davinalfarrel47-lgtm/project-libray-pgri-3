<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'teacher') {
    header("Location: ../../index.php");
    exit();
}
require_once '../../../config/database.php';

// Ambil data murid untuk guru (wali kelas) ini
$teacher_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT * FROM users WHERE role = 'student' AND teacher_id = :tid ORDER BY created_at DESC");
$stmt->execute([':tid' => $teacher_id]);
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);

$pending_count = 0;
$approved_count = 0;
foreach($students as $s) {
    if($s['is_approved'] == 0) $pending_count++;
    else $approved_count++;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ACC Murid - SMP PGRI 3</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />
    <link rel="stylesheet" href="../../assets/css/theme.css">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; }
    </style>
</head>
<body class="text-gray-800 flex h-screen overflow-hidden">
    <?php include '../../components/sidebar_student.php'; ?>

    <main class="flex-1 flex flex-col h-screen overflow-hidden bg-gray-50/50">
        <header class="bg-white border-b border-gray-200 px-8 py-5 flex items-center justify-between shrink-0">
            <div>
                <h2 class="text-2xl font-bold text-gray-800 tracking-tight">Data Murid Anda</h2>
                <p class="text-xs text-gray-500 mt-1">Kelola persetujuan akun siswa perwalian</p>
            </div>
            <div class="flex gap-2">
                <div class="bg-yellow-50 text-yellow-600 px-4 py-2 rounded-lg text-xs font-bold border border-yellow-100 shadow-sm flex items-center gap-1">
                    <span class="material-symbols-outlined text-[14px]">hourglass_empty</span>
                    Menunggu: <?php echo $pending_count; ?>
                </div>
                <div class="bg-green-50 text-green-600 px-4 py-2 rounded-lg text-xs font-bold border border-green-100 shadow-sm flex items-center gap-1">
                    <span class="material-symbols-outlined text-[14px]">check_circle</span>
                    Disetujui: <?php echo $approved_count; ?>
                </div>
            </div>
        </header>

        <div class="flex-1 overflow-y-auto p-8 custom-scrollbar">
            <?php if (empty($students)): ?>
                <div class="flex flex-col items-center justify-center py-20 text-center">
                    <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mb-6 text-gray-400">
                        <span class="material-symbols-outlined text-5xl">group_off</span>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800">Belum Ada Murid</h3>
                    <p class="text-gray-500 text-sm max-w-xs mx-auto mt-2">Belum ada murid yang mendaftar ke bawah perwalian Anda.</p>
                </div>
            <?php else: ?>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <?php foreach ($students as $student): ?>
                        <div class="bg-white rounded-2xl p-6 border <?php echo $student['is_approved'] == 0 ? 'border-yellow-200 shadow-lg shadow-yellow-500/5' : 'border-gray-200 shadow-md'; ?> hover:-translate-y-1 transition-all duration-300 relative group overflow-hidden">
                            <div class="flex items-start gap-4 mb-4">
                                <div class="w-12 h-12 rounded-full overflow-hidden flex-shrink-0 border-2 <?php echo $student['is_approved'] == 0 ? 'border-yellow-100' : 'border-blue-100'; ?>">
                                    <?php if(!empty($student['avatar'])): ?>
                                        <img src="../../assets/uploads/avatars/<?php echo htmlspecialchars($student['avatar']); ?>" class="w-full h-full object-cover">
                                    <?php else: ?>
                                        <div class="w-full h-full bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center text-white font-bold text-lg">
                                            <?php echo strtoupper(substr($student['full_name'], 0, 1)); ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="flex-1 min-w-0 pr-2">
                                    <h3 class="font-bold text-gray-800 truncate" title="<?php echo htmlspecialchars($student['full_name']); ?>">
                                        <?php echo htmlspecialchars($student['full_name']); ?>
                                    </h3>
                                    <p class="text-xs text-gray-500 font-medium truncate flex items-center gap-1 mt-0.5">
                                        <span class="material-symbols-outlined text-[12px]">person</span>
                                        @<?php echo htmlspecialchars($student['username']); ?>
                                    </p>
                                </div>
                            </div>
                            
                            <div class="space-y-2 mb-6 bg-gray-50 p-3 rounded-xl border border-gray-100 text-sm">
                                <div class="flex justify-between items-center text-gray-600">
                                    <span class="text-xs text-gray-400 flex items-center gap-1"><span class="material-symbols-outlined text-[14px]">school</span> Kelas</span>
                                    <span class="font-semibold text-gray-700"><?php echo htmlspecialchars($student['class']); ?> / Ang. <?php echo htmlspecialchars($student['angkatan']); ?></span>
                                </div>
                            </div>

                            <!-- Tombol Aksi -->
                            <div>
                                <?php if ($student['is_approved'] == 0): ?>
                                    <button onclick="openAccModal(<?php echo $student['id']; ?>)" class="w-full py-2.5 bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white rounded-xl font-bold text-sm transition-colors flex items-center justify-center gap-2">
                                        <span class="material-symbols-outlined text-[18px]">verified</span>
                                        ACC Murid
                                    </button>
                                <?php else: ?>
                                    <div class="w-full py-2.5 bg-green-50 text-green-600 rounded-xl font-bold text-sm flex items-center justify-center gap-2 cursor-default border border-green-100">
                                        <span class="material-symbols-outlined text-[18px]">check_circle</span>
                                        Sudah di-ACC
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <!-- ACC Modal -->
    <div id="accModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-50 hidden opacity-0 transition-opacity duration-300 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl p-6 w-full max-w-sm transform scale-95 transition-transform duration-300 acc-modal-content">
            <div class="w-16 h-16 bg-blue-50 text-blue-500 rounded-full flex items-center justify-center mx-auto mb-4">
                <span class="material-symbols-outlined text-3xl">verified</span>
            </div>
            <h3 class="text-xl font-bold text-center text-gray-800 mb-2">Persetujuan Akun</h3>
            <p class="text-sm text-center text-gray-500 mb-6">Apakah Anda yakin ingin menyetujui akun murid ini? Murid akan segera bisa login ke akun yang telah ia buat.</p>
            <div class="flex gap-3">
                <button onclick="closeAccModal()" class="flex-1 py-3 bg-gray-100 text-gray-700 hover:bg-gray-200 rounded-xl font-bold text-sm transition-colors">
                    Tidak
                </button>
                <button id="btnConfirmAcc" class="flex-1 py-3 bg-blue-600 text-white hover:bg-blue-700 rounded-xl font-bold text-sm transition-colors shadow-lg shadow-blue-500/30 flex items-center justify-center gap-2">
                    Ya, ACC Siswa
                </button>
            </div>
        </div>
    </div>

    <script>
        let currentStudentId = null;

        function openAccModal(id) {
            currentStudentId = id;
            const modal = document.getElementById('accModal');
            const content = modal.querySelector('.acc-modal-content');
            modal.classList.remove('hidden');
            // Trigger reflow
            void modal.offsetWidth;
            modal.classList.remove('opacity-0');
            content.classList.remove('scale-95');
        }

        function closeAccModal() {
            const modal = document.getElementById('accModal');
            const content = modal.querySelector('.acc-modal-content');
            modal.classList.add('opacity-0');
            content.classList.add('scale-95');
            setTimeout(() => {
                modal.classList.add('hidden');
            }, 300);
        }

        document.getElementById('btnConfirmAcc').addEventListener('click', function() {
            if (!currentStudentId) return;
            const btn = this;
            btn.innerHTML = '<span class="material-symbols-outlined animate-spin text-[18px]">autorenew</span> Memproses...';
            btn.disabled = true;

            fetch('../../../backend/api/api_approve_student.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ action: 'approve_student', student_id: currentStudentId })
            })
            .then(res => res.json())
            .then(data => {
                if(data.success) {
                    btn.innerHTML = '<span class="material-symbols-outlined text-[18px]">check_circle</span> Berhasil di-ACC!';
                    btn.classList.replace('bg-blue-600', 'bg-green-500');
                    btn.classList.replace('hover:bg-blue-700', 'hover:bg-green-600');
                    btn.classList.replace('shadow-blue-500/30', 'shadow-green-500/30');
                    setTimeout(() => location.reload(), 1000);
                } else {
                    alert('Error: ' + data.message);
                    closeAccModal();
                    btn.innerHTML = 'Ya, ACC Siswa';
                    btn.disabled = false;
                }
            })
            .catch(err => {
                console.error(err);
                alert('Terjadi kesalahan jaringan.');
                closeAccModal();
                btn.innerHTML = 'Ya, ACC Siswa';
                btn.disabled = false;
            });
        });
    </script>
    <?php include '../../components/logout_modal.php'; ?>
</body>
</html>
