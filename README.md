# Customer Management

Aplikasi pengelolaan customer dengan Laravel API

## Menjalankan aplikasi

```bash
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate
npm install
npm run dev
```

Buka `http://localhost:8000` untuk mengakses halaman admin. Sesuaikan konfigurasi database di `.env` bila diperlukan.

## Fitur

- Daftar customer dengan pagination dan pencarian nama, email, telepon, atau alamat.
- Tambah, edit, dan hapus customer melalui API.
- Halaman dan kata kunci pencarian tersimpan di URL.

## API customer

| Method | Endpoint | Fungsi |
|---|---|---|
| GET | `/api/customers` | Daftar customer; menerima `page` dan `search` |
| POST | `/api/customers` | Tambah customer |
| GET | `/api/customers/{customer}` | Detail customer |
| PUT/PATCH | `/api/customers/{customer}` | Ubah customer |
| DELETE | `/api/customers/{customer}` | Hapus customer |

## Tes

```bash
php artisan test
```
