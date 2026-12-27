<?php
// Tampilan form dipakai bersama oleh tambah.php dan ubah.php
function tampilForm(array $nilai, array $err, string $action, array $labList, array $alatList, string $tombol): void { ?>                                                                                                                   
<form method="post" action="<?= e($action) ?>" data-validasi novalidate>
<input type="hidden" name="csrf" value="<?= e(csrf()) ?>">

<p><label for="kegiatan">Kegiatan</label><br>
<input id="kegiatan" name="kegiatan" maxlength="60" value="<?= e($nilai['kegiatan']) ?>">
<span class="galat" data-err="kegiatan"><?= e($err['kegiatan'] ?? '') ?></span></p>

<p><label for="lab">Lab</label><br>
<select id="lab" name="lab">
<option value="">-- pilih --</option>
<?php foreach ($alatList as $id => $nama): ?>
<label><input type="checkbox" name="peralatan[]" value="<?= (int) $id ?>"
<?= in_array($id, $nilai['peralatan'], true) ? 'checked' : '' ?>> <?= e($nama) ?></label>
<?php endforeach; ?>
</select>
<span class="galat" data-err="lab"><?= e($err['lab'] ?? '') ?></span></p>

<fieldset><legend>Hari</legend>
<?php foreach (HARI as $h): ?>
<label><input type="radio" name="hari" value="<?= e($h) ?>"
<?= $h === $nilai['hari'] ? 'checked' : '' ?>> <?= e($h) ?></label>
<?php endforeach; ?>
<span class="galat" data-err="hari"><?= e($err['hari'] ?? '') ?></span></fieldset>

<p><label for="jam">Jam mulai (06.00 - 17.00 WIB, contoh 08.30)</label><br>
<input id="jam" name="jam" type="text" size="8" value="<?= e($nilai['jam']) ?>">
<span class="galat" data-err="jam"><?= e($err['jam'] ?? '') ?></span></p>

<p><label for="durasi">Durasi (jam, contoh 1.5)</label><br>
<input id="durasi" name="durasi" type="text" size="8" value="<?= e($nilai['durasi']) ?>">
<span class="galat" data-err="durasi"><?= e($err['durasi'] ?? '') ?></span></p>

<p><label for="peserta">Jumlah peserta (1 - 40)</label><br>
<input id="peserta" name="peserta" type="text" size="4" value="<?= e($nilai['peserta']) ?>">
<span class="galat" data-err="peserta"><?= e($err['peserta'] ?? '') ?></span></p>

<fieldset><legend>Peralatan yang dipakai</legend>
<?php foreach ($alatList as $id => $nama): ?>
<label><input type="checkbox" name="peralatan[]" value="<?= $id ?>"
<?= in_array($id, $nilai['peralatan'], true) ? 'checked' : '' ?>> <?= e($nama) ?></label>
<?php endforeach; ?></fieldset>

<p><button type="submit"><?= e($tombol) ?></button> <a href="index.php">Batal</a></p>
</form>
<?php }
