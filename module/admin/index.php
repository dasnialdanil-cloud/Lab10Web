<?php
// Halaman admin (Modul Praktikum 11: "Pengayaan Role Admin").
// Hanya role 'admin' yang boleh masuk; role lain mendapat HTTP 403.
Auth::requireRole('admin');
$user = Auth::user();
?>
<h2>Dashboard Admin</h2>
<p>Halaman khusus admin. Anda login sebagai <?= htmlspecialchars($user['nama'], ENT_QUOTES, 'UTF-8') ?> (<?= htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8') ?>).</p>
<p>Role admin diatur manual melalui phpMyAdmin dengan query SQL UPDATE (tidak dapat dipilih lewat form registrasi publik).</p>
