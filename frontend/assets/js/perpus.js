document.addEventListener('DOMContentLoaded', function() {
    
    // --- 1. SETUP AWAL ---
    
    // Inisialisasi Database Dummy jika kosong (untuk testing)
    if (!localStorage.getItem('libraryUsers')) {
        const defaultUsers = [
            { id: "LIB-002", name: "Vinz User", pass: "vinz1212", role: "student" }
        ];
        localStorage.setItem('libraryUsers', JSON.stringify(defaultUsers));
    }
    
    // Hapus sesi lama (Auto-Logout)
    localStorage.removeItem('adminSession');
    localStorage.removeItem('userSession');
    console.log("System Ready: Session cleared.");

    // --- 2. LOGIKA TOMBOL MATA (TOGGLE PASSWORD) ---
    const toggleBtn = document.getElementById('togglePassBtn');
    const passInput = document.getElementById('passwordInput');
    const eyeIcon = document.getElementById('eyeIcon');

    if (toggleBtn && passInput && eyeIcon) {
        toggleBtn.addEventListener('click', function() {
            if (passInput.type === 'password') {
                passInput.type = 'text';     // Jadi terlihat
                eyeIcon.innerText = 'visibility'; // Ubah ikon
            } else {
                passInput.type = 'password'; // Jadi titik-titik
                eyeIcon.innerText = 'visibility_off'; // Ubah ikon
            }
        });
    }
});

// --- 3. LOGIKA LOGIN UTAMA ---
document.getElementById('loginForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    // Ambil & Bersihkan Input (Trim spasi, Lowercase untuk user)
    const usernameInput = document.getElementById('usernameInput').value.trim().toLowerCase();
    const passwordInput = document.getElementById('passwordInput').value.trim();
    
    // Reset Error
    const errorBox = document.getElementById('errorMessage');
    if(errorBox) errorBox.classList.add('hidden');

    // Validasi Kosong
    if (!usernameInput || !passwordInput) {
        showError("Please enter Identity and Access Key.");
        return;
    }

    // A. Cek Login Admin
    if (usernameInput === 'admin123' && passwordInput === 'admin1212') {
        const adminData = { name: 'Administrator', role: 'admin', loginTime: new Date().toISOString() };
        localStorage.setItem('adminSession', JSON.stringify(adminData));
        startLoadingAndRedirect(this, 'admin.html');
        return;
    }

    // B. Cek Login User (Database)
    const rawData = localStorage.getItem('libraryUsers');
    const storedUsers = rawData ? JSON.parse(rawData) : [];

    const foundUser = storedUsers.find(user => {
        // Normalisasi data dari database agar pencarian akurat
        const dbId = String(user.id || user.username || '').trim().toLowerCase();
        const dbPass = String(user.pass || user.password || '').trim();
        
        // Bandingkan
        return dbId === usernameInput && dbPass === passwordInput;
    });

    if (foundUser) {
        const sessionData = {
            ...foundUser,
            role: foundUser.role || 'student',
            loginTime: new Date().toISOString()
        };
        localStorage.setItem('userSession', JSON.stringify(sessionData));
        startLoadingAndRedirect(this, 'dbperpus.html');
    } else {
        showError("Access Denied. Invalid ID or Key.");
    }
});

// --- FUNGSI PENDUKUNG ---

function startLoadingAndRedirect(form, url) {
    const btn = form.querySelector('button[type="submit"]');
    if(btn) {
        btn.innerHTML = `<span style="display:inline-block; animation: spin 1s linear infinite;">⌛</span> PROCESSING...`;
        btn.disabled = true;
        btn.style.opacity = "0.7";
        btn.style.cursor = "not-allowed";
    }
    setTimeout(() => { window.location.href = url; }, 1000);
}

function showError(msg) {
    const errorText = document.getElementById('errorText');
    const errorBox = document.getElementById('errorMessage');
    
    if(errorText) errorText.innerText = msg;
    if(errorBox) {
        errorBox.classList.remove('hidden');
        errorBox.classList.add('animate-pulse');
    }
}

// Fungsi Login di file perpus.html
function handleLogin() {
    const inputUser = document.getElementById('username').value; // sesuaikan ID
    const inputPass = document.getElementById('password').value; // sesuaikan ID

    // AMBIL DATA TERBARU DARI STORAGE
    const adminAccount = JSON.parse(localStorage.getItem('adminAccount'));
    
    // Jika user belum pernah setel data, gunakan default
    const validName = adminAccount ? adminAccount.name : "Vinz Admin";
    const validPass = adminAccount ? adminAccount.pass : "admin123";

    if (inputUser === validName && inputPass === validPass) {
        alert("Login Berhasil!");
        window.location.href = "index.html"; // Masuk ke dashboard
    } else {
        alert("Nama atau Password salah! (Pastikan menggunakan data terbaru)");
    }
}