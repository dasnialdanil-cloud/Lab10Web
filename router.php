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

// File nyata dilayani langsung. Praktikum 13: prefix /Lab10Web sudah
// dilepas di atas, jadi file PHP API dan aset JS harus dimuat dari path
// hasil stripping, bukan URI asli yang tidak ada di document root.
if ($path !== '/' && is_file(__DIR__ . $path)) {
    if (str_ends_with($path, '.php')) {
        require __DIR__ . $path;
        return true;
    }
    $mime = [
        'js' => 'application/javascript',
        'css' => 'text/css',
        'png' => 'image/png',
        'jpg' => 'image/jpeg',
        'svg' => 'image/svg+xml',
    ][pathinfo($path, PATHINFO_EXTENSION)] ?? 'application/octet-stream';
    header('Content-Type: ' . $mime);
    readfile(__DIR__ . $path);
    return true;
}

$_SERVER['PATH_INFO'] = ($path === '/') ? '/artikel/index' : $path;
require __DIR__ . '/index.php';
