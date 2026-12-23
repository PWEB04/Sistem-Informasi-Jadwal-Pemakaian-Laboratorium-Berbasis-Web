<?php
declare(strict_types=1);
require_once 'db.php';

/** @return array<int,string> id => nama */
function daftarLab(): array {
    return db()->query('SELECT id, nama FROM lab ORDER BY id')->fetchAll(PDO::FETCH_KEY_PAIR);
}

/** @return array<int,string> id => nama */
function daftarPeralatan(): array {
    return db()->query('SELECT id, nama FROM peralatan ORDER BY id')->fetchAll(PDO::FETCH_KEY_PAIR);
}

function rapikan(array $r): array {
    $r['id']      = (int) $r['id'];
    $r['lab_id']  = (int) $r['lab_id'];
    $r['jam']     = (int) $r['jam'];
    $r['menit']   = (int) $r['menit'];
    $r['durasi']  = (float) $r['durasi'];
    $r['peserta'] = (int) $r['peserta'];
    $r['peralatan']     = $r['alat_nama'] === null ? [] : explode(',', $r['alat_nama']);
    $r['peralatan_ids'] = $r['alat_id']   === null ? [] : array_map('intval', explode(',', $r['alat_id']));
    unset($r['alat_nama'], $r['alat_id']);
    return $r;
}

const SQL_JADWAL = "SELECT j.id, j.kode, j.lab_id, l.nama AS lab, j.kegiatan, j.hari, j.jam, j.menit,
        j.durasi, j.peserta,
        GROUP_CONCAT(p.nama ORDER BY p.id SEPARATOR ',') AS alat_nama,
        GROUP_CONCAT(p.id   ORDER BY p.id SEPARATOR ',') AS alat_id
    FROM jadwal j
    JOIN lab l ON l.id = j.lab_id
    LEFT JOIN jadwal_peralatan jp ON jp.jadwal_id = j.id
    LEFT JOIN peralatan p ON p.id = jp.peralatan_id";

// READ (semua)
function ambilJadwal(): array {
    $rows = db()->query(SQL_JADWAL . " GROUP BY j.id ORDER BY j.id")->fetchAll();
    return array_map('rapikan', $rows);
}

// READ (satu)
function ambilSatuJadwal(int $id): ?array {
    $st = db()->prepare(SQL_JADWAL . " WHERE j.id = ? GROUP BY j.id");
    $st->execute([$id]);
    $r = $st->fetch();
    return $r ? rapikan($r) : null;
}

// CREATE (id == null) atau UPDATE (id terisi); mengembalikan id
function simpanJadwal(array $d, ?int $id = null): int {
    $pdo = db();
    $pdo->beginTransaction();
    try {
        $nilai = [$d['lab_id'], $d['kegiatan'], $d['hari'], $d['jam'], $d['menit'],
                  $d['durasi'], $d['peserta']];
        if ($id === null) {
            $pdo->prepare('INSERT INTO jadwal (lab_id, kegiatan, hari, jam, menit, durasi, peserta)
                           VALUES (?,?,?,?,?,?,?)')->execute($nilai);
            $id = (int) $pdo->lastInsertId();
            $pdo->prepare('UPDATE jadwal SET kode = ? WHERE id = ?')
                ->execute([sprintf('J%02d', $id), $id]);
        } else {
            $pdo->prepare('UPDATE jadwal SET lab_id=?, kegiatan=?, hari=?, jam=?, menit=?,
                           durasi=?, peserta=? WHERE id=?')->execute([...$nilai, $id]);
        }
        $pdo->prepare('DELETE FROM jadwal_peralatan WHERE jadwal_id = ?')->execute([$id]);
        $ins = $pdo->prepare('INSERT INTO jadwal_peralatan (jadwal_id, peralatan_id) VALUES (?,?)');
        foreach ($d['peralatan'] as $pid) $ins->execute([$id, $pid]);
        $pdo->commit();
        return $id;
    } catch (Throwable $e) {
        $pdo->rollBack();
        throw $e;
    }
}

// DELETE
function hapusJadwal(int $id): bool {
    $st = db()->prepare('DELETE FROM jadwal WHERE id = ?');
    $st->execute([$id]);
    return $st->rowCount() > 0;
}
