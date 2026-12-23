<?php
// Endpoint JSON pagination + pencarian artikel (Praktikum 13).
session_start();
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Metode tidak diizinkan.']);
    exit;
}

require_once __DIR__ . '/../class/Database.php';

try {
    $keyword = trim((string)($_GET['q'] ?? ''));
    if (strlen($keyword) > 100) {
        http_response_code(422);
        echo json_encode(['success' => false, 'message' => 'Kata kunci maksimal 100 karakter.']);
        exit;
    }

    $page = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT);
    $page = ($page !== false && $page !== null && $page > 0) ? $page : 1;

    $perPage = filter_input(INPUT_GET, 'per_page', FILTER_VALIDATE_INT);
    if (!in_array($perPage, [5, 10, 20], true)) {
        $perPage = 10;
    }

    $db = new Database();
    $result = $db->searchArtikel($keyword, $page, $perPage);
    $totalPages = $result['total'] > 0 ? (int)ceil($result['total'] / $perPage) : 0;

    // Halaman di luar rentang dikembalikan sebagai data kosong dengan
    // metadata yang jujur, bukan error 500.
    echo json_encode([
        'success' => true,
        'data' => $result['items'],
        'pagination' => [
            'current_page' => $page,
            'per_page' => $perPage,
            'total' => $result['total'],
            'total_pages' => $totalPages,
        ],
    ], JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    error_log($e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Terjadi kesalahan saat mengambil data.',
    ]);
}
