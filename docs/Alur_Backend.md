# Stash - Alur Backend

## Gambaran sistem

Stash adalah sistem inventaris barang per divisi berbasis QR Code. Admin atau Super Admin membuat batch stiker QR kosong untuk sebuah divisi. Stiker ditempel pada barang, lalu user memindainya dan mengisi data barang saat pertama kali. Divisi tidak diisi user, karena sudah melekat pada QR.

Setelah barang terdaftar, perubahan yang diajukan user (ubah data, lapor status, lapor stiker rusak, atau hapus) harus disetujui Admin divisi atau Super Admin. Admin dan Super Admin mengubah datanya langsung.

## Status QR

```mermaid
stateDiagram-v2
    [*] --> UNCLAIMED: generate batch
    UNCLAIMED --> ACTIVE: klaim oleh user
    ACTIVE --> RUSAK: pengajuan REPLACE_QR disetujui
    RUSAK --> REVOKED: stiker pengganti dipasang
    ACTIVE --> REVOKED: barang dihapus (disetujui)
    UNCLAIMED --> REVOKED: revoke (Admin / Super Admin)
```

Arti setiap status:

| Status | Arti |
| --- | --- |
| UNCLAIMED | Stiker kosong, belum ditempel atau belum diklaim |
| ACTIVE | Stiker sudah diklaim dan terhubung ke barang |
| RUSAK | Stiker sudah dilaporkan rusak, menunggu diganti. Belum nonaktif |
| REVOKED | Stiker tidak aktif dan tidak bisa dipakai lagi |

QR yang sudah REVOKED tidak bisa diklaim ulang. Semua perubahan masuk audit log.

## Batch dan cetak QR

1. Admin membuat batch untuk divisinya. Super Admin wajib memilih divisi tujuan dengan kode divisi (misalnya `TI-001`).
2. Sistem membuat jumlah QR sesuai input (maksimal 1.000 per batch), dengan status `UNCLAIMED` dan `batch_code` yang sama.
3. Batch tersimpan di database. Admin dan Super Admin bisa mencetak batch kapan saja, termasuk cetak ulang untuk stiker pengganti.
4. Token tidak berubah saat dicetak ulang, sehingga stiker pengganti mengarah ke barang yang sama.
5. Label dicetak dalam format grid A4 (4 × 6 per halaman) dengan kode divisi sebagai teks.

## Alur scan QR

URL pada stiker: `/q/{token}`

| Kondisi QR | Publik (tanpa login) | User login |
| --- | --- | --- |
| UNCLAIMED | Pesan "stiker ini belum terdaftar" | Form klaim: nama, jumlah, kategori, lokasi, deskripsi |
| ACTIVE, barang publik | Detail barang (field publik saja) | Detail barang sesuai hak akses |
| ACTIVE, barang privat | 403, diminta login | Detail sesuai hak akses |
| RUSAK | Pesan "stiker ini tidak aktif" | Pesan yang sama |
| REVOKED | Pesan "stiker ini tidak aktif" | Pesan yang sama |
| Token tidak dikenal | 404 | 404 |

Pengguna login dari divisi lain yang memindai barang privat mendapat respons yang sama seperti publik: pesan tidak memiliki hak akses.

## Form klaim

Form klaim berisi: nama, jumlah, kategori, lokasi, dan deskripsi. Field `divisi` tidak ada, karena diambil dari QR. Status awal barang otomatis `TERSEDIA`, dan user tidak bisa mengubahnya langsung.

Saat klaim, server mengisi `division_id` dari QR, `created_by` dari user yang login, dan `qr_code_id` dari QR. Kolom `code` dibuat otomatis dengan format `{kode divisi}-{nomor urut}`, contoh `TI-001-0001`.

## Peran dan hak akses

| Aksi | Super Admin | Admin | User | Publik |
| --- | --- | --- | --- | --- |
| Lihat daftar dan detail barang | Semua divisi | Divisinya | Divisinya | Tidak |
| Scan QR dan lihat barang publik | Ya | Ya | Ya | Ya |
| Klaim QR dan tambah barang | Semua divisi | Divisinya | Divisinya | Tidak |
| Ubah dan hapus barang langsung | Semua divisi | Divisinya | Tidak | Tidak |
| Ajukan ubah, lapor status, lapor stiker rusak, atau hapus | Tidak perlu | Tidak perlu | Ya, untuk barang divisinya | Tidak |
| Setujui atau tolak pengajuan | Semua divisi | Divisinya | Tidak | Tidak |
| Ubah status barang langsung (TERSEDIA, DIPINJAM, RUSAK, HILANG) | Semua divisi | Divisinya | Tidak | Tidak |
| Atur publik atau privat | Semua divisi | Divisinya | Tidak | Tidak |
| Buat dan cetak batch QR | Ya, pilih divisi | Divisinya | Tidak | Tidak |
| Pasang stiker pengganti (`replace-qr`) | Semua divisi | Divisinya | Tidak | Tidak |
| Revoke QR yang belum diklaim | Semua divisi | Divisinya | Tidak | Tidak |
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

Berlaku untuk pengajuan dari User: `UPDATE`, `STATUS_CHANGE`, `DELETE`, dan `REPLACE_QR`.

1. User membuat pengajuan dari UI Lapor atau tombol "Ubah". Data disimpan di `change_requests` dengan status `PENDING`. **Data barang dan status QR belum berubah.**
2. Selama `PENDING`, daftar barang menampilkan badge, misalnya "Menunggu verifikasi: HILANG" atau "Stiker rusak dilaporkan".
3. Admin divisi tersebut melihat pengajuan di tabel khusus divisinya. Super Admin melihat pengajuan dari semua divisi.
4. Pemeriksa menyetujui atau menolak. Jika menolak, catatan wajib diisi.
5. Jika disetujui:
   - `UPDATE`: field yang diajukan diterapkan ke barang.
   - `STATUS_CHANGE`: status barang berubah ke nilai yang diajukan.
   - `DELETE`: barang di-soft delete, dan QR menjadi `REVOKED`.
   - `REPLACE_QR`: QR barang menjadi `RUSAK`. Stiker pengganti belum dipasang.
   Perubahan dicatat di audit log.
6. Jika ditolak, status pengajuan menjadi `REJECTED`, dan user melihat alasannya.
7. User bisa membatalkan pengajuannya sendiri selama statusnya masih `PENDING`.

Admin dan Super Admin tidak membutuhkan persetujuan untuk perubahan mereka sendiri.

## Ganti stiker rusak

Stiker rusak dan stiker pengganti adalah dua QR yang berbeda.

1. User melapor lewat UI Lapor Barang dengan pilihan "Stiker rusak" dan alasan, misalnya "terkena air" atau "tulisan pudar". Dibuat pengajuan `REPLACE_QR` berstatus `PENDING`.
2. Admin divisi atau Super Admin menyetujui. QR lama menjadi `RUSAK`.
3. Admin mencetak stiker pengganti dari batch divisi yang sudah ada (status `UNCLAIMED`). Tidak perlu generate baru.
4. Admin memasang stiker pengganti lewat `POST /api/items/{id}/replace-qr` dengan `new_qr_token`. Dalam satu transaksi:
   - QR lama menjadi `REVOKED`, dan `items.qr_code_id` diarahkan ke QR baru.
   - QR baru menjadi `ACTIVE`, dengan `claimed_by` dan `claimed_at` diisi.
5. Audit log mencatat `APPROVE` saat persetujuan, dan `REPLACE_QR` saat pemasangan.

Aturan:
- Hanya QR berstatus `RUSAK` yang boleh diganti. Selain itu balas 409.
- QR pengganti harus `UNCLAIMED` dan `division_id`-nya sama dengan barang. Selain itu balas 409.
- User tidak pernah mengubah status QR langsung.
- Stiker berstatus `RUSAK` atau