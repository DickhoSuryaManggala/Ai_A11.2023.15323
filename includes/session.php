<?php
// includes/session.php
// Mengatur session agar aman di berbagai environment (Lokal Windows / Railway Linux)

if (session_status() == PHP_SESSION_NONE) {
    $savePath = session_save_path();
    
    // Jika save path kosong atau tidak writable, gunakan temp dir sistem
    if (empty($savePath) || !is_writable($savePath) || !is_dir($savePath)) {
        $tempDir = sys_get_temp_dir();
        if (is_dir($tempDir) && is_writable($tempDir)) {
            session_save_path($tempDir);
        }
    }
    
    // Opsional: Perpanjang durasi session (1 jam)
    ini_set('session.gc_maxlifetime', 3600);
    session_set_cookie_params(3600);
    
    session_start();
}
?>