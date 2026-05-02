document.addEventListener('DOMContentLoaded', function() {
    checkSession();
    renderHistory();
});

// 1. CEK SESSION
function checkSession() {
    const userSession = JSON.parse(localStorage.getItem('userSession'));
    if (!userSession) { 
        // window.location.href = 'index.php'; // Legacy
        return;
    }
    
    document.getElementById('sidebarUserName').innerText = userSession.name || "Unit #01";
    document.getElementById('sidebarUserID').innerText = "ID: " + (userSession.id || "UNKNOWN");
}

// 2. DATA DUMMY HISTORY
// Di real app, ini diambil dari database.
// 2. DATA HISTORY
// Diambil dari localStorage agar terhubung dengan borrowbook.js
const historyData = JSON.parse(localStorage.getItem('borrowHistory')) || [];

// 3. RENDER HISTORY
function renderHistory() {
    const container = document.getElementById('historyList');
    const totalCount = document.getElementById('totalLogsCount');
    
    container.innerHTML = '';
    totalCount.innerText = historyData.length;

    if (historyData.length === 0) {
        container.innerHTML = `
            <div class="text-center py-20 text-slate-600 font-mono">
                <span class="material-symbols-outlined text-4xl mb-2 opacity-50">history_toggle_off</span>
                <p>LOGS_EMPTY // NO DATA FOUND</p>
            </div>
        `;
        return;
    }

    historyData.forEach((item, index) => {
        // Tentukan Warna Status
        let statusColor = "";
        let statusIcon = "";
        let borderColor = "";

        if (item.status === 'RETURNED') {
            statusColor = "text-emerald-400 bg-emerald-500/10 border-emerald-500/20";
            statusIcon = "check_circle";
            borderColor = "border-emerald-500/30"; // Border kiri untuk aksen
        } else {
            statusColor = "text-blue-400 bg-blue-500/10 border-blue-500/20";
            statusIcon = "pending";
            borderColor = "border-blue-500/30";
        }

        const rowHTML = `
        <div class="glass-panel p-4 rounded-xl flex flex-col sm:flex-row items-start sm:items-center gap-4 relative z-10 group hover:bg-white/5 transition-all border-l-4 ${borderColor}">
            
            <div class="w-12 h-12 rounded-lg bg-black/40 flex items-center justify-center flex-shrink-0 border border-white/10">
                <span class="material-symbols-outlined text-slate-400 group-hover:text-white transition-colors">history_edu</span>
            </div>

            <div class="flex-1 min-w-0">
                <div class="flex items-center gap-2 mb-1">
                    <h4 class="text-white font-bold truncate text-lg">${item.title}</h4>
                    <span class="text-[10px] text-slate-500 font-mono border border-slate-700 px-1 rounded bg-black/20">LOG #${1000 + index}</span>
                </div>
                <p class="text-sm text-slate-400 font-mono">AUTH: ${item.author}</p>
            </div>

            <div class="text-right hidden sm:block mr-4">
                <p class="text-xs text-slate-300 font-mono">${item.date}</p>
                <p class="text-[10px] text-slate-500 font-mono">${item.time} UTC+7</p>
            </div>

            <div class="px-3 py-1.5 rounded-lg border ${statusColor} flex items-center gap-2 self-start sm:self-center">
                <span class="material-symbols-outlined text-base animate-pulse">${statusIcon}</span>
                <span class="text-xs font-bold tracking-wider">${item.status}</span>
            </div>

        </div>
        `;
        container.innerHTML += rowHTML;
    });
}

// 4. SEARCH FUNCTION
document.getElementById('searchHistory').addEventListener('keyup', function(e) {
    const keyword = e.target.value.toLowerCase();
    const rows = document.querySelectorAll('#historyList > div');
    
    rows.forEach(row => {
        const title = row.querySelector('h4').innerText.toLowerCase();
        if (title.includes(keyword)) {
            row.style.display = 'flex';
        } else {
            row.style.display = 'none';
        }
    });
});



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