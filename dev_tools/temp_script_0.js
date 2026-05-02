
        // Init
        document.addEventListener('DOMContentLoaded', () => {
            loadStats();
            loadRequests();
            loadReturnRequests();
            loadPendingTeachers(); // Cek pendaftaran guru yang menunggu ACC
            loadPendingStudents(); // Cek pendaftaran siswa
            // Auto-refresh every 30s
            setInterval(() => {
                loadRequests();
                loadReturnRequests();
                loadPendingTeachers();
                loadPendingStudents();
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
                    'settings': 'Pengaturan Admin'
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

        function showPrompt(title, message, defaultValue, callback) {
            $('#promptTitle').text(title);
            $('#promptMessage').text(message);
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
                }
            });
        }

        let statsChart = null;
        function renderChart(data) {
            const ctx = document.getElementById('categoryChart').getContext('2d');
            if (statsChart) statsChart.destroy();

            statsChart = new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: data.map(d => d.label),
                    datasets: [{
                        data: data.map(d => d.percent),
                        backgroundColor: [
                            '#3b82f6', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6', '#ec4899', '#6366f1'
                        ]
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
        function loadBooks() {
            $.get('../../../backend/api/api_admin.php?action=get_books', (res) => {
                let html = '';
                if (res.books.length === 0) html = '<tr><td colspan="6" class="p-4 text-center text-gray-400">Belum ada buku</td></tr>';
                else {
                    res.books.forEach(b => {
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
                                <button onclick='editBook(${JSON.stringify(b)})' class="text-blue-500 hover:text-blue-700 mx-1"><span class="material-symbols-outlined text-lg">edit</span></button>
                                <button onclick="deleteBook(${b.id})" class="text-red-500 hover:text-red-700 mx-1"><span class="material-symbols-outlined text-lg">delete</span></button>
                            </td>
                        </tr>`;
                    });
                }
                $('#booksTableBody').html(html);
            });
        }

        function openBookModal() {
            $('#bookForm')[0].reset();
            $('#bookAction').val('add_book');
            $('#bookId').val('');
            $('#bookModalTitle').text('Tambah Buku Baru');
            $('#bookModal').removeClass('hidden').addClass('flex');
            $('#clearCoverBtn').addClass('hidden');
        }

        function editBook(book) {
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

            // Words/patterns that indicate a summary or header row — skip these
            const isSummaryLine = (line) => {
                const l = line.toLowerCase().trim();
                // Pure numbers only (e.g. stand-alone "79")
                if (/^\d+$/.test(l)) return true;
                // Starts with summary keywords
                const keywords = ['jumlah', 'total', 'subtotal', 'sub total', 'grand total',
                    'no.', 'no urut', 'judul', 'kategori', 'stok', 'stock',
                    'keterangan', 'ket.', 'ket ', 'jumlah buku', 'jumlah total',
                    'rekapitulasi', 'rekap', 'daftar'];
                for (const kw of keywords) {
                    if (l === kw) return true;
                    if (l.startsWith(kw + ' ') || l.startsWith(kw + ':') || l.startsWith(kw + '\t')) return true;
                }
                return false;
            };

            const categorize = (title) => {
                const t = title.toLowerCase();
                if (t.includes('kamus') || t.includes('ensiklopedia') || t.includes('atlas') || t.includes('peta')) return 'Referensi';
                if (t.includes('sejarah') || t.includes('peradaban') || t.includes('Amerika')) return 'Sejarah';
                if (t.includes('biologi') || t.includes('kimia') || t.includes('sains') || t.includes('fauna') || t.includes('flora')) return 'IPA';
                if (t.includes('geografi') || t.includes('sosial') || t.includes('ips')) return 'IPS';
                if (t.includes('matematika')) return 'Matematika';
                if (t.includes('islam') || t.includes('juz') || t.includes('quran') || t.includes('al-quran') || t.includes('hadis') || t.includes('fikih') || t.includes('agama')) return 'Agama';
                if (t.includes('seni') || t.includes('budaya') || t.includes('lagu') || t.includes('warisan')) return 'Seni Budaya';
                if (t.includes('undang') || t.includes('peraturan') || t.includes('perizinan') || t.includes('otonomi')) return 'PKN';
                if (t.includes('kesehatan') || t.includes('kepalangmerahan') || t.includes('medis')) return 'Kesehatan';
                if (t.includes('sastra') || t.includes('puisi') || t.includes('paribasa') || t.includes('cerpen') || t.includes('novel') || t.includes('mozaik') || t.includes('detektif') || t.includes('petualangan') || t.includes('menelusuri')) return 'Sastra';
                if (t.includes('inggris') || t.includes('sunda') || t.includes('arab') || t.includes('mandari') || t.includes('bahasa')) return 'Referensi';
                if (t.includes('praja') || t.includes('pramuka') || t.includes('karana')) return 'Lainnya';
                return 'Lainnya';
            };

            const rawLines = text.split('\n');

            for (let i = 0; i < rawLines.length; i++) {
                let raw = rawLines[i];

                // Replace tabs with spaces
                raw = raw.replace(/\t/g, ' ').trim();

                // Skip empty lines
                if (!raw || raw.length < 3) continue;

                // Skip if it's a summary/header row
                if (isSummaryLine(raw)) continue;

                // Skip lines that are headers — lines with no letters at all
                if (!/[a-zA-Z]/.test(raw)) continue;

                // ---- Strip leading row number ----
                // Patterns: "1.", "1)", "1 ", "01.", "01)", " 1. ", "37."
                // Only strip if line starts with 1-3 digits optionally followed by . or ) then space(s)
                let stripped = raw.replace(/^\s*\d{1,3}\s*[\.:\)]\s+/, '').trim();
                // Also handle plain "37 JUMLAH" => strip "37 " prefix only if what follows is summary keyword
                // (handled below by isSummaryLine on stripped)
                if (!stripped || stripped.length < 2) continue;

                // Re-check after stripping row number
                if (isSummaryLine(stripped)) continue;
                if (!/[a-zA-Z]/.test(stripped)) continue;

                // ---- Extract stock from the trailing number ----
                // Pattern: title ends with one or more spaces then a number (1-4 digits)
                // But only if the remaining title still has letters
                let title = stripped;
                let stock = 1;

                const stockMatch = stripped.match(/^([\s\S]+?)\s+(\d{1,4})\s*$/);
                if (stockMatch) {
                    const potentialTitle = stockMatch[1].trim();
                    const potentialStock = parseInt(stockMatch[2], 10);
                    // Accept stock only if: remaining title has letters, stock is a sane value
                    if (/[a-zA-Z]/.test(potentialTitle) && potentialTitle.length >= 2 && potentialStock >= 1 && potentialStock <= 9999) {
                        title = potentialTitle;
                        stock = potentialStock;
                    }
                }

                // ---- Clean the title: remove leading/trailing stray numbers ----
                // Remove leading numbers that aren't part of a word (e.g. "74 Detektif" → keep, but "74" alone → skip)
                title = title.replace(/^\d+\s+/, '').trim();

                // Remove any character that's clearly OCR junk but keep letters, digits, spaces and common punctuation
                title = title.replace(/[^a-zA-Z0-9\s\(\)\-\'\,\.\/']/g, ' ').trim();
                // Collapse multiple spaces
                title = title.replace(/\s{2,}/g, ' ').trim();

                // Final check: must have at least 3 chars and contain a letter
                if (title.length < 3 || !/[a-zA-Z]/.test(title)) continue;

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
                    let row = `<tr class="border-b border-gray-50 bg-white hover:bg-green-50/50 transition-colors">
                        <td class="p-3 font-medium text-gray-800">${r.user_name}</td>
                        <td class="p-3 text-gray-500">${r.user_class || '-'}</td>
                         <td class="p-3 text-gray-700">${r.book_title}</td>
                        <td class="p-3 text-gray-500 text-xs">${r.borrow_date}</td>
                        <td class="p-3 text-center flex justify-center gap-2">
                            <button onclick="approveLoan(${r.id})" class="px-3 py-1 bg-green-500 text-white rounded-lg text-xs font-bold hover:bg-green-600 transition-colors shadow-sm">Setujui</button>
                            <button onclick="rejectLoan(${r.id})" class="px-3 py-1 bg-red-500 text-white rounded-lg text-xs font-bold hover:bg-red-600 transition-colors shadow-sm">Tolak</button>
                        </td>
                    </tr>`;
                    if (r.user_role === 'teacher') { htmlT += row; countT++; } else { htmlS += row; countS++; }
                });

                $('#requestsTableBody').html(htmlS);
                if (countS === 0) $('#noRequestsMsg').removeClass('hidden'); else $('#noRequestsMsg').addClass('hidden');

                $('#requestsTableBody_Teacher').html(htmlT);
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
        function loadActiveLoans() {
            $.get('../../../backend/api/api_admin.php?action=get_active_borrowers', (res) => {
                let htmlS = '', htmlT = '';
                let countS = 0, countT = 0;
                res.borrowers.forEach(b => {
                    const today = new Date();
                    const due = new Date(b.return_date);
                    const isLate = today > due;
                    let row = `<tr class="border-b border-gray-50">
                        <td class="p-3 font-bold text-gray-800">${b.user_name} <br> <span class="text-[10px] text-gray-400 font-normal">${b.username}</span></td>
                         <td class="p-3 text-gray-500 text-sm">${b.user_class || '-'}</td>
                         <td class="p-3 text-gray-700">${b.book_title}</td>
                        <td class="p-3 text-gray-500 text-xs">${b.borrow_date}</td>
                        <td class="p-3 text-xs font-bold ${isLate ? 'text-red-500' : 'text-green-600'}">${b.return_date || '-'}</td>
                        <td class="p-3 text-center">
                            <button onclick="sendWarning(${b.loan_id}, ${b.user_id})" class="px-3 py-1 bg-amber-100 text-amber-700 border border-amber-200 rounded-lg text-xs font-bold hover:bg-amber-200 transition-colors">
                                <span class="material-symbols-outlined text-sm align-middle">notifications</span> Ingatkan
                            </button>
                            ${b.warning_count > 0 ? `<span class="ml-1 text-[10px] bg-red-500 text-white px-1.5 rounded-full">${b.warning_count}</span>` : ''}
                        </td>
                        <td class="p-3 text-center">
                            <button onclick="confirmReturn(${b.loan_id}, ${b.book_id})" class="px-3 py-1.5 bg-green-500 text-white rounded-lg text-xs font-bold hover:bg-green-600 transition-colors shadow-sm flex items-center gap-1 mx-auto">
                                <span class="material-symbols-outlined text-sm">check_circle</span> Selesai
                            </button>
                        </td>
                    </tr>`;
                    if (b.user_role === 'teacher') { htmlT += row; countT++; } else { htmlS += row; countS++; }
                });

                $('#activeLoansTableBody').html(countS > 0 ? htmlS : '<tr><td colspan="7" class="p-4 text-center text-gray-400">Tidak ada peminjaman aktif</td></tr>');
                $('#activeLoansTableBody_Teacher').html(countT > 0 ? htmlT : '<tr><td colspan="7" class="p-4 text-center text-gray-400">Tidak ada peminjaman aktif</td></tr>');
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
                    let rowHtml = `<tr class="border-b border-gray-50 bg-white hover:bg-green-50/50 transition-colors">
                        <td class="p-3">
                            <div class="font-bold text-gray-800">${r.user_name}</div>
                            <div class="text-xs text-blue-600 font-mono mt-0.5">${r.user_role === 'teacher' ? 'NIP/No' : 'NISN'}: ${r.username}</div>
                        </td>
                        <td class="p-3 text-gray-500 font-medium">${r.user_class || '-'}</td>
                        <td class="p-3 text-gray-700 font-semibold">${r.book_title}</td>
                        <td class="p-3 text-gray-500 text-xs">${r.borrow_date}</td>
                        <td class="p-3 text-center flex items-center justify-center gap-2">
                            <button onclick="confirmReturn(${r.loan_id}, ${r.book_id})" class="px-3 py-2 bg-green-500 text-white rounded-lg text-xs font-bold hover:bg-green-600 transition-colors shadow-sm flex items-center gap-1">
                                <span class="material-symbols-outlined text-sm">check_circle</span> Selesai
                            </button>
                            <button onclick="rejectReturn(${r.loan_id})" class="px-3 py-2 bg-red-100 text-red-600 border border-red-200 rounded-lg text-xs font-bold hover:bg-red-200 transition-colors shadow-sm flex items-center gap-1">
                                <span class="material-symbols-outlined text-sm">close</span> Tolak
                            </button>
                        </td>
                    </tr>`;
                    if (r.user_role === 'teacher') {
                        htmlT += rowHtml;
                        countT++;
                    } else {
                        htmlS += rowHtml;
                        countS++;
                    }
                });

                $('#returnRequestsTableBody').html(htmlS);
                if (countS === 0) $('#noReturnRequestsMsg').removeClass('hidden'); else $('#noReturnRequestsMsg').addClass('hidden');

                $('#returnRequestsTableBody_Teacher').html(htmlT);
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
                if (res.students.length === 0) html = '<tr><td colspan="5" class="p-4 text-center text-gray-400">Belum ada data siswa</td></tr>';
                else {
                    res.students.forEach(s => {
                        html += `<tr class="border-b border-gray-50 hover:bg-gray-50 transition-colors">
                            <td class="p-4">
                                <div class="font-bold text-gray-800">${s.full_name}</div>
                                <div class="text-[10px] text-gray-400 mt-0.5">${s.username}</div>
                            </td>
                            <td class="p-4 text-gray-600 font-medium">${s.class}</td>
                            <td class="p-4 text-gray-500 text-sm">${s.email}</td>
                            <td class="p-4 text-gray-500 text-sm whitespace-nowrap">${s.phone || '-'}</td>
                            <td class="p-4 text-center">
                                ${s.is_online == 1
                                ? '<span class="inline-flex items-center gap-1 px-2 py-1 bg-green-100 text-green-700 text-[10px] font-bold rounded-full"><span class="w-1.5 h-1.5 bg-green-500 rounded-full animate-pulse"></span>Online</span>'
                                : '<span class="inline-flex items-center gap-1 px-2 py-1 bg-gray-100 text-gray-500 text-[10px] font-bold rounded-full"><span class="w-1.5 h-1.5 bg-gray-400 rounded-full"></span>Offline</span>'}
                            </td>
                            <td class="p-4 text-center whitespace-nowrap flex items-center justify-center gap-2">
                                <button onclick='editStudent(${JSON.stringify(s)})' class="px-3 py-1.5 bg-blue-50 text-blue-600 rounded-lg text-xs font-bold hover:bg-blue-100 transition-colors">Edit</button>
                                <button onclick="deleteStudent(${s.id})" class="px-3 py-1.5 bg-red-50 text-red-600 rounded-lg text-xs font-bold hover:bg-red-100 transition-colors">Hapus</button>
                            </td>
                        </tr>`;
                    });
                }
                $('#studentsTableBody').html(html);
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
                if (res.teachers.length === 0) html = '<tr><td colspan="7" class="p-4 text-center text-gray-400">Belum ada guru terdaftar</td></tr>';
                else {
                    res.teachers.forEach(t => {
                        const isApproved = t.is_approved == 1;
                        const statusBadge = isApproved
                            ? `<span class="inline-flex items-center gap-1 px-2 py-1 bg-green-100 text-green-700 text-[10px] font-bold rounded-full"><span class="w-1.5 h-1.5 bg-green-500 rounded-full"></span>Aktif</span>`
                            : `<span class="inline-flex items-center gap-1 px-2 py-1 bg-orange-100 text-orange-700 text-[10px] font-bold rounded-full"><span class="w-1.5 h-1.5 bg-orange-500 rounded-full animate-pulse"></span>Menunggu</span>`;
                        html += `<tr class="border-b border-gray-50 hover:bg-gray-50 transition-colors">
                            <td class="p-3">
                                <div class="font-bold text-gray-800">${t.full_name}</div>
                                <div class="text-[10px] text-gray-400">${t.username}</div>
                            </td>
                            <td class="p-3 text-gray-600 text-sm">${t.username || '-'}</td>
                            <td class="p-3 text-gray-600 text-sm">${t.subject || '-'}</td>
                            <td class="p-3 text-gray-600 text-sm">${t.email || '-'}</td>
                            <td class="p-3 text-gray-500 text-xs">${t.phone || '-'}</td>
                            <td class="p-3 text-center">
                                ${t.is_online == 1
                                ? '<span class="inline-flex items-center gap-1 px-2 py-1 bg-green-100 text-green-700 text-[10px] font-bold rounded-full"><span class="w-1.5 h-1.5 bg-green-500 rounded-full animate-pulse"></span>Online</span>'
                                : '<span class="inline-flex items-center gap-1 px-2 py-1 bg-gray-100 text-gray-500 text-[10px] font-bold rounded-full"><span class="w-1.5 h-1.5 bg-gray-400 rounded-full"></span>Offline</span>'}
                            </td>
                            <td class="p-3 text-center">${statusBadge}</td>
                            <td class="p-3 text-center whitespace-nowrap">
                                ${!isApproved ? `<button onclick="approveTeacher(${t.id})" class="px-2 py-1 bg-green-100 text-green-700 rounded text-xs font-bold hover:bg-green-200 mx-0.5">ACC</button>` : ''}
                                <button onclick='editTeacher(${JSON.stringify(t)})' class="px-2 py-1 bg-blue-100 text-blue-600 rounded text-xs font-bold hover:bg-blue-200 mx-0.5">Edit</button>
                                <button onclick="deleteTeacher(${t.id})" class="px-2 py-1 bg-red-100 text-red-600 rounded text-xs font-bold hover:bg-red-200 mx-0.5">Hapus</button>
                            </td>
                        </tr>`;
                    });
                }
                $('#teachersTableBody').html(html);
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
                    $('#pendingStudentsTableBody').html('');
                    $('#noPendingStudentsMsg').removeClass('hidden');
                    return;
                }
                $('#noPendingStudentsMsg').addClass('hidden');
                res.students.forEach(s => {
                    const tglDaftar = new Date(s.created_at).toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' });
                    html += `<tr class="border-b border-gray-50 hover:bg-orange-50/40 transition-colors">
                        <td class="p-4">
                            <div class="font-bold text-gray-800">${s.full_name}</div>
                            <div class="inline-flex items-center gap-1 mt-1 px-2 py-0.5 bg-orange-100 text-orange-700 text-[10px] font-bold rounded-full">
                                <span class="w-1.5 h-1.5 bg-orange-500 rounded-full animate-pulse"></span> Menunggu Persetujuan
                            </div>
                            <div class="text-[10px] text-gray-400 mt-1">${tglDaftar}</div>
                        </td>
                        <td class="p-4 text-gray-600 text-sm font-medium">${s.teacher_name || '-'}</td>
                        <td class="p-4 text-gray-600 text-sm"><span class="px-2 py-1 bg-gray-100 rounded-full font-mono text-xs">${s.class}</span></td>
                        <td class="p-4 text-gray-500 text-sm">${s.email || '-'}</td>
                        <td class="p-4 text-gray-500 text-sm">${s.phone || '-'}</td>
                        <td class="p-4 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <button onclick="approveStudent(${s.id})" class="px-3 py-1.5 bg-green-500 text-white rounded-lg text-xs font-bold hover:bg-green-600 transition-colors shadow-sm flex items-center gap-1">
                                    <span class="material-symbols-outlined text-sm">check_circle</span> Setujui
                                </button>
                                <button onclick="rejectStudentReg(${s.id})" class="px-3 py-1.5 bg-red-100 text-red-600 border border-red-200 rounded-lg text-xs font-bold hover:bg-red-200 transition-colors flex items-center gap-1">
                                    <span class="material-symbols-outlined text-sm">close</span> Tolak
                                </button>
                            </div>
                        </td>
                    </tr>`;
                });
                $('#pendingStudentsTableBody').html(html);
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
                                            <div class="text-[10px] text-gray-400 mt-0.5">Kelas: ${s.class} | NISN: ${s.username}</div>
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

        // Muat daftar guru yang menunggu ACC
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

                // Render tabel
                let html = '';
                if (count === 0) {
                    $('#pendingTeachersTableBody').html('');
                    $('#noPendingTeachersMsg').removeClass('hidden');
                    return;
                }
                $('#noPendingTeachersMsg').addClass('hidden');
                res.teachers.forEach(t => {
                    const tglDaftar = new Date(t.created_at).toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' });
                    html += `<tr class="border-b border-gray-50 hover:bg-orange-50/40 transition-colors">
                        <td class="p-4">
                            <div class="font-bold text-gray-800">${t.full_name}</div>
                            <div class="inline-flex items-center gap-1 mt-1 px-2 py-0.5 bg-orange-100 text-orange-700 text-[10px] font-bold rounded-full">
                                <span class="w-1.5 h-1.5 bg-orange-500 rounded-full animate-pulse"></span> Menunggu Persetujuan
                            </div>
                        </td>
                        <td class="p-4 text-gray-600 text-sm font-mono">${t.username}</td>
                        <td class="p-4 text-gray-600 text-sm">${t.subject || '-'}</td>
                        <td class="p-4 text-gray-500 text-sm">${t.email || '-'}</td>
                        <td class="p-4 text-gray-500 text-sm">${t.phone || '-'}</td>
                        <td class="p-4 text-gray-400 text-xs">${tglDaftar}</td>
                        <td class="p-4 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <button onclick="approveTeacher(${t.id}, '${t.full_name}')" class="px-3 py-1.5 bg-green-500 text-white rounded-lg text-xs font-bold hover:bg-green-600 transition-colors shadow-sm flex items-center gap-1">
                                    <span class="material-symbols-outlined text-sm">check_circle</span> Setujui
                                </button>
                                <button onclick="rejectTeacherReg(${t.id}, '${t.full_name}')" class="px-3 py-1.5 bg-red-100 text-red-600 border border-red-200 rounded-lg text-xs font-bold hover:bg-red-200 transition-colors flex items-center gap-1">
                                    <span class="material-symbols-outlined text-sm">close</span> Tolak
                                </button>
                            </div>
                        </td>
                    </tr>`;
                });
                $('#pendingTeachersTableBody').html(html);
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

        // Close mobile menu on resize to desktop
        window.addEventListener('resize', () => {
            if (window.innerWidth >= 768 && adminMobileMenuOpen) {
                toggleAdminMobileMenu();
            }
        });

    