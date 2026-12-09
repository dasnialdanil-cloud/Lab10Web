<?php
// Registrasi pengguna (Modul Praktikum 11: "Modul Register").
// Validasi HTML5: required, type="email", minlength="8".
// Validasi server-side + try/catch dengan error_log().
$pesan = '';
$tipe = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $pass = $_POST['password'] ?? '';
    $confirm = $_POST['konfirmasi'] ?? '';

    try {
        // 1. Validasi input & format email.
        if ($nama === '' || $email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception('Data input tidak valid');
        }
        // 2. Validasi panjang & kecocokan password.
        if (strlen($pass) < 8 || $pass !== $confirm) {
            throw new Exception('Password tidak cocok/kurang 8 char');
        }
        $db = new Database();
        // 3. Cek keunikan email.
        if ($db->findUserByEmail($email)) {
            throw new Exception('Email sudah terdaftar');
        }
        // 4. Simpan user. PERBAIKAN terhadap modul: kirim password PLAIN;
        // registerUser() melakukan password_hash() satu kali di dalamnya.
        // (Cuplikan modul meng-hash di handler LALU memanggil registerUser()
        // yang juga meng-hash — itu double-hash dan membuat login gagal.)
        if (!$db->registerUser($nama, $email, $pass)) {
            throw new Exception('Registrasi gagal');
        }
        $pesan = 'Registrasi berhasil. Silakan login.';
        $tipe = 'sukses';
    } catch (Exception $e) {
        error_log($e->getMessage());
        $pesan = $e->getMessage();
        $tipe = 'error';
    }
}
?>
<h2>Registrasi</h2>
<?php if ($pesan !== ''): ?>
    <p class="<?= $tipe === 'sukses' ? 'sukses' : 'error' ?>"><?= htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8') ?></p>
<?php endif; ?>
<form action="/Lab10Web/auth/register" method="POST">
    <table>
        <tr><td><label>Nama</label></td><td><input type="text" name="nama" required></td></tr>
        <tr><td><label>Email</label></td><td><input type="email" name="email" required></td></tr>
        <tr><td><label>Password</label></td><td><input type="password" name="password" minlength="8" required></td></tr>
        <tr><td><label>Konfirmasi Password</label></td><td><input type="password" name="konfirmasi" minlength="8" required></td></tr>
        <tr><td colspan="2"><button type="submit">Daftar</button></td></tr>
    </table>
</form>
<p>Sudah punya akun? <a href="/Lab10Web/auth/login">Login di sini</a></p>
