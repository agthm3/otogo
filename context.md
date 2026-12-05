# Context — Otogo Project Updates

## 1. Setup Lokal & Environment
- **PHP & Composer:** Menggunakan PHP 8.3.32 (`/opt/homebrew/Cellar/php@8.3/8.3.32/bin/php`) untuk menjalankan `composer install` dan server lokal (`-d error_reporting="E_ALL & ~E_DEPRECATED"` agar bebas dari *deprecation notice* Carbon/Laravel).
- **Database:** Menggunakan SQLite (`database/database.sqlite`) di `.env` dan menjalankan seluruh migrasi (`php artisan migrate --force`).
- **Asset Frontend:** `npm install` dan `npm run build` (Vite + Tailwind CSS).
- **Data Awal (Seeding):**
  - 3 Rute Trayek Makassar (`A1`, `B2`, `C3`) dan 7 Jalan (`routes`, `streets`, `route_street`).
  - Akun demo: `user@otogo.test` / `password`.
- **Dokumentasi:** Dibuat `AGENTS.md` sebagai panduan arsitektur dan setup proyek.

## 2. Peta Interaktif & Rute (`/`, `/direction`, `/direction/{id}`, `/search-routes`)
- **Home (`resources/views/pages/home/home.blade.php` & `HomeController.php`):**
  - Mengganti Google Maps API key bawaan yang tidak aktif dengan **Leaflet.js + OpenStreetMap** (tanpa API key) berpusat di Kota Makassar (`-5.147665, 119.432731`) dengan dukungan *geolocation*.
  - Mengaktifkan pencarian destinasi **"Mau Kemana Hari ini?"** dengan `<datalist>` saran nama jalan otomatis dari database.
- **Daftar & Detail Rute (`DirectionController.php`, `pages/directions/index.blade.php`, `pages/directions/show.blade.php`):**
  - Menambahkan pencarian rute (`?q=...`) berdasarkan kode trayek, nama rute, atau nama jalan.
  - Menampilkan peta jalur interaktif menggunakan **Leaflet.js + OSRM (`router.project-osrm.org`)** sehingga garis rute mengikuti jalan raya yang sebenarnya (dengan *fallback* garis lurus).
  - Menambahkan informasi tarif (`Rp 5.000`), jam operasional (`06:00 - 21:00 WITA`), tombol **Pesan Tiket**, dan penanganan *null-safety*.
- **Hasil Pencarian & Header (`layouts/app.blade.php`, `pages/payment/index.blade.php`):**
  - Mengubah teks header saat belum login dari `"Login untuk mengakses fitur lengkap (Login)"` menjadi **Pengguna Tamu** + tombol **Masuk**.
  - Memperbaiki tampilan hasil pencarian `/search-routes` termasuk *empty state* yang informatif.

## 3. Carter, Pembayaran & Tiket (`/carter`, `/payment/show/{id}`, `/ticket/show`)
- **Carter (`CarterController.php`, `routes/web.php`, `pages/carter/index.blade.php`):**
  - Merancang ulang tampilan `/carter` dengan 3 pilihan paket tarif yang bisa diklik (**One Way Rp 100.000**, **Half Day Rp 150.000**, **Full Day Rp 350.000**), form pemesanan lengkap, estimasi biaya otomatis, validasi, dan `POST /carter` yang menghasilkan kode booking.
- **Pembayaran (`PaymentController.php`, `pages/payment/show.blade.php`):**
  - Eager-load `streets`, menghapus data *hardcoded*, menampilkan waktu & titik keberangkatan dinamis, serta modal metode pembayaran (**QRIS** / **CASH**) berbasis JavaScript murni.
- **Tiket (`TicketController.php`, `pages/ticket/show.blade.php`):**
  - Menghubungkan `/ticket/show` dengan data rute asli dari database, mengaktifkan tab **Tiket Aktif** & **Riwayat**, tombol **Lihat Peta Rute**, **Selesaikan Perjalanan**, dan tombol **EMERGENCY (Darurat)** dengan layanan **112**.

## 4. Dashboard Admin (`/dashboard`, `/jalur`, `/pending-driver`, `/all-driver`, `/report-driver`)
- **Dashboard (`DashboardController.php`, `dashboard/home/index.blade.php`):**
  - Mengganti data *dummy* dengan statistik asli (`totalRoutes`, `totalDrivers`, `totalUsers`) dan tabel **Trayek Terbaru**.
- **Manajemen Trayek (`RouteController.php`, `dashboard/jalur/create.blade.php`, `dashboard/jalur/edit.blade.php`):**
  - Menambahkan validasi input, *live preview* badge warna & kode trayek, input jalan dinamis (+ tambah/hapus baris), dan tombol **Balikkan dari Berangkat**.
- **Manajemen Driver (`dashboard/driver/pending.blade.php`, `index.blade.php`, `report.blade.php`):**
  - Menghapus data *placeholder* template dan menggantinya dengan tabel data driver dinamis dari database.

## 5. Redesign UI Global (`public/asset/css/style.css`)
- Menambahkan **OTOGO Modern Green Design System** dengan warna primary & secondary hijau (`#16a34a` & `#15803d`), tombol *rounded* bergradien, kartu *soft-shadow* (`16px`), input *rounded*, serta *backdrop blur* pada navbar bawah.
