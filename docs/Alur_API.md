# Stash API

Base URL lokal: `http://127.0.0.1:8000/api`

Header endpoint login:
```http
Accept: application/json
Content-Type: application/json
```

Endpoint terproteksi menggunakan:
```http
Authorization: Bearer {token}
```

## Role

- `SUPER_ADMIN`: semua divisi dan administrasi master.
- `ADMIN`: data inventaris divisinya.
- `USER`: scan dan claim QR serta membuat pengajuan perubahan.

Semua `division_id` internal menyimpan kode string, misalnya `TI-001`. Request menggunakan `division_code`.

## Auth

| Method | Endpoint | Role |
|---|---|---|
| POST | `/login` | Publik |
| POST | `/logout` | Login |
| GET | `/me` | Login |

Login body:
```json
{"email":"user.ti@stash.test","password":"password"}
```

## Divisions

| Method | Endpoint | Role |
|---|---|---|
| GET | `/divisions` | Super Admin |
| POST | `/divisions` | Super Admin |
| GET | `/divisions/{code}` | Super Admin |
| PATCH | `/divisions/{code}` | Super Admin |
| DELETE | `/divisions/{code}` | Super Admin |
```
POST /divisions
{"code":"HR-001","name":"Human Resources"}
```
Kode wajib format `XX-000` dan tidak dapat diubah setelah dibuat.

## Categories

| Method | Endpoint | Role |
|---|---|---|
| GET | `/categories` | Login |
| POST | `/categories` | Super Admin |
| GET | `/categories/{id}` | Login |
| PATCH | `/categories/{id}` | Super Admin |
| DELETE | `/categories/{id}` | Super Admin |

## Users

| Method | Endpoint | Role |
|---|---|---|
| GET | `/users` | Admin/Super Admin |
| POST | `/users` | Admin/Super Admin |
| GET | `/users/{id}` | Admin/Super Admin |
| PATCH | `/users/{id}` | Admin/Super Admin |
| POST | `/users/{id}/division` | Admin/Super Admin |
| DELETE | `/users/{id}` | Super Admin |

User body:
```json
{"name":"User Baru","email":"user@example.com","password":"password123","role":"USER","division_code":"TI-001"}
```
Admin selalu membuat User di divisinya sendiri.

## QR

| Method | Endpoint | Role |
|---|---|---|
| POST | `/qr-batches` | Admin/Super Admin |
| GET | `/qr-batches` | Admin/Super Admin |
| GET | `/qr-batches/{batch_code}` | Admin/Super Admin |
| POST | `/qr-codes/{id}/revoke` | Admin/Super Admin |
| GET | `/q/{token}` | Publik |
| POST | `/q/{token}/claim` | Login/User |

Super Admin wajib mengirim:
```json
{"division_code":"TI-001","quantity":3}
```
Admin cukup mengirim `quantity`. Claim membuat item dan QR menjadi `ACTIVE`; QR selain `UNCLAIMED` menghasilkan `409`.

## Items

| Method | Endpoint | Role |
|---|---|---|
| GET | `/items` | Login |
| GET | `/items/{id}` | Sesuai divisi/Super Admin |
| PATCH | `/items/{id}` | Admin/Super Admin |
| DELETE | `/items/{id}` | Admin/Super Admin |
| PATCH | `/items/{id}/status` | Admin/Super Admin |
| PATCH | `/items/{id}/visibility` | Admin/Super Admin |
| POST | `/items/{id}/change-requests` | User divisi |
| POST | `/items/{id}/move-division` | Super Admin |

Daftar item mendukung query `search`, `status`, `category_id`, dan `per_page`.

Status item: `TERSEDIA`, `DIPINJAM`, `RUSAK`, `HILANG`.

Item baru dibuat melalui claim QR. Route `POST /items` masih tersedia untuk kompatibilitas, tetapi alur utama memakai `/q/{token}/claim`.

## Change Requests

| Method | Endpoint | Role |
|---|---|---|
| GET | `/change-requests` | Admin/Super Admin |
| POST | `/change-requests/{id}/approve` | Admin/Super Admin |
| POST | `/change-requests/{id}/reject` | Admin/Super Admin |
| POST | `/change-requests/{id}/cancel` | Pemilik pengajuan |

Membuat pengajuan:
```http
POST /items/{id}/change-requests
```
```json
{"action":"UPDATE","payload":{"name":"Nama baru"},"reason":"Perbaikan data"}
```
Action: `UPDATE`, `STATUS_CHANGE`, `DELETE`. Pengajuan dimulai sebagai `PENDING`.

## Audit Logs

```http
GET /audit-logs
```
Admin melihat log berdasarkan divisinya, Super Admin melihat semua log.

## Status error

- `200`: berhasil.
- `201`: data dibuat.
- `401`: belum login.
- `403`: tidak berwenang.
- `404`: data tidak ditemukan.
- `409`: konflik, misalnya QR sudah diklaim.
- `422`: validasi gagal.

## Endpoint terdaftar

Jalankan untuk memeriksa route aktual:
```powershell
php artisan route:list --path=api
```
