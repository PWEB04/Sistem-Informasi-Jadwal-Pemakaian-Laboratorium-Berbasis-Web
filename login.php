<?php
require 'lib.php';

$_SESSION['csrf'] ??= bin2hex(random_bytes(16));

$akun = ['admin' => '$2y$10$Hk8y0oJ163MRiRyBdvbPoOlWnC/DhV2bCu5KiURJZH9V2S3e6gkzW'];

$pesan = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['csrf'], (string) ($_POST['csrf'] ?? ''))) {
        http_response_code(403);
        exit('Token tidak valid');
    }
    $u = teks($_POST, 'user');
    $p = (string) ($_POST['pass'] ?? '');
    if (isset($akun[$u]) && password_verify($p, $akun[$u])) {
        session_regenerate_id(true); // cegah session fixation
        $_SESSION['user'] = $u;
        header('Location: tambah.php');
        exit;
    }
    $pesan = "Username atau password salah";
}
awal("Login");
?>
<h2>Login</h2>
<?php if ($pesan): ?><p class="err"><?= e($pesan) ?></p><?php endif; ?>
<form method="post" action="login.php">
<input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
<input id="user" name="user" autocomplete="username">
<p><label for="user">Username</label><br><input id="user" name="user"></p>
<input id="pass" name="pass" type="password" autocomplete="current-password">
<p><label for="pass">Password</label><br><input id="pass" name="pass" type="password"></p>
<button type="submit">Masuk</button>
</form>
<?php akhir(); ?>
