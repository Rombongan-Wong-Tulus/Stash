# Kredensial Stash (Dev dan Produksi)

## Akun

Email sama di dev dan produksi.

| Email | Role | Divisi |
|---|---|---|
| `superadmin@stash.test` | Super Admin | semua |
| `admin.ti@stash.test` | Admin | TI-001 |
| `user.ti@stash.test` | User | TI-001 |
| `admin.keu@stash.test` | Admin | KEU-001 |
| `user.keu@stash.test` | User | KEU-001 |

## Environment

| | Dev | Produksi |
|---|---|---|
| Website | `https://dev.stash.biz.id` | `https://stash.biz.id` |
| Base URL API | `https://dev.api.stash.biz.id/v1` | `https://api.stash.biz.id/v1` |
| Branch | `develop` | `main` |
| Container backend | `stash-backend-dev` | `stash-backend` |
| Password | `password` | password acak dari baris `PASSWORD PRODUKSI:` |

Jangan tulis password produksi di file ini kalau file-nya masuk ke repo.

Catatan:

- Dev: berlaku kalau sudah di-seed dan password belum diganti.
- Produksi: berlaku kalau perintah reset database sudah dijalankan. Kalau belum, akunnya masih yang lama (`@mybox.test`).

## Login di Postman

`POST {{base_url}}/login`

Header: `Accept: application/json`

```json
{
  "email": "superadmin@stash.test",
  "password": "PASSWORD_KAMU"
}
```

Cek token: `GET {{base_url}}/me` dengan `Authorization: Bearer {{token}}`.

## Ganti password produksi

Dijalankan di VPS. Password semua akun produksi diganti dengan satu password acak baru.

```bash
P=$(openssl rand -hex 8) && docker exec -e XDG_CONFIG_HOME=/tmp stash-backend php artisan tinker --execute="App\Models\User::query()->update(['password' => Hash::make('$P')]);" && echo "PASSWORD BARU: $P"
```