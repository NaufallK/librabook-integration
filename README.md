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

ERD tersedia di [`docs/erd.md`](docs/erd.md). Pembagian anggota, branch kerja, serta tanggung jawab fitur pada proyek **LibraBook** adalah sebagai berikut:

### 1. Anggota 1 (Ketua) — `[Isi Nama Anggota 1]`
* **Branch:** `feature/setup-rbac-category-loan`
* **Tanggung Jawab & Fitur:**
  * **Setup & Database:** Inisialisasi repository GitHub, konfigurasi Laravel 13 + PostgreSQL, struktur tabel `roles` & `users`, serta `RoleSeeder` dan `UserSeeder`.
  * **Autentikasi & RBAC:** Fitur register (otomatis role `anggota`), login, logout, serta pembatasan hak akses berbasis role menggunakan `RoleMiddleware`.
  * **Master Kategori:** Pengelolaan data kategori buku (CRUD, validasi unik, dan proteksi hapus).
  * **Transaksi T1 (Pengajuan Peminjaman):** Pengajuan peminjaman multi-buku dengan pola header-detail (`loans` & `loan_details`) serta pengecekan stok aman (`DB::transaction` & `lockForUpdate`).

### 2. Anggota 2 — `[Isi Nama Anggota 2]`
* **Branch:** `feature/layout-shelf-approval`
* **Tanggung Jawab & Fitur:**
  * **UI, Layout & Dashboard:** Penyusunan layout utama Blade berbasis Bootstrap 5 & Bootstrap Icons (CDN), halaman depan (`guest`), navigasi dinamis sesuai role, serta dashboard Petugas dan Anggota.
  * **Master Rak:** Pengelolaan data rak penyimpanan buku (CRUD kode rak, lokasi, kapasitas, dan status aktif).
  * **Transaksi T2 (Persetujuan & Penolakan Peminjaman):** Halaman approval petugas untuk menyetujui pengajuan (mengurangi `stock_available` secara atomik) atau menolak pengajuan beserta alasan (`rejection_note`).

### 3. Anggota 3 — `[Isi Nama Anggota 3]`
* **Branch:** `feature/book-handover`
* **Tanggung Jawab & Fitur:**
  * **Master Buku & Pengelolaan Stok:** Pengelolaan data katalog buku (CRUD), relasi foreign key ke kategori dan rak, pencarian (`ilike`) & pagination, serta validasi konsistensi stok total dan stok tersedia.
  * **Transaksi T3 (Serah Terima Buku):** Pencatatan serah terima fisik buku untuk pengajuan berstatus `disetujui` menjadi `dipinjam` (dengan validasi `UNIQUE` pada `loan_id` untuk mencegah serah terima ganda).
  * **Testing & Factories:** Pembuatan model factory (`CategoryFactory`, `ShelfFactory`, `BookFactory`) dan pengujian otomatis PHPUnit (`BookCrudTest`, `HandoverTest`).

### 4. Anggota 4 — `[Isi Nama Anggota 4]`
* **Branch:** `feature/return-transfer-report`
* **Tanggung Jawab & Fitur:**
  * **Transaksi T4 (Pengembalian Buku & Denda):** Pencatatan pengembalian buku secara bertahap maupun penuh (`return_records`), pemulihan stok tersedia, dan perhitungan denda keterlambatan otomatis (`Rp1.000/buku/hari`).
  * **Transaksi T5 (Perpindahan Rak Buku):** Fitur mutasi buku antar rak (`book_transfers`) dengan validasi rak aktif, kecukupan kapasitas rak tujuan, dan syarat seluruh eksemplar buku tersedia.
  * **Laporan & Rekapitulasi:** Halaman laporan berbasis Query Builder (`join`, `SUM`, `COUNT`, `groupBy`, `DATE_TRUNC`) untuk daftar peminjaman, riwayat pengembalian/denda, dan rekap bulanan.
  * **Dokumentasi & Integrasi:** Penyusunan diagram ERD (`docs/erd.md`), dokumentasi `README.md`, serta review Pull Request.


