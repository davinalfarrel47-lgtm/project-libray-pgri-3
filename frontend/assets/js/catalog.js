// DATA DUMMY (Database Buku)
const libraryDatabase = [
    { id: 1, title: "Garga", author: "Liya", category: "Technology", cover: null },
    { id: 2, title: "Wagdh", author: "Dhwjbdh", category: "Technology", cover: null },
    { id: 3, title: "Solo Leveling", author: "Chugong", category: "Fiction", cover: null },
    { id: 4, title: "Lookism", author: "Park Tae-joon", category: "Fiction", cover: null },
    { id: 5, title: "Quantum Physics", author: "Einstein", category: "Science", cover: null },
    { id: 6, title: "Clean Code", author: "Robert C. Martin", category: "Technology", cover: null },
];

let currentFilter = 'All';
let selectedBookId = null;

document.addEventListener('DOMContentLoaded', function() {
    checkSession();
    renderBooks(libraryDatabase);

    // Search Listener
    document.getElementById('searchInput').addEventListener('keyup', function(e) {
        const keyword = e.target.value.toLowerCase();
        const filtered = libraryDatabase.filter(book => 
            book.title.toLowerCase().includes(keyword) || 
            book.author.toLowerCase().includes(keyword)
        );
        renderBooks(filtered);
    });
});

function checkSession() {
    const userSession = JSON.parse(localStorage.getItem('userSession'));
    if (!userSession) window.location.href = 'index.html';
    
    document.getElementById('sidebarUserName').innerText = userSession.name || "Unit #01";
    document.getElementById('sidebarUserID').innerText = "ID: " + (userSession.id || "UNKNOWN");
}

function renderBooks(books) {
    const container = document.getElementById('catalogGrid');
    container.innerHTML = '';

    if(books.length === 0) {
        container.innerHTML = `
            <div class="col-span-full flex flex-col items-center justify-center py-20 text-slate-500">
                <span class="material-symbols-outlined text-4xl mb-2">search_off</span>
                <p class="font-mono text-sm">NO DATA FOUND</p>
            </div>
        `;
        return;
    }

    books.forEach(book => {
        const cardHTML = `
        <div class="glass-panel rounded-2xl overflow-hidden hover:-translate-y-2 transition-transform duration-300 border border-white/5 group relative">
            
            <div class="h-56 bg-black/50 relative flex items-center justify-center overflow-hidden border-b border-white/5">
                <div class="absolute inset-0 bg-gradient-to-t from-[#0f172a] to-transparent z-10"></div>
                
                <div class="text-center group-hover:scale-105 transition-transform duration-500">
                    <span class="material-symbols-outlined text-5xl text-slate-700 group-hover:text-cyan-500/50 transition-colors">menu_book</span>
                    <p class="text-[10px] text-slate-600 font-mono mt-2">NO COVER IMAGE</p>
                </div>
                
                <div class="absolute top-3 right-3 z-20 px-2 py-1 bg-black/40 backdrop-blur-md border border-white/10 rounded text-[10px] font-bold text-slate-300 uppercase tracking-wider">
                    ${book.category}
                </div>
            </div>
            
            <div class="p-5">
                <h3 class="text-xl font-bold text-white truncate group-hover:text-cyan-400 transition-colors">${book.title}</h3>
                <p class="text-xs text-slate-400 font-mono uppercase mb-4 tracking-wide">AUTH: ${book.author}</p>
                
                <div class="flex gap-2 mt-4">
                    <button class="flex-1 py-2 rounded-lg bg-white/5 border border-white/10 hover:bg-white/10 text-[10px] font-bold text-slate-300 transition-all">
                        DETAILS
                    </button>
                    <button onclick="openBorrowModal(${book.id})" class="flex-1 py-2 rounded-lg bg-cyan-500/10 border border-cyan-500/30 text-cyan-400 hover:bg-cyan-500 hover:text-white text-[10px] font-bold transition-all shadow-lg shadow-cyan-500/10">
                        ACQUIRE
                    </button>
                </div>
            </div>
        </div>
        `;
        container.innerHTML += cardHTML;
    });
}

// Fitur Filter Kategori
function filterCategory(category, btnElement) {
    currentFilter = category;
    
    // Update tombol aktif
    document.querySelectorAll('.filter-chip').forEach(btn => btn.classList.remove('active'));
    btnElement.classList.add('active');

    // Filter data
    if (category === 'All') {
        renderBooks(libraryDatabase);
    } else {
        const filtered = libraryDatabase.filter(book => book.category === category);
        renderBooks(filtered);
    }
}

// --- MODAL & LOGIKA PEMINJAMAN ---

function openBorrowModal(id) {
    selectedBookId = id;
    const book = libraryDatabase.find(b => b.id === id);
    
    document.getElementById('borrowModalText').innerHTML = `Initiate download sequence for <span class="text-cyan-400 font-bold">"${book.title}"</span>? <br>This asset will be added to your database.`;
    
    const modal = document.getElementById('aiBorrowModal');
    const overlay = document.getElementById('aiModalOverlay');
    const box = document.getElementById('aiModalBox');

    modal.classList.remove('hidden');
    setTimeout(() => {
        overlay.classList.remove('opacity-0');
        box.classList.remove('opacity-0', 'scale-95');
        box.classList.add('scale-100');
    }, 10);
}

document.getElementById('confirmBorrowBtn').addEventListener('click', function() {
    if (selectedBookId) {
        const book = libraryDatabase.find(b => b.id === selectedBookId);
        
        // Simpan ke LocalStorage (Simulasi Database)
        let myLoans = JSON.parse(localStorage.getItem('myLoans')) || [];
        
        // Buat objek peminjaman baru
        const newLoan = {
            id: book.id,
            title: book.title,
            author: book.author,
            borrowDate: new Date().toISOString().split('T')[0], // Format YYYY-MM-DD
            status: 'Active'
        };

        myLoans.push(newLoan);
        localStorage.setItem('myLoans', JSON.stringify(myLoans));

        // Tutup Modal & Refresh (Opsional: Tampilkan notifikasi sukses)
        closeBorrowModal();
        // Redirect ke halaman peminjaman agar user lihat hasilnya
        window.location.href = 'borrowbook.html';
    }
});

function closeBorrowModal() {
    const modal = document.getElementById('aiBorrowModal');
    const overlay = document.getElementById('aiModalOverlay');
    const box = document.getElementById('aiModalBox');

    overlay.classList.add('opacity-0');
    box.classList.remove('scale-100');
    box.classList.add('opacity-0', 'scale-95');

    setTimeout(() => {
        modal.classList.add('hidden');
        selectedBookId = null;
    }, 300);
}

function logout() {
    localStorage.removeItem('userSession');
    window.location.href = 'index.html';
}

// --- FUNGSI LOGOUT ---
function logout() {
    // 1. Tampilkan konfirmasi (Opsional, agar tidak terpencet tidak sengaja)
    // Menggunakan confirm bawaan browser agar simpel, atau bisa dihapus if-nya jika ingin langsung logout.
    if (confirm("SYSTEM ALERT: \nAre you sure you want to terminate this session?")) {
        
        // 2. Hapus data sesi user dari LocalStorage
        localStorage.removeItem('userSession');

        // 3. (Opsional) Hapus history navigasi agar tidak bisa di-back
        window.history.replaceState(null, null, 'perpus.html');

        // 4. Lempar kembali ke halaman Login
        window.location.href = 'perpus.html';
    }
}