<?php
session_start();
require_once '../../../config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../../index.php");
    exit();
}

// Ngambil data buku dari database nih
$stmt = $conn->query("SELECT * FROM books ORDER BY created_at DESC");
$books = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Buku - SMP PGRI 3</title>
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
        .hide-scrollbar::-webkit-scrollbar {
            display: none;
        }
        .hide-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>
</head>

<body class="text-gray-800 flex h-screen overflow-hidden">
    <?php include '../../components/sidebar_student.php'; ?>

    <main class="flex-1 flex flex-col h-screen overflow-hidden bg-gray-50/50">
        <!-- Bagian Atas -->
        <header
            class="bg-white border-b border-gray-200 px-4 sm:px-8 py-3 sm:py-5 shrink-0 sticky top-0 z-30">
            <!-- Baris 1: Judul -->
            <div class="flex items-center justify-between mb-2">
                <div>
                    <h2 class="text-base sm:text-2xl font-bold text-gray-800 tracking-tight">Katalog Buku</h2>
                    <p class="text-[10px] sm:text-xs text-gray-500 font-medium hidden sm:block">Jelajahi koleksi perpustakaan</p>
                </div>
            </div>
            <!-- Baris 2: Filter & Pencarian - selalu horizontal -->
            <div class="flex items-center gap-2 w-full">
                <div class="relative" style="flex:0 1 45%; min-width:0;">
                    <select id="categorySelect" class="pl-3 pr-8 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm w-full focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all text-gray-700 appearance-none font-medium" onchange="filterBooks()">
                        <option value="">Semua Kategori</option>
                        
                        <optgroup label="Mata Pelajaran">
                            <option value="agama">Agama</option>
                            <option value="agama islam">Agama Islam</option>
                            <option value="agama kristen">Agama Kristen</option>
                            <option value="agama katolik">Agama Katolik</option>
                            <option value="agama hindu">Agama Hindu</option>
                            <option value="agama buddha">Agama Buddha</option>
                            <option value="agama khonghucu">Agama Khonghucu</option>
                            <option value="pendidikan pancasila dan kewarganegaraan (pkn)">Pendidikan Pancasila dan Kewarganegaraan (PKN)</option>
                            <option value="bahasa indonesia">Bahasa Indonesia</option>
                            <option value="bahasa inggris">Bahasa Inggris</option>
                            <option value="bahasa daerah">Bahasa Daerah</option>
                            <option value="bahasa asing">Bahasa Asing</option>
                            <option value="matematika">Matematika</option>
                            <option value="ilmu pengetahuan alam (ipa)">Ilmu Pengetahuan Alam (IPA)</option>
                            <option value="biologi">Biologi</option>
                            <option value="fisika">Fisika</option>
                            <option value="kimia">Kimia</option>
                            <option value="muatan lokal">Muatan Lokal</option>
                        </optgroup>

                        <optgroup label="Fiksi & Sastra">
                            <option value="fiksi">Fiksi</option>
                            <option value="novel">Novel</option>
                            <option value="cerita pendek (cerpen)">Cerita Pendek (Cerpen)</option>
                            <option value="puisi">Puisi</option>
                            <option value="drama / naskah teater">Drama / Naskah Teater</option>
                            <option value="sastra">Sastra</option>
                            <option value="dongeng & cerita rakyat">Dongeng & Cerita Rakyat</option>
                            <option value="fantasi">Fantasi</option>
                            <option value="fiksi ilmiah (sci-fi)">Fiksi Ilmiah (Sci-Fi)</option>
                            <option value="misteri">Misteri</option>
                            <option value="petualangan">Petualangan</option>
                            <option value="komik & novel grafis">Komik & Novel Grafis</option>
                            <option value="mitos & legenda">Mitos & Legenda</option>
                        </optgroup>

                        <optgroup label="Non-Fiksi & Referensi">
                            <option value="non-fiksi">Non-Fiksi</option>
                            <option value="sains">Sains</option>
                            <option value="referensi">Referensi</option>
                            <option value="kamus">Kamus</option>
                            <option value="ensiklopedia">Ensiklopedia</option>
                            <option value="peta & atlas">Peta & Atlas</option>
                            <option value="biografi">Biografi</option>
                            <option value="motivasi & pengembangan diri">Motivasi & Pengembangan Diri</option>
                            <option value="psikologi">Psikologi</option>
                            <option value="filsafat">Filsafat</option>
                            <option value="sosial">Sosial</option>
                            <option value="bisnis">Bisnis</option>
                            <option value="kesehatan">Kesehatan</option>
                            <option value="pertanian & perkebunan">Pertanian & Perkebunan</option>
                            <option value="peternakan & perikanan">Peternakan & Perikanan</option>
                            <option value="kuliner & tata boga">Kuliner & Tata Boga</option>
                            <option value="busana & tata rias">Busana & Tata Rias</option>
                            <option value="lingkungan hidup">Lingkungan Hidup</option>
                            <option value="teknologi">Teknologi</option>
                            <option value="jurnalistik & komunikasi">Jurnalistik & Komunikasi</option>
                        </optgroup>

                        <optgroup label="Kategori Lainnya">
                            <option value="anak-anak">Anak-anak</option>
                            <option value="remaja">Remaja</option>
                            <option value="lainnya">Lainnya</option>
                        </optgroup>
                        
                        <option value="umum">Umum</option>
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-gray-500">
                        <span class="material-symbols-outlined text-sm">expand_more</span>
                    </div>
                </div>
                <div class="relative group" style="flex:1; min-width:0;">
                    <span
                        class="material-symbols-outlined absolute left-2.5 top-1/2 -translate-y-1/2 text-gray-400 text-base group-focus-within:text-blue-500 transition-colors">search</span>
                    <input type="text" id="searchInput" placeholder="Cari judul..."
                        class="pl-9 pr-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-xs sm:text-sm w-full focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all placeholder-gray-400 text-gray-700 font-medium"
                        onkeyup="filterBooks()">
                </div>
            </div>
        </header>

        <div class="flex-1 overflow-y-auto p-3 sm:p-8 custom-scrollbar">
            <?php if (empty($books)): ?>
                <div class="flex flex-col items-center justify-center py-20 text-center">
                    <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mb-6 text-gray-400">
                        <span class="material-symbols-outlined text-5xl">inventory_2</span>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800">Katalog Kosong</h3>
                    <p class="text-gray-500 mt-2 text-sm max-w-md mx-auto">Belum ada buku yang tersedia saat ini. Silakan
                        cek kembali nanti.</p>
                </div>
            <?php else: ?>
                <div id="booksGrid" class="grid grid-cols-3 sm:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6 gap-2 sm:gap-6 pb-10">
                    <?php foreach ($books as $book): ?>
                        <div class="book-card bg-white rounded-xl overflow-hidden hover:shadow-lg hover:-translate-y-1 transition-all duration-300 border border-gray-100 group cursor-pointer flex flex-col h-full"
                            data-title="<?php echo strtolower(htmlspecialchars($book['title'])); ?>"
                            data-category="<?php echo strtolower(htmlspecialchars($book['category'] ?: 'umum')); ?>"
                            onclick="window.location.href='detailbuku.php?id=<?php echo $book['id']; ?>'">

                            <!-- Gambar Sampul -->
                            <div class="aspect-[2/3] bg-gray-100 relative overflow-hidden border-b border-gray-50">
                                <?php
                                $coverPath = '../../assets/default_book.png';
                                if (!empty($book['cover_image'])) {
                                    if (filter_var($book['cover_image'], FILTER_VALIDATE_URL)) {
                                        $coverPath = $book['cover_image'];
                                    } else {
                                        $coverPath = "../../assets/uploads/covers/" . $book['cover_image'];
                                    }
                                }
                                ?>
                                <img src="<?php echo htmlspecialchars($coverPath); ?>"
                                    class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-500"
                                    onerror="this.src='../../assets/default_book.png'">

                                <!-- Kategori dan Label -->
                                <div class="absolute top-2 right-2 flex flex-col gap-1 items-end">
                                    <span
                                        class="px-1.5 py-0.5 sm:px-2 sm:py-1 bg-white/90 backdrop-blur-sm shadow-sm rounded-md sm:rounded-lg text-[8px] sm:text-[10px] font-bold text-gray-700 uppercase tracking-wide border border-gray-100">
                                        <?php echo htmlspecialchars($book['category'] ?: 'Umum'); ?>
                                    </span>
                                    <?php if ($book['stock'] <= 0): ?>
                                        <span
                                            class="px-1.5 py-0.5 sm:px-2 sm:py-1 bg-red-500/90 backdrop-blur-sm shadow-sm rounded-md sm:rounded-lg text-[8px] sm:text-[10px] font-bold text-white uppercase tracking-wide">
                                            Stok Habis
                                        </span>
                                    <?php endif; ?>
                                </div>

                                <!-- Efek sorot pas mouse diarahkan -->
                                <div
                                    class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                    <span
                                        class="px-4 py-2 bg-white/20 backdrop-blur-md rounded-lg text-white text-xs font-bold border border-white/30 transform translate-y-2 group-hover:translate-y-0 transition-transform">
                                        Lihat Detail
                                    </span>
                                </div>
                            </div>

                            <!-- Info Bukunya -->
                            <div class="p-2.5 sm:p-4 flex flex-col flex-1">
                                <h3 class="text-xs sm:text-sm font-bold text-gray-800 line-clamp-2 mb-1 group-hover:text-blue-600 transition-colors"
                                    title="<?php echo htmlspecialchars($book['title']); ?>">
                                    <?php echo htmlspecialchars($book['title']); ?>
                                </h3>
                                <p class="text-xs text-gray-500 mb-3 line-clamp-1">
                                    
                                </p>

                                <div class="mt-auto pt-3 border-t border-gray-50 flex items-center justify-between">
                                    <span></span>
                                    <?php if ($book['stock'] > 0): ?>
                                        <span class="text-[8px] sm:text-[10px] font-bold text-emerald-600 bg-emerald-50 px-1.5 sm:px-2 py-0.5 rounded-full">
                                            Tersedia: <?php echo $book['stock']; ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="text-[8px] sm:text-[10px] font-bold text-red-500 bg-red-50 px-1.5 sm:px-2 py-0.5 rounded-full">
                                            Kosong
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <script>
        function filterBooks() {
            const query = document.getElementById('searchInput').value.toLowerCase();
            const selectedCategory = document.getElementById('categorySelect').value.toLowerCase();
            const cards = document.querySelectorAll('.book-card');

            cards.forEach(card => {
                const title = card.dataset.title;
                const category = card.dataset.category || 'umum';
                
                const matchesSearch = title.includes(query);
                const matchesCategory = selectedCategory === '' || category === selectedCategory;

                if (matchesSearch && matchesCategory) {
                    card.style.display = 'flex';
                } else {
                    card.style.display = 'none';
                }
            });
        }
    </script>
    <?php include '../../components/logout_modal.php'; ?>
</body>

</html>