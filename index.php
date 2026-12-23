<?php
require 'lib.php';

$data   = ambilJadwal();
$labList = daftarLab();
$login  = isset($_SESSION['user']);

$kapasitas = filter_var($_GET['kapasitas'] ?? $_COOKIE['kapasitas'] ?? 30,
    FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 100, 'default' => 30]]);

$lab = $_GET['lab'] ?? 'SEMUA';
if ($lab !== 'SEMUA' && !in_array($lab, $labList, true)) $lab = 'SEMUA';
$status = $_GET['status'] ?? 'SEMUA';
if (!in_array($status, STATUS, true)) $status = 'SEMUA';

$tampil = array_filter($data, fn($d) =>
    ($lab === 'SEMUA' || $d['lab'] === $lab) &&
    ($status === 'SEMUA' || statusPemakaian($d['peserta'], $kapasitas) === $status));
$jamPakai = array_column($tampil, "durasi");

awal("Jadwal");
?>
<h2>Jadwal Pemakaian Lab (kapasitas <?= $kapasitas ?> orang)</h2>

<form method="get" class="filter">
<label>Lab
<select name="lab">
<option value="SEMUA">SEMUA LAB</option>
<?php foreach ($labList as $l): ?>
<option <?= $l === $lab ? 'selected' : '' ?>><?= e($l) ?></option>
<?php endforeach; ?>
</select></label>
<label>Status
<select name="status">
<?php foreach (STATUS as $s): ?>
<option <?= $s === $status ? 'selected' : '' ?>><?= e($s) ?></option>
<?php endforeach; ?>
</select></label>
<button>Filter</button>
<label class="cari">Cari kegiatan
<input type="search" id="cari" placeholder="ketik untuk mencari..." autocomplete="off"></label>
</form>

<div class="tabel-scroll">
<table id="tabel-jadwal">
<thead>
<tr><th>ID</th><th>Lab</th><th>Kegiatan</th><th>Hari</th><th>Waktu</th><th>Sesi</th><th>Peserta</th><th>Peralatan</th><th>Status</th><?php if ($login): ?><th>Aksi</th><?php endif; ?></tr>
</thead>
<tbody>
<?php foreach ($tampil as $d): ?>
<tr data-cari="<?= e(mb_strtolower($d['kegiatan'] . ' ' . $d['lab'] . ' ' . $d['hari'])) ?>">
<td><?= e((string) $d['kode']) ?></td>
<td><?= e($d['lab']) ?></td>
<td><?= e($d['kegiatan']) ?></td>
<td><?= e($d['hari']) ?></td>
<td><?= formatWaktu($d['jam'], $d['menit'], $d['durasi']) ?></td>
<td><?= sesiHari($d['jam']) ?></td>
<td><?= $d['peserta'] ?></td>
<td><?= e(implode(", ", $d['peralatan'])) ?></td>
<td><?= statusPemakaian($d['peserta'], $kapasitas) ?></td>
<?php if ($login): ?>
<td class="aksi">
<a href="ubah.php?id=<?= $d['id'] ?>">Ubah</a>
<form method="post" action="hapus.php" class="form-hapus" data-nama="<?= e($d['kegiatan']) ?>">
<input type="hidden" name="csrf" value="<?= e(csrf()) ?>">
<input type="hidden" name="id" value="<?= $d['id'] ?>">
<button type="submit" class="bahaya">Hapus</button>
</form>
</td>
<?php endif; ?>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>
<p id="tidak-ada" hidden>Tidak ada kegiatan yang cocok.</p>

<?php if ($tampil): ?>
<?php $st = statistik($jamPakai); ?>
<p>Total pemakaian: <?= array_sum($jamPakai) ?> jam ·
   Rata-rata: <?= rataRata($jamPakai) ?> jam/kegiatan ·
   Terpendek <?= $st['min'] ?> jam · Terpanjang <?= $st['maks'] ?> jam</p>
<?php endif; ?>

<h3>Jam pakai per lab</h3>
<ul>
<?php foreach ($labList as $l): ?>
<?php $baris = array_filter($data, fn($d) => $d['lab'] === $l); ?>
<li><?= e($l) ?>: <?= array_sum(array_column($baris, "durasi")) ?> jam</li>
<?php endforeach; ?>
</ul>
<p><span id="jumlah"><?= count($tampil) ?></span> dari <?= count($data) ?> kegiatan</p>

<dialog id="dialog-hapus" aria-labelledby="judul-hapus">
<form method="dialog">
<h3 id="judul-hapus">Hapus jadwal?</h3>
<p>Jadwal <strong id="nama-hapus"></strong> akan dihapus permanen.</p>
<p><button value="batal">Batal</button> <button value="ya" class="bahaya">Ya, hapus</button></p>
</form>
</dialog>
<?php akhir(); ?>
