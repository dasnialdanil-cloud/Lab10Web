<?php
// Login (Modul Praktikum 11: "Modul Login & Verifikasi Sesi").
// Skema session TUNGGAL: $_SESSION['user'] = ['id','nama','email','role'].
// Password/hash TIDAK PERNAH disimpan di session.
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $pass = $_POST['password'] ?? '';
    $db = new Database();
    $user = $db->findUserByEmail($email);

    if ($user && password_verify($pass, $user['password_hash'])) {
        // Cegah session fixation.
        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id'    => $user['id'],
            'nama'  => $user['nama'],
            'email' => $user['email'],
            'role'  => $user['role'],
        ];
        if (ob_get_level() > 0) { ob_end_clean(); }
        header('Location: /Lab10Web/dashboard/index');
        exit;
    }
    // Pesan kegagalan umum: tidak membocorkan keberadaan email terdaftar.
    $error = 'Email atau password tidak sesuai';
}
?>
<h2>Login</h2>
<?php if ($error !== ''): ?>
    <p class="error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
<?php endif; ?>
<form action="/Lab10Web/auth/login" method="POST">
    <table>
        <tr><td><label>Email</label></td><td><input type="email" name="email" required></td></tr>
        <tr><td><label>Password</label></td><td><input type="password" name="password" required></td></tr>
        <tr><td colspan="2"><button type="submit">Masuk</button></td></tr>
    </table>
</form>
<p>Belum punya akun? <a href="/Lab10Web/auth/register">Registrasi di sini</a></p>
