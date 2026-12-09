<?php
// Form Mahasiswa dengan class Form (Modul Praktikum 10, bagian 4.2 + Latihan 2).
// Latihan 2: ditambah field tanggal lahir (type date) dan halaman penerima POST
// yang menampilkan kembali data dengan escaping HTML.
require_once __DIR__ . '/class/Form.php';

$hasil = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $hasil = $_POST;
}

$form = new Form("", "Simpan Data");
$form->addField("nama", "Nama Lengkap");
$form->addField("email", "Email");
$form->addField("pass", "Password", "password");
$form->addField("jenis_kelamin", "Jenis Kelamin", "radio", [
    "L" => "Laki-laki",
    "P" => "Perempuan"
]);
$form->addField("agama", "Agama", "select", [
    "Islam" => "Islam",
    "Kristen" => "Kristen",
    "Katolik" => "Katolik",
    "Hindu" => "Hindu",
    "Budha" => "Budha"
]);
$form->addField("hobi", "Hobi", "checkbox", [
    "Membaca" => "Membaca",
    "Coding" => "Coding",
    "Traveling" => "Traveling"
]);
// Latihan 2.1: field tanggal lahir.
$form->addField("tanggal_lahir", "Tanggal Lahir", "date");
$form->addField("alamat", "Alamat Lengkap", "textarea");
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Form Mahasiswa</title></head>
<body>
<h2>Form Input Mahasiswa</h2>
<?php if ($hasil !== null): ?>
    <h3>Data yang dikirim:</h3>
    <ul>
    <?php foreach ($hasil as $key => $value): ?>
        <li><strong><?= htmlspecialchars((string)$key, ENT_QUOTES, 'UTF-8') ?>:</strong>
        <?= htmlspecialchars(is_array($value) ? implode(', ', $value) : (string)$value, ENT_QUOTES, 'UTF-8') ?></li>
    <?php endforeach; ?>
    </ul>
<?php endif; ?>
<?php $form->displayForm(); ?>
</body>
</html>
