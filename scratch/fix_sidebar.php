<?php
$file = "c:/xampp/htdocs/webperpusPGRI3/frontend/pages/admin/admin.php";
$content = file_get_contents($file);

$target = 'data-page="students" title="Data Siswa">';
$replacement = 'data-page="fines" title="Denda / Buku Hilang">
                <span class="material-symbols-outlined flex-shrink-0">payments</span><span
                    class="font-medium admin-sidebar-text whitespace-nowrap">Denda & Hilang</span>
            </a>
            <a href="#" class="nav-item admin-sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl transition-all"
                data-page="students" title="Data Siswa">';

if (strpos($content, 'data-page="fines" title="Denda / Buku Hilang"') === false) {
    $content = str_replace($target, $replacement, $content);
    file_put_contents($file, $content);
    echo "Fixed sidebar.";
} else {
    echo "Already fixed.";
}
