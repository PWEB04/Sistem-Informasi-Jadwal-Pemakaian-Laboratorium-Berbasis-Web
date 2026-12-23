# Jadwal pemakaian lab
Proyek Tugas Kelompok 4 PWEB

## Cara menjalankan
1. Impor database: `mysql -u root -p < schema.sql`
2. Sesuaikan `DB_HOST`, `DB_USER`, `DB_PASS` di `db.php`
3. Jalankan: `php -S localhost:8000` lalu buka http://localhost:8000
4. Login admin untuk tambah/ubah/hapus jadwal (hash password ada di `login.php`)

## Struktur
| File | Peran |
|---|---|
| `db.php` | Koneksi database (PDO) |
| `model.php` | Semua query SQL (CRUD) |
| `lib.php` | Helper, validasi server, kerangka halaman |
| `index.php` | Read: tampil, filter, cari |
| `tambah.php` / `ubah.php` / `hapus.php` | Create / Update / Delete |
| `form_jadwal.php` | Tampilan form bersama |
| `login.php`, `logout.php`, `pengaturan.php` | Sesi, login, cookie kapasitas |
| `assets/app.js` | Validasi form, pencarian langsung, modal hapus |
| `assets/style.css` | Tampilan responsif |

## Basis data
`lab` 1-N `jadwal` N-M `peralatan` (lewat `jadwal_peralatan`).