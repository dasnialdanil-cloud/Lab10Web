<?php
// Router untuk PHP built-in server (php -S): meniru rewrite .htaccess.
// Jalankan dari folder Lab10Web: php -S 127.0.0.1:8080 router.php
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Hilangkan prefix /Lab10Web bila ada, agar URL /Lab10Web/... dan /... sama-sama jalan.
$path = $uri;
if (strpos($path, '/Lab10Web') === 0) {
    $path = substr($path, strlen('/Lab10Web'));
}
if ($path === '' || $path === '/') {
    $path = '/';
}

// File nyata (mobil.php, form_input.php, mahasiswa.php, dsb.) dilayani langsung.
if ($path !== '/' && is_file(__DIR__ . $path)) {
    return false;
}

$_SERVER['PATH_INFO'] = ($path === '/') ? '/artikel/index' : $path;
require __DIR__ . '/index.php';
