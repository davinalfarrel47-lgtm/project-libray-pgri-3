document.addEventListener('DOMContentLoaded', function() {
    // checkSession();
    updateDashboardStats();
    loadCatalogPreview();
});

// 1. CEK SESSION
function checkSession() {
    const userSession = JSON.parse(localStorage.getItem('userSession'));
    if (!userSession) {
        // window.location.href = 'index.php'; 
        return;
    }
    // Update Sidebar Info
    document.getElementById('sidebarUserName').innerText = userSession.name || "Unit #01";
    document.getElementById('sidebarUserID').innerText = "ID: " + (userSession.id || "UNKNOWN");
}

// 2. UPDATE STATISTIK (ANGKA)
function updateDashboardStats() {
    // Ambil data buku yang dipinjam user ini
    const myLoans = JSON.parse(localStorage.getItem('myLoans')) || [];
    
    // Update angka di kartu
    document.getElementById('statBorrowed').innerText = myLoans.length;
    
    // Simulasi "Due Soon" (Buku yang harus dikembalikan)
    // Di real app, ini hitung selisih tanggal. Disini kita random aja atau 0 jika kosong.
    const dueCount = myLoans.length > 0 ? Math.floor(Math.random() * myLoans.length) : 0;
    document.getElementById('statDue').innerText = dueCount;
}

// 3. LOAD CATALOG PREVIEW (Hanya tampilkan 4 buku pertama)
function loadCatalogPreview() {
    // Data dummy buku (Sama seperti catalog.js tapi kita ambil 4 saja)
    const books = [
        { title: "Garga", author: "Liya", category: "Technology" },
        { title: "Wagdh", author: "Dhwjbdh", category: "Technology" },
        { title: "Solo Leveling", author: "Chugong", category: "Science" },
        { title: "Omniscient Reader", author: "Sing Shong", category: "Fiction" }
    ];

    const container = document.getElementById('catalogContainer');
    container.innerHTML = '';

    // Loop 4 buku saja
    books.forEach((book) => {
        // Desain Kartu Versi AI (Dark/Glass)
        const cardHTML = `
        <div class="glass-panel rounded-2xl overflow-hidden hover:-translate-y-2 transition-transform duration-300 border border-white/5 group">
            <div class="h-48 bg-black/50 relative flex items-center justify-center overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-t from-[#0f172a] to-transparent z-10"></div>
                
                <div class="w-full h-full bg-slate-800 flex items-center justify-center text-slate-600 group-hover:scale-105 transition-transform duration-500">
                     <span class="material-symbols-outlined text-4xl">broken_image</span>
                     <span class="ml-2 font-mono text-xs">NO_COVER_DATA</span>
                </div>
                
                <div class="absolute top-3 right-3 z-20 px-2 py-1 bg-cyan-500/20 border border-cyan-500/30 backdrop-blur-md rounded text-[10px] font-bold text-cyan-300 uppercase tracking-wider">
                    ${book.category}
                </div>
            </div>
            
            <div class="p-5">
                <h3 class="text-lg font-bold text-white truncate group-hover:text-cyan-400 transition-colors">${book.title}</h3>
                <p class="text-sm text-slate-400 font-mono mb-4">${book.author}</p>
                
                <a href="catalog.php" class="block w-full py-2 rounded-lg bg-white/5 border border-white/10 hover:bg-cyan-500 hover:text-white hover:border-cyan-500 text-center text-xs font-bold transition-all shadow-lg hover:shadow-cyan-500/20">
                    ACCESS DETAILS
                </a>
            </div>
        </div>
        `;
        container.innerHTML += cardHTML;
    });
}

// 4. LOGOUT FUNCTION
// 4. LOGOUT FUNCTION
function logout() {
    if (confirm("SYSTEM ALERT: \nAre you sure you want to terminate this session?")) {
        window.location.href = 'logout.php';
    }
}
