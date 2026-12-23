<?php
declare(strict_types=1);
session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Lax',
    'secure'   => !empty($_SERVER['HTTPS']),
]);
session_start();

require_once 'model.php';

const HARI   = ["Senin", "Selasa", "Rabu", "Kamis", "Jumat"];
const STATUS = ["SEMUA", "TERSEDIA", "HAMPIR PENUH", "PENUH"];

// ---- helper umum ----
function e(string $s): string {
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

function csrf(): string {
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(16));
}

function cekCsrf(): void {
    if (!hash_equals(csrf(), (string) ($_POST['csrf'] ?? ''))) {
        http_response_code(403);
        exit('Token tidak valid');
    }
}

function wajibLogin(): void {
    if (!isset($_SESSION['user'])) { header('Location: login.php'); exit; }
}

function statusPemakaian(int $peserta, int $kapasitas = 30): string {
    if ($peserta >= $kapasitas) return "PENUH";
    elseif ($peserta >= $kapasitas * 0.8) return "HAMPIR PENUH";
    return "TERSEDIA";
}

function sesiHari(int $jam): string {
    return match (true) {
        $jam >= 15 => "SORE",
        $jam >= 12 => "SIANG",
        default    => "PAGI",
    };
}

function formatWaktu(int $jam, int $menit, float $durasi): string {
    $mulai = $jam * 60 + $menit;
    $selesai = $mulai + (int) round($durasi * 60);
    return sprintf("%02d.%02d-%02d.%02d", intdiv($mulai, 60), $mulai % 60,
                   intdiv($selesai, 60), $selesai % 60);
}

function rataRata(array $nilai): float {
    return round(array_sum($nilai) / count($nilai), 2);
}

function statistik(array $nilai): array {
    return [
        "min"  => min($nilai),
        "maks" => max($nilai),
        "rata" => round(array_sum($nilai) / count($nilai), 2),
    ];
}

function teks(array $in, string $kunci): string {
    $v = $in[$kunci] ?? '';
    return is_string($v) ? trim($v) : '';
}

// ---- validasi sisi server (selalu dijalankan walau JS dimatikan) ----
function validasi(array $in, array $labList, array $alatList): array {
    $err = [];

    $kegiatan = teks($in, 'kegiatan');
    if (mb_strlen($kegiatan) < 4 || mb_strlen($kegiatan) > 60)
        $err['kegiatan'] = "Kegiatan 5 sampai 60 karakter";

    $labId = filter_var(teks($in, 'lab'), FILTER_VALIDATE_INT);
    if ($labId === false || !isset($labList[$labId]))
        $err['lab'] = "Pilih lab dari daftar";

    $hari = teks($in, 'hari');
    if (!in_array($hari, HARI, true))
        $err['hari'] = "Pilih hari dari daftar";

    $jam = $menit = false;
    if (preg_match('/^(\d{1,2})(?:[.:](\d{2}))?$/', teks($in, 'jam'), $m)) {
        $j = (int) $m[1];
        $mn = (int) ($m[2] ?? 0);
        if ($mn <= 59 && $j * 60 + $mn >= 6 * 60 && $j * 60 + $mn <= 17 * 60) {
            $jam = $j;
            $menit = $mn;
        }
    }
    if ($jam === false)
        $err['jam'] = "Jam mulai 06.00 s.d. 17.00 WIB (contoh: 08.30)";

    $durasi = filter_var(str_replace(',', '.', teks($in, 'durasi')), FILTER_VALIDATE_FLOAT,
        ['options' => ['min_range' => 0.5, 'max_range' => 4]]);
    if ($durasi === false)
        $err['durasi'] = "Durasi berupa angka 0.5 s.d. 4 jam (contoh: 1.5)";
    elseif ($jam !== false && $jam * 60 + $menit + $durasi * 60 > 18 * 60)
        $err['durasi'] = "Kegiatan harus selesai paling lambat pukul 18.00";

    $peserta = filter_var(teks($in, 'peserta'), FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1, 'max_range' => 40]]);
    if ($peserta === false)
        $err['peserta'] = "Peserta berupa angka 1 s.d. 40";

    $alat = [];
    foreach ((array) ($in['peralatan'] ?? []) as $v) {
        $id = filter_var($v, FILTER_VALIDATE_INT);
        if ($id !== false && isset($alatList[$id])) $alat[$id] = $id;
    }

    return [[
        'lab_id' => $labId, 'kegiatan' => $kegiatan, 'hari' => $hari,
        'jam' => $jam, 'menit' => $menit, 'durasi' => $durasi, 'peserta' => $peserta,
        'peralatan' => array_values($alat),
    ], $err];
}

// ---- kerangka halaman ----
function awal(string $judul): void {
    $halaman = basename($_SERVER['SCRIPT_NAME']);
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
?>
<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($judul) ?> - Jadwal Pemakaian Lab</title>
<link rel="stylesheet" href="assets/style.css">
<script src="assets/app.js" defer></script>
</head><body>
<header>
<nav aria-label="Menu utama">
<a href="index.php" <?= $halaman === 'index.php' ? 'class="aktif" aria-current="page"' : '' ?>>Jadwal</a>
<a href="tambah.php" <?= $halaman === 'tambah.php' ? 'class="aktif" aria-current="page"' : '' ?>>Tambah jadwal</a>
<a href="pengaturan.php" <?= $halaman === 'pengaturan.php' ? 'class="aktif" aria-current="page"' : '' ?>>Pengaturan</a>
<?php if (isset($_SESSION['user'])): ?>
<a href="logout.php">Logout (<?= e($_SESSION['user']) ?>)</a>
<?php else: ?>
<a href="login.php" <?= $halaman === 'login.php' ? 'class="aktif" aria-current="page"' : '' ?>>Login</a>
<?php endif; ?>
</nav>
</header>
<main>
<?php if ($flash): ?>
<p class="ok" role="status" data-flash><?= e($flash) ?></p>
<?php endif; ?>
<?php }

function akhir(): void {
    echo "</main>\n<footer><small>Tugas Kelompok 4 PWEB &middot; Jadwal Pemakaian Lab</small></footer>\n</body></html>";
}
