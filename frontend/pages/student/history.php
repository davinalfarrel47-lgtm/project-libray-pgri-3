<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../../index.php");
    exit();
}
require_once '../../../config/database.php';

// Ngambil riwayat pinjeman bukunya
$stmt = $conn->prepare("SELECT l.*, b.title, b.cover_image
                        FROM loans l
                        JOIN books b ON l.book_id = b.id
                        WHERE l.user_id = :uid
                        ORDER BY l.borrow_date DESC");
$stmt->execute([':uid' => $_SESSION['user_id']]);
$history = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Peminjaman - SMP PGRI 3</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />
    <link rel="stylesheet" href="../../assets/css/theme.css">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8fafc;
        }
    </style>
</head>

<body class="text-gray-800 flex h-screen overflow-hidden">
    <?php include '../../components/sidebar_student.php'; ?>

    <main class="flex-1 flex flex-col h-screen overflow-hidden bg-gray-50/50">
        <!-- Bagian atas halamannya -->
        <header class="bg-white border-b border-gray-200 px-8 py-5 flex items-center justify-between shrink-0">
            <div>
                <h2 class="text-2xl font-bold text-gray-800 tracking-tight">Riwayat Peminjaman</h2>
                <p class="text-xs text-gray-500 mt-1">Catatan aktivitas perpustakaan Anda</p>
            </div>
            <div
                class="bg-blue-50 text-blue-600 px-4 py-2 rounded-lg text-xs font-bold border border-blue-100 shadow-sm">
                Total: <?php echo count($history); ?> Peminjaman
            </div>
        </header>

        <div class="flex-1 overflow-y-auto p-8 custom-scrollbar">
            <!-- Kolom Pencarian -->
            <div class="mb-6 max-w-md">
                <div class="relative group">
                    <span
                        class="material-symbols-outlined absolute left-3 top-2.5 text-gray-400 group-focus-within:text-blue-500 transition-colors">search</span>
                    <input type="text" id="searchHistory" placeholder="Cari buku..."
                        class="pl-10 pr-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm w-full focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all shadow-sm"
                        onkeyup="filterHistory()">
                </div>
            </div>

            <?php if (empty($history)): ?>
                <div class="flex flex-col items-center justify-center py-20 text-center">
                    <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mb-6 text-gray-400">
                        <span class="material-symbols-outlined text-5xl">history_toggle_off</span>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800">Tidak Ada Riwayat</h3>
                    <p class="text-gray-500 text-sm max-w-xs mx-auto mt-2">Anda belum pernah meminjam buku. Mulai jelajahi
                        katalog sekarang!</p>
                </div>
            <?php else: ?>
                <div id="historyList" class="space-y-4">
                    <?php foreach ($history as $index => $item): ?>
                        <?php
                        $statusClass = '';
                        $statusIcon = '';
                        $borderClass = '';
                        $bgClass = '';

                        // Pengaturan warna sama ikon sesuai statusnya
                        switch ($item['status']) {
                            case 'pending':
                                $statusClass = 'text-amber-600 bg-amber-50 border-amber-200';
                                $statusIcon = 'hourglass_top';
                                $borderClass = 'border-l-amber-500';
                                $bgClass = 'bg-white';
                                break;
                            case 'borrowed':
                                $statusClass = 'text-blue-600 bg-blue-50 border-blue-200';
                                $statusIcon = 'auto_stories';
                                $borderClass = 'border-l-blue-500';
                                $bgClass = 'bg-white';
                                break;
                            case 'pending_return':
                                $statusClass = 'text-lime-600 bg-lime-50 border-lime-200';
                                $statusIcon = 'schedule_send';
                                $borderClass = 'border-l-lime-500';
                                $bgClass = 'bg-white';
                                break;
                            case 'returned':
                                $statusClass = 'text-green-600 bg-green-50 border-green-200';
                                $statusIcon = 'check_circle';
                                $borderClass = 'border-l-green-500';
                                $bgClass = 'bg-gray-50/50 grayscale hover:grayscale-0 transition-all';
                                break;
                            case 'rejected':
                                $statusClass = 'text-red-600 bg-red-50 border-red-200';
                                $statusIcon = 'cancel';
                                $borderClass = 'border-l-red-500';
                                $bgClass = 'bg-red-50/10';
                                break;
                        }
                        ?>
                        <div class="history-item <?php echo $bgClass; ?> p-5 rounded-xl border border-gray-200 flex flex-col md:flex-row items-start md:items-center gap-5 shadow-sm hover:shadow-md transition-shadow relative overflow-hidden group border-l-4 <?php echo $borderClass; ?>"
                            data-title="<?php echo strtolower(htmlspecialchars($item['title'])); ?>">

                            <!-- Gambar kecil sampul bukunya -->
                            <div
                                class="w-12 h-16 rounded shadow-sm bg-gray-200 flex-shrink-0 overflow-hidden relative border border-gray-100">
                                <?php
                                $coverPath = '../../assets/default_book.png';
                                if (!empty($item['cover_image'])) {
                                    if (filter_var($item['cover_image'], FILTER_VALIDATE_URL)) {
                                        $coverPath = $item['cover_image'];
                                    } else {
                                        $coverPath = "../../assets/uploads/covers/" . $item['cover_image'];
                                    }
                                }
                                ?>
                                <img src="<?php echo htmlspecialchars($coverPath); ?>" class="w-full h-full object-cover"
                                    onerror="this.src='../../assets/default_book.png'">
                            </div>

                            <div class="flex-1 min-w-0">
                                <div class="flex items-center gap-2 mb-1">
                                    <h4
                                        class="font-bold text-gray-800 truncate text-sm md:text-base group-hover:text-blue-600 transition-colors">
                                        <?php echo htmlspecialchars($item['title']); ?>
                                    </h4>
                                    <span
                                        class="text-[10px] text-gray-400 font-mono border border-gray-200 px-1.5 py-0.5 rounded bg-gray-50">LOG
                                        #<?php echo 1000 + $index; ?></span>
                                </div>
                                <p class="text-xs text-gray-500 font-medium">
                                    
                                </p>
                            </div>

                            <div class="text-right hidden md:block border-l border-gray-100 pl-4 w-40">
                                <div class="mb-1">
                                    <p class="text-[10px] text-gray-400 uppercase font-bold tracking-wider">Pinjam</p>
                                    <p class="text-xs font-mono text-gray-700 font-medium">
                                        <?php echo date('d M Y', strtotime($item['borrow_date'])); ?>
                                    </p>
                                </div>
                                <?php if ($item['actual_return_date']): ?>
                                    <div>
                                        <p class="text-[10px] text-gray-400 uppercase font-bold tracking-wider">Kembali</p>
                                        <p class="text-xs font-mono text-gray-700 font-medium">
                                            <?php echo date('d M Y', strtotime($item['actual_return_date'])); ?>
                                        </p>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div
                                class="px-3 py-1.5 rounded-lg border <?php echo $statusClass; ?> flex items-center gap-2 self-start md:self-center">
                                <span class="material-symbols-outlined text-base"><?php echo $statusIcon; ?></span>
                                <span class="text-[10px] font-bold tracking-wider uppercase"><?php
                                $statusLabels = [
                                    'pending' => 'MENUNGGU',
                                    'borrowed' => 'DIPINJAM',
                                    'pending_return' => 'MENUNGGU KONFIRMASI',
                                    'returned' => 'DIKEMBALIKAN',
                                    'rejected' => 'DITOLAK',
                                    'overdue' => 'TERLAMBAT'
                                ];
                                echo $statusLabels[$item['status']] ?? strtoupper($item['status']);
                                ?></span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <script>
        function filterHistory() {
            const query = document.getElementById('searchHistory').value.toLowerCase();
            const items = document.querySelectorAll('.history-item');

            items.forEach(item => {
                const title = item.dataset.title;
                if (title.includes(query)) {
                    item.style.display = 'flex';
                } else {
                    item.style.display = 'none';
                }
            });
        }
    </script>
    <?php include '../../components/logout_modal.php'; ?>
</body>

</html>