<?php
// Script perbaikan path database yang salah
$fixes = [
    // File di frontend/pages/admin/ dan frontend/pages/student/ -> path 3 level naik
    'frontend/pages/admin/admin.php'            => ["'../../../backend/config/database.php'", "'../../../config/database.php'"],
    'frontend/pages/student/add_student.php'    => ["'../../../backend/config/database.php'", "'../../../config/database.php'"],
    'frontend/pages/student/borrowbook.php'     => ["'../../../backend/config/database.php'", "'../../../config/database.php'"],
    'frontend/pages/student/catalog.php'        => ["'../../../backend/config/database.php'", "'../../../config/database.php'"],
    'frontend/pages/student/dashboard.php'      => ["'../../../backend/config/database.php'", "'../../../config/database.php'"],
    'frontend/pages/student/detailbuku.php'     => ["'../../../backend/config/database.php'", "'../../../config/database.php'"],
    'frontend/pages/student/history.php'        => ["'../../../backend/config/database.php'", "'../../../config/database.php'"],
    'frontend/pages/student/my_students.php'    => ["'../../../backend/config/database.php'", "'../../../config/database.php'"],
    'frontend/pages/student/profile.php'        => ["'../../../backend/config/database.php'", "'../../../config/database.php'"],
    // File di frontend/ -> path 1 level naik
    'frontend/login_admin.php'      => ["'../backend/config/database.php'", "'../config/database.php'"],
    'frontend/login_teacher.php'    => ["'../backend/config/database.php'", "'../config/database.php'"],
    'frontend/register.php'         => ["'../backend/config/database.php'", "'../config/database.php'"],
    'frontend/register_teacher.php' => ["'../backend/config/database.php'", "'../config/database.php'"],
    // backend/api files
    'backend/api/api_admin.php'         => ["'../config/database.php'", "'../../config/database.php'"],
    'backend/api/api_user.php'          => ["'../config/database.php'", "'../../config/database.php'"],
    'backend/api/api_upload_avatar.php' => ["'../config/database.php'", "'../../config/database.php'"],
    'backend/api/api_approve_student.php' => ["'../config/database.php'", "'../../config/database.php'"],
    'backend/includes/logout.php'       => ["'../config/database.php'", "'../../config/database.php'"],
];

foreach ($fixes as $file => $pair) {
    if (!file_exists($file)) { echo "SKIP (not found): $file\n"; continue; }
    $content = file_get_contents($file);
    $old = $pair[0];
    $new = $pair[1];
    if (strpos($content, $old) === false) { echo "OK (already fixed or not present): $file\n"; continue; }
    $content = str_replace($old, $new, $content);
    file_put_contents($file, $content);
    echo "FIXED: $file\n";
}
echo "\nDone.\n";
