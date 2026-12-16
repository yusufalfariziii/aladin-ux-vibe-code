# PHP Demo API — Aladin UX

Folder ini menyediakan source PHP/MySQL sebagai komponen demonstrasi akademik. API hanya membaca data contoh metode pembayaran dan dua skenario VA.

## Endpoint

- `GET /api/payment-methods.php` — daftar metode pembayaran contoh.
- `GET /api/payment-scenario.php?code=va_available` — skenario VA tersedia.
- `GET /api/payment-scenario.php?code=va_unavailable` — skenario VA tidak tersedia.

## Setup lokal

1. Siapkan PHP 8.1+ dengan ekstensi PDO MySQL dan server MySQL/MariaDB.
2. Import `database/aladin_ux_demo.sql`.
3. Salin `config/database.example.php` menjadi `config/database.php`.
4. Atur kredensial lokal. File `database.php` diabaikan Git dan tidak boleh di-commit.
5. Dari folder `backend-php`, jalankan:

```bash
php -S 127.0.0.1:8000 -t public
```

6. Uji endpoint melalui browser pada `http://127.0.0.1:8000/api/payment-methods.php` dan `http://127.0.0.1:8000/api/payment-scenario.php?code=va_available`.

## Batasan

- Endpoint hanya mengembalikan data simulasi; tidak memproses pembayaran.
- Tidak ada data nasabah, rekening, PIN, OTP, kata sandi, atau transaksi nyata.
- GitHub Pages hanya menjalankan frontend React/Vite dan tidak mengeksekusi PHP. API ini belum di-host publik dan belum terhubung ke frontend.
- PHP syntax sudah diperiksa; koneksi database perlu diuji pada MySQL lokal/server.
