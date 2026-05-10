<?php
function logActivity($conn, $user_id, $role, $user_name, $action, $details = '') {
    try {
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'UNKNOWN';
        $stmt = $conn->prepare("INSERT INTO activity_logs (user_id, user_role, user_name, action, details, ip_address) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$user_id, $role, $user_name, $action, $details, $ip]);
    } catch (PDOException $e) {
        // Silently fail if logging fails to prevent breaking main logic
        error_log("Activity log failed: " . $e->getMessage());
    }
}
?>
