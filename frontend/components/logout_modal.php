<!-- System Confirm Modal -->
<div id="logoutConfirmModal" class="fixed inset-0 z-[100] hidden items-center justify-center p-4">
    <div class="absolute inset-0 bg-black/40 backdrop-blur-sm" onclick="closeLogoutConfirm()"></div>
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-sm p-6 relative z-10 animate-popup text-center">
        <div
            class="w-16 h-16 rounded-full bg-red-50 flex items-center justify-center mx-auto mb-4 text-red-500 shadow-sm">
            <span class="material-symbols-outlined text-3xl">logout</span>
        </div>
        <h3 class="text-xl font-bold text-gray-800 mb-2">Konfirmasi Keluar</h3>
        <p class="text-gray-500 text-sm mb-6">Apakah Anda yakin ingin keluar dari aplikasi?</p>

        <div class="flex gap-3">
            <button onclick="closeLogoutConfirm()"
                class="flex-1 py-2.5 rounded-xl bg-gray-100 text-gray-700 font-bold hover:bg-gray-200 transition-colors">Batal</button>
            <button onclick="window.location.href='../../../backend/includes/logout.php'"
                class="flex-1 py-2.5 rounded-xl bg-red-600 text-white font-bold hover:bg-red-700 shadow-md shadow-red-200 transition-colors">Keluar</button>
        </div>
    </div>
</div>

<script>
    function showLogoutConfirm() {
        const modal = document.getElementById('logoutConfirmModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeLogoutConfirm() {
        const modal = document.getElementById('logoutConfirmModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    // Attach to sidebar logout button if applicable
    // But since sidebar usually has onclick="...", we just need this function available.
</script>