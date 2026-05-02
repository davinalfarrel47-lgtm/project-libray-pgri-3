document.addEventListener('DOMContentLoaded', () => {
    // 1. Inisialisasi Database Awal
    if (!localStorage.getItem('libraryUsers')) {
        const defaultUsers = [
            { id: "LIB-002", name: "Vinz User", pass: "vinz1212", role: "student" }
        ];
        localStorage.setItem('libraryUsers', JSON.stringify(defaultUsers));
        console.log("System: Database initialized.");
    }

    // Ambil referensi elemen dari kedua halaman
    const loginForm = document.getElementById('loginForm');
    const registerForm = document.getElementById('registerForm');

    // ==========================================
    // LOGIKA HALAMAN LOGIN
    // ==========================================
    if (loginForm) {
        // Bersihkan sesi lama saat masuk ke halaman login
        localStorage.removeItem('adminSession');
        localStorage.removeItem('userSession');

        loginForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const usernameInput = document.getElementById('usernameInput').value.trim().toLowerCase();
            const passwordInput = document.getElementById('passwordInput').value.trim();

            // A. Cek Admin
            if (usernameInput === 'admin123' && passwordInput === 'admin1212') {
                localStorage.setItem('adminSession', JSON.stringify({ name: 'Admin', role: 'admin' }));
                startLoadingAndRedirect(loginForm, 'admin.html');
                return;
            }

            // B. Cek User dari 'libraryUsers'
            const db = JSON.parse(localStorage.getItem('libraryUsers')) || [];
            const foundUser = db.find(user => {
                const dbId = String(user.id || user.username || '').trim().toLowerCase();
                const dbPass = String(user.pass || user.password || '').trim();
                return dbId === usernameInput && dbPass === passwordInput;
            });

            if (foundUser) {
                localStorage.setItem('userSession', JSON.stringify(foundUser));
                startLoadingAndRedirect(loginForm, 'dbperpus.html');
            } else {
                showError("ID atau Password Salah!");
            }
        });
    }

    // ==========================================
    // LOGIKA HALAMAN REGISTER
    // ==========================================
    if (registerForm) {
        const modal = document.getElementById('confirmModal');
        const createBtn = document.getElementById('createBtn');
        let tempData = {};

        registerForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const id = document.getElementById('regID').value.trim();
            const pass = document.getElementById('regPass').value.trim();
            
            // Cek duplikat di database yang sama
            const db = JSON.parse(localStorage.getItem('libraryUsers')) || [];
            if (db.find(user => user.id.toLowerCase() === id.toLowerCase())) {
                alert("ID sudah terdaftar!");
                return;
            }

            tempData = {
                id: id,
                pass: pass,
                name: document.getElementById('regName').value,
                email: document.getElementById('regEmail').value,
                role: "student",
                joinDate: new Date().toLocaleDateString()
            };

            if(modal) modal.classList.remove('hidden');
        });

        if (createBtn) {
            createBtn.addEventListener('click', () => {
                let db = JSON.parse(localStorage.getItem('libraryUsers')) || [];
                db.push(tempData);
                localStorage.setItem('libraryUsers', JSON.stringify(db));
                
                alert("Registrasi Berhasil!");
                window.location.href = 'perpus.html';
            });
        }
    }
});

// --- FUNGSI GLOBAL ---

function startLoadingAndRedirect(form, url) {
    const btn = form.querySelector('button[type="submit"]');
    if (btn) btn.innerHTML = `⌛ INITIALIZING...`;
    setTimeout(() => { window.location.href = url; }, 1000);
}

function showError(msg) {
    const errorText = document.getElementById('errorText');
    const errorBox = document.getElementById('errorMessage');
    if (errorText) errorText.innerText = msg;
    if (errorBox) errorBox.classList.remove('hidden');
}

function togglePassword() {
    const passInput = document.getElementById('passwordInput') || document.getElementById('regPass');
    if (passInput) {
        passInput.type = (passInput.type === 'password') ? 'text' : 'password';
    }
}