document.addEventListener('DOMContentLoaded', function() {
    checkSession();
    loadBorrowedBooks();
});

// 1. CEK SESI USER
function checkSession() {
    const userSession = JSON.parse(localStorage.getItem('userSession'));
    if (!userSession) {
        // window.location.href = 'index.php'; // Handled by PHP
        return;
    }
    document.getElementById('sidebarUserName').innerText = userSession.name || "Unit #01";
    document.getElementById('sidebarUserID').innerText = "ID: " + (userSession.id || "UNKNOWN");
}

// 2. LOAD BUKU DIPINJAM
function loadBorrowedBooks() {
    const myLoans = JSON.parse(localStorage.getItem('myLoans')) || [];
    const container = document.getElementById('borrowContainer');
    const emptyState = document.getElementById('emptyState');
    const totalEl = document.getElementById('totalBorrowed');

    // Update Counter
    if(totalEl) totalEl.innerText = myLoans.length;

    // Cek Kosong
    if (myLoans.length === 0) {
        container.innerHTML = '';
        container.classList.add('hidden');
        emptyState.classList.remove('hidden');
        emptyState.classList.add('flex');
        return;
    }

    // Jika Ada Data
    emptyState.classList.add('hidden');
    emptyState.classList.remove('flex');
    container.classList.remove('hidden');
    container.innerHTML = '';

    myLoans.forEach((book, index) => {
        // Fallback gambar jika tidak ada di data loan
        const coverImg = 'https://placehold.co/400x600/1e293b/475569?text=Cover+Image'; 
        
        const cardHTML = `
        <div class="glass-panel p-4 rounded-2xl flex flex-col relative group border border-white/5 hover:border-purple-500/50 transition-all duration-300">
            <div class="flex gap-4">
                <div class="w-20 h-28 flex-shrink-0 rounded-lg overflow-hidden bg-black/50 border border-white/10">
                   <div class="w-full h-full bg-slate-800 flex items-center justify-center text-xs text-slate-600">
                        <span class="material-symbols-outlined">book</span>
                   </div>
                </div>
                
                <div class="flex-1 min-w-0">
                    <h3 class="font-bold text-white text-lg truncate leading-tight mb-1">${book.title}</h3>
                    <p class="text-slate-400 text-xs font-mono mb-2">${book.author}</p>
                    
                    <div class="bg-white/5 inline-block px-2 py-1 rounded text-[10px] text-cyan-400 border border-white/5 font-mono">
                        BORROWED: ${book.borrowDate}
                    </div>
                </div>
            </div>

            <button onclick="confirmReturn(${index})" class="mt-4 w-full py-2 rounded-xl bg-red-500/10 text-red-400 border border-red-500/20 hover:bg-red-500 hover:text-white hover:shadow-[0_0_15px_rgba(239,68,68,0.4)] transition-all text-xs font-bold uppercase tracking-wider flex items-center justify-center gap-2 group">
                <span class="material-symbols-outlined text-sm">keyboard_return</span>
                RETURN ASSET
            </button>
        </div>
        `;
        container.innerHTML += cardHTML;
    });
}

// 3. LOGIKA RETURN DENGAN MODAL AI
let pendingReturnIndex = null;

function confirmReturn(index) {
    pendingReturnIndex = index;
    const myLoans = JSON.parse(localStorage.getItem('myLoans')) || [];
    const bookName = myLoans[index].title;

    // Tampilkan Modal Custom
    const modal = document.getElementById('aiConfirmModal');
    const overlay = document.getElementById('aiConfirmOverlay');
    const box = document.getElementById('aiConfirmBox');
    
    // Set text
    document.getElementById('aiConfirmTitle').innerText = "RETURN ASSET?";
    document.getElementById('aiConfirmMessage').innerText = `Initialize return protocol for "${bookName}"? Item will be removed from your database.`;

    // Animasi Buka
    modal.classList.remove('hidden');
    setTimeout(() => {
        overlay.classList.remove('opacity-0');
        box.classList.remove('opacity-0', 'scale-95');
        box.classList.add('scale-100');
    }, 10);
}

// Eksekusi jika tombol YES ditekan
// Eksekusi jika tombol YES ditekan
document.getElementById('aiConfirmYesBtn').addEventListener('click', function() {
    if (pendingReturnIndex !== null) {
        let myLoans = JSON.parse(localStorage.getItem('myLoans')) || [];
        
        // 1. Simpan ke History sebelum dihapus
        const bookToReturn = myLoans[pendingReturnIndex];
        if (bookToReturn) {
            const historyLog = JSON.parse(localStorage.getItem('borrowHistory')) || [];
            
            const now = new Date();
            const dateStr = now.toISOString().split('T')[0];
            const timeStr = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });

            // Tambah log baru ke awal array
            historyLog.unshift({
                title: bookToReturn.title,
                author: bookToReturn.author,
                date: dateStr,
                time: timeStr,
                status: "RETURNED"
            });
            
            localStorage.setItem('borrowHistory', JSON.stringify(historyLog));
        }

        // 2. Hapus buku
        myLoans.splice(pendingReturnIndex, 1);
        localStorage.setItem('myLoans', JSON.stringify(myLoans));
        
        // Refresh tampilan
        loadBorrowedBooks();
        closeReturnModal();
    }
});

function closeReturnModal() {
    const modal = document.getElementById('aiConfirmModal');
    const overlay = document.getElementById('aiConfirmOverlay');
    const box = document.getElementById('aiConfirmBox');

    overlay.classList.add('opacity-0');
    box.classList.remove('scale-100');
    box.classList.add('opacity-0', 'scale-95');

    setTimeout(() => {
        modal.classList.add('hidden');
        pendingReturnIndex = null;
    }, 300);
}

 // 4. LOGOUT (Di-handle di bawah)

// --- FUNGSI LOGOUT ---
function logout() {
    // 1. Tampilkan konfirmasi (Opsional, agar tidak terpencet tidak sengaja)
    // Menggunakan confirm bawaan browser agar simpel, atau bisa dihapus if-nya jika ingin langsung logout.
    if (confirm("SYSTEM ALERT: \nAre you sure you want to terminate this session?")) {
        
        // 2. Hapus data sesi user dari LocalStorage
        localStorage.removeItem('userSession');

        // 3. (Opsional) Hapus history navigasi agar tidak bisa di-back
        window.history.replaceState(null, null, 'index.php');

        // 4. Lempar kembali ke halaman Login
        window.location.href = 'logout.php';
    }
}