<?php
// Daftar artikel + pagination/pencarian AJAX (Praktikum 13).
// Hapus artikel via POST wajib login dan token CSRF.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['hapus_id'])) {
    Auth::requireLogin();
    if (!Auth::verifyCsrf($_POST['csrf_token'] ?? null)) {
        http_response_code(403);
        echo '<h2>403 - Token CSRF tidak valid</h2>';
        return;
    }
    $db = new Database();
    $db->deleteArtikel((int)$_POST['hapus_id']);
    if (ob_get_level() > 0) { ob_end_clean(); }
    header('Location: /Lab10Web/artikel/index?sukses=hapus');
    exit;
}
?>
<h2>Daftar Artikel</h2>
<?php if (isset($_GET['sukses'])): ?>
    <p class="sukses">
    <?php
    $msg = [
        'tambah' => 'Artikel berhasil ditambahkan.',
        'ubah'   => 'Artikel berhasil diubah.',
        'hapus'  => 'Artikel berhasil dihapus.',
    ];
    echo htmlspecialchars($msg[$_GET['sukses']] ?? 'Berhasil.', ENT_QUOTES, 'UTF-8');
    ?>
    </p>
<?php endif; ?>
<p><a href="/Lab10Web/artikel/tambah">Tambah Artikel</a></p>

<section class="artikel-tools" aria-label="Pencarian artikel">
    <label for="keyword">Cari artikel</label>
    <input type="search" id="keyword" placeholder="Ketik judul artikel..." autocomplete="off" value="<?= htmlspecialchars($_GET['q'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
    <label for="per-page">Data per halaman</label>
    <select id="per-page">
        <option value="5">5</option>
        <option value="10" selected>10</option>
        <option value="20">20</option>
    </select>
</section>
<?php
// Render awal server-side: halaman tetap berisi data sebelum JS berjalan
// atau bila JavaScript nonaktif. Fetch API kemudian mengambil alih daftar.
$initialKeyword = trim((string)($_GET['q'] ?? ''));
$initialPage = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT);
$initialPage = ($initialPage && $initialPage > 0) ? $initialPage : 1;
$initial = (new Database())->searchArtikel($initialKeyword, $initialPage, 10);
?>
<p id="status" aria-live="polite"><?= (int)$initial['total'] ?> data ditemukan.</p>
<div id="article-list"
     data-can-manage="<?= Auth::check() ? '1' : '0' ?>"
     data-csrf-token="<?= Auth::check() ? htmlspecialchars(Auth::csrfToken(), ENT_QUOTES, 'UTF-8') : '' ?>">
<?php if (empty($initial['items'])): ?>
    <p>Data tidak ditemukan.</p>
<?php else: ?>
    <table class="artikel-table">
        <tr><th>ID</th><th>Judul</th><th>Isi</th><th>Dibuat</th><th>Aksi</th></tr>
        <?php foreach ($initial['items'] as $a): ?>
        <tr>
            <td><?= (int)$a['id'] ?></td>
            <td><?= htmlspecialchars($a['judul'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($a['isi'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($a['created_at'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?php if (Auth::check()): ?><a href="/Lab10Web/artikel/ubah?id=<?= (int)$a['id'] ?>">Ubah</a><?php else: ?>-<?php endif; ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>
</div>
<nav id="pagination" aria-label="Navigasi halaman"></nav>
<noscript><p class="error">Aktifkan JavaScript untuk melihat daftar artikel.</p></noscript>
<script src="/Lab10Web/assets/js/artikel-list.js"></script>
