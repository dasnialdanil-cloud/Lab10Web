<?php
// Konfigurasi koneksi database. Nilai dapat dioverride lewat environment
// variable saat pengujian lokal/CI tanpa mengubah kredensial di repository.
$config = [
    "host" => getenv("DB_HOST") ?: "localhost",
    "port" => (int)(getenv("DB_PORT") ?: 3306),
    "username" => getenv("DB_USER") ?: "root",
    "password" => getenv("DB_PASS") ?: "",
    "db_name" => getenv("DB_NAME") ?: "latihan_oop"
];
