-- Praktikum 13: indeks untuk pencarian judul dan pengurutan daftar artikel.
-- Jalankan sekali: mysql -uroot latihan_oop < migration_p13_pagination.sql
USE latihan_oop;
CREATE INDEX idx_artikel_judul ON artikel (judul);
CREATE INDEX idx_artikel_created_id ON artikel (created_at, id);
