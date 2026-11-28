# InventarisKu — Tugas Case 3

Aplikasi web manajemen inventaris barang berbasis **Laravel 13**, **Livewire 4**, **Livewire Flux 2**, **Tailwind CSS 4**, dan **Alpine.js**. Proyek ini dibangun sebagai pemenuhan Tugas Case 3 Mata Kuliah Dasar Komputer dan Pemrograman.

## Fitur Utama

- **Autentikasi Mandiri (Hash & Auth):** Halaman login, register, dan logout dibangun mandiri tanpa *starter kit*, menggunakan `Hash::make()`, `Auth::attempt()`, dan regenerasi sesi.
- **Manajemen Inventaris (CRUD):** Tambah, lihat, ubah, pencarian (*real-time search*), filter kategori/kondisi, dan pagination menggunakan Livewire & modal Flux UI.
- **Soft Delete & Restore:** Menghapus barang ke tab *Tong Sampah* (`deleted_at`), memulihkan data (*restore*), atau menghapus secara permanen (`forceDelete`).
- **Database Cache:** Halaman Dashboard memanfaatkan `Cache::remember()` (driver `database`) lengkap dengan timestamp cache, tombol *Refresh Cache*, dan invalidasi cache otomatis saat data berubah.
- **Job, Queue & Schedule:** Audit inventaris di latar belakang melalui `RecordInventoryAuditJob` (`database` queue) serta jadwal pembersihan harian item *soft-delete* lewat `PurgeOldTrashedItemsJob` di `routes/console.php`.
- **UI Responsif & Siap Port Forwarding:** Layout *mobile-friendly* dengan *collapsible sidebar* Flux, tampilan kartu khusus mobile, serta aset produksi Vite (`npm run build`) dan `trustProxies` agar tampilan tetap rapi saat diakses lewat *port forwarding*.

## Tech Stack

- **Backend:** PHP `^8.3` (diuji pada PHP `8.5.4`), Laravel Framework `^13.17`
- **UI & Frontend:** Livewire `^4.4`, Livewire Flux `^2.22`, Tailwind CSS `^4.0`, Alpine.js, Vite `^8.0`
- **Database:** SQLite (default) / MySQL (Laragon)
- **Dev & Testing:** PHPUnit `^12.5`, Laravel Pint, Laravel Pail, Concurrently

## Prasyarat

- PHP >= 8.3 (disarankan 8.5.4)
- Composer
- Node.js & NPM
- Laragon / Git Bash (opsional untuk MySQL & terminal)

## Cara Instalasi

### 1. Clone & Masuk ke Direktori Project

```bash
git clone https://github.com/alyayak/tugas-case3-dkp.git
cd tugas-case3-dkp
```

### 2. Install Dependency Backend & Frontend

```bash
composer install
npm install
```

### 3. Konfigurasi Environment (`.env`)

Salin file `.env.example` menjadi `.env`, lalu buat *application key*:

```bash
copy .env.example .env
php artisan key:generate
```

> Catatan: Proyek ini menggunakan `DB_CONNECTION=sqlite` secara default. Karena `SESSION_DRIVER=database`, `CACHE_STORE=database`, dan `QUEUE_CONNECTION=database` aktif di `.env`, tabel database wajib dimigrasi sebelum aplikasi dijalankan.

### 4. Migrasi & Seeding Database

Jalankan migrasi untuk membuat seluruh tabel (`users`, `sessions`, `cache`, `jobs`, `items`, `audit_logs`) sekaligus mengisi data awal:

```bash
php artisan migrate --seed
```

### 5. Build Aset Frontend & Jalankan Aplikasi

Build aset produksi (disarankan agar Tailwind CSS & Flux tetap rapi saat *port forwarding*):

```bash
npm run build
```

Jalankan server Laravel agar bisa diakses lokal maupun lewat *port forwarding*:

```bash
php artisan serve --host=0.0.0.0 --port=8000
```

Lalu buka di browser: `http://localhost:8000`

Untuk menjalankan *queue worker* (opsional, untuk memproses `RecordInventoryAuditJob`):

```bash
php artisan queue:work
```

> Tip: Tersedia juga script dari `composer.json` seperti `composer run dev` untuk mode pengembangan atau `composer run setup` untuk instalasi cepat.

## Akun Demo Lokal

Setelah menjalankan `php artisan migrate --seed`, akun berikut tersedia untuk login:

| Peran | Email | Password |
| :--- | :--- | :--- |
| Admin Lab | `admin@inventarisku.test` | `password` |
| Mahasiswa Demo | `mahasiswa@inventarisku.test` | `password` |

> Segera ubah atau hapus kredensial demo ini sebelum men-deploy aplikasi ke lingkungan produksi.

## Menjalankan Pengujian

```bash
php artisan test
```