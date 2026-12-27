<?php
declare(strict_types=1);

const DB_HOST = 'sql207.infinityfree.com';
const DB_NAME = 'if0_43761141_jadwal_lab';
const DB_USER = 'if0_43761141';
const DB_PASS = '5rvS90HQuE';

function db(): PDO {
    static $pdo = null;

    if ($pdo === null) {
        try {
            $pdo = new PDO(
                "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
                DB_USER,
                DB_PASS,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]
            );
        } catch (PDOException $e) {
            error_log($e->getMessage());
            http_response_code(500);
            exit('Terjadi kesalahan koneksi database.');
        }
    }

    return $pdo;
}
