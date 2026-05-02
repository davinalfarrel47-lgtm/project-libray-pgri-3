lucide.createIcons();

// --- 1. INISIALISASI & SYNC DATA ---
const defaultData = { name: "Vinz Admin", pass: "admin123" };
// Ambil data terbaru dari storage, jika kosong pakai default
let adminData = JSON.parse(localStorage.getItem("adminAccount")) || defaultData;

// Simpan kembali ke storage jika ini pertama kali dijalankan agar perpus.html bisa baca
if (!localStorage.getItem("adminAccount")) {
  localStorage.setItem("adminAccount", JSON.stringify(defaultData));
}

function updateAdminUI() {
  document.getElementById("sideAdminName").innerText = adminData.name;
  document.getElementById("avatarName").innerText = adminData.name
    .substring(0, 2)
    .toUpperCase();

  const inputName = document.getElementById("setAdminName");
  if (inputName) inputName.value = adminData.name;
}
updateAdminUI();

// --- 2. UPDATE SETTINGS (SIMPAN DATA BARU) ---
document.getElementById("saveSettingsBtn").onclick = () => {
  const newName = document.getElementById("setAdminName").value;
  const newPass = document.getElementById("setAdminPass").value;

  if (newName.trim() === "") return alert("Nama wajib diisi!");

  // Perbarui data
  adminData.name = newName;
  if (newPass !== "") {
    adminData.pass = newPass; // Password baru sekarang tersimpan
  }

  // Tulis ulang Local Storage
  localStorage.setItem("adminAccount", JSON.stringify(adminData));

  updateAdminUI();
  alert("Akun diperbarui! Gunakan password baru untuk login berikutnya.");

  // Kosongkan field password setelah simpan
  document.getElementById("setAdminPass").value = "";
};

// --- 3. NAVIGASI (Sama seperti sebelumnya) ---
const navLinks = document.querySelectorAll(".nav-link");
const pages = document.querySelectorAll(".page");
const btnAddBook = document.getElementById("addNewBookBtn");

navLinks.forEach((link) => {
  link.addEventListener("click", () => {
    const target = link.getAttribute("data-page");
    navLinks.forEach((l) => l.classList.remove("active"));
    link.classList.add("active");
    pages.forEach((p) => p.classList.remove("active"));
    document.getElementById(target).classList.add("active");
    document.getElementById("current-title").innerText = link.innerText.trim();
    btnAddBook.style.display = target === "catalog" ? "inline-flex" : "none";
  });
});

// --- 4. LOGOUT ---
document.getElementById("logoutBtn").onclick = () => {
  if (confirm("Keluar dari dashboard?")) {
    window.location.href = "logout.php";
  }
};
