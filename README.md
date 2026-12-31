---
title: Tinggal.in
emoji: 🏠
colorFrom: green
colorTo: green
sdk: docker
app_port: 7860
pinned: false
---

# Tinggal-in – Kost Management System

Tinggal-in adalah aplikasi berbasis web untuk membantu pengelolaan kos secara lebih terstruktur. Aplikasi ini menyediakan fitur untuk mengelola kamar, penghuni, pembayaran, laporan keuangan, serta kebutuhan operasional kos.

## Tech Stack

- **Backend:** PHP, Laravel
- **Frontend:** Laravel Blade, Bootstrap, JavaScript
- **Database:** TiDB Cloud (MySQL Compatible)
- **Charts:** Chart.js
- **Icons:** Bootstrap Icons
- **Font:** Plus Jakarta Sans

## User Roles

Tinggal-in memiliki tiga jenis pengguna dengan hak akses yang berbeda:

### 1. Owner

Owner memiliki akses untuk mengelola dan memantau keseluruhan operasional kos, seperti:

- Dashboard dan ringkasan informasi kos.
- Pengelolaan kamar dan harga sewa.
- Pengelolaan akun admin.
- Pengelolaan data penghuni.
- Pemantauan pembayaran.
- Laporan keuangan.

### 2. Admin

Admin bertanggung jawab terhadap kegiatan operasional sehari-hari, seperti:

- Mengelola data kamar dan penghuni.
- Mengelola proses check-in dan check-out.
- Memantau dan memverifikasi pembayaran.
- Mengelola keluhan penghuni.
- Mengelola laporan maintenance.

### 3. Tenant

Tenant dapat menggunakan aplikasi untuk:

- Melihat informasi kamar.
- Melihat tagihan pembayaran.
- Mengunggah bukti pembayaran.
- Melihat status dan riwayat pembayaran.
- Mengirim keluhan atau laporan maintenance.

## Main Features

- **Dashboard:** Menampilkan ringkasan informasi sesuai role pengguna.
- **Room Management:** Mengelola informasi kamar dan harga sewa.
- **Tenant Management:** Mengelola data penghuni kos.
- **Payment Management:** Mengelola tagihan, pembayaran, dan verifikasi bukti pembayaran.
- **Financial Reports:** Menampilkan laporan keuangan berdasarkan periode.
- **Complaint & Maintenance:** Mengelola keluhan dan kebutuhan perbaikan fasilitas.
- **User Authentication:** Mengatur proses login dan akses berdasarkan role.

## Project Structure

Proyek ini menggunakan konsep Model-View-Controller (MVC) dari Laravel.

```text
app/
├── Http/
│   ├── Controllers/
│   └── Middleware/
├── Models/

database/
├── migrations/
└── seeders/

resources/
└── views/
    ├── layouts/
    ├── owner/
    ├── admin/
    └── tenant/

routes/
└── web.php
```

## Concepts Applied

Pengembangan Tinggal-in juga menerapkan konsep yang dipelajari dalam mata kuliah Web Programming, antara lain:

- **Laravel & MVC:** Memisahkan Model, View, dan Controller.
- **Routing & Controller:** Mengatur URL dan alur proses aplikasi.
- **Blade Template Engine:** Menggunakan template, conditional statements, dan looping.
- **Database Migration:** Mengatur struktur tabel database.
- **Eloquent ORM & Relationships:** Mengelola data dan hubungan antar-model.
- **CRUD:** Membuat, membaca, memperbarui, dan menghapus data.
- **Form Validation:** Memvalidasi input pengguna.
- **Seeder:** Menyediakan data awal untuk kebutuhan pengujian.
- **Middleware:** Mengatur akses halaman berdasarkan role.
- **Session & Authentication:** Mengelola sesi dan autentikasi pengguna.
- **Localization:** Mendukung pengaturan bahasa aplikasi.

## Installation & Setup

### Requirements

Pastikan perangkat sudah memiliki:

- PHP
- Composer
- MySQL-compatible database
- Laravel dependencies

### 1. Clone Repository

```bash
git clone <repository-url>
cd tinggal-in
```

### 2. Install Dependencies

```bash
composer install
```

### 3. Environment Configuration

Salin file `.env.example` menjadi `.env`, kemudian sesuaikan konfigurasi database.

```env
DB_CONNECTION=mysql
DB_HOST=your-database-host
DB_PORT=4000
DB_DATABASE=your-database-name
DB_USERNAME=your-username
DB_PASSWORD=your-password
```

Sesuaikan konfigurasi tersebut dengan informasi database yang digunakan.

### 4. Generate Application Key

```bash
php artisan key:generate
```

### 5. Run Database Migration

```bash
php artisan migrate
```

Jika tersedia seeder untuk data awal:

```bash
php artisan db:seed
```

### 6. Create Storage Link

```bash
php artisan storage:link
```

### 7. Run Application

```bash
php artisan serve
```

Buka aplikasi melalui:

```text
http://127.0.0.1:8000
```

## Demo Accounts

Akun berikut digunakan untuk kebutuhan demonstrasi aplikasi.

| Role   | Email                                          |
| ------ | ---------------------------------------------- |
| Owner  | [owner@tinggal.in](mailto\:owner@tinggal.in)   |
| Admin  | [admin@tinggal.in](mailto\:admin@tinggal.in)   |
| Tenant | [tenant@tinggal.in](mailto\:tenant@tinggal.in) |

**Password:** `password123`

## Notes

- Pastikan konfigurasi database sudah sesuai sebelum menjalankan migration.
- Jangan membagikan file `.env` karena berisi informasi konfigurasi dan kredensial.
- Tampilan frontend menggunakan asset CDN sehingga tidak memerlukan proses npm build untuk menjalankan aplikasi dalam konfigurasi proyek ini.

## Project Purpose

Tinggal-in dikembangkan sebagai proyek pembelajaran Web Programming dengan menerapkan konsep pengembangan aplikasi web menggunakan Laravel, pengelolaan database, serta implementasi fitur berdasarkan kebutuhan masing-masing pengguna.

## Menjalankan lokal

```bash
cd tinggalin
composer install
cp .env.example .env && php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed      # data demo: owner@ / admin@ / tenant@tinggal.in, password: password123
php artisan serve
```

## Deploy gratis: TiDB Cloud + Hugging Face Spaces

Bukti pembayaran disimpan di database (diperkecil menjadi JPEG) dan hanya dapat dibuka setelah login,
jadi aplikasi tidak butuh disk permanen.

1. **Database** — di tidbcloud.com buat cluster *Serverless* → **Connect** → catat host, port (4000), user (`xxxx.root`), password. Jalankan `CREATE DATABASE tinggalin;` di SQL Editor.
2. **Space** — di huggingface.co → *New Space* → SDK **Docker** (Blank), visibility sesuai kebutuhan.
3. **Push kode** ke Space (repo ini sudah berisi `Dockerfile` dan front matter di atas):
   ```bash
   git remote add space https://huggingface.co/spaces/USERNAME/NAMA-SPACE
   git push space main
   ```
   (git akan meminta username dan *access token* HF dengan izin write.)
4. **Settings → Variables and secrets** — isi sesuai `tinggalin/.env.production.example`. Minimal:
   - Secrets: `APP_KEY`, `DB_PASSWORD`, `OWNER_PASSWORD`
   - Variables: `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://USERNAME-NAMA-SPACE.hf.space`, `DB_CONNECTION=mysql`, `DB_HOST`, `DB_PORT=4000`, `DB_DATABASE=tinggalin`, `DB_USERNAME`, `SESSION_SECURE_COOKIE=true`, `SESSION_SAME_SITE=none`, `OWNER_EMAIL`
   - `OWNER_PASSWORD` harus minimal 10 karakter. Password ini hanya dipakai untuk membuat akun owner jika belum ada; jika provisioning gagal, startup berhenti dan penyebabnya tampil di log deploy.
   - Opsional: `SEED_DEMO=true` untuk mengisi data demo sekali saja.
5. Space akan build dan start; migrasi tabel berjalan otomatis. Buka `https://USERNAME-NAMA-SPACE.hf.space` (alamat langsung, bukan halaman huggingface.co) lalu login.
6. Setelah bisa login, **hapus `OWNER_PASSWORD`** dari Secrets.

Untuk reset password Owner tanpa mengubah data akun lain, jalankan perintah ini dari shell service:

```bash
php artisan tinggal:create-owner --password-only
```

Email diambil dari `OWNER_EMAIL`; password baru dimasukkan secara interaktif.

Catatan: Space gratis dapat tidur saat lama tidak diakses dan akan bangun lagi saat ada kunjungan.

