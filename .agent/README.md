# PROMPT PENGEMBANGAN APLIKASI

Buatkan sebuah aplikasi **Sistem Pemesanan Makanan Kantin Online untuk Lingkungan Terdistribusi** menggunakan **Laravel 12 sebagai Backend REST API** dan **Vue.js 3 + Vite sebagai Frontend**.

## Tujuan Sistem

Sistem digunakan untuk melakukan pemesanan makanan secara online pada kantin kampus dengan arsitektur **Distributed System**, yaitu:

* Frontend (Vue.js) sebagai Client.
* Backend (Laravel REST API).
* Database MySQL.
* Komunikasi menggunakan REST API (JSON).

Buat dua folder project yang terpisah:

```
kantin-api/
kantin-frontend/
```

---

# Teknologi

## Backend

* Laravel 12
* REST API
* Laravel Sanctum Authentication
* Eloquent ORM
* MySQL
* API Resource
* Form Request Validation
* Migration
* Seeder
* Repository Pattern (opsional)
* CORS

## Frontend

* Vue.js 3
* Vite
* Vue Router
* Axios
* Pinia
* Bootstrap 5
* SweetAlert2

---

# Jenis Pengguna

## 1. Pengguna (Mahasiswa)

Tidak perlu login.

Pengguna dapat:

* Melihat daftar menu
* Mencari menu
* Melihat detail menu
* Menambahkan makanan ke keranjang
* Checkout
* Melihat riwayat pesanan berdasarkan nama pemesan

---

## 2. Penjual

Harus login.

Penjual dapat:

* Login
* Melihat Dashboard
* Melihat daftar pesanan
* Melihat detail pesanan
* Mengubah status pesanan
* Melihat keuntungan
* Logout

---

# Database

## users

```
id
nama
email
password
role
created_at
updated_at
```

Role hanya:

```
seller
```

---

## menus

```
id
nama_menu
deskripsi
harga
gambar
created_at
updated_at
```

---

## orders

```
id
nama_pemesan
total_harga
status
created_at
updated_at
```

Status:

```
pending
diproses
selesai
```

---

## order_details

```
id
order_id
menu_id
jumlah
harga
subtotal
created_at
updated_at
```

---

# Relasi

Order

hasMany OrderDetail

OrderDetail

belongsTo Order

Menu

hasMany OrderDetail

OrderDetail

belongsTo Menu

---

# Seeder

Buat minimal 10 data menu.

Contoh:

* Nasi Goreng
* Mie Goreng
* Ayam Geprek
* Bakso
* Soto Ayam
* Ayam Bakar
* Es Teh
* Es Jeruk
* Jus Alpukat
* Kopi Hitam

Gunakan gambar dummy.

Buat akun penjual:

Email

```
seller@kantin.com
```

Password

```
password
```

---

# REST API

## Menu

```
GET /api/menus
```

```
GET /api/menus/{id}
```

---

## Order

```
POST /api/orders
```

```
GET /api/orders
```

```
GET /api/orders/{id}
```

Tambahkan endpoint untuk mencari riwayat berdasarkan nama pemesan:

```
GET /api/orders?nama_pemesan=
```

---

## Authentication

```
POST /api/login
```

```
POST /api/logout
```

---

## Seller

```
GET /api/seller/dashboard
```

```
GET /api/seller/orders
```

```
GET /api/seller/orders/{id}
```

```
PUT /api/seller/orders/{id}/status
```

```
GET /api/seller/profit
```

Semua endpoint seller harus menggunakan middleware Sanctum.

---

# Frontend

## Halaman Pengguna

### Beranda

Menampilkan:

* Navbar
* Banner sederhana
* Daftar menu
* Card makanan
* Gambar
* Nama
* Harga
* Tombol Detail
* Tombol Tambah ke Keranjang

---

### Detail Menu

Menampilkan:

* Foto
* Nama
* Harga
* Deskripsi
* Tombol Tambah ke Keranjang

---

### Keranjang

Menampilkan:

* Daftar pesanan
* Tambah jumlah
* Kurangi jumlah
* Hapus item
* Total harga
* Tombol Checkout

---

### Checkout

Form:

* Nama Pemesan

Setelah berhasil checkout:

* SweetAlert sukses
* Keranjang dikosongkan
* Redirect ke halaman Riwayat

---

### Riwayat Pesanan

Pengguna memasukkan nama pemesan untuk melihat seluruh riwayat pesanannya.

Tampilkan:

* Nomor Pesanan
* Status
* Total
* Tanggal
* Tombol Detail

---

### Detail Riwayat

Menampilkan seluruh item pesanan.

---

# Halaman Penjual

## Login

Form:

* Email
* Password

---

## Dashboard

Menampilkan card:

* Total Pesanan Hari Ini
* Pesanan Pending
* Pesanan Diproses
* Pesanan Selesai
* Total Pendapatan Hari Ini

---

## Daftar Pesanan

Tabel:

* ID
* Nama Pemesan
* Total Harga
* Status
* Waktu
* Aksi

Aksi:

* Lihat Detail
* Ubah Status

---

## Detail Pesanan

Menampilkan:

* Nama Pemesan
* Daftar Menu
* Jumlah
* Harga
* Subtotal
* Total
* Status

---

## Halaman Keuntungan

Hitung otomatis berdasarkan pesanan yang berstatus **selesai**.

Tampilkan:

* Pendapatan Hari Ini
* Pendapatan Bulan Ini
* Total Pendapatan Keseluruhan
* Jumlah Pesanan Selesai

Gunakan query agregasi SQL (SUM dan COUNT).

Tambahkan grafik sederhana menggunakan Chart.js yang menampilkan pendapatan harian.

---

# UI

Gunakan Bootstrap 5.

Navbar Pengguna:

* Beranda
* Keranjang
* Riwayat Pesanan

Navbar Penjual:

* Dashboard
* Pesanan
* Keuntungan
* Logout

Gunakan desain modern, bersih, responsif, dan konsisten.

---

# Validasi

Nama pemesan wajib diisi.

Jumlah minimal 1.

Menu harus tersedia.

Status hanya boleh:

* pending
* diproses
* selesai

---

# Response API

Gunakan format JSON yang konsisten:

```json
{
  "success": true,
  "message": "Success",
  "data": {}
}
```

Gunakan HTTP Status Code yang sesuai.

---

# Struktur Vue

```
src/
│
├── assets/
├── components/
├── layouts/
├── pages/
├── router/
├── services/
├── stores/
├── utils/
└── App.vue
```

Gunakan:

* Pinia untuk state management.
* Axios untuk komunikasi API.
* Vue Router untuk navigasi.

---

# Struktur Laravel

Pisahkan:

* Controllers
* Models
* Form Requests
* API Resources
* Middleware
* Migrations
* Seeders

Gunakan RESTful Controller.

---

# Dokumentasi

Buat README.md yang menjelaskan:

* Instalasi Backend
* Instalasi Frontend
* Konfigurasi `.env`
* Migrasi Database
* Seeder
* Menjalankan Laravel API
* Menjalankan Vue.js
* Struktur Folder
* Daftar Endpoint API
* Akun Login Penjual

---

# Target Hasil

Hasil akhir harus berupa aplikasi yang:

* Menggunakan Laravel sebagai REST API.
* Menggunakan Vue.js sebagai frontend SPA.
* Menerapkan konsep sistem terdistribusi (Frontend, Backend, dan Database terpisah).
* Memiliki fitur pemesanan makanan yang sederhana.
* Memiliki dashboard penjual untuk mengelola pesanan dan melihat keuntungan.
* Menggunakan kode yang rapi, terdokumentasi, mengikuti best practice Laravel dan Vue.js, serta siap dikembangkan menjadi sistem yang lebih kompleks.
