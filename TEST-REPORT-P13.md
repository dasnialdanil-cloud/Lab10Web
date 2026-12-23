# Test Report Praktikum 13

Lingkungan: PHP 8.3.6 built-in server, MariaDB 10.11.14, database
`latihan_oop`, 1.004 artikel uji, pengujian 23 Desember 2026.

Hasil suite `tests/test_praktikum13.py`: **22/22 PASS**.

Cakupan: login valid/tidak valid, akses tanpa sesi, logout, validasi form,
create, update, delete dengan CSRF, penolakan delete tanpa CSRF, role admin,
API berhasil/gagal, pagination halaman 1/2/kembali, pencarian cocok/kosong,
reset halaman pencarian, input kosong, request gagal, kata kunci `%`, dan
halaman di luar rentang.

Temuan dan perbaikan:

1. Router PHP built-in server mengembalikan 404 untuk
   `/Lab10Web/api/artikel-list.php` karena prefix folder tidak ada di
   document root lokal. Router diperbaiki untuk memuat file PHP/aset dari
   path hasil stripping prefix.
2. Form hapus artikel belum memiliki token CSRF. Token sesi ditambahkan dan
   diverifikasi dengan `hash_equals`; delete tanpa token menghasilkan 403.
3. Daftar lama memuat seluruh artikel. Pagination AJAX membatasi respons
   menjadi 10 data: payload JSON turun dari 152.499 byte (1.004 data)
   menjadi 1.556 byte (10 data) pada data uji yang sama.

Catatan performa: query pencarian `LIKE '%kata%'` tetap melakukan pemindaian
tabel pada EXPLAIN karena wildcard di awal; indeks judul tetap berguna untuk
pencarian awalan dan indeks `(created_at,id)` mendukung pengurutan.
