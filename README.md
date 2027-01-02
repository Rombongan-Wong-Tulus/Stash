# Stash

Sistem inventaris berbasis QR untuk mengelola barang, divisi, user, dan pengajuan perubahan.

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

## Pengembangan

Dari folder `backend/`:

```powershell
composer install
php artisan migrate:fresh --seed
php artisan serve
php artisan route:list --path=v1
php artisan test
```

Jangan menulis password atau secret produksi di dokumentasi maupun repository.
