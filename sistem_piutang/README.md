# 🛒 Grosir Sembako — Modul Piutang

Sistem penagihan & penerimaan piutang untuk aplikasi Grosir Sembako.  
Dibuat dengan **Laravel 12** + **Bootstrap 5**.

---

## 📋 Fitur

- ✅ Login sistem (tanpa register publik)
- ✅ Dashboard dengan grafik & statistik piutang
- ✅ Master Data Konsumen (CRUD)
- ✅ Data Piutang (CRUD + filter status)
- ✅ Input Pembayaran / Penerimaan Piutang
- ✅ Laporan Piutang (filter + export CSV)
- ✅ Laporan Pembayaran
- ✅ Laporan Jatuh Tempo
- ✅ Data sample siap pakai

---

## ⚙️ Cara Install

### 1. Persiapan
Pastikan sudah terinstall:
- PHP 8.2+
- Composer
- MySQL / MariaDB
- XAMPP / Laragon / manual

### 2. Install Dependencies

```bash
cd grosir_piutang
composer install
```

### 3. Setup Database

Buka **phpMyAdmin** atau **MySQL CLI**, lalu jalankan:

```
database/setup_database.sql
```

File ini otomatis membuat database `grosir_sembako` + semua tabel + data sample.

> Alternatif: jalankan `php artisan migrate --seed` setelah mengatur `.env` jika ingin pakai migration Laravel daripada file SQL di atas.

### 4. Konfigurasi .env

File `.env` sudah disertakan (kalau hilang, copy dari `.env.example`). Edit sesuai kebutuhan:

```env
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=grosir_sembako
DB_USERNAME=root
DB_PASSWORD=        ← isi password MySQL kamu jika ada
```

### 5. Generate App Key

```bash
php artisan key:generate
```

### 6. Buat Storage Link & Permission

```bash
php artisan storage:link
chmod -R 775 storage bootstrap/cache
```

### 7. Jalankan Server

```bash
php artisan serve
```

Buka browser: **http://127.0.0.1:8000**

---

## 🔑 Akun Login

| Username | Password  | Role  |
|----------|-----------|-------|
| admin    | admin123  | Admin |
| kasir    | kasir123  | Kasir |

---

## 🗄️ Struktur Database

| Tabel               | Keterangan                        |
|---------------------|-----------------------------------|
| `users`             | Akun pengguna sistem              |
| `konsumen`          | Master data konsumen/pelanggan    |
| `piutang`           | Data piutang per faktur           |
| `pembayaran_piutang`| Riwayat pembayaran piutang        |

---

## 📁 Struktur Project (Laravel 12)

```
grosir_piutang/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Controller.php          ← base controller
│   │   │   ├── AuthController.php
│   │   │   ├── DashboardController.php
│   │   │   ├── KonsumenController.php
│   │   │   ├── PiutangController.php
│   │   │   ├── PembayaranController.php
│   │   │   └── LaporanController.php
│   │   └── Middleware/
│   │       └── CustomAuth.php          ← cek sesi login
│   ├── Models/
│   │   └── User.php
│   └── Providers/
│       └── AppServiceProvider.php      ← rate limiter API
├── bootstrap/
│   ├── app.php                         ← konfigurasi routing/middleware (gaya Laravel 11/12)
│   └── providers.php                   ← daftar service provider
├── database/
│   ├── migrations/        ← migration Laravel
│   ├── seeders/           ← seeder data sample
│   └── setup_database.sql ← SQL siap pakai (GUNAKAN INI)
├── resources/views/
│   ├── auth/login.blade.php
│   ├── layouts/app.blade.php
│   ├── dashboard/
│   ├── konsumen/
│   ├── piutang/
│   ├── pembayaran/
│   └── laporan/
└── routes/
    ├── web.php
    ├── api.php
    └── console.php
```

---

## 🔄 Catatan Migrasi ke Laravel 12

Project ini sebelumnya ditulis dengan struktur Laravel 10 (memakai `app/Http/Kernel.php`,
`app/Console/Kernel.php`, `app/Providers/RouteServiceProvider.php`, dan
`app/Exceptions/Handler.php`). Sejak Laravel 11, struktur tersebut sudah tidak dipakai lagi
dan digantikan oleh satu file terpusat: **`bootstrap/app.php`**. Yang sudah disesuaikan:

- ❌ `app/Http/Kernel.php`, `app/Console/Kernel.php`, `app/Providers/RouteServiceProvider.php`,
  `app/Exceptions/Handler.php` → dihapus, fungsinya kini ada di `bootstrap/app.php` &
  `app/Providers/AppServiceProvider.php`.
- ❌ Middleware bawaan (`Authenticate`, `EncryptCookies`, `TrimStrings`, `VerifyCsrfToken`, dll.)
  → dihapus karena sudah otomatis aktif di Laravel 12. Hanya `CustomAuth` (middleware
  custom buatan project ini) yang tetap dipertahankan, didaftarkan sebagai alias
  `auth.custom` di `bootstrap/app.php`.
- ✅ `app/Http/Controllers/Controller.php` → ditambahkan (file ini hilang di paket asli,
  padahal semua controller men-extend class ini).
- ✅ `bootstrap/providers.php` → ditambahkan untuk mendaftarkan service provider
  (menggantikan array `providers` di `config/app.php`).
- ✅ `public/index.php` & `artisan` → diperbarui memakai `handleRequest()` /
  `handleCommand()` sesuai gaya Laravel 11/12.
- ✅ `composer.json` → `laravel/framework` dinaikkan ke `^12.0`, `laravel/sanctum` ke `^4.0`,
  PHP minimum ke `^8.2`.
- ✅ `.env.example` → ditambahkan (sebelumnya tidak ada).
- 🧹 Folder sampah hasil bug penulisan path (`{app`, `{bootstrap`, dst.) dari zip lama
  sudah dibuang.

Tidak ada perubahan pada logic controller, query, view, atau migration — semuanya
masih persis sama seperti sebelumnya.

---

## ❓ Catatan

- Modul ini **hanya bagian Piutang** dari sistem Grosir Sembako
- Untuk digabung dengan modul lain (penjualan, pembelian, dsb.), tambahkan ke project Laravel yang sama
- Database: `grosir_sembako` (shared dengan modul lain)
- Password di-hash dengan **bcrypt** (Laravel `Hash::make`)
