<?php
$file = "c:/xampp/htdocs/webperpusPGRI3/frontend/pages/admin/admin.php";
$content = file_get_contents($file);

// Find the loadFines function block and replace it
$start = strpos($content, 'function loadFines() {');
$end = strpos($content, 'function loadActiveLoans() {');

if ($start !== false && $end !== false) {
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
                            `<div class="flex flex-col gap-2 w-full mt-2">
                                <button onclick="editFine(${f.id_denda}, ${f.jumlah_denda})" class="px-4 py-2 bg-amber-500 text-white rounded-xl shadow-md shadow-amber-200 text-xs font-bold hover:bg-amber-600 transition-colors w-full">Set / Edit Jumlah Denda</button>
                                <button onclick="payFine(${f.id_denda})" class="px-4 py-2 bg-blue-600 text-white rounded-xl shadow-md shadow-blue-200 text-xs font-bold hover:bg-blue-700 transition-colors w-full">Tandai Lunas</button>
                            </div>` : '';
                        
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
                            
                            <div class="flex flex-col items-start mt-auto w-full">
                                <div class="w-full flex justify-between items-end mb-2">
                                    <div>
                                        <p class="text-gray-400 font-bold uppercase tracking-wide text-[10px] mb-0.5">Nominal Denda</p>
                                        <p class="font-bold text-lg text-gray-800">Rp ${Number(f.jumlah_denda).toLocaleString('id-ID')}</p>
                                    </div>
                                    <div>${badge}</div>
                                </div>
                                ${btn}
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

        function editFine(id, currentAmount) {
            showPrompt('Ubah Nominal Denda', 'Masukkan nominal denda baru (hanya angka):', currentAmount, (newAmount) => {
                if (newAmount === null) return;
                const amt = parseInt(newAmount);
                if (isNaN(amt) || amt < 0) {
                    showAlert('Error', 'Nominal harus berupa angka valid', 'error');
                    return;
                }
                $.post('../../../backend/api/api_admin.php', { action: 'update_fine_amount', denda_id: id, amount: amt }, (res) => {
                    if (res.success) {
                        showAlert('Berhasil', res.message, 'success');
                        loadFines();
                    } else {
                        showAlert('Gagal', res.message, 'error');
                    }
                }, 'json');
            });
        }

        function payFine(id) {
            showConfirm('Pelunasan Denda', 'Tandai denda sebagai LUNAS? Pastikan peminjam sudah membayar secara tunai sesuai nominal yang tertera.', () => {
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

        EOD;
    $content = substr_replace($content, $js_logic, $start, $end - $start);
    file_put_contents($file, $content);
    echo "Fines UI updated.";
} else {
    echo "Could not find loadFines block.";
}
