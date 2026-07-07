# Sistem Pemesanan Makanan Kantin Online

Aplikasi pemesanan makanan kantin terdistribusi menggunakan Laravel 12 (Backend REST API) dan Vue.js 3 + Vite (Frontend).

## Arsitektur Sistem
- **Frontend**: Vue.js 3 (Client-side rendered)
- **Backend**: Laravel 12 (REST API, Stateless)
- **Database**: MySQL

## Struktur Direktori
- `/backend-kanting-kampus/` - Source code Backend Laravel
- `/frontend-kanting-kampus/` - Source code Frontend Vue.js

---

## 1. Persiapan Backend (Laravel API)

### Instalasi & Konfigurasi
1. Buka terminal di dalam folder `backend-kanting-kampus/`.
2. Jalankan perintah instalasi dependensi (jika belum):
   ```bash
   composer install
   ```
3. Copy file `.env.example` ke `.env`:
   ```bash
   cp .env.example .env
   ```
4. Generate key aplikasi:
   ```bash
   php artisan key:generate
   ```
5. Buka file `.env` dan atur koneksi database:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=kantin_kampus
   DB_USERNAME=root
   DB_PASSWORD=
   ```

### Migrasi Database & Seeder
Buat database MySQL dengan nama `kantin_kampus`. Kemudian jalankan migrasi beserta seeder:
```bash
php artisan migrate:fresh --seed
```
*Catatan: Seeder akan membuat 10 menu dummy dan 1 akun penjual (seller).*

### Menjalankan Server Backend
```bash
php artisan serve
```
Backend API akan berjalan di `http://127.0.0.1:8000`.

---

## 2. Persiapan Frontend (Vue.js)

### Instalasi Dependensi
1. Buka terminal baru dan arahkan ke folder `frontend-kanting-kampus/`.
2. Jalankan perintah:
   ```bash
   npm install
   ```

### Menjalankan Frontend
```bash
npm run dev
```
Buka URL lokal yang muncul (biasanya `http://localhost:5173`) di browser.

---

## 3. Informasi Akun Penjual (Login)

Gunakan akun berikut untuk login ke panel penjual dan mengelola pesanan:

- **Email:** `seller@kantin.com`
- **Password:** `password`

## 4. Daftar Endpoint API

### Public (Tanpa Login)
- `GET /api/menus` - Mengambil daftar menu
- `GET /api/menus/{id}` - Detail menu
- `POST /api/orders` - Membuat pesanan (checkout)
- `GET /api/orders` - Melihat seluruh riwayat pesanan (dukungan query `?nama_pemesan=...`)
- `GET /api/orders/{id}` - Detail pesanan

### Auth
- `POST /api/login` - Login penjual (mengembalikan Bearer Token Sanctum)
- `POST /api/logout` - Logout penjual (Membutuhkan Bearer Token)

### Seller Protected (Wajib Login)
- `GET /api/seller/dashboard` - Statistik pesanan hari ini
- `GET /api/seller/orders` - Daftar semua pesanan
- `GET /api/seller/orders/{id}` - Detail pesanan untuk penjual
- `PUT /api/seller/orders/{id}/status` - Ubah status pesanan (pending, diproses, selesai)
- `GET /api/seller/profit` - Laporan pendapatan harian, bulanan, dan total beserta grafik data 7 hari.

---
Dikembangkan sesuai instruksi prompt *Sistem Pemesanan Makanan Kantin Online untuk Lingkungan Terdistribusi*.
