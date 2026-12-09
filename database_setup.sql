-- Setup database Praktikum 10 (Modul 10, bagian 5.3) + tabel artikel.
-- Jalankan: mysql -uroot < database_setup.sql
-- Lalu jalankan migrasi Praktikum 11: mysql -uroot --force < migration_users_p11.sql
CREATE DATABASE IF NOT EXISTS latihan_oop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE latihan_oop;

-- Tabel users (Modul Praktikum 10, bagian 5.3)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE
);

-- Tabel artikel (Modul Praktikum 10, Latihan C / integrasi CRUD)
CREATE TABLE IF NOT EXISTS artikel (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(255) NOT NULL,
    isi TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
