<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../../index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peminjaman Saya - Perpustakaan</title>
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
        <!-- Header -->
        <header
            class="bg-white border-b border-gray-200 px-4 sm:px-8 py-4 sm:py-5 flex items-center justify-between shrink-0 sticky top-0 z-30">
            <div>
                <h2 class="text-2xl font-bold text-gray-800 tracking-tight">Peminjaman Saya</h2>
                <p class="text-xs text-gray-500 mt-1">Buku yang sedang Anda pinjam atau ajukan</p>
            </div>
            <div class="flex items-center gap-3 bg-blue-50 px-4 py-2 rounded-xl border border-blue-100 shadow-sm">
                <span class="material-symbols-outlined text-blue-600">book</span>
                <div>
                    <p class="text-[10px] text-blue-500 font-bold uppercase tracking-wider">Aktif</p>
                    <p class="text-lg font-bold text-blue-700 leading-none" id="loanCount">0</p>
                </div>
            </div>
        </header>

        <div class="flex-1 overflow-y-auto p-4 sm:p-8 custom-scrollbar">
            <!-- Empty State -->
            <div id="emptyState" class="hidden flex-col items-center justify-center py-20 text-center">
                <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mb-6 text-gray-400">
                    <span class="material-symbols-outlined text-5xl">layers_clear</span>
                </div>
                <h3 class="text-xl font-bold text-gray-800">Tidak Ada Peminjaman Aktif</h3>
                <p class="text-gray-500 mb-8 text-sm max-w-md mx-auto mt-2">Anda tidak sedang meminjam buku apapun saat
                    ini.</p>
                <a href="catalog.php"
                    class="px-6 py-3 bg-blue-600 text-white rounded-xl font-bold hover:bg-blue-700 transition-all shadow-lg shadow-blue-200 flex items-center gap-2">
                    <span class="material-symbols-outlined">search</span> Jelajahi Katalog
                </a>
            </div>

            <!-- Loan Cards Container -->
            <div id="loansContainer" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4 sm:gap-6 pb-10">
            </div>
        </div>
    </main>

    <!-- Confirm Modal -->
    <div id="actionModal" class="fixed inset-0 z-50 hidden items-center justify-center p-4">
        <div class="absolute inset-0 bg-black/40 backdrop-blur-sm" onclick="closeActionModal()"></div>
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-sm p-6 relative z-10 animate-popup text-center">
            <div id="modalIcon"
                class="w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4 bg-gray-100 text-gray-600">
                <span class="material-symbols-outlined text-3xl">help</span>
            </div>
            <h3 id="modalTitle" class="text-xl font-bold text-gray-800 mb-2">Konfirmasi</h3>
            <p id="modalMessage" class="text-gray-500 text-sm mb-6">Apakah Anda yakin?</p>

            <div class="flex gap-3">
                <button onclick="closeActionModal()"
                    class="flex-1 py-2.5 bg-gray-100 text-gray-700 font-bold rounded-xl hover:bg-gray-200 transition-colors">Batal</button>
                <button id="modalConfirmBtn" onclick="executeAction()"
                    class="flex-1 py-2.5 bg-blue-600 text-white font-bold rounded-xl hover:bg-blue-700 shadow-md transition-colors">Ya</button>
            </div>
        </div>
    </div>

    <!-- Feedback Modal -->
    <div id="feedbackModal" class="fixed inset-0 z-[60] hidden items-center justify-center p-4">
        <div class="absolute inset-0 bg-black/40 backdrop-blur-sm"></div>
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-sm p-6 relative z-10 animate-popup text-center">
            <div id="feedbackIcon"
                class="w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4 bg-green-100 text-green-600">
            </div>
            <h3 id="feedbackTitle" class="text-xl font-bold text-gray-800 mb-2"></h3>
            <p id="feedbackMessage" class="text-gray-500 text-sm mb-6"></p>
            <button onclick="closeFeedbackModal()"
                class="w-full py-2.5 bg-gray-100 text-gray-800 font-bold rounded-xl hover:bg-gray-200 transition-colors">Tutup</button>
        </div>
    </div>

    <script>
        let currentAction = null;
        let currentLoanId = null;

        document.addEventListener('DOMContentLoaded', loadLoans);

        function loadLoans() {
            fetch('../../../backend/api/api_user.php?action=get_my_loans&t=' + new Date().getTime())
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        renderLoans(data.loans);
                    }
                });
        }

        function renderLoans(loans) {
            const container = document.getElementById('loansContainer');
            const emptyState = document.getElementById('emptyState');
            const loanCount = document.getElementById('loanCount');

            loanCount.innerText = loans.length;

            if (loans.length === 0) {
                container.innerHTML = '';
                emptyState.classList.remove('hidden');
                emptyState.classList.add('flex');
                return;
            }

            emptyState.classList.add('hidden');
            emptyState.classList.remove('flex');

            container.innerHTML = loans.map(loan => {
                const isPending = loan.status === 'pending';
                const isPendingReturn = loan.status === 'pending_return';
                const isBorrowed = loan.status === 'borrowed';
                const isHilang = (loan.status && loan.status.toLowerCase() === 'hilang') || loan.status_pembayaran === 'Belum Lunas' || loan.status_pembayaran === 'Menunggu Konfirmasi';

                // Status Styles
                let statusClass, statusIcon, statusText, cardBorderClass;

                if (isPending) {
                    statusClass = 'bg-amber-50 text-amber-600 border-amber-200';
                    statusIcon = 'hourglass_top';
                    statusText = 'Menunggu Persetujuan';
                    cardBorderClass = 'border-amber-500';
                } else if (isPendingReturn) {
                    statusClass = 'bg-amber-50 text-amber-600 border-amber-200';
                    statusIcon = 'schedule_send';
                    statusText = 'Menunggu Konfirmasi';
                    cardBorderClass = 'border-amber-500';
                } else if (isHilang) {
                    statusClass = 'bg-red-50 text-red-600 border-red-200';
                    statusIcon = 'report';
                    statusText = 'Dilaporkan Hilang';
                    cardBorderClass = 'border-red-500';
                } else {
                    statusClass = 'bg-emerald-50 text-emerald-600 border-emerald-200';
                    statusIcon = 'check_circle';
                    statusText = 'Dipinjam';
                    cardBorderClass = 'border-emerald-500';
                }

                const coverPath = (loan.cover_image && (loan.cover_image.startsWith('http') || loan.cover_image.startsWith('https')))
                    ? loan.cover_image
                    : (loan.cover_image ? '../../assets/uploads/covers/' + loan.cover_image : '../../assets/default_book.png');

                // Determine action button
                let actionButton = '';
                if (isPending) {
                    actionButton = `
                        <button onclick="showCancelModal(${loan.id}, '${loan.title.replace(/'/g, "\\'")}')" class="w-full py-2.5 rounded-lg bg-red-50 text-red-600 border border-red-100 hover:bg-red-100 hover:border-red-200 transition-all text-xs font-bold flex items-center justify-center gap-2">
                            <span class="material-symbols-outlined text-base">close</span> Batalkan Request
                        </button>
                    `;
                } else if (isPendingReturn) {
                    actionButton = `
                        <div class="flex flex-col gap-2">
                             <div class="w-full py-2.5 rounded-lg bg-amber-50 text-amber-700 border border-amber-200 text-xs font-bold flex items-center justify-center gap-2">
                                <span class="material-symbols-outlined text-base animate-pulse">schedule</span> Menunggu Konfirmasi Admin
                            </div>
                            <button onclick="showCancelReturnModal(${loan.id}, '${loan.title.replace(/'/g, "\\'")}')" class="w-full py-2 text-red-500 font-bold hover:text-red-700 hover:bg-red-50 rounded-lg transition-all text-xs flex items-center justify-center gap-1">
                                Batalkan Pengajuan
                            </button>
                        </div>
                    `;
                } else if (isHilang) {
                    const dendaAmount = parseFloat(loan.jumlah_denda) || 0;
                    const payStatus = loan.status_pembayaran || '';

                    if (payStatus === 'Menunggu Konfirmasi') {
                        // Student confirmed payment, waiting for admin
                        actionButton = `
                            <div class="w-full py-2.5 rounded-lg bg-amber-50 text-amber-700 border border-amber-200 text-xs font-bold flex items-center justify-center gap-2">
                                <span class="material-symbols-outlined text-base animate-pulse">schedule</span> Menunggu Konfirmasi Admin
                            </div>
                        `;
                    } else if (dendaAmount > 0 && payStatus === 'Belum Lunas') {
                        // Admin has set the fine, student can confirm payment
                        actionButton = `
                            <button onclick="showPayFineModal(${loan.id}, '${loan.title.replace(/'/g, "\\'")}'  , ${dendaAmount})" class="w-full py-2.5 rounded-lg bg-green-600 text-white font-bold hover:bg-green-700 shadow-md shadow-green-200 transition-all text-xs flex items-center justify-center gap-2">
                                <span class="material-symbols-outlined text-base">payments</span> Konfirmasi Bayar Denda
                            </button>
                        `;
                    } else {
                        // Admin hasn't set fine yet
                        actionButton = `
                            <div class="w-full py-2.5 rounded-lg bg-gray-100 text-gray-500 border border-gray-200 text-xs font-bold flex items-center justify-center gap-2">
                                <span class="material-symbols-outlined text-base">hourglass_top</span> Menunggu Penetapan Denda
                            </div>
                        `;
                    }
                } else {
                    actionButton = `
                        <div class="flex flex-col gap-2 w-full">
                            <button onclick="showReturnModal(${loan.id}, '${loan.title.replace(/'/g, "\\'")}')" class="w-full py-2.5 rounded-lg bg-blue-600 text-white font-bold hover:bg-blue-700 shadow-md shadow-blue-200 transition-all text-xs flex items-center justify-center gap-2">
                                <span class="material-symbols-outlined text-base">assignment_return</span> Kembalikan Buku
                            </button>
                            <button onclick="showLostBookModal(${loan.id}, '${loan.title.replace(/'/g, "\\'")}')" class="w-full py-2 rounded-lg bg-red-50 text-red-600 border border-red-100 hover:bg-red-100 transition-all text-xs font-bold flex items-center justify-center gap-2">
                                <span class="material-symbols-outlined text-base">report</span> Lapor Buku Hilang
                            </button>
                        </div>
                    `;
                }

                let dendaBadge = '';
                if (isHilang) {
                    const dendaAmount = parseFloat(loan.jumlah_denda) || 0;
                    if (dendaAmount > 0) {
                        dendaBadge = `<div class="absolute top-2 right-2 bg-red-100 text-red-700 font-bold px-3 py-1 rounded-full text-[10px] border border-red-200 shadow-sm z-10">Denda: Rp ${Number(loan.jumlah_denda).toLocaleString('id-ID')}</div>`;
                    } else {
                        dendaBadge = `<div class="absolute top-2 right-2 bg-orange-100 text-orange-700 font-bold px-2 py-1 rounded-full text-[10px] border border-orange-200 shadow-sm z-10">Denda Belum Ditetapkan</div>`;
                    }
                }

                return `
                <div class="relative bg-white rounded-xl border border-gray-200 hover:shadow-lg transition-all duration-300 overflow-hidden flex flex-col group border-l-4 ${cardBorderClass}">
                    ${dendaBadge}
                    <div class="p-5 flex gap-4 mt-2">
                        <div class="w-20 h-28 bg-gray-200 rounded-lg overflow-hidden shadow-sm flex-shrink-0 border border-gray-100">
                             <img src="${coverPath}" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500" onerror="this.src='../../assets/default_book.png'">
                        </div>
                        <div class="flex-1 min-w-0 flex flex-col justify-between pt-1">
                            <div>
                                <h3 class="font-bold text-gray-800 text-sm md:text-base leading-tight mb-1 line-clamp-2" title="${loan.title}">${loan.title}</h3>
                                
                            </div>
                            <span class="inline-flex items-center gap-1 px-2 py-1 ${statusClass} text-[10px] font-bold uppercase tracking-wide rounded-md border w-fit">
                                <span class="material-symbols-outlined text-[14px] ${isPending || isPendingReturn ? 'animate-pulse' : ''}">${statusIcon}</span>
                                ${statusText}
                            </span>
                        </div>
                    </div>

                    <div class="px-5 py-3 bg-gray-50/50 border-t border-b border-gray-100 text-xs space-y-2">
                        <div class="flex justify-between items-center">
                            <span class="text-gray-400 font-medium">Tanggal Pinjam</span>
                            <span class="font-bold text-gray-700">${loan.borrow_date}</span>
                        </div>
                        ${!isPending ? `
                        <div class="flex justify-between items-center">
                            <span class="text-gray-400 font-medium">Batas Kembali</span>
                            <span class="font-bold text-red-500">${loan.return_date || '-'}</span>
                        </div>
                        ` : ''}
                    </div>

                    <div class="p-4 mt-auto">
                        ${actionButton}
                    </div>
                </div>
                `;
            }).join('');
        }

        function showCancelModal(loanId, title) {
            currentAction = 'cancel';
            currentLoanId = loanId;
            const icon = document.getElementById('modalIcon');
            icon.className = "w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4 bg-red-100 text-red-600";
            icon.innerHTML = '<span class="material-symbols-outlined text-3xl">close</span>';

            document.getElementById('modalTitle').innerText = 'Batalkan Request?';
            document.getElementById('modalMessage').innerText = `Yakin ingin membatalkan peminjaman buku "${title}"?`;

            const btn = document.getElementById('modalConfirmBtn');
            btn.className = 'flex-1 py-2.5 bg-red-600 text-white font-bold rounded-xl hover:bg-red-700 shadow-md transition-colors';
            btn.innerText = "Batalkan";

            openActionModal();
        }

        function showCancelReturnModal(loanId, title) {
            currentAction = 'cancel_return';
            currentLoanId = loanId;
            const icon = document.getElementById('modalIcon');
            icon.className = "w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4 bg-amber-100 text-amber-600";
            icon.innerHTML = '<span class="material-symbols-outlined text-3xl">undo</span>';

            document.getElementById('modalTitle').innerText = 'Batalkan Pengembalian?';
            document.getElementById('modalMessage').innerText = `Status buku "${title}" akan kembali menjadi "Dipinjam".`;

            const btn = document.getElementById('modalConfirmBtn');
            btn.className = 'flex-1 py-2.5 bg-amber-600 text-white font-bold rounded-xl hover:bg-amber-700 shadow-md transition-colors';
            btn.innerText = "Ya, Batalkan";

            openActionModal();
        }

        function showReturnModal(loanId, title) {
            currentAction = 'return';
            currentLoanId = loanId;
            const icon = document.getElementById('modalIcon');
            icon.className = "w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4 bg-blue-100 text-blue-600";
            icon.innerHTML = '<span class="material-symbols-outlined text-3xl">assignment_return</span>';

            document.getElementById('modalTitle').innerText = 'Ajukan Pengembalian?';
            document.getElementById('modalMessage').innerText = `Buku "${title}" akan ditandai "Menunggu Konfirmasi" sampai Admin memverifikasi fisik buku.`;

            const btn = document.getElementById('modalConfirmBtn');
            btn.className = 'flex-1 py-2.5 bg-blue-600 text-white font-bold rounded-xl hover:bg-blue-700 shadow-md transition-colors';
            btn.innerText = "Ajukan";

            openActionModal();
        }

        function openActionModal() {
            document.getElementById('actionModal').classList.remove('hidden');
            document.getElementById('actionModal').classList.add('flex');
        }

        function closeActionModal() {
            document.getElementById('actionModal').classList.add('hidden');
            document.getElementById('actionModal').classList.remove('flex');
            currentAction = null;
            currentLoanId = null;
        }

        function showFeedback(success, msg) {
            const modal = document.getElementById('feedbackModal');
            const icon = document.getElementById('feedbackIcon');
            const title = document.getElementById('feedbackTitle');
            const message = document.getElementById('feedbackMessage');

            if (success) {
                icon.className = "w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4 bg-green-100 text-green-600 shadow-sm";
                icon.innerHTML = '<span class="material-symbols-outlined text-3xl">check_circle</span>';
                title.innerText = "Berhasil!";
            } else {
                icon.className = "w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4 bg-red-100 text-red-600 shadow-sm";
                icon.innerHTML = '<span class="material-symbols-outlined text-3xl">error</span>';
                title.innerText = "Gagal";
            }
            message.innerText = msg;

            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeFeedbackModal() {
            document.getElementById('feedbackModal').classList.add('hidden');
            document.getElementById('feedbackModal').classList.remove('flex');
            loadLoans(); // Refresh grid
        }

            function showLostBookModal(loanId, title) {
                currentAction = 'report_lost';
                currentLoanId = loanId;
                const icon = document.getElementById('modalIcon');
                icon.className = "w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4 bg-red-100 text-red-600";
                icon.innerHTML = '<span class="material-symbols-outlined text-3xl">report</span>';

                document.getElementById('modalTitle').innerText = 'Lapor Buku Hilang?';
                document.getElementById('modalMessage').innerText = `Anda akan melaporkan buku "${title}" hilang. Admin perpustakaan akan menetapkan denda.`;

                const btn = document.getElementById('modalConfirmBtn');
                btn.className = 'flex-1 py-2.5 bg-red-600 text-white font-bold rounded-xl hover:bg-red-700 shadow-md transition-colors';
                btn.innerText = "Laporkan";

                // change the cancel button text
                const cancelBtn = btn.previousElementSibling;
                if(cancelBtn) {
                    cancelBtn.innerText = "Tidak";
                }

                openActionModal();
            }

            function showPayFineModal(loanId, title, amount) {
                currentAction = 'confirm_payment';
                currentLoanId = loanId;
                const icon = document.getElementById('modalIcon');
                icon.className = "w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4 bg-green-100 text-green-600";
                icon.innerHTML = '<span class="material-symbols-outlined text-3xl">payments</span>';

                document.getElementById('modalTitle').innerText = 'Konfirmasi Pembayaran Denda?';
                document.getElementById('modalMessage').innerText = `Anda mengonfirmasi sudah membayar denda sebesar Rp ${Number(amount).toLocaleString('id-ID')} ke perpustakaan untuk buku "${title}".`;

                const btn = document.getElementById('modalConfirmBtn');
                btn.className = 'flex-1 py-2.5 bg-green-600 text-white font-bold rounded-xl hover:bg-green-700 shadow-md transition-colors';
                btn.innerText = "Ya, Sudah Bayar";

                const cancelBtn = btn.previousElementSibling;
                if (cancelBtn) {
                    cancelBtn.innerText = "Batal";
                }

                openActionModal();
            }

            function executeAction() {
                if (!currentAction || !currentLoanId) return;

                let actionEndpoint = 'return_book';
                let successMsg = 'Pengembalian buku berhasil diproses.';

                if (currentAction === 'cancel') {
                    actionEndpoint = 'cancel_loan';
                    successMsg = 'Permintaan peminjaman berhasil dibatalkan.';
                } else if (currentAction === 'cancel_return') {
                    actionEndpoint = 'cancel_return';
                    successMsg = 'Pengajuan pengembalian dibatalkan.';
                } else if (currentAction === 'report_lost') {
                    actionEndpoint = 'report_lost_student';
                    successMsg = 'Buku berhasil dilaporkan hilang. Admin akan menetapkan denda.';
                } else if (currentAction === 'confirm_payment') {
                    actionEndpoint = 'student_confirm_payment';
                    successMsg = 'Konfirmasi pembayaran dikirim. Menunggu verifikasi admin.';
                }

            fetch('../../../backend/api/api_user.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `action=${actionEndpoint}&loan_id=${currentLoanId}`
            })
                .then(res => res.json())
                .then(data => {
                    closeActionModal();
                    showFeedback(data.success, data.success ? successMsg : data.message);
                })
                .catch(err => {
                    closeActionModal();
                    showFeedback(false, 'Terjadi kesalahan jaringan.');
                });
        }
    </script>
    <?php include '../../components/logout_modal.php'; ?>
</body>

</html>