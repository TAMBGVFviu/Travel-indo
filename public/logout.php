<?php
/**
 * TravelIndo - Logout Handler
 * Hancurkan session dan redirect ke halaman login
 */
session_start();
$_SESSION = [];
session_unset();
session_destroy();

// Hapus cookie session di browser (supaya benar-benar bisa ganti akun)
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params['path'] ?? '/',
        $params['domain'] ?? '',
        (bool)($params['secure'] ?? false),
        (bool)($params['httponly'] ?? true)
    );
}

// Redirect ke halaman login frontend utama
header('Location: ../resources/views/login.blade.php?logout=1');
exit;
