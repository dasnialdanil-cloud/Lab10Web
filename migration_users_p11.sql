-- Migrasi Praktikum 11 (Modul 11: "Modifikasi & Migrasi Skema Tabel Users").
-- Jalankan SETELAH database_setup.sql: mysql -uroot --force < migration_users_p11.sql
-- Struktur akhir minimum tabel users:
--   id INT [PRIMARY KEY, AUTO_INC], nama VARCHAR(100),
--   email VARCHAR(120) [UNIQUE], password_hash VARCHAR(255) [NOT NULL],
--   role VARCHAR(20) [NOT NULL, DEFAULT 'user']
USE latihan_oop;

-- 1. Tambah kolom password_hash (nullable dulu).
ALTER TABLE users ADD password_hash VARCHAR(255);

-- 2. Isi hash akun lama (tidak ada akun lama pada instalasi baru),
--    lalu ubah kolom menjadi NOT NULL.
ALTER TABLE users MODIFY password_hash VARCHAR(255) NOT NULL;

-- 3. Tambah kolom role & indeks UNIQUE pada email.
ALTER TABLE users ADD role VARCHAR(20) NOT NULL DEFAULT 'user';
ALTER TABLE users ADD UNIQUE (email);
-- CATATAN: bila tabel users dari Praktikum 10 sudah mendeklarasikan
-- email UNIQUE (sesuai Modul 10 bagian 5.3), perintah terakhir di atas
-- TIDAK error pada MariaDB 10.11 — ia justru membuat indeks unik kedua
-- (email_2) yang redundan. Perilaku ini diamati saat pengujian; indeks
-- kedua tidak mengganggu fungsi, tetapi dapat dihapus bila diinginkan:
-- ALTER TABLE users DROP INDEX email_2;
