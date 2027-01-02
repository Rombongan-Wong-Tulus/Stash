# Stash - Backend

Backend REST API untuk sistem inventaris barang per divisi berbasis QR Code. Dibangun dengan Laravel 12, Sanctum (token Bearer), dan MySQL/MariaDB.

Dokumen alur lengkap, termasuk hak akses dan skema, ada di `docs/Alur_Backend.md`. Baca dokumen itu sebelum mengerjakan endpoint.

## Status pengerjaan

| Bagian | Status |
| --- | --- |
| Migration (divisions dengan `code` sebagai primary key, users, categories, qr_codes, items, change_requests, audit_logs) | Selesai |
| Enum (Role, QrStatus, ItemStatus, ChangeAction, ChangeStatus) | Selesai |
| Model dan relasi | Selesai |
| Seeder (akun uji, divisi, kategori, QR, barang, pengajuan) | Selesai |
| Login, logout, `/me`, rate limit login | Selesai |
| Format error JSON (401, 403, 404, 422) | Selesai |
| CORS (`config/cors.php`) | Selesai |
| Policy (ItemPolicy, ChangeRequestPolicy, UserPolicy) | Selesai |
| Tes dasar (AuthTest, PolicyTest, 12 test) | Selesai |
| CRUD divisi, kategori, pendaftaran akun, pindah divisi | Belum (API Engineer) |
| Batch QR, scan `/q/{token}`, klaim | Belum (API Engineer) |
| CRUD barang, status, visibilitas, pengajuan, persetujuan, audit | Belum (API Engineer) |

## Menjalankan proyek

Syarat: PHP 8.3, Composer, MySQL atau MariaDB (misalnya lewat Laragon).

```powershell
cd backend
composer install
copy .env.example .env
php artisan key:generate
```

Isi `.env` untuk database lokal:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=stash
DB_USERNAME=root
DB_PASSWORD=
```

Buat database `stash` lewat HeidiSQL atau terminal, lalu:

```powershell
php artisan migrate:fresh --seed
php artisan serve
```

API berjalan dengan prefix `/v1`.

| Environment | Base URL |
|---|---|
| Produksi | `https://api.stash.biz.id/v1` |
| Lokal | `http://127.0.0.1:8000/v1` |

`VITE_API_URL` dan `APP_URL` tetap tanpa `/v1`; client menambahkan prefix tersebut.

**Peringatan:** `migrate:fresh` menghapus semua tabel. Jangan jalankan di database yang berisi data penting.

## Konfigurasi CORS dan URL

Origin frontend diatur lewat `CORS_ALLOWED_ORIGINS` di `.env` (dipisah koma). Default di `config/cors.php`:

- `https://stash.biz.id` (produksi)
- `http://localhost:5173` (development lokal)

`.env` lokal tidak perlu diubah untuk CORS. Di server deploy, nilai produksi diisi lewat environment variable, bukan lewat file `.env` di repo.

Login memakai token Bearer. Frontend mengirim header `Authorization: Bearer <token>`. Karena `supports_credentials` bernilai `true`, frontend juga harus mengirim `credentials: 'include'` (fetch) atau `withCredentials: true` (axios).

## Akun uji

Semua password: `password`.

| Email | Peran | Divisi |
| --- | --- | --- |
| superadmin@stash.test | SUPER_ADMIN | - |
| admin.ti@stash.test | ADMIN | TI-001 (Teknologi Informasi) |
| user.ti@stash.test | USER | TI-001 (Teknologi Informasi) |
| admin.keu@stash.test | ADMIN | KEU-001 (Keuangan) |
| user.keu@stash.test | USER | KEU-001 (Keuangan) |

Seeder juga membuat:
- 2 divisi: `TI-001` dan `KEU-001`
- 2 kategori: Elektronik, Furnitur
- 1 barang per divisi dengan QR berstatus ACTIVE (kode barang `TI-001-0001` dan `KEU-001-0001`)
- 2 QR UNCLAIMED per divisi, untuk diuji klaim
- 1 pengajuan `STATUS_CHANGE` berstatus PENDING per divisi

## Kode divisi dan kode barang

Divisi memakai **kode** sebagai primary key, bukan angka. Contoh: `TI-001`, `KEU-001`.

- `divisions.code` adalah primary key. Semua kolom `division_id` di tabel lain berisi kode ini, misalnya `TI-001`.
- Kode divisi dibuat oleh Super Admin dengan format `XX-000` (2 sampai 5 huruf, tanda hubung, 3 angka).
- Kode divisi **tidak boleh diubah** setelah ada data yang memakainya, karena dipakai sebagai kunci relasi.
- Kode barang dibuat otomatis dengan format `{kode divisi}-{nomor urut 4 digit}`, contoh `TI-001-0001`.
- Nomor urut dihitung per divisi, termasuk barang yang sudah dihapus (soft delete), sehingga kode tidak dipakai ulang.

Di API, divisi selalu ditampilkan dengan kodenya. Tidak ada lagi `division.id`.

## Struktur folder penting

```
backend/
├── app/
│   ├── Enums/              Role, QrStatus, ItemStatus, ChangeAction, ChangeStatus
│   ├── Models/             Division, User, QrCode, Category, Item, ChangeRequest, AuditLog
│   ├── Http/
│   │   ├── Controllers/    AuthController (dan controller API Engineer)
│   │   ├── Requests/       LoginRequest (dan Form Request API Engineer)
│   │   └── Resources/      UserResource (dan Resource API Engineer)
│   └── Policies/           ItemPolicy, ChangeRequestPolicy, UserPolicy
├── bootstrap/app.php       Format error JSON untuk route /v1
├── config/cors.php         Aturan CORS
├── database/
│   ├── migrations/         urutan dijelaskan di bawah
│   └── seeders/DatabaseSeeder.php
├── routes/api.php          Route auth dan pemuatan modul API
├── tests/Feature/          AuthTest, PolicyTest
└── .env.example
```

Migration berjalan berurutan. Jangan mengganti nama atau nomor file yang sudah ada:

1. `0001_01_01_*`: users, cache, jobs (bawaan Laravel)
2. `2026_12_22_091001`: personal access token (Sanctum)
3. `2026_12_23_000001`: divisions (primary key `code`)
4. `2026_12_23_000002`: menambah `role` dan `division_id` ke users
5. `2026_12_23_000003`: categories
6. `2026_12_23_000004`: qr_codes
7. `2026_12_23_000005`: items
8. `2026_12_23_000006`: change_requests
9. `2026_12_23_000007`: audit_logs

## Aturan yang wajib diikuti

**Hak akses**
- `role` dan `division_id` tidak pernah diambil dari input user. Server yang mengisi.
- Semua query barang dibatasi divisi user yang login, kecuali SUPER_ADMIN.
- Gunakan Policy, bukan pengecekan `if` di controller. Contoh: `$this->authorize('update', $item)`.
- Perbandingan divisi memakai `$user->inDivision($kodeDivisi)`, yang membandingkan string kode.

**Alur request**

`route` → `auth:sanctum` → Form Request (422) → Policy (403) → Controller → Service (jika perlu) → Model → API Resource

**Status kode**

| Kode | Kapan |
| --- | --- |
| 200 / 201 | Berhasil (201 untuk data baru) |
| 401 | Belum login atau token tidak valid |
| 403 | Login, tapi tidak punya hak |
| 404 | Data tidak ada |
| 409 | QR sudah diklaim atau tidak berstatus UNCLAIMED |
| 422 | Validasi gagal |

Semua error di `/v1` memakai format JSON yang sama: `{ "message": "...", "errors": ... }`.

**Barang hanya lahir lewat klaim QR**
- Route `POST /v1/items` masih tersedia di kode untuk kompatibilitas, tetapi alur utama membuat barang adalah melalui `POST /v1/q/{token}/claim`.
- Saat klaim, server mengambil `division_id` dari QR, bukan dari input user.
- Kunci baris QR dengan `lockForUpdate()` di dalam transaksi. Jika status bukan UNCLAIMED, balas 409.
- Unique index `items.qr_code_id` adalah pengaman kedua.

**Audit log**
- Setiap perubahan penting (klaim, ubah, hapus, ubah status, persetujuan, pindah divisi, unclaim, revoke) wajib dicatat di `audit_logs`.
- Tabel ini hanya ditambah, tidak pernah diubah atau dihapus.

**Pengajuan perubahan**
- User tidak bisa mengubah barang secara langsung. Perubahan masuk ke `change_requests` dengan status PENDING.
- Data barang baru berubah saat pengajuan disetujui.
- Admin dan Super Admin mengubah langsung, tanpa pengajuan.

**Hapus barang**
- Barang dihapus dengan soft delete (`deleted_at`).
- QR barang yang dihapus menjadi REVOKED, supaya stiker lama tidak bisa dipakai ulang.
- Perubahan manual di database tidak tercatat di audit log. Untuk tes, gunakan endpoint, atau reset dengan `migrate:fresh --seed`.

## Pembagian tugas

Mengikuti urutan di `docs/Alur_Backend.md`.

**Backend Lead**
- Selesai: login, logout, `/me`, Policy, format error, CORS, tes dasar.
- Berikutnya: review modul API Engineer, khususnya pengecekan hak akses, dan `routes/api.php`.

**API Engineer**
- Langkah 5: CRUD divisi dan kategori, pendaftaran akun, pindah divisi, batch QR.
- Langkah 6: scan `/q/{token}` dan klaim dengan transaksi.
- Langkah 7: CRUD barang, status, visibilitas, pengajuan dan persetujuan, audit log.

Setiap modul baru dibuat sebagai file route sendiri di `routes/api/`, lalu dimuat dari `routes/api.php`. Route scan publik (`/v1/q/{token}`) didaftarkan di luar grup `auth:sanctum`.

Kalau ada aturan yang belum jelas, tanyakan ke Backend Lead dulu, jangan menebak.

## Alur git

- Kerjakan di branch fitur dari `feature/be-database`, misalnya `feature/be-api-items`.
- Buat PR ke `develop`, bukan ke `main`.
- Jangan push langsung ke `main` atau `develop`.
- Commit kecil dan jelas. Format pesan: `feat:`, `fix:`, `docs:`, `refactor:`.
- Jangan commit `.env`, `vendor/`, atau perubahan `composer.json` dan `composer.lock` yang tidak disengaja.

## Cek sebelum PR

```powershell
php artisan migrate:fresh --seed
php artisan test
php artisan route:list --path=api
```

Tes yang harus lolos sebelum PR:
- Login dengan setiap akun uji berhasil.
- Akses tanpa token menghasilkan 401 dengan format JSON.
- User divisi TI tidak bisa melihat barang divisi KEU (403).
- Klaim QR yang sudah ACTIVE menghasilkan 409.
- Pengajuan dari USER tidak mengubah data barang sebelum disetujui.

Tes database memakai `stash_test` (lihat `phpunit.xml`), jadi data development tidak ikut terhapus.

## Dokumen terkait

- `docs/Alur_Backend.md`: alur, hak akses, skema, dan endpoint lengkap.