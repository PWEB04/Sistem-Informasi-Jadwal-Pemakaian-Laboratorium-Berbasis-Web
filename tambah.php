<?php
require 'lib.php';
require 'form_jadwal.php';

wajibLogin();

$labList  = daftarLab();
$alatList = daftarPeralatan();

$nilai = ['kegiatan' => '', 'lab' => '', 'hari' => '', 'jam' => '',
          'durasi' => '', 'peserta' => '', 'peralatan' => []];
$err = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cekCsrf();
    // sticky form: isian pengguna ditampilkan kembali
    foreach (['kegiatan', 'lab', 'hari', 'jam', 'durasi', 'peserta'] as $k)
        $nilai[$k] = teks($_POST, $k);
    $nilai['peralatan'] = array_values(array_filter(
        array_map(fn($v) => filter_var($v, FILTER_VALIDATE_INT), (array) ($_POST['peralatan'] ?? [])),
        fn($v) => $v !== false));

    [$baru, $err] = validasi($_POST, $labList, $alatList);
    if (!$err) {
        try {
            $id = simpanJadwal($baru);
            $_SESSION['flash'] = sprintf("Jadwal J%02d tersimpan", $id);
            header('Location: index.php');
            exit;
        } catch (PDOException $ex) {
            error_log($ex->getMessage());
            $err['umum'] = "Gagal menyimpan ke database, coba lagi.";
        }
    }
}
awal("Tambah jadwal");
?>
<h2>Tambah Jadwal Pemakaian Lab</h2>
<?php if (isset($err['umum'])): ?><p class="err" role="alert"><?= e($err['umum']) ?></p><?php endif; ?>
<?php tampilForm($nilai, $err, 'tambah.php', $labList, $alatList, 'Simpan'); ?>
<?php akhir(); ?>
