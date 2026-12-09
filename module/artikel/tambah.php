<?php
// Tambah artikel (Modul Praktikum 10, bagian 7.3). Form dibangun dengan class Form.
// Route ini terproteksi oleh router (wajib login).
$pesan = '';
$judul = '';
$isi = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = trim($_POST['judul'] ?? '');
    $isi = trim($_POST['isi'] ?? '');
    if ($judul === '' || $isi === '') {
        $pesan = 'Judul dan isi wajib diisi.';
    } else {
        $db = new Database();
        if ($db->insertArtikel($judul, $isi)) {
            if (ob_get_level() > 0) { ob_end_clean(); }
            header('Location: /Lab10Web/artikel/index?sukses=tambah');
            exit;
        }
        $pesan = 'Gagal menyimpan artikel.';
    }
}
?>
<h2>Tambah Artikel</h2>
<?php if ($pesan !== ''): ?>
    <p class="error"><?= htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8') ?></p>
<?php endif; ?>
<?php
$form = new Form('/Lab10Web/artikel/tambah', 'Simpan Artikel');
$form->addField('judul', 'Judul', 'text', [], true, $judul);
$form->addField('isi', 'Isi', 'textarea', [], true, $isi);
$form->displayForm();
?>
