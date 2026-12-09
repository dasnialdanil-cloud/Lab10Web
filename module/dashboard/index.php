<?php
// Dashboard terproteksi (Modul Praktikum 11). Router sudah memanggil
// Auth::requireLogin() untuk route ini. Data di-escape ketat (XSS).
$user = Auth::user();
?>
<h2>Dashboard</h2>
<p>Selamat datang, <?= htmlspecialchars($user['nama'], ENT_QUOTES, 'UTF-8') ?>!</p>
<ul>
    <li>Nama: <?= htmlspecialchars($user['nama'], ENT_QUOTES, 'UTF-8') ?></li>
    <li>Email: <?= htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8') ?></li>
    <li>Role: <?= htmlspecialchars($user['role'], ENT_QUOTES, 'UTF-8') ?></li>
</ul>
