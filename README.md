<p align="center">
  <img src="banner.svg" alt="Stash — semua yang penting, di satu tempat" width="100%">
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
  <a href="https://stash.biz.id/">Live website</a> ·
  <a href="#memulai">Memulai</a> ·
  <a href="#struktur-proyek">Struktur proyek</a> ·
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
├── banner.svg
├── README.md
├── LICENSE
├── docs/
│   └── screenshots/
├── scripts/
│   └── capture-screenshots.mjs
├── frontend/
│   ├── public/
│   ├── src/
│   │   ├── App.jsx
│   │   ├── App.css
│   │   └── main.jsx
│   ├── index.html
│   ├── package.json
│   └── vite.config.js
└── backend/
    ├── app/
    ├── config/
    ├── database/
    ├── routes/
    ├── tests/
    ├── artisan
    └── composer.json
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
