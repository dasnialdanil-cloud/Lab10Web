# Lab10Web — Praktikum 10 & 11 Pemrograman Web

Aplikasi web modular PHP (OOP) dengan autentikasi dan manajemen sesi.

- **Praktikum 10:** PHP OOP dan Framework Modular — class, object, class library
  (Form, Database), template, front controller, routing whitelist, URL rewrite.
- **Praktikum 11:** Autentikasi dan Manajemen Sesi PHP — registrasi, login,
  logout, session, dan hak akses (role) di atas base project Praktikum 10.

Mata kuliah: Pemrograman Web — Program Studi S1 Teknik Informatika.

## Kebutuhan Perangkat

- PHP 8.x (diuji dengan PHP 8.3 CLI)
- Apache dengan mod_rewrite (XAMPP/Laragon) **atau** PHP built-in server
  untuk pengujian lokal
- MySQL / MariaDB (diuji dengan MariaDB 10.11)
- Browser

## Instalasi

1. Salin folder `Lab10Web` ke document root web server
   (mis. `htdocs/Lab10Web` pada XAMPP, atau `/var/www/html/Lab10Web`).
2. Pastikan mod_rewrite aktif dan Apache mengizinkan `.htaccess`
   (`AllowOverride All`). `RewriteBase` di `.htaccess` sudah diset ke
   `/Lab10Web/`.
3. Buat database dan tabel (lihat "Konfigurasi Database" di bawah).

Pengujian cepat tanpa Apache:

```bash
cd Lab10Web
php -S 127.0.0.1:8080 router.php
```

`router.php` adalah shim untuk PHP built-in server yang meniru rewrite
`.htaccess` (mengisi `PATH_INFO` dari URL). Buka
`http://127.0.0.1:8080/Lab10Web/artikel/index`.

## Konfigurasi Database

Kredensial ada di `config.php`: host `localhost`, user `root`, password kosong,
database `latihan_oop`. Sesuaikan dengan MySQL lokal Anda. Jangan mengunggah
kredensial produksi ke repository publik.

```bash
mysql -uroot < database_setup.sql        # database + tabel users & artikel (Praktikum 10)
mysql -uroot --force < migration_users_p11.sql   # kolom password_hash & role (Praktikum 11)
```

Struktur akhir tabel `users`: `id` INT AUTO_INCREMENT PRIMARY KEY,
`nama` VARCHAR(100), `email` VARCHAR(120) UNIQUE,
`password_hash` VARCHAR(255) NOT NULL, `role` VARCHAR(20) NOT NULL
DEFAULT `'user'`.

Struktur tabel `artikel`: `id` INT AUTO_INCREMENT PRIMARY KEY,
`judul` VARCHAR(255) NOT NULL, `isi` TEXT NOT NULL,
`created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP.

Role `admin` diatur manual lewat SQL (tidak dapat dipilih pada form
registrasi publik, untuk mencegah privilege escalation):

```sql
UPDATE users SET role = 'admin' WHERE id = 1;
```

## Struktur Direktori

```
Lab10Web/
├── .htaccess                  URL rewrite (RewriteBase /Lab10Web/)
├── config.php                 Konfigurasi koneksi database
├── index.php                  Front controller + router (whitelist)
├── router.php                 Shim PHP built-in server (pengujian lokal)
├── mobil.php                  Demo class Mobil (Praktikum 10)
├── mahasiswa.php              Latihan 1: class Mahasiswa, 3 object
├── form_input.php             Demo Form Mahasiswa + tanggal lahir (Latihan 2)
├── database_setup.sql         Setup database & tabel (Praktikum 10)
├── migration_users_p11.sql    Migrasi password_hash & role (Praktikum 11)
├── class/
│   ├── Form.php               Class Form dinamis
│   ├── Database.php           Class Database (MySQLi, prepared statement)
│   ├── Auth.php               Class Auth: check/user/requireLogin/requireRole
│   └── Produk.php             Latihan A: class Produk
├── module/
│   ├── artikel/
│   │   ├── index.php          Daftar artikel (+ hapus via POST, wajib login)
│   │   ├── tambah.php         Tambah artikel (form via class Form)
│   │   └── ubah.php           Ubah artikel (form via class Form)
│   ├── auth/
│   │   ├── register.php       Registrasi (validasi + password_hash)
│   │   ├── login.php          Login (password_verify + session)
│   │   └── logout.php         Logout (hapus session + cookie)
│   ├── dashboard/
│   │   └── index.php          Dashboard terproteksi
│   └── admin/
│       └── index.php          Halaman khusus role admin
└── template/
    ├── header.php             Layout atas ("Aplikasi Modular PHP")
    ├── sidebar.php            Navigasi dinamis (login/logout/admin)
    └── footer.php             Layout bawah
```

## Daftar Route

| Route | Keterangan | Proteksi |
|---|---|---|
| `/Lab10Web/artikel/index` | Daftar artikel | Publik (hapus wajib login) |
| `/Lab10Web/artikel/tambah` | Tambah artikel | Login |
| `/Lab10Web/artikel/ubah?id=...` | Ubah artikel | Login |
| `/Lab10Web/auth/register` | Registrasi pengguna | Publik |
| `/Lab10Web/auth/login` | Login | Publik |
| `/Lab10Web/auth/logout` | Logout | — |
| `/Lab10Web/dashboard/index` | Dashboard pengguna login | Login |
| `/Lab10Web/admin/index` | Dashboard admin | Role `admin` (403 bila bukan admin) |

Route di luar whitelist menghasilkan halaman **404**. Halaman demo mandiri:
`/mobil.php`, `/mahasiswa.php`, `/form_input.php`.

## Langkah Pengujian

1. Buka `/Lab10Web/artikel/index` — daftar artikel tampil (kosong pada awalnya).
2. Buka `/Lab10Web/auth/register` — daftar pengguna baru (password minimal
   8 karakter). Coba email ganda dan password pendek: harus ditolak.
3. Login di `/Lab10Web/auth/login` — password salah harus ditolak dengan
   pesan umum "Email atau password tidak sesuai".
4. Setelah login, dashboard menampilkan nama, email, dan role.
5. Buka `/Lab10Web/dashboard/index` tanpa login — harus dialihkan ke login.
6. Tambah, ubah, dan hapus artikel; periksa daftar berubah sesuai operasi.
7. Buka `/Lab10Web/admin/index` sebagai user biasa — harus 403
   "Akses Ditolak". Ubah role menjadi `admin` lewat SQL, lalu halaman
   terbuka.
8. Logout, lalu buka dashboard — harus dialihkan ke login lagi.
9. Buka route tidak dikenal (mis. `/Lab10Web/admin/rahasia`) — harus 404.
10. Periksa tabel `users` di database: kolom `password_hash` berisi hash
    (bcrypt), bukan password teks biasa.

Hasil pengujian lengkap: lihat `../TEST-REPORT.md`.

## Perbaikan terhadap modul

Ketiga inkonsistensi pada Modul Praktikum 11 berikut diperbaiki (kode modul
apa adanya akan gagal atau tidak aman):

1. **Double-hash pada registrasi.** Cuplikan `register.php` modul meng-hash
   password di handler (`password_hash($pass, ...)`) lalu memanggil
   `registerUser($nama, $email, $hash)`, padahal `registerUser()` juga
   meng-hash di dalamnya. Hasilnya password tersimpan sebagai hash dari
   hash, sehingga `password_verify()` saat login selalu gagal.
   **Perbaikan:** handler mengirim password **plain** ke `registerUser()`,
   dan hashing hanya dilakukan satu kali di dalam `registerUser()`.
2. **Logika `requireRole()` terbalik.** Cuplikan modul menolak akses saat
   role **cocok** (`if ($_SESSION['user']['role'] === $role) { 403 }`).
   **Perbaikan:** akses ditolak hanya bila role **tidak** cocok
   (`!== $role`).
3. **Dua skema session yang bercampur.** `Auth.php` modul memakai array
   `$_SESSION['user']`, sedangkan cuplikan `login.php` modul memakai
   variabel flat `$_SESSION['id']`, `$_SESSION['nama']`, dst. Akibatnya
   `Auth::check()` (yang memeriksa `$_SESSION['user']`) tidak pernah
   mengenali login dari cuplikan `login.php`.
   **Perbaikan:** seluruh aplikasi memakai satu skema saja —
   `$_SESSION['user'] = ['id', 'nama', 'email', 'role']`.

Perbaikan/penyesuaian lain:

- **Redirect setelah output.** Cuplikan router Modul 10 meng-include
  `template/header.php` sebelum memeriksa route terproteksi, sehingga
  `header('Location: ...')` dari `Auth::requireLogin()` / modul login
  gagal dengan error "Headers already sent" (masalah yang juga tercantum
  di bagian troubleshooting Modul 11). **Perbaikan:** proteksi route
  dicek sebelum header di-include, dan `index.php` memakai `ob_start()`
  sebagai jaring pengaman; modul yang me-redirect membersihkan buffer
  dengan `ob_end_clean()` terlebih dahulu.
- **Form: tipe `date` + nilai awal.** Latihan 2 Modul 10 meminta field
  tanggal lahir dan pengisian ulang nilai form, tetapi class `Form` modul
  tidak mengenal tipe `date` dan tidak mendukung nilai awal/`required`.
  `Form.php` diperluas secara minimal: tipe `date` ditambahkan ke daftar
  tipe yang diizinkan, dan `addField()` menerima parameter opsional
  `$required` dan `$default`. Inti class (struktur, `e()`, `displayForm()`)
  tetap sama seperti modul.
- **Migrasi `ADD UNIQUE (email)`.** Modul 10 sudah mendeklarasikan
  `email UNIQUE` pada `CREATE TABLE users`, sehingga langkah migrasi
  Modul 11 `ALTER TABLE users ADD UNIQUE (email)` menduplikasi indeks
  yang sudah ada. Pada MariaDB 10.11 perintah ini tidak error — ia
  membuat indeks unik kedua bernama `email_2` yang redundan (diamati
  saat pengujian). Indeks kedua tidak mengganggu fungsi dan dapat
  dihapus dengan `ALTER TABLE users DROP INDEX email_2`; lihat catatan
  di `migration_users_p11.sql`.
- **Method `insertUser()` setelah migrasi.** Method Praktikum 10 ini
  meng-insert hanya `nama` dan `email`; setelah migrasi Praktikum 11
  kolom `password_hash` menjadi NOT NULL sehingga `insertUser()` gagal
  pada skema baru. Method dipertahankan apa adanya demi kompatibilitas
  Praktikum 10; untuk pengguna baru gunakan `registerUser()`.
- **`.htaccess` / `RewriteBase`.** Modul 10 memakai folder
  `lab10_php_oop`; project ini memakai `Lab10Web` sesuai catatan Modul 11,
  sehingga `RewriteBase` dan seluruh URL contoh disesuaikan ke
  `/Lab10Web/`.

## Kendala dan Solusi

- **Root MariaDB memakai autentikasi `unix_socket`** pada instalasi
  Ubuntu, sehingga koneksi MySQLi `root` tanpa password dari PHP ditolak.
  Solusi (lingkungan pengujian lokal): ubah root ke
  `mysql_native_password` dengan password kosong
  (`ALTER USER 'root'@'localhost' IDENTIFIED VIA mysql_native_password
  USING PASSWORD('');`).
- **Pengujian tanpa Apache:** dipakai PHP built-in server dengan
  `router.php` yang meniru rewrite `.htaccess` (mengisi `PATH_INFO`).

## Praktikum 13 — Testing, Debugging, Performa, Usability, Pagination AJAX

- Endpoint JSON: `api/artikel-list.php?q=&page=&per_page=` dengan prepared
  statement, validasi halaman, pilihan `per_page` 5/10/20, dan respons
  `success`, `data`, `pagination`.
- Frontend: `assets/js/artikel-list.js` memakai Fetch API, debounce 350 ms,
  reset ke halaman 1 saat kata kunci berubah, tombol pagination bernomor,
  status loading/kosong/gagal, dan `textContent` untuk data server.
- Daftar artikel memiliki render awal server-side agar tetap berisi data
  sebelum JavaScript berjalan.
- Form hapus artikel dilindungi token CSRF (`Auth::csrfToken()` dan
  `Auth::verifyCsrf()`).
- Migrasi indeks: `migration_p13_pagination.sql`.
- Pengujian otomatis: `tests/test_praktikum13.py` (22 pemeriksaan
  fungsional dan AJAX). Ringkasan hasil: `TEST-REPORT-P13.md`.

Jalankan pengujian setelah aplikasi dan database lokal aktif:

```bash
php -S 127.0.0.1:8080 router.php
BASE_URL=http://127.0.0.1:8080 python3 tests/test_praktikum13.py
```
