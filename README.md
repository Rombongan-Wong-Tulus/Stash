<p align="center">
  <img src="banner.svg" alt="Stash GÇö semua yang penting, di satu tempat" width="100%">
</p>

<p align="center">
  <a href="https://stash.biz.id/"><img alt="Live site" src="https://img.shields.io/badge/website-stash.biz.id-0075de?logo=googlechrome&logoColor=white"></a>
  <a href="https://api.stash.biz.id/"><img alt="API" src="https://img.shields.io/badge/API-api.stash.biz.id-FF2D20?logo=laravel&logoColor=white"></a>
  <a href="LICENSE"><img alt="License" src="https://img.shields.io/badge/license-MIT-green.svg"></a>
</p>

<h1 align="center">Stash</h1>

<p align="center">
  Ruang kerja digital untuk menyimpan, mengatur, dan menemukan kembali hal-hal yang penting.
</p>

<p align="center">
  <a href="https://stash.biz.id/">Live website</a> -+
  <a href="#memulai">Memulai</a> -+
  <a href="#struktur-proyek">Struktur proyek</a> -+
  <a href="#pengujian">Pengujian</a>
</p>

---

## Ringkasan

Stash adalah aplikasi web yang terdiri dari frontend React/Vite dan backend Laravel. Versi frontend saat ini menyediakan landing page responsif dengan navigasi, hero section, kartu fitur, dan tautan aksi.

| Komponen | URL |
|---|---|
| Website | https://stash.biz.id/ |
| Backend/API | https://api.stash.biz.id/ |
| API lokal | http://127.0.0.1:8000 |
| Frontend lokal | http://localhost:5173 |

> Endpoint API produksi mengikuti konfigurasi deployment backend. Jangan menganggap endpoint inventaris tersedia sebelum endpoint tersebut ditambahkan ke `backend/routes/api.php`.

## Fitur saat ini

- Landing page Stash yang responsif.
- Navigasi ke bagian fitur dan informasi.
- Hero section dengan call-to-action.
- Tiga kartu fitur utama.
- Styling khusus dengan CSS tanpa UI framework tambahan.
- Metadata halaman dan favicon.
- Build production menggunakan Vite.

## Tampilan

Banner proyek tersedia di [`banner.svg`](banner.svg).

Screenshot otomatis dapat disimpan ke `docs/screenshots/` menggunakan:

```bash
node scripts/capture-screenshots.mjs
```

Screenshot dibuat dari URL `SCREENSHOT_URL` dan memiliki fallback jika browser atau URL produksi tidak tersedia. Contoh:

```bash
SCREENSHOT_URL=https://stash.biz.id/ node scripts/capture-screenshots.mjs
```

> Screenshot tidak dikomit secara otomatis. Jalankan script tersebut jika ingin memperbarui gambar dokumentasi.

## Arsitektur

```mermaid
flowchart LR
    B[Browser] --> F[Frontend React + Vite]
    F --> S[Website stash.biz.id]
    F -. request API .-> A[Laravel API api.stash.biz.id]
    A --> D[(Database)]
```

Frontend berada di `frontend/`, sedangkan backend Laravel berada di `backend/`. Komunikasi frontend-backend dilakukan melalui HTTP API dan harus dikonfigurasi menggunakan environment variable pada saat integrasi API ditambahkan.

## Teknologi

| Lapisan | Teknologi |
|---|---|
| Frontend | React 19, Vite 8, JavaScript, CSS |
| Backend | Laravel 13, PHP 8.3 |
| Auth dependency | Laravel Sanctum |
| Testing backend | PHPUnit melalui Laravel |
| Lint frontend | Oxlint |
| Deployment frontend | Static build hasil Vite |

## Memulai

### Prasyarat

- Node.js dan npm.
- PHP >= 8.3.
- Composer.
- Git.

### Frontend

```bash
cd frontend
npm install
npm run dev
```

Buka http://localhost:5173.

Build production:

```bash
npm run build
npm run preview
```

Lint:

```bash
npm run lint
```

### Backend

```bash
cd backend
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

Pada macOS/Linux, gunakan `cp .env.example .env` sebagai pengganti `copy`.

API lokal tersedia di http://127.0.0.1:8000. Untuk deployment, gunakan `https://api.stash.biz.id/` sebagai base URL backend.

### Environment penting

Frontend:

```env
VITE_API_URL=https://api.stash.biz.id
```

Backend production:

```env
APP_ENV=production
APP_URL=https://api.stash.biz.id
```

Nilai rahasia seperti `APP_KEY`, kredensial database, dan token tidak boleh dikomit ke repository.

## Script screenshot

Script tersedia di [`scripts/capture-screenshots.mjs`](scripts/capture-screenshots.mjs). Script ini memakai Playwright jika tersedia dan menghasilkan screenshot desktop serta mobile. Jika Playwright belum terpasang, install hanya di lingkungan dokumentasi:

```bash
npm install --save-dev playwright
npx playwright install chromium
```

Jalankan dari root repository:

```bash
node scripts/capture-screenshots.mjs
```

## Struktur proyek

```text
.
Gö£GöÇGöÇ banner.svg
Gö£GöÇGöÇ README.md
Gö£GöÇGöÇ LICENSE
Gö£GöÇGöÇ docs/
Göé   GööGöÇGöÇ screenshots/
Gö£GöÇGöÇ scripts/
Göé   GööGöÇGöÇ capture-screenshots.mjs
Gö£GöÇGöÇ frontend/
Göé   Gö£GöÇGöÇ public/
Göé   Gö£GöÇGöÇ src/
Göé   Göé   Gö£GöÇGöÇ App.jsx
Göé   Göé   Gö£GöÇGöÇ App.css
Göé   Göé   GööGöÇGöÇ main.jsx
Göé   Gö£GöÇGöÇ index.html
Göé   Gö£GöÇGöÇ package.json
Göé   GööGöÇGöÇ vite.config.js
GööGöÇGöÇ backend/
    Gö£GöÇGöÇ app/
    Gö£GöÇGöÇ config/
    Gö£GöÇGöÇ database/
    Gö£GöÇGöÇ routes/
    Gö£GöÇGöÇ tests/
    Gö£GöÇGöÇ artisan
    GööGöÇGöÇ composer.json
```

## Pengujian dan validasi

Frontend:

```bash
cd frontend
npm run lint
npm run build
```

Backend:

```bash
cd backend
php artisan test
```

Checklist sebelum rilis:

- [ ] `https://stash.biz.id/` dapat dibuka.
- [ ] `https://api.stash.biz.id/` dapat diakses sesuai endpoint yang tersedia.
- [ ] Tidak ada error di browser console.
- [ ] Layout desktop dan mobile sudah diperiksa.
- [ ] Build frontend berhasil.
- [ ] Test backend berhasil.
- [ ] Tidak ada kredensial atau file `.env` yang ikut dikomit.

## Troubleshooting

| Masalah | Solusi |
|---|---|
| Gambar README tidak tampil | Pastikan path menggunakan file yang benar, misalnya `banner.svg`, dan file sudah dikomit. |
| Screenshot gagal dibuat | Pastikan frontend berjalan atau set `SCREENSHOT_URL`, lalu install Playwright Chromium. |
| Frontend tidak bisa mengakses API | Periksa `VITE_API_URL`, CORS backend, dan HTTPS. |
| `npm run build` gagal | Jalankan `npm install` di folder `frontend`, lalu ulangi build. |
| Laravel tidak berjalan | Periksa versi PHP, Composer, `.env`, dan koneksi database. |

## Tim

| Nama | Peran |
|---|---|
| Figa Dafa | Backend Lead & Database |
| Dicky Novanda | Backend API Engineer |
| Akbar Noviandi | Frontend Lead & UI/UX |
| Rico Agista | Frontend API, QR Integration & DevOps |

## Lisensi

Proyek ini menggunakan lisensi MIT. Lihat [`LICENSE`](LICENSE).

---

<p align="center">Dibuat oleh tim Stash untuk keperluan UAS Pemrograman Web.</p>

## API v1

### Base URL

| Environment | Base URL |
|---|---|
| Produksi | `https://api.stash.biz.id/v1` |
| Lokal | `http://127.0.0.1:8000/v1` |

`VITE_API_URL` dan `APP_URL` tetap tanpa `/v1`; client menambahkan `/v1` saat membentuk URL.

### Header

Request JSON:

```http
Accept: application/json
Content-Type: application/json
```

Request terproteksi:

```http
Authorization: Bearer {{token}}
```

### Tabel endpoint

| Nama request Postman | Method | Path | Auth/Role |
|---|---:|---|---|
| Auth - Login | POST | `/login` | Publik |
| Auth - Logout | POST | `/logout` | Login |
| Auth - Me | GET | `/me` | Login |
| Division - List/Create/Detail/Update/Delete | GET/POST/GET/PATCH/DELETE | `/divisions[/{code}]` | SUPER_ADMIN |
| Category - List/Create/Detail/Update/Delete | GET/POST/GET/PATCH/DELETE | `/categories[/{id}]` | Login; tulis SUPER_ADMIN |
| User - List/Create/Detail/Update/Delete | GET/POST/GET/PATCH/DELETE | `/users[/{id}]` | ADMIN/SUPER_ADMIN |
| User - Move Division | POST | `/users/{id}/division` | ADMIN/SUPER_ADMIN |
| QR Batch - Create/List/Detail | POST/GET/GET | `/qr-batches[/{batch_code}]` | ADMIN/SUPER_ADMIN |
| QR Code - Revoke | POST | `/qr-codes/{id}/revoke` | ADMIN/SUPER_ADMIN |
| QR - Scan | GET | `/q/{token}` | Publik |
| QR - Claim | POST | `/q/{token}/claim` | Login |
| Item - List/Create/Detail/Update/Delete | GET/POST/GET/PATCH/DELETE | `/items[/{id}]` | Login; tulis ADMIN/SUPER_ADMIN |
| Item - Update Status | PATCH | `/items/{id}/status` | ADMIN/SUPER_ADMIN |
| Item - Update Visibility | PATCH | `/items/{id}/visibility` | ADMIN/SUPER_ADMIN |
| Item - Change Request | POST | `/items/{id}/change-requests` | USER divisi |
| Item - Move Division | POST | `/items/{id}/move-division` | SUPER_ADMIN |
| Change Request - List | GET | `/change-requests` | ADMIN/SUPER_ADMIN |
| Change Request - Approve/Reject/Cancel | POST | `/change-requests/{id}/...` | Sesuai policy |
| Audit Log - List | GET | `/audit-logs` | ADMIN/SUPER_ADMIN |

Tambahkan path ke base URL. Contoh: `POST {{base_url}}/login`.

### Contoh Postman Auth

1. Buat environment variable `base_url`:
   ```text
   http://127.0.0.1:8000/v1
   ```
2. Kirim `POST {{base_url}}/login` dengan body:
   ```json
   {"email":"user.ti@stash.test","password":"password"}
   ```
3. Simpan field `token` dari response.
4. Gunakan `Bearer {{token}}` pada request berikutnya.
5. Kirim `GET {{base_url}}/me` untuk memastikan token valid.

Response login:

```json
{"message":"Login berhasil.","token":"{token}","user":{}}
```

### Body penting

Batch QR Super Admin:

```json
{"division_code":"TI-001","quantity":3}
```

Claim QR:

```json
{"name":"Laptop","category_id":1,"quantity":1,"location":"Ruang TI","description":"...","is_public":false}
```

Change request:

```json
{"action":"UPDATE","payload":{"name":"Nama baru"},"reason":"Perbaikan data"}
```

### Status response

| Status | Arti |
|---:|---|
| 200 | Berhasil |
| 201 | Data dibuat |
| 401 | Belum login/token invalid |
| 403 | Tidak berwenang |
| 404 | Data tidak ditemukan |
| 409 | Konflik |
| 422 | Validasi gagal |

Format error:

```json
{"message":"Data tidak valid.","errors":{"field":["..."]}}
```

`POST /v1/login` aktif, sedangkan `POST /api/login` harus menghasilkan `404`. Endpoint `/register`, `/locations`, dan `/public/*` belum tersedia.

Dokumentasi detail pengujian: [`docs/Alur_API.md`](docs/Alur_API.md).
