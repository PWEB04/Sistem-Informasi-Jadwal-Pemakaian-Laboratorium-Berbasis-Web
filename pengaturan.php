<?php
require 'lib.php';

$_SESSION['csrf'] ??= bin2hex(random_bytes(16));
$pesan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['csrf'], (string) ($_POST['csrf'] ?? ''))) {
        http_response_code(403);
        exit('Token tidak valid');
    }
    $kapasitas = filter_input(INPUT_POST, 'kapasitas', FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1, 'max_range' => 100]]);
    if ($kapasitas !== false && $kapasitas !== null) {
        setcookie('kapasitas', (string) $kapasitas, [
            'expires'  => time() + 30 * 24 * 3600, // 30 hari
            'path'     => '/',
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        $_SESSION['flash'] = "Kapasitas $kapasitas orang tersimpan";
        header('Location: index.php');
        exit;
    }
    $pesan = "Kapasitas berupa angka 1 s.d. 100";
}
$kapasitas = filter_var($_COOKIE['kapasitas'] ?? 30, FILTER_VALIDATE_INT,
    ['options' => ['min_range' => 1, 'max_range' => 100, 'default' => 30]]);
awal("Pengaturan");
?>
<h2>Pengaturan</h2>
<?php if ($pesan): ?><p class="err"><?= e($pesan) ?></p><?php endif; ?>
<form method="post" action="pengaturan.php">
<input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
<p><label for="kapasitas">Kapasitas lab (orang)</label><br>
<input id="kapasitas" name="kapasitas" type="text" size="4" value="<?= e((string) $kapasitas) ?>"></p>
<button type="submit">Simpan</button>
</form>
<?php akhir(); ?>
