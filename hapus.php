<?php
require 'lib.php';

wajibLogin();

// hapus hanya lewat POST + token CSRF (bukan link GET)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}
cekCsrf();

$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
if ($id === false || $id === null) {
    $_SESSION['flash'] = "ID jadwal tidak valid";
} else {
    try {
        $_SESSION['flash'] = hapusJadwal($id)
            ? "Jadwal berhasil dihapus"
            : "Jadwal tidak ditemukan";
    } catch (PDOException $ex) {
        error_log($ex->getMessage());
        $_SESSION['flash'] = "Gagal menghapus jadwal";
    }
}
header('Location: index.php');
exit;
