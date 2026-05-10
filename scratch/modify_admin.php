<?php
$file = "c:/xampp/htdocs/webperpusPGRI3/frontend/pages/admin/admin.php";
$content = file_get_contents($file);

// 1. Add Sidebar Link for Denda/Fines
$sidebar_link = <<<'EOD'
            <a href="#" class="nav-item admin-sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl transition-all"
                data-page="fines" title="Denda / Buku Hilang">
                <span class="material-symbols-outlined flex-shrink-0">payments</span>
                <span class="font-medium admin-sidebar-text whitespace-nowrap">Denda & Hilang</span>
            </a>
            <a href="#" class="nav-item admin-sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl transition-all"
EOD;
$content = str_replace('<a href="#" class="nav-item admin-sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl transition-all"' . "\n                data-page=\"students\" title=\"Siswa\">", $sidebar_link . "\n                data-page=\"students\" title=\"Siswa\">", $content);

// 2. Add Mobile Nav Link
$mobile_link = <<<'EOD'
            <a href="#" class="mobile-nav-item nav-item flex items-center gap-3 px-4 py-3 rounded-xl transition-all"
                data-page="fines"><span class="material-symbols-outlined">payments</span><span
                    class="font-medium">Denda & Hilang</span></a>
            <a href="#" class="mobile-nav-item nav-item flex items-center gap-3 px-4 py-3 rounded-xl transition-all"
EOD;
$content = str_replace('<a href="#" class="mobile-nav-item nav-item flex items-center gap-3 px-4 py-3 rounded-xl transition-all"' . "\n                data-page=\"students\">", $mobile_link . "\n                data-page=\"students\">", $content);

// 3. Add Section Fines
$fines_section = <<<'EOD'
            <section id="fines" class="page-section hidden">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="p-6 border-b border-gray-200">
                        <h3 class="text-lg font-bold text-gray-800">Daftar Denda & Buku Hilang</h3>
                    </div>
                    <div class="p-6">
                        <div id="finesListContainer" class="grid grid-cols-1 lg:grid-cols-2 xl:grid-cols-3 gap-6">
                            <!-- Data denda akan dimuat di sini -->
                        </div>
                    </div>
                </div>
            </section>

            <section id="students"
EOD;
$content = str_replace('<section id="students"', $fines_section, $content);

// 4. Update loadActiveLoans to add 'Lapor Hilang' button
$old_btn = '<span class="material-symbols-outlined text-sm">check_circle</span> Selesai
                            </button>
                        </div>';
$new_btn = '<span class="material-symbols-outlined text-sm">check_circle</span> Selesai
                            </button>
                        </div>
                        <div class="flex gap-2 pt-2 items-center w-full mt-2">
                            <button onclick="reportLost(${b.loan_id})" class="w-full py-2.5 bg-red-50 text-red-600 border border-red-200 rounded-xl text-xs font-bold hover:bg-red-500 hover:text-white transition-colors shadow-sm flex items-center justify-center gap-1">
                                <span class="material-symbols-outlined text-sm">warning</span> Lapor Buku Hilang
                            </button>
                        </div>';
$content = str_replace($old_btn, $new_btn, $content);

// 5. Add Fines JS Logic
$js_logic = <<<'EOD'
        function loadFines() {
            $.get('../../../backend/api/api_admin.php?action=get_fines', (res) => {
                let html = '';
                if (res.fines && res.fines.length > 0) {
                    res.fines.forEach(f => {
                        let badge = f.status_pembayaran === 'Lunas' ? 
                            '<span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-[10px] font-bold">LUNAS</span>' : 
                            '<span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-[10px] font-bold border border-red-200">BELUM LUNAS</span>';
                        let btn = f.status_pembayaran !== 'Lunas' ? 
                            `<button onclick="payFine(${f.id_denda})" class="px-4 py-2 bg-blue-600 text-white rounded-xl shadow-md shadow-blue-200 text-xs font-bold hover:bg-blue-700 transition-colors w-full sm:w-auto">Lunasi Denda</button>` : '';
                        
                        html += `
                        <div class="bg-white border ${f.status_pembayaran === 'Lunas' ? 'border-gray-100' : 'border-red-200 shadow-red-50'} rounded-2xl p-5 shadow-sm hover:shadow-md transition-shadow flex flex-col h-full">
                            <div class="flex justify-between items-start mb-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl ${f.status_pembayaran === 'Lunas' ? 'bg-green-50 text-green-500' : 'bg-red-50 text-red-500'} flex items-center justify-center shrink-0">
                                        <span class="material-symbols-outlined">${f.status_pembayaran === 'Lunas' ? 'task_alt' : 'error'}</span>
                                    </div>
                                    <div>
                                        <div class="font-bold text-gray-800 text-sm truncate" title="${f.user_name}">${f.user_name}</div>
                                        <div class="text-xs text-gray-500 font-mono mt-0.5">${f.user_role === 'teacher' ? 'Guru - ' : 'Siswa - '}${f.user_class}</div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="bg-gray-50 rounded-xl p-3 border border-gray-100 mb-4 flex-1">
                                <p class="text-gray-400 font-bold uppercase tracking-wide text-[10px] mb-1">Buku Hilang</p>
                                <p class="text-gray-700 font-semibold text-sm line-clamp-2" title="${f.book_title}">${f.book_title}</p>
                            </div>
                            
                            <div class="flex items-end justify-between mt-auto">
                                <div>
                                    <p class="text-gray-400 font-bold uppercase tracking-wide text-[10px] mb-0.5">Nominal Denda</p>
                                    <p class="font-bold text-lg text-gray-800">Rp ${Number(f.jumlah_denda).toLocaleString('id-ID')}</p>
                                </div>
                                <div class="text-right">
                                    <div class="mb-2">${badge}</div>
                                    ${btn}
                                </div>
                            </div>
                        </div>
                        `;
                    });
                } else {
                    html = '<div class="col-span-full py-12 text-center text-gray-500 flex flex-col items-center"><span class="material-symbols-outlined text-4xl mb-3 text-gray-300">task</span><p>Belum ada data denda tercatat.</p></div>';
                }
                $('#finesListContainer').html(html);
            });
        }

        function payFine(id) {
            showConfirm('Pelunasan Denda', 'Tandai denda sebagai LUNAS? Pastikan siswa/guru sudah membayar secara tunai.', () => {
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
EOD;
$content = str_replace('function loadActiveLoans() {', $js_logic, $content);

// 6. Update routing Fines JS
$content = str_replace("if (page === 'dashboard') loadStats();", "if (page === 'dashboard') loadStats();\n                if (page === 'fines') loadFines();", $content);
$content = str_replace("'activity_logs': 'Log Aktivitas Sistem'", "'activity_logs': 'Log Aktivitas Sistem',\n                    'fines': 'Manajemen Denda & Buku Hilang'", $content);

file_put_contents($file, $content);
echo "Modification complete.";
