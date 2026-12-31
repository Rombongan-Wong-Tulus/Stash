# Stash - Panduan API Engineer

Dokumen ini untuk modul API yang dikerjakan API Engineer: divisi, kategori, akun, pindah divisi, batch QR, scan dan klaim, barang, pengajuan perubahan, dan audit log.

Baca dulu `docs/Alur_Backend.md` (aturan hak akses, skema, dan endpoint) dan `backend/README.md` (cara menjalankan proyek dan aturan umum).

## Yang sudah disediakan Backend Lead

Jangan menulis ulang bagian ini. Kalau butuh perubahan, tanyakan dulu ke Backend Lead.

| Bagian | File |
| --- | --- |
| Login, logout, `/me` | `app/Http/Controllers/AuthController.php` |
| Policy hak akses | `app/Policies/ItemPolicy.php`, `ChangeRequestPolicy.php`, `UserPolicy.php` |
| Format error JSON (401, 403, 404, 422) | `bootstrap/app.php` |
| CORS | `config/cors.php` |
| Rate limit login | `app/Providers/AppServiceProvider.php` |
| Route auth dan pemuatan modul | `routes/api.php` |
| Model, enum, migration, seeder | `app/Models`, `app/Enums`, `database/` |

Policy sudah terdaftar otomatis, jadi kamu cukup memanggilnya dari controller.

## Tugas kamu

Urutan mengikuti `docs/Alur_Backend.md`.

**Langkah 5: divisi, kategori, akun, pindah divisi, batch QR**
- CRUD `/api/divisions` (Super Admin). Kode unik, format `XX-000`.
- CRUD `/api/categories` (Super Admin).
- `GET, POST, PATCH /api/users` (Super Admin, dan Admin hanya untuk User di divisinya).
- `POST /api/users/{id}/division` (pindah divisi User).
- `POST /api/qr-batches` (Admin, Super Admin wajib kirim `division_code`, jumlah 1 sampai 1000).
- `GET /api/qr-batches` dan `GET /api/qr-batches/{batch_code}` untuk daftar dan cetak.
- `POST /api/qr-codes/{id}/revoke`.

**Langkah 6: scan dan klaim**
- `GET /api/q/{token}` (publik, token opsional). Respons menyesuaikan status QR, status barang, dan peran. Lihat tabel di `Alur_Backend.md`.
- `POST /api/q/{token}/claim` (login). Wajib dalam transaksi dengan `lockForUpdate()`. Status bukan UNCLAIMED harus balas 409.

**Langkah 7: barang, pengajuan, audit**
- `GET /api/items` (search, filter, paginasi, dibatasi divisi).
- `GET, PATCH, DELETE /api/items/{id}` (PATCH dan DELETE langsung hanya untuk Admin dan Super Admin).
- `PATCH /api/items/{id}/status` dan `PATCH /api/items/{id}/visibility` (Admin, Super Admin).
- `POST /api/items/{id}/change-requests` (User, body berisi `action`, `payload`, `reason`).
- `GET /api/change-requests`, `POST /api/change-requests/{id}/approve`, `POST /api/change-requests/{id}/reject`, `POST /api/change-requests/{id}/cancel`.
- `POST /api/items/{id}/move-division` (Super Admin).
- `GET /api/audit-logs` (Admin untuk divisinya, Super Admin untuk semua).

**Tidak perlu dibuat:** `POST /api/items`. Barang hanya lahir lewat klaim QR.

## Aturan yang wajib diikuti

**Divisi memakai kode, bukan angka**
- `divisions.code` adalah primary key. Contoh: `TI-001`.
- Semua `division_id` di tabel lain berisi kode ini.
- Di request dan response, selalu pakai `division_code` atau `division`. Tidak ada `division_id` berupa angka.
- Perbandingan divisi memakai `$user->inDivision($kode)`, bukan `==` biasa.
- Kode divisi tidak boleh diubah setelah ada data. `PATCH /api/divisions/{code}` hanya mengubah `name`.

**Divisi dan role tidak pernah diambil dari input**
- Klaim, tambah data, dan batch QR mengambil divisi dari akun login (`$request->user()->division_id`) atau dari QR.
- Pengecualian: Super Admin wajib mengirim `division_code` untuk batch QR dan pindah divisi. Validasi dengan `exists:divisions,code`.
- Field `role` dan `division_id` tidak masuk `$fillable` atau Form Request user.

**Setiap query barang dibatasi divisi**

```php
$items = Item::query()
    ->when(! $user->isSuperAdmin(), fn ($q) => $q->where('division_id', $user->division_id))
    ->paginate(15);
```

Untuk detail, ubah, dan hapus, pakai Policy:

```php
public function show(Item $item)
{
    $this->authorize('view', $item);
    return new ItemResource($item);
}
```

**Alur request**

`route` → `auth:sanctum` → Form Request (422) → Policy (403) → Controller → Service (jika perlu) → Model → API Resource

Jangan melewati salah satu tahap. Jika ada pengecekan `if` untuk hak akses di controller, pindahkan ke Policy.

**Status kode**

| Kode | Kapan |
| --- | --- |
| 200 / 201 | Berhasil (201 untuk data baru) |
| 401 | Belum login (sudah ditangani otomatis) |
| 403 | Login, tapi tidak punya hak (lewat Policy) |
| 404 | Data tidak ada, atau barang di luar divisi jika memakai query terbatas |
| 409 | QR sudah diklaim atau tidak berstatus yang diharapkan |
| 422 | Validasi gagal (lewat Form Request) |

Gunakan `abort(409, 'pesan')` untuk konflik. Pesan error lain cukup lewat exception bawaan.

**Klaim QR harus aman dari rebutan**

```php
DB::transaction(function () use ($token, $request) {
    $qr = QrCode::where('token', $token)->lockForUpdate()->firstOrFail();

    if ($qr->status !== QrStatus::Unclaimed) {
        abort(409, 'QR sudah diklaim.');
    }

    $division = $qr->division; // dari QR, bukan dari request

    $item = Item::create([
        'qr_code_id' => $qr->id,
        'division_id' => $division->code,
        'created_by' => $request->user()->id,
        'code' => $this->buatKode($division),
        // field lain dari form klaim
    ]);

    $qr->update([
        'status' => QrStatus::Active,
        'claimed_by' => $request->user()->id,
        'claimed_at' => now(),
    ]);

    AuditLog::create([/* action CLAIM */]);
});
```

**Kode barang**

```php
private function buatKode(Division $division): string
{
    $jumlah = Item::withTrashed()
        ->where('division_id', $division->code)
        ->lockForUpdate()
        ->count();

    return sprintf('%s-%04d', $division->code, $jumlah + 1);
}
```

Format hasilnya `TI-001-0001`. `withTrashed()` memastikan barang yang dihapus tetap dihitung, sehingga kode tidak dipakai ulang.

**Perubahan barang lewat pengajuan**
- User tidak mengubah barang langsung. Buat `ChangeRequest` dengan status PENDING, dan data barang belum berubah.
- Saat disetujui, terapkan perubahan sesuai `action`:
  - `UPDATE`: terapkan field di `payload_json`.
  - `STATUS_CHANGE`: ubah `status` barang.
  - `DELETE`: soft delete barang, dan QR menjadi REVOKED.
- Setiap persetujuan dicatat di `audit_logs`.
- Pemeriksa wajib lolos `ChangeRequestPolicy::approve` atau `reject`. Pengajuan yang sudah tidak PENDING tidak bisa diproses lagi.

**Audit log**
- Catat setiap perubahan penting: CLAIM, UPDATE, DELETE, STATUS_CHANGE, APPROVE, REJECT, DIVISION_CHANGE, UNCLAIM, REVOKE.
- Tabel `audit_logs` hanya ditambah. Jangan pernah `update()` atau `delete()` baris di sana.

**Respons publik**
- Halaman scan publik memakai Resource khusus dengan daftar putih: name, code, nama divisi, status, foto, dan description.
- Jangan kirim lokasi, pemilik, atau data internal ke publik.

## Struktur file untuk modul kamu

Setiap modul dibuat sebagai file route sendiri:

```
backend/
├── routes/api/
│   ├── divisions.php
│   ├── categories.php
│   ├── users.php
│   ├── qr.php
│   ├── items.php
│   ├── change_requests.php
│   └── audit_logs.php
├── app/Http/Controllers/
│   ├── DivisionController.php
│   ├── CategoryController.php
│   ├── UserManagementController.php
│   ├── QrBatchController.php
│   ├── ClaimController.php
│   ├── ItemController.php
│   ├── ChangeRequestController.php
│   └── AuditLogController.php
├── app/Http/Requests/        Form Request per aksi
└── app/Http/Resources/       API Resource per model
```

`routes/api.php` sudah memuat file-file ini di dalam grup `auth:sanctum`. Untuk modul baru, buat file route di `routes/api/` lalu tambahkan `require` di `routes/api.php`. Jangan menulis route langsung di `api.php`.

Route scan publik (`/api/q/{token}`) tidak masuk grup `auth:sanctum`. Tanyakan ke Backend Lead sebelum menambahkannya ke `api.php`.

Contoh file route modul:

```php
<?php
// routes/api/divisions.php

use App\Http\Controllers\DivisionController;
use Illuminate\Support\Facades\Route;

Route::apiResource('divisions', DivisionController::class)
    ->parameters(['divisions' => 'code']);
```

Parameter `code` dipakai agar route memakai kode divisi, bukan id.

## Pola yang disarankan

- **Form Request** untuk setiap aksi tulis. Jangan validasi langsung di controller.
- **API Resource** untuk setiap respons. Jangan kembalikan model mentah.
- **Service** untuk logika yang dipakai lebih dari satu controller, misalnya klaim, persetujuan, dan batch QR.
- **Route model binding** untuk `Item`, `ChangeRequest`, dan `User`. Untuk divisi, binding memakai `code`.

## Tes yang wajib ditulis

Tambahkan satu file tes per modul di `tests/Feature/`. Minimal mencakup:
- Sukses untuk role yang diizinkan (200 atau 201).
- 403 untuk role yang tidak diizinkan.
- 422 untuk input salah.
- 409 untuk klaim QR yang sudah diklaim.
- Barang divisi lain tidak muncul di daftar atau detail.
- Pengajuan dari User tidak mengubah barang sebelum disetujui.

Jalankan:

```powershell
php artisan test
```

Tes memakai database `stash_test`, jadi aman untuk `RefreshDatabase`.

## Alur git

- Buat branch dari `feature/be-database`, misalnya `feature/be-api-divisions` atau `feature/be-api-items`.
- Satu PR untuk satu modul, misalnya PR divisi, PR klaim, PR barang.
- PR ke `develop`, bukan `main`.
- Jangan commit `.env`, `vendor/`, `composer.json`, atau `composer.lock` yang berubah tanpa sengaja.
- Commit dengan format `feat:`, `fix:`, `test:`, atau `refactor:`.

## Sebelum PR

```powershell
php artisan migrate:fresh --seed
php artisan test
php artisan route:list --path=api
```

Cek manual dengan Postman:
- Login sebagai tiap role, lalu coba endpoint modulmu.
- Pastikan User divisi TI tidak bisa melihat barang KEU.
- Pastikan klaim kedua di QR yang sama menghasilkan 409.

## Kalau ada yang tidak jelas

Jangan mengubah Policy, `bootstrap/app.php`, `AuthController`, atau `config/cors.php`. Kalau aturan hak akses terasa salah, tanyakan ke Backend Lead dan sebutkan endpoint serta role yang bermasalah.