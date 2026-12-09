<!-- template/sidebar.php (Modul Praktikum 10, bagian 7.2 + Modul 11: navigasi dinamis) -->
<nav>
<?php if (Auth::check()): ?>
    <a href="/Lab10Web/dashboard/index">Dashboard</a>
    <a href="/Lab10Web/artikel/index">Daftar Artikel</a>
    <a href="/Lab10Web/artikel/tambah">Tambah Artikel</a>
    <?php if ((Auth::user()['role'] ?? '') === 'admin'): ?>
    <a href="/Lab10Web/admin/index">Admin</a>
    <?php endif; ?>
    <a href="/Lab10Web/auth/logout">Logout</a>
<?php else: ?>
    <a href="/Lab10Web/artikel/index">Daftar Artikel</a>
    <a href="/Lab10Web/auth/login">Login</a>
    <a href="/Lab10Web/auth/register">Registrasi</a>
<?php endif; ?>
</nav>
