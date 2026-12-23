-- Jalankan sekali: mysql -u root -p < schema.sql
CREATE DATABASE IF NOT EXISTS jadwal_lab CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE jadwal_lab;

DROP TABLE IF EXISTS jadwal_peralatan;
DROP TABLE IF EXISTS jadwal;
DROP TABLE IF EXISTS peralatan;
DROP TABLE IF EXISTS lab;

CREATE TABLE lab (
    id   INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(40) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE peralatan (
    id   INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(40) NOT NULL UNIQUE
) ENGINE=InnoDB;

-- relasi 1-N: satu lab punya banyak jadwal
CREATE TABLE jadwal (
    id       INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    kode     VARCHAR(10) NULL UNIQUE,
    lab_id   INT UNSIGNED NOT NULL,
    kegiatan VARCHAR(60) NOT NULL,
    hari     ENUM('Senin','Selasa','Rabu','Kamis','Jumat') NOT NULL,
    jam      TINYINT UNSIGNED NOT NULL,
    menit    TINYINT UNSIGNED NOT NULL DEFAULT 0,
    durasi   DECIMAL(3,1) NOT NULL,
    peserta  TINYINT UNSIGNED NOT NULL,
    CONSTRAINT fk_jadwal_lab FOREIGN KEY (lab_id) REFERENCES lab(id)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- relasi N-M: satu jadwal memakai banyak peralatan
CREATE TABLE jadwal_peralatan (
    jadwal_id    INT UNSIGNED NOT NULL,
    peralatan_id INT UNSIGNED NOT NULL,
    PRIMARY KEY (jadwal_id, peralatan_id),
    CONSTRAINT fk_jp_jadwal FOREIGN KEY (jadwal_id) REFERENCES jadwal(id) ON DELETE CASCADE,
    CONSTRAINT fk_jp_alat   FOREIGN KEY (peralatan_id) REFERENCES peralatan(id) ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO lab (id, nama) VALUES
 (1,'Lab Dasar'),(2,'Lab Tenaga'),(3,'Lab Mikrokontroler'),(4,'Lab Jaringan'),(5,'Lab Robotika');

INSERT INTO peralatan (id, nama) VALUES
 (1,'Proyektor'),(2,'Osiloskop'),(3,'Catu daya'),(4,'Komputer');

INSERT INTO jadwal (id, kode, lab_id, kegiatan, hari, jam, menit, durasi, peserta) VALUES
 (1,'J01',1,'Praktikum Rangkaian Listrik','Senin',8,0,3,28),
 (2,'J02',1,'Praktikum Elektronika Dasar','Selasa',13,0,3,20),
 (3,'J03',2,'Praktikum Mesin Listrik','Senin',10,0,3,30),
 (4,'J04',2,'Praktikum Sistem Tenaga','Rabu',8,0,4,24),
 (5,'J05',3,'Praktikum Mikrokontroler','Rabu',13,0,3,27),
 (6,'J06',3,'Pelatihan Arduino','Kamis',15,0,2,15),
 (7,'J07',4,'Praktikum Jaringan Komputer','Selasa',9,0,3,30),
 (8,'J08',4,'Ujian Sertifikasi','Jumat',8,0,2,12),
 (9,'J09',1,'Asistensi Praktikum','Kamis',16,0,2,10),
 (10,'J10',2,'Penelitian Skripsi','Jumat',13,0,3,6),
 (11,'J11',5,'Praktikum IoT','Rabu',15,0,3,30);

INSERT INTO jadwal_peralatan (jadwal_id, peralatan_id) VALUES
 (1,2),(1,3),(2,2),(3,3),(4,3),(4,4),(5,4),(6,4),(6,1),(7,4),(7,1),(8,4),(10,2),(11,3);
