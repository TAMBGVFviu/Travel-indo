<?php
/**
 * TravelIndo - Admin Logout
 * Menghapus SEMUA session termasuk flag admin_gate_verified,
 * sehingga login berikutnya wajib melewati gate lagi.
 */
session_start();
session_unset();
session_destroy();

// Hapus cookie session di browser
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params['path'], $params['domain'],
        $params['secure'], $params['httponly']
    );
}

header('Location: login.html?logout=1');
exit;
