<?php
// Front controller (Modul Praktikum 10 bagian 8.2 + Modul Praktikum 11).
// session_start() WAJIB paling awal, sebelum output apa pun (Modul 11).
session_start();
// Output buffering agar header('Location: ...') dari modul tetap bisa dikirim
// walaupun template/header.php sudah mulai di-include (lihat README: "Perbaikan terhadap modul").
ob_start();

require_once __DIR__ . '/class/Database.php';
require_once __DIR__ . '/class/Form.php';
require_once __DIR__ . '/class/Auth.php';

$path = $_SERVER['PATH_INFO'] ?? '/artikel/index';
$segments = array_values(array_filter(explode('/', trim($path, '/'))));

$module = $segments[0] ?? 'artikel';
$page = $segments[1] ?? 'index';
$routeKey = $module . '/' . $page;

// Whitelist route (Modul 10 bagian 8.2 + Modul 11: route autentikasi & dashboard).
$routes = [
    'auth/login'      => __DIR__ . '/module/auth/login.php',
    'auth/register'   => __DIR__ . '/module/auth/register.php',
    'auth/logout'     => __DIR__ . '/module/auth/logout.php',
    'dashboard/index' => __DIR__ . '/module/dashboard/index.php',
    'admin/index'     => __DIR__ . '/module/admin/index.php',
    'artikel/index'   => __DIR__ . '/module/artikel/index.php',
    'artikel/tambah'  => __DIR__ . '/module/artikel/tambah.php',
    'artikel/ubah'    => __DIR__ . '/module/artikel/ubah.php',
];

// Route terproteksi: wajib login sebelum modul dimuat (Modul 11).
$protectedRoutes = ['dashboard/index', 'admin/index', 'artikel/tambah', 'artikel/ubah'];

// Proteksi dicek SEBELUM header di-include agar redirect login tidak gagal
// dengan error "Headers already sent".
if (isset($routes[$routeKey]) && in_array($routeKey, $protectedRoutes, true)) {
    Auth::requireLogin();
}

include __DIR__ . '/template/header.php';

if (isset($routes[$routeKey])) {
    require $routes[$routeKey];
} else {
    http_response_code(404);
    echo '<h2>404 - Modul atau halaman tidak ditemukan</h2>';
}

include __DIR__ . '/template/footer.php';
ob_end_flush();
