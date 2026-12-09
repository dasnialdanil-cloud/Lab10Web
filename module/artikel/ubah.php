<?php
// Ubah artikel (Modul Praktikum 10, bagian 7.3). Form dibangun dengan class Form
// dan diisi ulang dengan data lama. Route ini terproteksi oleh router (wajib login).
$db = new Database();
$id = (int)($_GET['id'] ?? 0);
$artikel = $id > 0 ? $db->getArtikelById($id) : null;

if (!$artikel) {
    http_response_code(404);
    echo '<h2>404 - Artikel tidak ditemukan</h2>';
    return;
}

$pesan = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = trim($_POST['judul'] ?? '');
    $isi = trim($_POST['isi'] ?? '');
    if ($judul === '' || $isi === '') {
        $pesan = 'Judul dan isi wajib diisi.';
        $artikel['judul'] = $judul;
        $artikel['isi'] = $isi;
    } elseif ($db->updateArtikel($id, $judul, $isi)) {
        if (ob_get_level() > 0) { ob_end_clean(); }
        header('Location: /Lab10Web/artikel/index?sukses=ubah');
        exit;
    } else {
        $pesan = 'Gagal mengubah artikel.';
    }
}
?>
<h2>Ubah Artikel</h2>
<?php if ($pesan !== ''): ?>
    <p class="error"><?= htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8') ?></p>
<?php endif; ?>
<?php
$form = new Form('/Lab10Web/artikel/ubah?id=' . $id, 'Simpan Perubahan');
$form->addField('judul', 'Judul', 'text', [], true, $artikel['judul']);
$form->addField('isi', 'Isi', 'textarea', [], true, $artikel['isi']);
$form->displayForm();
?>
