<?php
// Class Auth (Modul Praktikum 11).
// Session di-start oleh index.php (front controller).
// Skema session TUNGGAL: $_SESSION['user'] = ['id','nama','email','role'].
// (Perbaikan no. 3 terhadap modul: modul 11 mencampur skema array
// $_SESSION['user'] dengan skema flat $_SESSION['id']/['nama']/dst.)
class Auth {
    public static function check() {
        return isset($_SESSION['user']);
    }

    public static function user() {
        return $_SESSION['user'] ?? null;
    }

    public static function requireLogin() {
        if (!self::check()) {
            // Bersihkan buffer output (bila ada) agar header Location terkirim.
            if (ob_get_level() > 0) { ob_end_clean(); }
            header('Location: /Lab10Web/auth/login');
            exit;
        }
    }

    // Praktikum 13: token CSRF untuk form yang mengubah data.
    public static function csrfToken() {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    public static function verifyCsrf($token) {
        return is_string($token)
            && !empty($_SESSION['csrf_token'])
            && hash_equals($_SESSION['csrf_token'], $token);
    }

    public static function requireRole($role) {
        self::requireLogin();
        // PERBAIKAN no. 2 terhadap modul: akses DITOLAK hanya bila role
        // TIDAK cocok (cuplikan modul terbalik: menolak saat role cocok).
        if (($_SESSION['user']['role'] ?? null) !== $role) {
            if (ob_get_level() > 0) { ob_end_clean(); }
            http_response_code(403);
            exit('Akses Ditolak');
        }
    }
}
