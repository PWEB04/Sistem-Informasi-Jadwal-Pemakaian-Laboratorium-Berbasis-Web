<?php
require 'lib.php';
require 'form_jadwal.php';

wajibLogin();

$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
$lama = $id === false || $id === null ? null : ambilSatuJadwal($id);
if ($lama === null) {
    http_response_code(404);
    $_SESSION['flash'] = "Jadwal tidak ditemukan";
    header('Location: index.php');
    exit;
}

$labList  = daftarLab();
$alatList = daftarPeralatan();
$err = [];

// nilai awal diambil dari database
$nilai = [
    'kegiatan' => $lama['kegiatan'],
    'lab'      => (string) $lama['lab_id'],
    'hari'     => $lama['hari'],
    'jam'      => sprintf('%02d.%02d', $lama['jam'], $lama['menit']),
    'durasi'   => (string) $lama['durasi'],
    'peserta'  => (string) $lama['peserta'],
    'peralatan' => $lama['peralatan_ids'],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cekCsrf();
    foreach (['kegiatan', 'lab', 'hari', 'jam', 'durasi', 'peserta'] as $k)
        $nilai[$k] = teks($_POST, $k);
    $nilai['peralatan'] = array_values(array_filter(
        array_map(fn($v) => filter_var($v, FILTER_VALIDATE_INT), (array) ($_POST['peralatan'] ?? [])),
        fn($v) => $v !== false));

    [$baru, $err] = validasi($_POST, $labList, $alatList);
    if (!$err) {
        try {
            simpanJadwal($baru, $id);
            $_SESSION['flash'] = "Jadwal {$lama['kode']} diperbarui";
            header('Location: index.php');
            exit;
        } catch (PDOException $ex) {
            error_log($ex->getMessage());
            $err['umum'] = "Gagal memperbarui database, coba lagi.";
        }
    }
}
awal("Ubah jadwal");
?>
<h2>Ubah Jadwal <?= e((string) $lama['kode']) ?></h2>
<?php if (isset($err['umum'])): ?><p class="err" role="alert"><?= e($err['umum']) ?></p><?php endif; ?>
<?php tampilForm($nilai, $err, 'ubah.php?id=' . $id, $labList, $alatList, 'Perbarui'); ?>
<?php akhir(); ?>
