# Stash API v1

Dokumen ini adalah panduan pengujian API Stash menggunakan Postman.

## 1. Base URL dan header

| Environment | Base URL |
|---|---|
| Produksi | `https://api.stash.biz.id/v1` |
| Lokal | `http://127.0.0.1:8000/v1` |

`VITE_API_URL` dan `APP_URL` tetap tanpa `/v1`; client menambahkan `/v1` saat membuat URL request.

Untuk request JSON gunakan header:

```http
Accept: application/json
Content-Type: application/json
```

Untuk endpoint terproteksi tambahkan:

```http
Authorization: Bearer {{token}}
```

## 2. Role

| Role | Keterangan |
|---|---|
| `SUPER_ADMIN` | Mengelola seluruh divisi dan seluruh data |
| `ADMIN` | Mengelola data pada divisinya sendiri |
| `USER` | Scan/claim QR dan membuat pengajuan perubahan |
| Publik | Hanya endpoint scan QR dan login |

## 3. Ringkasan seluruh endpoint

Semua path di bawah ini ditambahkan setelah base URL. Contoh: `POST {{base_url}}/login`.

### Auth

| Nama request Postman | Method | Path | Auth | Body |
|---|---:|---|---|---|
| Auth - Login | POST | `/login` | Publik | `email`, `password` |
| Auth - Logout | POST | `/logout` | Bearer | Tidak ada |
| Auth - Me | GET | `/me` | Bearer | Tidak ada |

### Divisi

| Nama request Postman | Method | Path | Auth | Body |
|---|---:|---|---|---|
| Division - List | GET | `/divisions` | Super Admin | Tidak ada |
| Division - Create | POST | `/divisions` | Super Admin | `code`, `name` |
| Division - Detail | GET | `/divisions/{code}` | Super Admin | Tidak ada |
| Division - Update | PATCH | `/divisions/{code}` | Super Admin | `name` |
| Division - Delete | DELETE | `/divisions/{code}` | Super Admin | Tidak ada |

`PUT /divisions/{code}` juga tersedia karena `apiResource`, tetapi contoh utama menggunakan `PATCH`.

### Kategori

| Nama request Postman | Method | Path | Auth | Body |
|---|---:|---|---|---|
| Category - List | GET | `/categories` | Login | Tidak ada |
| Category - Create | POST | `/categories` | Super Admin | `name` |
| Category - Detail | GET | `/categories/{id}` | Login | Tidak ada |
| Category - Update | PATCH | `/categories/{id}` | Super Admin | `name` |
| Category - Delete | DELETE | `/categories/{id}` | Super Admin | Tidak ada |

### User

| Nama request Postman | Method | Path | Auth | Body |
|---|---:|---|---|---|
| User - List | GET | `/users` | Admin/Super Admin | Tidak ada |
| User - Create | POST | `/users` | Admin/Super Admin | `name`, `email`, `password`, opsional `role`, `division_code` |
| User - Detail | GET | `/users/{id}` | Admin/Super Admin | Tidak ada |
| User - Update | PATCH | `/users/{id}` | Admin/Super Admin | Opsional `name`, `email` |
| User - Move Division | POST | `/users/{id}/division` | Admin/Super Admin | `division_code` |
| User - Delete | DELETE | `/users/{id}` | Super Admin | Tidak ada |

### QR dan batch

| Nama request Postman | Method | Path | Auth | Body |
|---|---:|---|---|---|
| QR Batch - Create | POST | `/qr-batches` | Admin/Super Admin | Super Admin: `division_code`, `quantity`; Admin: `quantity` |
| QR Batch - List | GET | `/qr-batches` | Admin/Super Admin | Tidak ada |
| QR Batch - Detail | GET | `/qr-batches/{batch_code}` | Admin/Super Admin | Tidak ada |
| QR Code - Revoke | POST | `/qr-codes/{id}/revoke` | Admin/Super Admin | Tidak ada |
| QR - Scan | GET | `/q/{token}` | Publik | Tidak ada |
| QR - Claim | POST | `/q/{token}/claim` | Login | Data item |

### Item

| Nama request Postman | Method | Path | Auth | Body |
|---|---:|---|---|---|
| Item - List | GET | `/items` | Login | Query opsional |
| Item - Create Legacy | POST | `/items` | Admin/Super Admin | Data item |
| Item - Detail | GET | `/items/{id}` | Divisi terkait/Super Admin | Tidak ada |
| Item - Update | PATCH | `/items/{id}` | Admin/Super Admin | Field item opsional |
| Item - Delete | DELETE | `/items/{id}` | Admin/Super Admin | Tidak ada |
| Item - Update Status | PATCH | `/items/{id}/status` | Admin/Super Admin | `status` |
| Item - Update Visibility | PATCH | `/items/{id}/visibility` | Admin/Super Admin | `is_public` |
| Item - Create Change Request | POST | `/items/{id}/change-requests` | User divisi | `action`, `payload`, `reason` |
| Item - Move Division | POST | `/items/{id}/move-division` | Super Admin | `division_code` |

`POST /items` masih tersedia di kode untuk kompatibilitas, tetapi alur utama pembuatan item adalah `POST /q/{token}/claim`.

### Change request

| Nama request Postman | Method | Path | Auth | Body |
|---|---:|---|---|---|
| Change Request - List | GET | `/change-requests` | Admin/Super Admin | Tidak ada |
| Change Request - Approve | POST | `/change-requests/{id}/approve` | Reviewer berwenang | Opsional `review_note` |
| Change Request - Reject | POST | `/change-requests/{id}/reject` | Reviewer berwenang | Opsional `review_note` |
| Change Request - Cancel | POST | `/change-requests/{id}/cancel` | Pemilik request | Tidak ada |

### Audit log

| Nama request Postman | Method | Path | Auth | Body |
|---|---:|---|---|---|
| Audit Log - List | GET | `/audit-logs` | Admin/Super Admin | Tidak ada |

## 4. Detail request dan response

### Auth - Login

```http
POST {{base_url}}/login
```

```json
{
  "email": "user.ti@stash.test",
  "password": "password"
}
```

Response `200`:

```json
{
  "message": "Login berhasil.",
  "token": "{token}",
  "user": {
    "id": 1,
    "name": "User TI",
    "email": "user.ti@stash.test",
    "role": "USER",
    "division": {
      "code": "TI-001",
      "name": "Teknologi Informasi"
    }
  }
}
```

Login gagal: `401`. Body tidak valid: `422`.

### Auth - Logout

```http
POST {{base_url}}/logout
Authorization: Bearer {{token}}
```

Response `200`:

```json
{"message":"Logout berhasil."}
```

### Auth - Me

```http
GET {{base_url}}/me
Authorization: Bearer {{token}}
```

Response `200` berisi data user aktif. Token tidak ada/invalid: `401`.

### Division - Create

```http
POST {{base_url}}/divisions
Authorization: Bearer {{super_admin_token}}
```

```json
{"code":"HR-001","name":"Human Resources"}
```

`code` harus unik dan mengikuti format `XX-000`. Response `201` berisi object divisi. Kode duplikat atau format salah: `422`.

### Division - Update

```http
PATCH {{base_url}}/divisions/TI-001
Authorization: Bearer {{super_admin_token}}
```

```json
{"name":"Teknologi Informasi"}
```

Kode primary key tidak diubah. Response `200`. User bukan Super Admin: `403`.

### Category - Create

```http
POST {{base_url}}/categories
Authorization: Bearer {{super_admin_token}}
```

```json
{"name":"Elektronik"}
```

Nama wajib unik. Response `201`.

### User - Create

```http
POST {{base_url}}/users
Authorization: Bearer {{admin_token}}
```

```json
{
  "name":"User Baru",
  "email":"user.baru@example.com",
  "password":"password123",
  "role":"USER",
  "division_code":"TI-001"
}
```

Admin hanya membuat User di divisinya. Super Admin dapat menentukan role dan divisi. Response `201`.

### QR Batch - Create

Super Admin:

```http
POST {{base_url}}/qr-batches
Authorization: Bearer {{super_admin_token}}
```

```json
{"division_code":"TI-001","quantity":3}
```

Admin:

```json
{"quantity":3}
```

`quantity` wajib integer 1–1000. Response `201` berisi `batch_code`, `quantity`, dan `qr_codes`.

### QR - Scan

```http
GET {{base_url}}/q/{token}
```

QR `UNCLAIMED` menghasilkan informasi status belum diklaim. QR `REVOKED` menghasilkan status tidak aktif. QR aktif privat dapat menghasilkan `403` bagi user yang tidak berwenang.

### QR - Claim

```http
POST {{base_url}}/q/{token}/claim
Authorization: Bearer {{user_token}}
```

```json
{
  "name":"Laptop Asus",
  "category_id":1,
  "quantity":1,
  "location":"Ruang TI",
  "description":"Laptop inventaris",
  "is_public":false
}
```

Wajib: `name`, `category_id`, `quantity`. `image_url` opsional dan harus URL valid. Response `201` membuat item dan mengubah QR menjadi `ACTIVE`. QR sudah dipakai/revoked: `409`; QR divisi lain: `403`.

### Item - List

```http
GET {{base_url}}/items?search=Laptop&status=TERSEDIA&category_id=1&per_page=15
Authorization: Bearer {{token}}
```

Response `200` berupa pagination item. User non-Super Admin hanya melihat item divisinya.

### Item - Update

```http
PATCH {{base_url}}/items/1
Authorization: Bearer {{admin_token}}
```

Field opsional: `name`, `category_id`, `quantity` minimal 1, `location`, `description`, `image_url` URL, `is_public`. Response `200` berupa item terbaru.

### Item - Status dan visibility

```http
PATCH {{base_url}}/items/1/status
```

```json
{"status":"RUSAK"}
```

Status valid: `TERSEDIA`, `DIPINJAM`, `RUSAK`, `HILANG`.

```http
PATCH {{base_url}}/items/1/visibility
```

```json
{"is_public":true}
```

Keduanya response `200`.

### Change Request - Create

```http
POST {{base_url}}/items/1/change-requests
Authorization: Bearer {{user_token}}
```

```json
{
  "action":"UPDATE",
  "payload":{"name":"Nama baru"},
  "reason":"Perbaikan data"
}
```

`action` valid: `UPDATE`, `STATUS_CHANGE`, `DELETE`. Response `201`, status awal `PENDING`.

### Change Request - Review

```http
POST {{base_url}}/change-requests/1/approve
Authorization: Bearer {{admin_token}}
```

```json
{"review_note":"Disetujui setelah pemeriksaan."}
```

Endpoint reject memiliki format sama. Request yang bukan `PENDING`: `403`/`409` sesuai policy.

### Item - Move Division

```http
POST {{base_url}}/items/1/move-division
Authorization: Bearer {{super_admin_token}}
```

```json
{"division_code":"KEU-001"}
```

Response `200` berupa item dengan divisi baru.

## 5. Format error dan status

Semua error `/v1/*` berbentuk:

```json
{
  "message": "Data tidak valid.",
  "errors": {
    "field": ["Pesan validasi."]
  }
}
```

| Status | Arti |
|---:|---|
| 200 | Request berhasil |
| 201 | Data berhasil dibuat |
| 401 | Belum login atau token invalid |
| 403 | Login tetapi tidak punya akses |
| 404 | Data tidak ditemukan |
| 409 | Konflik, misalnya QR sudah diklaim |
| 422 | Validasi request gagal |

## 6. Panduan Postman

1. Buat environment `Stash Local`.
2. Tambahkan `base_url` dengan nilai `http://127.0.0.1:8000/v1`.
3. Kirim `POST {{base_url}}/login`.
4. Simpan field `token` dari response ke variable `token`.
5. Pada request terproteksi, pilih Authorization → Bearer Token → `{{token}}`.
6. Kirim `GET {{base_url}}/me`.
7. Untuk role berbeda, login dengan akun role tersebut dan simpan token terpisah, misalnya `super_admin_token`, `admin_token`, atau `user_token`.

Verifikasi perubahan prefix:

```text
POST /v1/login  → aktif
POST /api/login → 404
```

Endpoint yang belum tersedia di kode: `/register`, `/locations`, dan `/public/*`.
