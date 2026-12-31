# Tinggal.in — Kost Management System

**Tinggal.in** adalah aplikasi web manajemen kos modern berbasis Laravel untuk mengelola katalog kamar publik, penghuni, kontrak sewa (check-in/check-out), tagihan bulanan, pembayaran beserta bukti transfer, komplain fasilitas, laporan keuangan, dan log aktivitas dalam satu platform terpadu.

- **Live Demo (Railway):** [https://tinggalin-production.up.railway.app/](https://tinggalin-production.up.railway.app/)
- **Dokumentasi Teknis (ERD, Route, Validasi, Security):** [DOKUMENTASI.md](DOKUMENTASI.md)
- **Panduan Penggunaan Lengkap (PDF + Screenshot):** [Dokumentasi-Penggunaan-Tinggal.in.pdf](Dokumentasi-Penggunaan-Tinggal.in.pdf)

---

## Tech Stack

- **Backend:** PHP `^8.4`, Laravel `^13.17` (MVC + Service Layer)
- **Frontend:** Laravel Blade, `public/css/app.css` (tanpa build step Node/Vite untuk produksi)
- **Database:** SQLite (lokal) / TiDB Cloud MySQL-compatible dengan TLS (produksi)
- **Pemrosesan Gambar:** Ekstensi PHP `gd` (bukti bayar diperkecil otomatis ke JPEG base64 dan disimpan di tabel `payment_proofs`)
- **Ikon & Font:** Bootstrap Icons, Plus Jakarta Sans
- **Deployment:** Docker (`php:8.4-apache`, port `7860`) di **Railway**

## Peran Pengguna (User Roles)

1. **Owner (Pemilik)** — Akses penuh ke dashboard, kamar, penghuni, sewa, tagihan, pemantauan & **verifikasi pembayaran (`approve`/`reject`)**, penanganan komplain, **laporan pendapatan & ekspor CSV**, serta **Activity Log**.
2. **Admin (Pengelola)** — Menjalankan operasional harian (kamar, penghuni, check-in/check-out, generate tagihan, memantau pembayaran tanpa approve/reject, dan mengelola komplain).
3. **Tenant (Penghuni)** — Melihat info kamar & harga sewa terkunci, melihat tagihan & nomor rekening pemilik, mengunggah bukti pembayaran, mengirim & memantau komplain, serta memperbarui profil & password.

> Catatan: `OWNER` dan `ADMIN` berbagi prefix URL `/owner/*`, namun verifikasi pembayaran, laporan, ekspor CSV, dan log aktivitas dibatasi khusus untuk `OWNER`.

## Fitur Utama

- **Katalog Kamar Publik:** Daftar kamar tersedia/terisi (`AVAILABLE`/`OCCUPIED`), filter tipe (`STANDARD`, `DELUXE`, `VIP`), fasilitas, dan halaman detail per nomor kamar.
- **Manajemen Kamar:** CRUD kamar, harga sewa bulanan, fasilitas, dan status (`AVAILABLE`/`MAINTENANCE`; `OCCUPIED` diatur otomatis lewat check-in/check-out).
- **Manajemen Penghuni & Sewa:** Data identitas (KTP, kontak darurat, alamat) serta proses check-in/check-out dengan **harga sewa terkunci** (`rentals.monthly_price`).
- **Tagihan Bulanan Massal:** Generate tagihan serentak untuk seluruh sewa aktif (jatuh tempo tanggal 10) dengan proteksi anti-duplikasi.
- **Pembayaran & Bukti Bayar Privat:** Unggah foto bukti (maks. 5 MB), dikompresi otomatis ke JPEG di database sehingga tidak memerlukan disk permanen. Akses gambar selalu melewati autentikasi.
- **Komplain & Perbaikan:** Laporan keluhan dengan kategori, prioritas, dan transisi status satu arah (`OPEN` → `IN_PROGRESS` → `RESOLVED`/`CLOSED`).
- **Laporan Keuangan & Ekspor CSV:** Ringkasan pendapatan terverifikasi (`3`/`6`/`12` bulan), kontribusi per tipe kamar, dan unduhan CSV.
- **Activity Log & Multi-Bahasa:** Jejak audit khusus `OWNER` serta pengalihan bahasa **Indonesia / Inggris** (`/lang/{locale}`).

## Struktur Repositori

```text
Tinggal.in/
├── Dockerfile                              # Build multi-stage Composer + PHP 8.4 Apache
├── docker/
│   ├── entrypoint.sh                       # Migrasi otomatis, provisioning owner, caching
│   └── php.ini                             # Konfigurasi PHP produksi (upload 8M, opcache)
├── .dockerignore
├── .gitignore
├── README.md
├── DOKUMENTASI.md                          # Dokumentasi teknis lengkap (ERD, route, keamanan)
├── Dokumentasi-Penggunaan-Tinggal.in.pdf   # Panduan penggunaan lengkap + screenshot
├── design/                                 # Mockup UI & sitemap per role
└── tinggalin/                              # Aplikasi Laravel 13 utama (produksi)
    ├── app/                                # Console Commands, Controllers, Middleware, Requests, Models, Services, Support
    ├── bootstrap/
    ├── config/
    ├── database/                           # Migrations & DatabaseSeeder
    ├── lang/                               # Terjemahan id.json & en.json
    ├── public/                             # index.php, css/app.css, images/
    ├── resources/views/                    # Blade views (public, owner, tenant)
    ├── routes/web.php
    └── storage/certs/                      # CA TLS (isrgrootx1.pem)
```

## Menjalankan Secara Lokal

### Prasyarat
- PHP `^8.4` dengan ekstensi `pdo_sqlite` (atau `pdo_mysql`), `gd`, `intl`, `zip`, `mbstring`
- Composer 2.x

### Langkah Instalasi

```bash
cd tinggalin
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite   # di Windows PowerShell: New-Item database/database.sqlite
php artisan migrate --seed
php artisan serve
```

Buka aplikasi di `http://127.0.0.1:8000`.

## Akun Demo

| Role   | Email                  | Password       |
| ------ | ---------------------- | -------------- |
| Owner  | `owner@tinggalin.com`  | `ownerKos123`  |
| Admin  | `admin@tinggalin.com`  | `adminKos123`  |
| Tenant | `tenant@tinggalin.com` | `tenantKos123` |

> Atur `SHOW_DEMO_ACCOUNTS=false` di environment produksi untuk menyembunyikan kotak akun demo di halaman login.

## Perintah Artisan Kustom

Untuk provisioning akun di produksi tanpa data demo:

```bash
# Buat atau reset akun Owner (idempoten, password minimal 10 karakter)
php artisan tinggal:create-owner owner@domain.com --name="Nama Owner" --phone="0812xxxx"

# Buat akun Admin baru (tidak menimpa akun yang sudah ada)
php artisan tinggal:create-admin admin@domain.com --name="Nama Admin" --phone="0813xxxx"
```

## Deployment Produksi: Railway (Docker) + TiDB Cloud

Aplikasi berjalan live di **[https://tinggalin-production.up.railway.app/](https://tinggalin-production.up.railway.app/)**.

Karena bukti pembayaran disimpan di database (diperkecil menjadi JPEG base64), aplikasi tidak membutuhkan disk permanen.

1. **Database (TiDB Cloud):** Buat cluster *Serverless* di tidbcloud.com → **Connect** → catat host, port (`4000`), user, dan password. Jalankan `CREATE DATABASE tinggalin;` di SQL Editor.
2. **Project Railway:** Hubungkan repositori ini ke Railway (Railway otomatis mendeteksi `Dockerfile` di root repositori).
3. **Environment Variables:** Isi sesuai `tinggalin/.env.production.example`:
   - `APP_NAME=Tinggal.in`
   - `APP_ENV=production`
   - `APP_DEBUG=false`
   - `APP_KEY` (dari `php artisan key:generate --show`)
   - `APP_URL=https://tinggalin-production.up.railway.app`
   - `APP_TIMEZONE=Asia/Jakarta`, `APP_LOCALE=id`
   - `DB_CONNECTION=mysql`, `DB_HOST`, `DB_PORT=4000`, `DB_DATABASE=tinggalin`, `DB_USERNAME`, `DB_PASSWORD`
   - `SESSION_DRIVER=database`, `SESSION_SECURE_COOKIE=true`, `CACHE_STORE=database`, `QUEUE_CONNECTION=database`
   - `OWNER_EMAIL`, `OWNER_PASSWORD` (opsional saat start pertama; hapus `OWNER_PASSWORD` setelah berhasil login)
   - `SHOW_DEMO_ACCOUNTS=false`, `SEED_DEMO=false`
4. **Startup Otomatis:** Saat container dijalankan, `docker/entrypoint.sh` otomatis menjalankan migrasi database (`--force`), provisioning Owner (jika `OWNER_EMAIL` & `OWNER_PASSWORD` diisi), demo seed opsional (`SEED_DEMO=true`), serta caching `config`, `route`, dan `view`. Health check tersedia di endpoint `/up`.

## Catatan

- Jangan pernah mengunggah atau membagikan file `.env` yang berisi kredensial asli.
- Tampilan frontend tidak membutuhkan proses `npm run build` untuk dijalankan.
- Untuk detail arsitektur, ERD database, daftar lengkap endpoint, middleware, dan aturan validasi, lihat [DOKUMENTASI.md](DOKUMENTASI.md).
