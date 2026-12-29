# Stash - Alur Backend

## Gambaran sistem

Stash adalah sistem inventaris barang per divisi berbasis QR Code. Admin atau Super Admin membuat batch stiker QR kosong untuk sebuah divisi. Stiker ditempel pada barang, lalu user memindainya dan mengisi data barang saat pertama kali. Divisi tidak diisi user, karena sudah melekat pada QR.

Setelah barang terdaftar, perubahan yang diajukan user (ubah data, lapor status, atau hapus) harus disetujui Admin divisi atau Super Admin. Admin dan Super Admin mengubah datanya langsung.

```mermaid
stateDiagram-v2
    [*] --> UNCLAIMED: generate batch (Admin / Super Admin)
    UNCLAIMED --> ACTIVE: klaim oleh user
    ACTIVE --> REVOKED: barang dihapus (disetujui)
    UNCLAIMED --> REVOKED: stiker rusak atau hilang
    ACTIVE --> REVOKED: stiker diganti
```

QR yang sudah REVOKED tidak bisa diklaim ulang. Semua perubahan masuk audit log.

## Dua UI untuk user

**1. UI Scan**
- Untuk klaim barang baru dan melihat detail barang yang di-scan.
- Pada barang milik divisi sendiri, tersedia tombol "Ajukan perubahan" yang membuka form yang sama dengan UI Lapor.

**2. UI Lapor Barang**
- Untuk semua laporan terhadap barang yang sudah terdaftar.
- User memilih barang lewat pencarian atau daftar barang divisinya, lalu memilih jenis laporan:
  - **Rusak**: mengajukan perubahan status ke `RUSAK`, disertai alasan.
  - **Hilang**: mengajukan perubahan status ke `HILANG`, disertai alasan.
  - **Salah data**: mengajukan `UPDATE` pada field yang salah saja.
  - **Hapus**: mengajukan `DELETE`, disertai alasan.
- Daftar barang divisi juga punya tombol "Ubah", yang membuka form berisi data lama. User mengedit lalu mengirim, dan hasilnya masuk sebagai pengajuan `UPDATE`.

User tidak perlu scan ulang untuk mengubah atau melapor barang yang sudah diklaim.

## Alur scan QR

URL pada stiker: `/q/{token}`

| Kondisi QR | Publik (tanpa login) | User login |
| --- | --- | --- |
| UNCLAIMED | Pesan "stiker ini belum terdaftar" | Form klaim: nama, jumlah, kategori, lokasi, deskripsi |
| ACTIVE, barang publik | Detail barang (field publik saja) | Detail barang sesuai hak akses |
| ACTIVE, barang privat | 403, diminta login | Detail sesuai hak akses |
| REVOKED | Pesan "stiker ini tidak aktif" | Pesan yang sama |
| Token tidak dikenal | 404 | 404 |

Pengguna login dari divisi lain yang memindai barang privat mendapat respons yang sama seperti publik: pesan tidak memiliki hak akses.

## Form klaim

Form klaim berisi: nama, jumlah, kategori, lokasi, dan deskripsi. Field `divisi` tidak ada, karena diambil dari QR. Status awal barang otomatis `TERSEDIA`, dan user tidak bisa mengubahnya langsung.

Saat klaim, server mengisi `division_id` dari QR, `created_by` dari user yang login, dan `qr_code_id` dari QR. Kolom `code` dibuat otomatis dengan format kode divisi dan nomor urut.

## Batch dan cetak QR

1. Admin membuat batch untuk divisinya. Super Admin wajib memilih divisi tujuan dari dropdown.
2. Sistem membuat jumlah QR sesuai input (maksimal 1.000 per batch), dengan status `UNCLAIMED` dan `batch_code` yang sama.
3. Batch tersimpan di database. Admin dan Super Admin bisa mencetak batch kapan saja, termasuk cetak ulang untuk stiker yang rusak.
4. Token tidak berubah saat dicetak ulang, sehingga stiker pengganti mengarah ke barang yang sama.
5. Label dicetak dalam format grid A4 (4 × 6 per halaman) dengan kode divisi sebagai teks.

## Peran dan hak akses

| Aksi | Super Admin | Admin | User | Publik |
| --- | --- | --- | --- | --- |
| Lihat daftar dan detail barang | Semua divisi | Divisinya | Divisinya | Tidak |
| Scan QR dan lihat barang publik | Ya | Ya | Ya | Ya |
| Klaim QR dan tambah barang | Semua divisi | Divisinya | Divisinya | Tidak |
| Ubah dan hapus barang langsung | Semua divisi | Divisinya | Tidak | Tidak |
| Ajukan ubah, lapor status, atau hapus | Tidak perlu | Tidak perlu | Ya, untuk barang divisinya | Tidak |
| Setujui atau tolak pengajuan | Semua divisi | Divisinya | Tidak | Tidak |
| Ubah status barang langsung (TERSEDIA, DIPINJAM, RUSAK, HILANG) | Semua divisi | Divisinya | Tidak | Tidak |
| Atur publik atau privat | Semua divisi | Divisinya | Tidak | Tidak |
| Buat dan cetak batch QR | Ya, pilih divisi | Divisinya | Tidak | Tidak |
| Riwayat aktivitas | Semua divisi | Divisinya | Tidak | Tidak |
| Kelola akun dan peran | Ya | Hanya User di divisinya | Tidak | Tidak |
| Kelola divisi | Ya | Tidak | Tidak | Tidak |
| Kelola kategori | Ya | Tidak | Tidak | Tidak |

**Kasus tepi**

- Admin atau User tanpa `division_id` ditolak di semua data divisi.
- User tidak bisa memilih atau mengubah divisinya sendiri.
- Admin hanya bisa memindahkan User dari divisinya.
- Pengguna login yang memindai barang divisi lain hanya melihat respons publik.
- Super Admin terakhir tidak boleh dihapus atau diturunkan perannya.

## Alur persetujuan

Berlaku untuk pengajuan dari User: `UPDATE`, `STATUS_CHANGE`, dan `DELETE`.

1. User membuat pengajuan dari UI Lapor atau tombol "Ubah". Data disimpan di `change_requests` dengan status `PENDING`. **Data barang belum berubah.**
2. Selama `PENDING`, daftar barang menampilkan badge, misalnya "Menunggu verifikasi: HILANG", agar orang lain tahu ada laporan yang belum diproses.
3. Admin divisi tersebut melihat pengajuan di tabel khusus divisinya. Super Admin melihat pengajuan dari semua divisi.
4. Pemeriksa menyetujui atau menolak. Jika menolak, catatan wajib diisi.
5. Jika disetujui:
   - `UPDATE`: field yang diajukan diterapkan ke barang.
   - `STATUS_CHANGE`: status barang berubah ke nilai yang diajukan.
   - `DELETE`: barang di-soft delete dan QR menjadi `REVOKED`.
   Perubahan dicatat di audit log.
6. Jika ditolak, status pengajuan menjadi `REJECTED`, dan user melihat alasannya.
7. User bisa membatalkan pengajuannya sendiri selama statusnya masih `PENDING`.

Admin dan Super Admin tidak membutuhkan persetujuan untuk perubahan mereka sendiri.

## Pindah divisi

- **Akun User:** Admin divisi asal atau Super Admin memindahkan User ke divisi lain. Audit log mencatat `DIVISION_CHANGE`.
- **Barang:** hanya Super Admin yang bisa memindahkan barang ke divisi lain, beserta QR-nya.

## Pendaftaran akun

Tidak ada registrasi terbuka.

1. Super Admin membuat divisi, lalu mendaftarkan akun Admin untuk tiap divisi.
2. Admin mendaftarkan akun User. Server mengisi `role = USER` dan `division_id` dari divisi Admin, bukan dari input.
3. User login dan tidak bisa mengubah divisi atau perannya.

Login memakai `POST /login`, dan `POST /logout` menghapus token.

## Skema database

| Tabel | Kolom utama | Aturan |
| --- | --- | --- |
| `divisions` | name, code | code unik |
| `users` | name, email, password, role, division_id | role: SUPER_ADMIN, ADMIN, USER; division_id null untuk Super Admin |
| `qr_codes` | token, batch_code, division_id, status, claimed_by, claimed_at | token unik; status: UNCLAIMED, ACTIVE, REVOKED |
| `items` | qr_code_id, division_id, created_by, code, name, category, quantity, status, location, description, is_public, image_url, timestamps, deleted_at | qr_code_id unik; code unik; status: TERSEDIA, DIPINJAM, RUSAK, HILANG |
| `change_requests` | division_id, item_id, requested_by, action, payload_json, status, reviewed_by, reviewed_at, review_note, created_at | action: UPDATE, STATUS_CHANGE, DELETE; status: PENDING, APPROVED, REJECTED, CANCELLED |
| `audit_logs` | actor_user_id, action, target_type, target_id, before_json, after_json, created_at | hanya ditambah, tidak diubah |

Relasi: divisi punya banyak user, QR, dan barang. Satu QR punya paling banyak satu barang. Satu barang bisa punya banyak pengajuan.

Kolom `kondisi` tidak ada. Kondisi dicatat lewat `status`.

`payload_json` untuk `STATUS_CHANGE` berisi `status` yang diajukan dan `reason`. Untuk `UPDATE` berisi field yang berubah beserta nilai barunya. Untuk `DELETE` berisi `reason`.

## Endpoint

Semua di bawah prefix `/api`.

| Endpoint | Akses | Catatan |
| --- | --- | --- |
| `POST /login`, `POST /logout`, `GET /me` | Publik / login | Rate limit pada login |
| `GET /q/{token}` | Publik, token opsional | Respons menyesuaikan status QR, status barang, dan peran |
| `POST /q/{token}/claim` | Login | 409 jika QR sudah tidak UNCLAIMED |
| `GET /items` | Login | Search, filter, paginasi; dibatasi divisi |
| `GET, PATCH, DELETE /items/{id}` | Policy | PATCH dan DELETE langsung oleh Admin dan Super Admin; User lewat pengajuan |
| `PATCH /items/{id}/status` | Admin, Super Admin | Nilai: TERSEDIA, DIPINJAM, RUSAK, HILANG |
| `PATCH /items/{id}/visibility` | Admin, Super Admin | Mengatur is_public |
| `POST /items/{id}/change-requests` | User | Body: action (UPDATE, STATUS_CHANGE, DELETE), payload, reason |
| `GET /change-requests` | Admin, Super Admin | Admin: divisinya; Super Admin: semua |
| `POST /change-requests/{id}/approve`, `/reject` | Admin, Super Admin | Reject wajib review_note |
| `POST /change-requests/{id}/cancel` | User pemilik | Hanya saat PENDING |
| `POST /qr-batches` | Admin, Super Admin | quantity 1–1000; Super Admin wajib kirim division_id |
| `GET /qr-batches`, `GET /qr-batches/{batch_code}` | Admin, Super Admin | Daftar dan detail batch untuk cetak |
| `POST /qr-codes/{id}/revoke` | Admin, Super Admin | Stiker rusak atau hilang |
| `POST /items/{id}/move-division` | Super Admin | Pindah barang beserta QR-nya |
| `GET, POST, PATCH /users` | Super Admin, Admin | Admin: hanya User di divisinya |
| `POST /users/{id}/division` | Super Admin, Admin | Pindah divisi User |
| CRUD `/divisions` | Super Admin | code unik |
| CRUD `/categories` | Super Admin | Daftar kategori bersama |
| `GET /audit-logs` | Admin (divisinya), Super Admin (semua) | Filter aksi, user, tanggal |

## Tampilan publik

Halaman publik memakai Resource khusus dengan daftar putih: name, code, nama divisi, status, foto, dan description. Lokasi, pemilik, dan data internal tidak ikut, kecuali diatur oleh Admin atau Super Admin.

## Tech stack

- **Backend:** Laravel, Sanctum, Policy, Form Request, MySQL.
- **Frontend:** Blade sebagai kerangka halaman, JavaScript Fetch API, CSS responsif.
- **QR:** dibuat di browser dengan library JavaScript agar 1.000 kode tidak membebani server. Scan memakai html5-qrcode atau kamera HP.
- **Deploy:** aplikasi Laravel dalam container Docker bersama database dan frontend, dengan HTTPS.

## Belum diputuskan

- **Foto pada laporan:** apakah pengajuan perlu lampiran foto (`image_url` pada `change_requests`). Ditunda untuk dibahas tim.
- **Lokasi:** apakah lokasi tetap kolom teks di barang, atau dibuat tabel tersendiri dengan QR sendiri.
- **Default privasi:** usulan barang baru default privat (`is_public = false`), belum dikonfirmasi.
- **Riwayat peminjaman:** apakah cukup kolom peminjam dan tanggal, atau perlu tabel riwayat tersendiri.
- **Badge pending:** bentuk dan teks badge perlu disepakati tim.

## Urutan pengerjaan

| Urutan | Pekerjaan | Peran di README |
| --- | --- | --- |
| 1 | Proyek Laravel di `backend/`, `php artisan install:api`, `.env.example` | Backend Lead |
| 2 | Migration, enum (Role, QrStatus, ItemStatus, ChangeAction, ChangeStatus), model, relasi | Backend Lead |
| 3 | Seeder: divisi, akun tiap peran, contoh QR, barang, dan pengajuan | Backend Lead |
| 4 | Login, Policy, pembatasan divisi | Backend Lead |
| 5 | CRUD divisi dan kategori, pendaftaran akun, pindah divisi, batch QR | API Engineer |
| 6 | Scan dan klaim QR dengan transaksi | API Engineer |
| 7 | CRUD barang, status, visibilitas, pengajuan (UPDATE, STATUS_CHANGE, DELETE) dan persetujuan, audit log | API Engineer |
| 8 | Uji hak akses dan klaim ganda (401, 403, 404, 409, 422) | Berdua |