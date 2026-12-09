<?php
// Logout (Modul Praktikum 11: "Mekanisme Logout").
// 1. Kosongkan array session. 2. Hapus cookie sesi. 3. Hancurkan session.
// 4. Arahkan kembali ke halaman login.
$_SESSION = [];
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params['path'], $params['domain'],
        $params['secure'], $params['httponly']);
}
session_destroy();
if (ob_get_level() > 0) { ob_end_clean(); }
header('Location: /Lab10Web/auth/login');
exit;
