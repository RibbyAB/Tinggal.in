# Dokumentasi Aplikasi Tinggal.in

Dokumentasi teknis dan fungsional lengkap untuk **Tinggal.in — Sistem Manajemen Kost Modern**.

> [!IMPORTANT]
> **Catatan Struktur Repositori:** Aplikasi Laravel utama/produksi berada di subfolder **`tinggalin/`** (digunakan oleh `Dockerfile` dan `docker/entrypoint.sh`). Folder lain di root berisi konfigurasi Docker/Railway, aset mockup `design/`, serta dokumentasi proyek.
>
> - **`tinggalin/`** — Aplikasi Laravel 13 produksi (landing page publik, multi-bahasa ID/EN, bukti bayar tersimpan di database, ekspor CSV, `SecurityHeaders`, command provisioning Owner/Admin, live di **Railway**: [https://tinggalin-production.up.railway.app/](https://tinggalin-production.up.railway.app/)).
> - **`design/`** — Aset mockup UI dan sitemap per peran pengguna (`Public`, `Owner`, `Admin`, `Tenant`).

---

## Daftar Isi

1. [Gambaran Umum](#1-gambaran-umum)
2. [Arsitektur & Tech Stack](#2-arsitektur--tech-stack)
3. [Peran Pengguna & Matriks Hak Akses](#3-peran-pengguna--matriks-hak-akses)
4. [Fitur Utama & Aturan Bisnis](#4-fitur-utama--aturan-bisnis)
5. [Daftar Route & Endpoint](#5-daftar-route--endpoint)
6. [Skema Database & ERD](#6-skema-database--erd)
7. [Keamanan, Middleware & Validasi](#7-keamanan-middleware--validasi)
8. [Struktur Direktori](#8-struktur-direktori)
9. [Panduan Instalasi Lokal & Data Demo](#9-panduan-instalasi-lokal--data-demo)
10. [Perintah Artisan Kustom](#10-perintah-artisan-kustom)
11. [Referensi Variabel Environment](#11-referensi-variabel-environment)
12. [Panduan Deployment Produksi](#12-panduan-deployment-produksi)
13. [Catatan Teknis & Hal yang Perlu Diperhatikan](#13-catatan-teknis--hal-yang-perlu-diperhatikan)

---

## 1. Gambaran Umum

**Tinggal.in** adalah aplikasi web manajemen kos berbasis Laravel yang membantu pemilik kos (`OWNER`), pengelola operasional (`ADMIN`), dan penghuni (`TENANT`) dalam satu platform terpadu. Aplikasi mencakup katalog kamar publik, manajemen kamar & penghuni, proses check-in/check-out, pembuatan tagihan bulanan, unggah dan verifikasi bukti pembayaran, pelacakan komplain, laporan keuangan dengan ekspor CSV, serta log aktivitas sistem.

### Kemampuan Utama

- **Katalog Publik:** Calon penghuni dapat melihat daftar kamar (`AVAILABLE` dan `OCCUPIED`) beserta harga mulai, fasilitas, dan halaman detail per nomor kamar.
- **Operasional Terpusat:** Pengelolaan kamar, penghuni, sewa aktif, tagihan massal bulanan, dan tiket komplain.
- **Bukti Pembayaran Tanpa Disk Permanen:** Foto bukti bayar diperkecil otomatis (JPEG base64) dan disimpan di tabel database `payment_proofs`, sehingga aman dijalankan di cloud hosting yang bersifat *ephemeral* (Railway).
- **Laporan & Audit Trail:** Laporan pendapatan 3/6/12 bulan, pendapatan per tipe kamar, ekspor CSV, dan pencatatan log aktivitas khusus `OWNER`.
- **Dwi-Bahasa (ID/EN):** Pengalihan bahasa melalui session tanpa reload skema database.

---

## 2. Arsitektur & Tech Stack

Aplikasi menerapkan pola **MVC + Service Layer** di atas Laravel:

- **Controller** menerima request, memanggil validasi (`FormRequest`), meneruskan ke `Service`, lalu mengembalikan Blade view atau redirect dengan flash message.
- **Service (`app/Services/`)** menampung seluruh logika bisnis, transaksi database (`DB::transaction`), row locking (`lockForUpdate`), dan pencatatan `ActivityLogService`.
- **Support (`app/Support/`)** menyediakan utilitas seperti kompresi gambar (`ProofImage`), format uang (`Money`), dan label status/metode (`Badge`).

```mermaid
flowchart LR
    User["Browser / Pengguna"] --> Proxy["Reverse Proxy (Railway)"]
    Proxy --> Apache["Apache + PHP 8.4 (port 7860)"]
    Apache --> MW["Middleware Global (SecurityHeaders, SetLocale)"]
    MW --> AuthMW["Route Middleware (auth, active, tenant.scope, role)"]
    AuthMW --> Ctrl["Controllers + FormRequests"]
    Ctrl --> Svc["Service Layer + DB Transaction"]
    Svc --> Model["Eloquent Models"]
    Model --> DB[("SQLite (Lokal) / TiDB Cloud MySQL TLS (Produksi)")]
    Ctrl --> View["Blade Views (CSS Kustom, Icons, Fonts)"]
```

| Lapisan | Teknologi |
| --- | --- |
| Bahasa & Runtime | PHP `^8.4` (Docker image: `php:8.4-apache`) |
| Framework Backend | Laravel `^13.17` |
| Frontend | Laravel Blade, `public/css/app.css` (tanpa build step Vite untuk produksi) |
| Database | SQLite (lokal) / TiDB Cloud MySQL-compatible dengan TLS (produksi) |
| Pemrosesan Gambar | Ekstensi PHP `gd` (resize & konversi bukti bayar ke JPEG) |
| Ekstensi PHP Produksi | `pdo_mysql`, `intl`, `zip`, `gd`, `opcache` |
| Deployment | Docker (non-root user UID `1000`, port `7860`), **Railway** (`https://tinggalin-production.up.railway.app/`) |
| Timezone Default | `Asia/Jakarta` |

---

## 3. Peran Pengguna & Matriks Hak Akses

Terdapat tiga peran terautentikasi (`OWNER`, `ADMIN`, `TENANT`) serta pengunjung publik (`Guest`). Perhatikan bahwa **`OWNER` dan `ADMIN` berbagi prefix URL `/owner/*`**, namun aksi sensitif tetap dibatasi hanya untuk `OWNER` baik di level route middleware maupun di dalam controller.

| Fitur / Aksi | Guest | `TENANT` | `ADMIN` | `OWNER` |
| --- | :---: | :---: | :---: | :---: |
| Melihat halaman utama & katalog kamar (`/`) | Ya | Ya | Ya | Ya |
| Melihat detail kamar non-maintenance (`/rooms/{room_number}`) | Ya | Ya | Ya | Ya |
| Ganti bahasa ID/EN (`/lang/{locale}`) | Ya | Ya | Ya | Ya |
| Login / Logout | Ya | Ya | Ya | Ya |
| Dashboard operasional (`/owner/dashboard`) | Tidak | Tidak | Ya | Ya |
| CRUD kamar & ubah status `AVAILABLE`/`MAINTENANCE` | Tidak | Tidak | Ya | Ya |
| Lihat, tambah, dan edit data penghuni | Tidak | Tidak | Ya | Ya |
| Proses check-in & check-out sewa | Tidak | Tidak | Ya | Ya |
| Lihat & generate tagihan bulanan massal | Tidak | Tidak | Ya | Ya |
| Melihat daftar pembayaran & melihat gambar bukti bayar | Tidak | Hanya milik sendiri | Ya | Ya |
| Menyetujui (`approve`) / menolak (`reject`) pembayaran | Tidak | Tidak | **Tidak (403)** | Ya |
| Melihat & memperbarui status komplain | Tidak | Hanya buat & lihat milik sendiri | Ya | Ya |
| Laporan pendapatan & ekspor CSV (`/owner/reports*`) | Tidak | Tidak | **Tidak (403)** | Ya |
| Log aktivitas sistem (`/owner/activity-logs`) | Tidak | Tidak | **Tidak (403)** | Ya |
| Dashboard penghuni (`/tenant/dashboard`) | Tidak | Ya | Tidak | Tidak |
| Lihat tagihan & unggah bukti pembayaran (`/tenant/bills`) | Tidak | Ya | Tidak | Tidak |
| Ajukan & pantau komplain (`/tenant/complaints`) | Tidak | Ya | Tidak | Tidak |
| Lihat/edit profil & ganti password (`/tenant/profile*`) | Tidak | Ya | Tidak | Tidak |

---

## 4. Fitur Utama & Aturan Bisnis

### 4.1 Halaman Publik & Katalog Kamar
- Scope `Room::browsable()` hanya menampilkan kamar berstatus `AVAILABLE` dan `OCCUPIED`, diurutkan berdasarkan `room_number`.
- Kamar berstatus `MAINTENANCE` disembunyikan dari katalog dan mengembalikan HTTP `404` saat diakses di `/rooms/{room_number}`.
- Foto kamar dipetakan otomatis dari `public/images/rooms/kamar-{type}-{1|2}.png` (`2` untuk lantai `>= 3`, selain itu `1`).
- Daftar fasilitas (string dipisah koma) dipecah otomatis menjadi array beserta pemetaan ikon Bootstrap Icons (`Room::facilityIcon()`).

### 4.2 Manajemen Kamar (`RoomService` & `RoomController`)
- `room_number` bersifat unik dan `price` wajib lebih besar dari `0`.
- Tipe kamar: `STANDARD`, `DELUXE`, `VIP`.
- Status kamar dikelola antara `AVAILABLE` dan `MAINTENANCE` lewat endpoint status; status `OCCUPIED` diubah secara otomatis saat proses **check-in** dan **check-out**.

```mermaid
stateDiagram-v2
    [*] --> AVAILABLE
    AVAILABLE --> OCCUPIED: Check-in (Rental ACTIVE)
    OCCUPIED --> AVAILABLE: Check-out (Rental COMPLETED)
    AVAILABLE --> MAINTENANCE: Tandai perbaikan
    MAINTENANCE --> AVAILABLE: Selesai perbaikan
```

### 4.3 Manajemen Penghuni & Sewa (`RentalService` & `TenantService`)
- **Check-in (`POST /owner/rentals`)** dijalankan di dalam transaksi database dengan `lockForUpdate()` pada baris kamar:
  - Kamar berstatus `MAINTENANCE` tidak dapat disewa (`409`).
  - Satu kamar hanya boleh memiliki satu sewa berstatus `ACTIVE` (`409`).
  - Satu penghuni hanya boleh memiliki satu sewa berstatus `ACTIVE` (`409`).
  - Jika input menggunakan `tenant_name` tanpa `tenant_id`, sistem mencari penghuni dengan nama serupa (case-insensitive) yang belum memiliki sewa aktif; jika tidak ditemukan, akun `User` (`TENANT`) dan profil `Tenant` baru dibuat otomatis dengan email acak `@tinggal.in` dan password acak.
  - Harga kamar saat check-in disalin ke `rentals.monthly_price` sehingga perubahan harga kamar di masa depan tidak mengubah kontrak yang sedang berjalan.
- **Check-out (`PATCH /owner/rentals/{rental}/checkout`)**:
  - Mengubah status sewa menjadi `COMPLETED` dan mengisi `end_date = now()`.
  - Jika tidak ada lagi sewa aktif pada kamar tersebut dan kamar bukan `MAINTENANCE`, status kamar dikembalikan menjadi `AVAILABLE`.

### 4.4 Tagihan Bulanan (`BillService` & `BillController`)
- Pembuatan tagihan massal (`POST /owner/bills/generate`) memproses seluruh sewa `ACTIVE` yang `start_date`-nya tidak melewati akhir bulan periode terpilih.
- Periode pembuatan dibatasi maksimal hingga **akhir bulan depan** (`now()->addMonth()->endOfMonth()`).
- Jatuh tempo (`due_date`) ditetapkan pada **tanggal 10** di bulan periode tagihan.
- Constraint unik `(rental_id, bill_month, bill_year)` mencegah duplikasi tagihan pada periode yang sama; sewa yang sudah memiliki tagihan dilewati secara aman.

### 4.5 Pembayaran & Bukti Bayar (`PaymentService`, `PaymentController`, `ProofImage`)
- Penghuni mengunggah bukti pembayaran melalui `POST /tenant/bills` dengan metode `BANK_TRANSFER`, `CASH`, atau `E_WALLET`.
- **Kompresi & Penyimpanan (`ProofImage::prepare()`):**
  - Jika ekstensi GD dapat membaca gambar, gambar di-resize agar sisi terpanjang maksimal `1400 px`, diberi latar belakang putih, dikodekan ulang sebagai JPEG (kualitas `80`), lalu di-encode base64 dan disimpan di tabel `payment_proofs`.
  - Jika format gambar tidak didukung GD (misalnya HEIC), file disimpan apa adanya selama bertipe `image/*` selain `image/svg+xml` dan berukuran maksimal `1.500.000` byte.
- **Aturan Transaksi:**
  - Penghuni hanya dapat membayar tagihannya sendiri (`403` jika bukan miliknya).
  - Tagihan yang sudah `PAID` atau sedang memiliki pembayaran `PENDING` tidak bisa dibayar ulang (`409`).
  - Saat pembayaran dibuat, status tagihan otomatis berubah ke `PENDING_VERIFICATION`.
- **Verifikasi Khusus `OWNER`:**
  - `approve`: hanya dari status `PENDING`, mengubah pembayaran menjadi `APPROVED`, mengisi `verified_by_id` dan `verified_at`, serta mengubah tagihan menjadi `PAID`.
  - `reject`: hanya dari status `PENDING`, menyimpan `rejection_note`, dan menghitung ulang status tagihan (`PAID` jika ada pembayaran lain yang disetujui, `PENDING_VERIFICATION` jika masih ada yang menunggu, atau `OVERDUE`/`UNPAID` tergantung apakah `due_date` sudah lewat).
- **Akses Privat Bukti Bayar (`GET /payments/{payment}/proof`):** Dilindungi autentikasi; `OWNER`/`ADMIN` dapat melihat semua, `TENANT` hanya dapat melihat bukti pembayaran miliknya (`403` untuk milik orang lain). Header `Cache-Control: private, max-age=3600` diterapkan.

```mermaid
stateDiagram-v2
    [*] --> UNPAID: Tagihan dibuat
    UNPAID --> PENDING_VERIFICATION: Tenant kirim bukti bayar
    OVERDUE --> PENDING_VERIFICATION: Tenant kirim bukti bayar
    PENDING_VERIFICATION --> PAID: Owner approve
    PENDING_VERIFICATION --> UNPAID: Owner reject (belum jatuh tempo)
    PENDING_VERIFICATION --> OVERDUE: Owner reject (lewat jatuh tempo)
```

### 4.6 Komplain & Perbaikan (`ComplaintService`, `ComplaintController`, `TenantComplaintController`)
- Kategori: `ELECTRICITY`, `WATER`, `FACILITY`, `CLEANLINESS`, `SECURITY`, `OTHER`.
- Prioritas: `LOW`, `MEDIUM`, `HIGH`.
- Transisi status bersifat **satu arah** (`Complaint::nextStatuses()`), dan setiap perubahan dicatat ke tabel `complaint_updates` serta `activity_logs`. Komplain berstatus `RESOLVED` atau `CLOSED` terkunci dan tidak dapat diubah lagi (`422`).

```mermaid
stateDiagram-v2
    [*] --> OPEN
    OPEN --> IN_PROGRESS
    OPEN --> RESOLVED
    OPEN --> CLOSED
    IN_PROGRESS --> RESOLVED
    IN_PROGRESS --> CLOSED
    RESOLVED --> [*]
    CLOSED --> [*]
```

### 4.7 Laporan Keuangan & Ekspor CSV (`ReportController` & `ReportService`)
- Khusus `OWNER`. Mendukung filter rentang waktu `3`, `6` (default), atau `12` bulan.
- Perhitungan pendapatan hanya menjumlahkan pembayaran berstatus `APPROVED` berdasarkan tanggal `verified_at`.
- Menyediakan ringkasan total pendapatan, pendapatan bulan ini, potensi pendapatan seluruh kamar, dan distribusi pendapatan per tipe kamar (`DELUXE`, `VIP`, `STANDARD`).
- Endpoint ekspor (`GET /owner/reports/export?months=6`) mengunduh file streaming `laporan-pendapatan-YYYYMMDD.csv` berisi kolom: `Tanggal verifikasi`, `Penghuni`, `Kamar`, `Periode`, `Metode`, `Jumlah`.

### 4.8 Log Aktivitas (`ActivityLogController` & `ActivityLogService`)
- Khusus `OWNER`. Menampilkan 20 entri per halaman dengan filter entitas: `Payment`, `Bill`, `Room`, `Complaint`, `Rental`, `Tenant`.
- Contoh aksi yang dicatat oleh service: `PAYMENT_SUBMITTED`, `PAYMENT_APPROVED`, `PAYMENT_REJECTED`, `BILL_GENERATED`, `RENTAL_CREATED`, `RENTAL_CHECKOUT`, `COMPLAINT_SUBMITTED`, `COMPLAINT_STATUS_CHANGED`.

---

## 5. Daftar Route & Endpoint

Seluruh route didefinisikan di [`tinggalin/routes/web.php`](file:///d:/SCLASS/Tinggal.in/tinggalin/routes/web.php). Selain itu, Laravel mengekspos endpoint health check **`GET /up`** (dikonfigurasi di `tinggalin/bootstrap/app.php`).

### Area Publik & Autentikasi

| Method | URI | Name | Middleware | Action |
| --- | --- | --- | --- | --- |
| `GET` | `/` | `home` | `web` | `HomeController@index` |
| `GET` | `/rooms/{room:room_number}` | `rooms.show` | `web` | `HomeController@show` |
| `GET` | `/lang/{locale}` | `lang.switch` | `web` | Closure (`id` / `en`) |
| `GET` | `/login` | `login` | `guest` | `AuthController@showLoginForm` |
| `POST` | `/login` | `login.attempt` | `guest`, `throttle:10,15` | `AuthController@login` |
| `POST` | `/logout` | `logout` | `auth` | `AuthController@logout` |
| `GET` | `/up` | — | — | Laravel Health Check |

### Area Terautentikasi Umum

Semua route berikut berada dalam grup middleware `['auth', 'active', 'tenant.scope']`.

| Method | URI | Name | Role Middleware | Action |
| --- | --- | --- | --- | --- |
| `GET` | `/payments/{payment}/proof` | `payments.proof` | `OWNER,ADMIN,TENANT` | `PaymentController@proof` |

### Area Owner & Admin (`/owner/*`)

| Method | URI | Name | Role | Action |
| --- | --- | --- | --- | --- |
| `GET` | `/owner/dashboard` | `owner.dashboard` | `OWNER,ADMIN` | `DashboardController@owner` |
| `GET` | `/owner/rooms` | `owner.rooms.index` | `OWNER,ADMIN` | `RoomController@index` |
| `POST` | `/owner/rooms` | `owner.rooms.store` | `OWNER,ADMIN` | `RoomController@store` |
| `PUT` | `/owner/rooms/{room}` | `owner.rooms.update` | `OWNER,ADMIN` | `RoomController@update` |
| `PATCH` | `/owner/rooms/{room}/status` | `owner.rooms.status` | `OWNER,ADMIN` | `RoomController@updateStatus` |
| `GET` | `/owner/tenants` | `owner.tenants.index` | `OWNER,ADMIN` | `TenantController@index` |
| `POST` | `/owner/tenants` | `owner.tenants.store` | `OWNER,ADMIN` | `TenantController@store` |
| `GET` | `/owner/tenants/{tenant}` | `owner.tenants.show` | `OWNER,ADMIN` | `TenantController@show` |
| `PUT` | `/owner/tenants/{tenant}` | `owner.tenants.update` | `OWNER,ADMIN` | `TenantController@update` |
| `GET` | `/owner/rentals` | `owner.rentals.index` | `OWNER,ADMIN` | `RentalController@index` |
| `POST` | `/owner/rentals` | `owner.rentals.store` | `OWNER,ADMIN` | `RentalController@store` |
| `PATCH` | `/owner/rentals/{rental}/checkout` | `owner.rentals.checkout` | `OWNER,ADMIN` | `RentalController@checkout` |
| `GET` | `/owner/bills` | `owner.bills.index` | `OWNER,ADMIN` | `BillController@index` |
| `POST` | `/owner/bills/generate` | `owner.bills.generate` | `OWNER,ADMIN` | `BillController@generateAll` |
| `GET` | `/owner/payments` | `owner.payments.index` | `OWNER,ADMIN` | `PaymentController@index` |
| `PATCH` | `/owner/payments/{payment}/approve` | `owner.payments.approve` | `OWNER` *(cek di controller)* | `PaymentController@approve` |
| `PATCH` | `/owner/payments/{payment}/reject` | `owner.payments.reject` | `OWNER` *(cek di controller)* | `PaymentController@reject` |
| `GET` | `/owner/complaints` | `owner.complaints.index` | `OWNER,ADMIN` | `ComplaintController@index` |
| `PATCH` | `/owner/complaints/{complaint}/status` | `owner.complaints.status` | `OWNER,ADMIN` | `ComplaintController@updateStatus` |
| `GET` | `/owner/reports` | `owner.reports.index` | `OWNER` | `ReportController@index` |
| `GET` | `/owner/reports/export` | `owner.reports.export` | `OWNER` | `ReportController@export` |
| `GET` | `/owner/activity-logs` | `owner.logs.index` | `OWNER` | `ActivityLogController@index` |

### Area Tenant (`/tenant/*`)

| Method | URI | Name | Role | Action |
| --- | --- | --- | --- | --- |
| `GET` | `/tenant/dashboard` | `tenant.dashboard` | `TENANT` | `TenantDashboardController@index` |
| `GET` | `/tenant/bills` | `tenant.bills.index` | `TENANT` | `TenantBillController@index` |
| `POST` | `/tenant/bills` | `tenant.bills.store` | `TENANT` | `PaymentController@store` |
| `GET` | `/tenant/complaints` | `tenant.complaints.index` | `TENANT` | `TenantComplaintController@index` |
| `POST` | `/tenant/complaints` | `tenant.complaints.store` | `TENANT` | `TenantComplaintController@store` |
| `GET` | `/tenant/profile` | `tenant.profile` | `TENANT` | `ProfileController@show` |
| `PUT` | `/tenant/profile` | `tenant.profile.update` | `TENANT` | `ProfileController@update` |
| `PUT` | `/tenant/profile/password` | `tenant.profile.password` | `TENANT` | `ProfileController@password` |

---

## 6. Skema Database & ERD

Seluruh migrasi berada di `tinggalin/database/migrations/`.

```mermaid
erDiagram
    users ||--o| tenants : "memiliki profil"
    users ||--o{ payments : "memverifikasi (verified_by_id)"
    users ||--o{ complaint_updates : "memperbarui (updated_by_id)"
    users ||--o{ activity_logs : "melakukan aksi"
    tenants ||--o{ rentals : "menyewa"
    rooms ||--o{ rentals : "disewa"
    rentals ||--o{ bills : "menghasilkan"
    bills ||--o{ payments : "dibayar dengan"
    payments ||--o| payment_proofs : "bukti bayar"
    tenants ||--o{ complaints : "mengajukan"
    complaints ||--o{ complaint_updates : "riwayat status"

    users {
        bigint id PK
        string name
        string email UK
        string password
        string phone
        enum role "OWNER|ADMIN|TENANT"
        boolean is_active
    }
    rooms {
        bigint id PK
        string room_number UK
        int floor
        enum type "STANDARD|DELUXE|VIP"
        decimal price "12,2"
        int capacity
        enum status "AVAILABLE|OCCUPIED|MAINTENANCE"
        text facilities
        text description
    }
    tenants {
        bigint id PK
        bigint user_id FK,UK
        string ktp_number UK
        string emergency_contact
        text address
    }
    rentals {
        bigint id PK
        bigint tenant_id FK
        bigint room_id FK
        decimal monthly_price "12,2"
        timestamp start_date
        timestamp end_date
        enum status "ACTIVE|COMPLETED|CANCELLED"
        text notes
    }
    bills {
        bigint id PK
        bigint rental_id FK
        int bill_month
        int bill_year
        decimal amount "12,2"
        timestamp due_date
        enum status "UNPAID|PENDING_VERIFICATION|PAID|OVERDUE"
    }
    payments {
        bigint id PK
        bigint bill_id FK
        decimal amount "12,2"
        enum method "BANK_TRANSFER|CASH|E_WALLET"
        string proof_file_path
        enum status "PENDING|APPROVED|REJECTED"
        timestamp paid_at
        bigint verified_by_id FK
        timestamp verified_at
        text rejection_note
    }
    payment_proofs {
        bigint id PK
        bigint payment_id FK,UK
        string mime "50"
        longText data "base64"
    }
    complaints {
        bigint id PK
        bigint tenant_id FK
        string title
        text description
        enum category "ELECTRICITY|WATER|FACILITY|CLEANLINESS|SECURITY|OTHER"
        enum priority "LOW|MEDIUM|HIGH"
        enum status "OPEN|IN_PROGRESS|RESOLVED|CLOSED"
        string image_path
    }
    complaint_updates {
        bigint id PK
        bigint complaint_id FK
        bigint updated_by_id FK
        enum status "OPEN|IN_PROGRESS|RESOLVED|CLOSED"
        text note
        timestamp created_at
    }
    activity_logs {
        bigint id PK
        bigint user_id FK
        string action
        string entity
        int entity_id
        text details
        timestamp created_at
    }
```

### Aturan Foreign Key & Constraint Penting

| Tabel | Constraint / Indeks Khusus | Perilaku Delete |
| --- | --- | --- |
| `tenants` | `user_id` unique, `ktp_number` nullable unique | `user_id`: `cascadeOnDelete` |
| `rentals` | index `(tenant_id, status)`, `(room_id, status)` | `tenant_id`, `room_id`: `restrictOnDelete` |
| `bills` | unique `bills_unique_per_month` pada `(rental_id, bill_month, bill_year)` | `rental_id`: `restrictOnDelete` |
| `payments` | index `status`, `bill_id` | `bill_id`: `restrictOnDelete`; `verified_by_id`: `nullOnDelete` |
| `payment_proofs` | `payment_id` unique | `payment_id`: `cascadeOnDelete` |
| `complaints` | index `status`, `priority`, `category` | `tenant_id`: `cascadeOnDelete` |
| `complaint_updates` | index `complaint_id` | `complaint_id`: `cascadeOnDelete`; `updated_by_id`: `restrictOnDelete` |
| `activity_logs` | index `(entity, entity_id)`, `created_at` | `user_id`: `nullOnDelete` |

Selain 10 tabel bisnis di atas, terdapat tabel standar Laravel dari migrasi `0001_01_01_*`: `password_reset_tokens`, `sessions`, `cache`, `cache_locks`, `jobs`, `job_batches`, dan `failed_jobs`.

---

## 7. Keamanan, Middleware & Validasi

### Middleware Kustom (`tinggalin/app/Http/Middleware/`)
- **`SecurityHeaders` (global):** Menambahkan `X-Content-Type-Options: nosniff`, `Content-Security-Policy: frame-ancestors 'self' https://huggingface.co https://*.hf.space` (dapat diubah via `FRAME_ANCESTORS`), `Referrer-Policy: strict-origin-when-cross-origin`, `Permissions-Policy: camera=(), microphone=(), geolocation=()`, serta `Strict-Transport-Security: max-age=31536000` saat HTTPS.
- **`SetLocale` (grup `web`):** Menetapkan bahasa aplikasi dari `session('locale', config('app.locale'))`.
- **`EnsureUserIsActive` (alias `active`):** Memaksa logout, invalidasi session, dan regenerasi token CSRF jika akun `is_active === false`.
- **`AttachTenantId` (alias `tenant.scope`):** Menyematkan `tenant_id` ke `request->attributes` untuk pengguna `TENANT`; mengembalikan `403` jika akun tenant belum memiliki profil `tenants`.
- **`EnsureUserHasRole` (alias `role`):** Memeriksa kesesuaian `user->role` dengan parameter route (`401` jika belum login, `403` jika role tidak sesuai).

### Perlindungan Tambahan
- **Rate Limiting Login:** `throttle:10,15` (maksimal 10 percobaan per 15 menit).
- **Reverse Proxy:** `trustProxies` dikonfigurasi melalui `TRUSTED_PROXIES` (default `*`) agar HTTPS dan IP klien terbaca benar di belakang Hugging Face / Nginx / Cloudflare.
- **Exception Handling (`bootstrap/app.php`):**
  - `AppException` dirender ke view error sesuai `statusCode`.
  - Pelanggaran unique constraint database (`SQLSTATE 23000`) diarahkan kembali dengan pesan error ramah pengguna.
- **Seeder Guard:** `DatabaseSeeder` menolak berjalan di `APP_ENV=production` kecuali `ALLOW_DEMO_SEED=true`.
- **Konfigurasi PHP Docker (`docker/php.ini`):** `expose_php = Off`, `upload_max_filesize = 8M`, `post_max_size = 10M`, `memory_limit = 256M`, `opcache.enable = 1`, `opcache.validate_timestamps = 0`.

### Ringkasan Validasi Utama (`FormRequest`)

| Request | Aturan Utama |
| --- | --- |
| `LoginRequest` | `email` wajib valid; `password` wajib string |
| `RoomRequest` | `room_number` unik (max 50), `floor` integer, `type` in `STANDARD\|DELUXE\|VIP`, `price > 0`, `capacity > 0` |
| `TenantRequest` | `name` (max 255), `email` unik di `users`, `phone` regex `/^[0-9+\-\s]{8,15}$/`, `ktp_number` unik di `tenants`, `password` min 6 saat buat baru |
| `RentalRequest` | `tenant_name` wajib (di-trim), `room_id` harus ada di `rooms`, `start_date` valid date |
| `CreatePaymentRequest` | `bill_id` harus ada di `bills`, `amount > 0`, `method` in `BANK_TRANSFER\|CASH\|E_WALLET`, `proof` wajib file `jpg,jpeg,jfif,png,webp,gif,bmp,heic,heif` maks `5120 KB` (5 MB) |
| `ComplaintRequest` | `title` wajib (max 255), `description` wajib, `category` & `priority` sesuai enum, `image` opsional maks `5120 KB` |
| `ProfileController@password` | `current_password` harus cocok, `password` minimal 6 karakter & terkonfirmasi |

---

## 8. Struktur Direktori

```text
Tinggal.in/
├── Dockerfile                    # Build multi-stage Composer + PHP 8.4 Apache (port 7860)
├── docker/
│   ├── entrypoint.sh             # Migrasi otomatis, provisioning owner, demo seed opsional, cache config/route/view
│   └── php.ini                   # Tuning PHP produksi (upload 8M, opcache, Asia/Jakarta)
├── README.md                     # README utama proyek (Railway + TiDB Cloud)
├── DOKUMENTASI.md                # Dokumentasi teknis lengkap ini
├── Dokumentasi-Penggunaan-Tinggal.in.pdf # Panduan penggunaan + screenshot (PDF)
├── design/                       # Mockup PNG & sitemap per role
└── tinggalin/                    # Aplikasi Laravel 13 utama (produksi)
    ├── app/
    │   ├── Console/Commands/     # CreateOwner, CreateAdmin
    │   ├── Exceptions/           # AppException
    │   ├── Http/
    │   │   ├── Controllers/      # 16 controller (publik, owner/admin, tenant)
    │   │   ├── Middleware/       # SecurityHeaders, SetLocale, role, active, tenant.scope
    │   │   └── Requests/         # 8 FormRequest
    │   ├── Models/               # 10 model Eloquent
    │   ├── Services/             # 9 service (logika bisnis & transaksi)
    │   └── Support/              # Badge, Money, ProofImage
    ├── bootstrap/                # Konfigurasi middleware, proxy & exception handler
    ├── config/                   # Konfigurasi Laravel
    ├── database/
    │   ├── migrations/           # 12 file migrasi
    │   └── seeders/              # DatabaseSeeder (data demo)
    ├── lang/                     # Kamus terjemahan id.json & en.json
    ├── public/                   # Entrypoint index.php, css/app.css, images/
    ├── resources/views/          # Layouts, partials, components, pages/{home,login,rooms,owner,tenant}
    ├── routes/web.php            # Seluruh definisi route web
    ├── storage/certs/            # Sertifikat CA TLS (isrgrootx1.pem)
    └── render.yaml               # Blueprint deployment Render
```

---

## 9. Panduan Instalasi Lokal & Data Demo

Pastikan **PHP 8.4+**, ekstensi `gd`, `sqlite3`/`pdo_sqlite`, dan **Composer** sudah terpasang.

```bash
cd tinggalin
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan serve
```

Akses aplikasi di `http://127.0.0.1:8000`.

### Akun Demo

| Role | Email | Password |
| --- | --- | --- |
| `OWNER` | `owner@tinggalin.com` | `ownerKos123` |
| `ADMIN` | `admin@tinggalin.com` | `adminKos123` |
| `TENANT` | `tenant@tinggalin.com` | `tenantKos123` |

Selain itu, seeder membuat **18 kamar** (3 lantai × 6 kamar; kamar `306` berstatus `MAINTENANCE`), **7 penghuni aktif** (`101`–`106`, `201`), **riwayat tagihan 6 bulan** (bulan lama `PAID`, bulan lalu 4 tagihan `PENDING_VERIFICATION` lengkap dengan gambar bukti contoh dari GD, bulan berjalan `UNPAID`), dan **3 komplain** awal.

---

## 10. Perintah Artisan Kustom

Untuk provisioning akun di produksi (tanpa data demo):

### `tinggal:create-owner`
Membuat atau mereset akun `OWNER` (bersifat **idempoten** menggunakan `updateOrCreate`). Password minimal **10 karakter**.

```bash
php artisan tinggal:create-owner owner@domain.com --name="Nama Owner" --phone="081234567890"
```

- Jika argumen `email` dikosongkan, perintah mengambil nilai dari `OWNER_EMAIL`.
- Jika `--password` tidak diberikan, password diminta secara interaktif (disarankan agar tidak tercatat di shell history).

### `tinggal:create-admin`
Membuat akun `ADMIN` baru **tanpa mengubah akun yang sudah ada** (gagal jika email sudah terdaftar). Password minimal **10 karakter**.

```bash
php artisan tinggal:create-admin admin@domain.com --name="Nama Admin" --phone="081234567890"
```

---

## 11. Referensi Variabel Environment

Berdasarkan `tinggalin/.env.example` dan `tinggalin/.env.production.example`:

| Variabel | Default / Contoh | Keterangan |
| --- | --- | --- |
| `APP_NAME` | `Tinggal.in` | Nama aplikasi |
| `APP_ENV` | `local` / `production` | Mode lingkungan |
| `APP_DEBUG` | `true` / `false` | Wajib `false` di produksi |
| `APP_KEY` | *(secret)* | Dihasilkan dengan `php artisan key:generate --show` |
| `APP_URL` | `http://localhost:8000` | URL publik aplikasi |
| `APP_TIMEZONE` | `Asia/Jakarta` | Zona waktu default |
| `APP_LOCALE` | `id` | Bahasa default (`id` atau `en`) |
| `DB_CONNECTION` | `sqlite` / `mysql` | Gunakan `mysql` untuk TiDB Cloud |
| `DB_HOST`, `DB_PORT` | `4000` (TiDB Cloud) | Host dan port database |
| `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` | `tinggalin` / *(secret)* | Kredensial database |
| `MYSQL_ATTR_SSL_CA` | `/etc/ssl/certs/ca-certificates.crt` | CA TLS untuk koneksi TiDB Cloud (sudah di-set di `Dockerfile`) |
| `SESSION_DRIVER` | `database` | Driver session |
| `SESSION_SECURE_COOKIE` | `true` (produksi) | Cookie hanya dikirim via HTTPS |
| `SESSION_SAME_SITE` | `none` (HF Spaces) | Diperlukan karena HF Spaces merender app dalam iframe |
| `CACHE_STORE`, `QUEUE_CONNECTION` | `database` | Driver cache & queue |
| `TRUSTED_PROXIES` | `*` | Proxy tepercaya untuk deteksi HTTPS & IP klien |
| `FRAME_ANCESTORS` | `https://huggingface.co https://*.hf.space` | Origin yang diizinkan meng-embed app via CSP |
| `OWNER_EMAIL`, `OWNER_PASSWORD`, `OWNER_NAME` | — | Provisioning Owner otomatis saat container start; **hapus `OWNER_PASSWORD` setelah login pertama** |
| `SEED_DEMO` | `false` | Jika `true` dan tabel `rooms` kosong, jalankan seeder demo sekali |
| `SHOW_DEMO_ACCOUNTS` | `true` (lokal) / `false` (produksi) | Menampilkan kotak akun demo di halaman login |
| `RUN_MIGRATIONS` | `true` | Mengontrol eksekusi `php artisan migrate --force` di `entrypoint.sh` |
| `BANK_NAME`, `BANK_ACCOUNT`, `BANK_HOLDER` | `BCA`, `"1234 5678 90"` | Informasi rekening tujuan yang ditampilkan di halaman tagihan tenant (`BANK_HOLDER` kosong = nama Owner) |

---

## 12. Panduan Deployment Produksi

### Railway (Docker) + TiDB Cloud
Aplikasi aktif di **[https://tinggalin-production.up.railway.app/](https://tinggalin-production.up.railway.app/)**.

1. Buat cluster Serverless di **TiDB Cloud**, catat host/port (`4000`)/username/password, lalu buat database `tinggalin` di SQL Editor.
2. Hubungkan repositori ini ke project **Railway** (Railway otomatis mendeteksi `Dockerfile` di root repositori).
3. Atur variabel environment (`APP_KEY`, `DB_PASSWORD`, `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://tinggalin-production.up.railway.app`, `DB_CONNECTION=mysql`, `DB_HOST`, `DB_PORT=4000`, `DB_DATABASE`, `DB_USERNAME`, `SESSION_SECURE_COOKIE=true`, `OWNER_EMAIL`, dll.).
4. Container akan menjalankan `docker/entrypoint.sh` secara otomatis:
   - Memvalidasi `APP_KEY` pada mode produksi.
   - Menjalankan `php artisan migrate --force`.
   - Menjalankan `tinggal:create-owner` jika `OWNER_EMAIL` dan `OWNER_PASSWORD` terisi.
   - Menjalankan demo seed jika `SEED_DEMO=true` dan jumlah kamar masih `0`.
   - Mengoptimalkan `config:cache`, `route:cache`, dan `view:cache`.
   - Melayani Apache sebagai non-root user `user` (UID `1000`) pada port `7860` dengan health check `/up`.
5. Setelah login pertama berhasil, **hapus secret `OWNER_PASSWORD`**.

---

## 13. Catatan Teknis & Hal yang Perlu Diperhatikan

1. **Lampiran Gambar pada Komplain:** `ComplaintRequest` sudah memvalidasi field opsional `image` (hingga 5 MB), dan tabel `complaints` memiliki kolom `image_path`, tetapi saat ini `TenantComplaintController::store()` masih meneruskan `null` sebagai `$imagePath` ke `ComplaintService::createComplaint()`.
2. **Method Service Tidak Terpakai di Route Aktif:** `DashboardService::getAdminDashboard()` dan `DashboardService::getTenantDashboard()` masih tersedia di service, namun aplikasi di `tinggalin/` menggunakan `DashboardController@owner` (untuk `OWNER` & `ADMIN`) dan `TenantDashboardController@index` (untuk `TENANT`).
3. **Pengujian Otomatis:** Direktori `tinggalin/tests/` belum ter-track di repositori saat ini.
