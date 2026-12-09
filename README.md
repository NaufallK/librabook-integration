# LibraBook

LibraBook adalah aplikasi web perpustakaan berbasis Laravel dan PostgreSQL. Aplikasi ini mengelola katalog buku, pengajuan peminjaman anggota, persetujuan petugas, serah terima, pengembalian, perpindahan rak, dan laporan.

## Teknologi

- Laravel 13
- PHP 8.4+
- PostgreSQL
- Blade dan Bootstrap 5 melalui CDN
- PHPUnit dan Laravel Pint

## Role dan akses

| Fitur | Guest | Anggota | Petugas |
|---|---:|---:|---:|
| Katalog publik | R | R | CRUD |
| Kategori | - | - | CRUD |
| Rak | - | - | CRUD |
| Buku | R | R | CRUD |
| Pengajuan peminjaman | - | C, R milik sendiri | R |
| Persetujuan/penolakan | - | - | U |
| Serah terima | - | R milik sendiri | C, R |
| Pengembalian | - | - | C, R |
| Perpindahan rak | - | - | C, R |
| Laporan dan rekap | - | - | R |

Pembatasan akses diterapkan oleh middleware role di server. Akses role yang tidak berwenang menghasilkan HTTP 403.

## Alur transaksi

1. **T1 Pengajuan**: anggota membuat satu header `loans` dan satu atau lebih `loan_details`. Stok hanya divalidasi.
2. **T2 Persetujuan**: petugas menyetujui atau menolak. Saat disetujui, stok dikunci dan berkurang tepat satu kali dalam transaksi database.
3. **T3 Serah terima**: petugas mencatat handover dan mengubah status menjadi `dipinjam`. Stok tidak dikurangi lagi.
4. **T4 Pengembalian**: petugas mengembalikan stok sesuai jumlah, menyimpan riwayat, dan menghitung denda keterlambatan. Pengembalian sebagian tetap berstatus `dipinjam`.
5. **T5 Perpindahan rak**: petugas memindahkan buku ke rak aktif yang kapasitasnya mencukupi dan sistem mencatat riwayat perpindahan.

Laporan menggunakan Query Builder dengan join, agregasi, `groupBy`, dan `DATE_TRUNC` PostgreSQL.

## Instalasi

```bash
cp .env.example .env
composer install
php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve
```

Atur koneksi PostgreSQL pada `.env`:

```dotenv
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=librabook
DB_USERNAME=postgres
DB_PASSWORD=secret
```

Seeder mengisi enam kategori, enam rak, enam buku, dan dua akun demo. Tidak ada transaksi dummy sehingga alur dapat didemokan dari awal.

## Akun demo

| Role | Email | Password |
|---|---|---|
| Petugas | `petugas@librabook.test` | `password123` |
| Anggota | `anggota@librabook.test` | `password123` |

## Pengujian

```bash
php artisan test --compact
php vendor/bin/pint --test
```

## ERD dan pembagian kerja

ERD tersedia di [`docs/erd.md`](docs/erd.md). Pembagian anggota dan tanggung jawab fitur perlu dilengkapi oleh tim sebelum pengumpulan karena nama anggota tidak tersedia di repository ini.
