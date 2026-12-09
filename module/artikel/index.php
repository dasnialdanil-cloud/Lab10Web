<?php
// Daftar artikel (Modul Praktikum 10, bagian 7.3 + Latihan C: dibaca dari database).
$db = new Database();

// Hapus artikel via POST (wajib login, walau route ini sendiri publik).
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['hapus_id'])) {
    Auth::requireLogin();
    $db->deleteArtikel((int)$_POST['hapus_id']);
    if (ob_get_level() > 0) { ob_end_clean(); }
    header('Location: /Lab10Web/artikel/index?sukses=hapus');
    exit;
}

$list = $db->getAllArtikel();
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
<?php if (empty($list)): ?>
    <p>Belum ada artikel.</p>
<?php else: ?>
<table border="1" cellpadding="6" cellspacing="0">
    <tr><th>ID</th><th>Judul</th><th>Dibuat</th><th>Aksi</th></tr>
    <?php foreach ($list as $a): ?>
    <tr>
        <td><?= (int)$a['id'] ?></td>
        <td><?= htmlspecialchars($a['judul'], ENT_QUOTES, 'UTF-8') ?></td>
        <td><?= htmlspecialchars($a['created_at'], ENT_QUOTES, 'UTF-8') ?></td>
        <td>
            <a href="/Lab10Web/artikel/ubah?id=<?= (int)$a['id'] ?>">Ubah</a>
            <form method="POST" action="/Lab10Web/artikel/index" style="display:inline" onsubmit="return confirm('Hapus artikel ini?')">
                <input type="hidden" name="hapus_id" value="<?= (int)$a['id'] ?>">
                <button type="submit">Hapus</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
<?php endif; ?>
