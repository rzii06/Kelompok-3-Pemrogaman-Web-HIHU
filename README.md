# 🧪 InvenLab — Sistem Manajemen & Peminjaman Inventaris Lab

**InvenLab** adalah aplikasi berbasis web yang dibangun menggunakan **Laravel 13** dan **Tailwind CSS** untuk mempermudah pengelolaan inventaris serta pencatatan peminjaman peralatan laboratorium kampus secara terstruktur dan otomatis.

---

## 👥 Anggota Kelompok 3

- **MUHAMMAD RAZI** (240705119)
- **FAIRUZZAFARISI** (240705083)
- **AVIN MAULANA** (240705032)
- **Nama Anggota 4** (NIM)

---

## 📸 Tampilan Aplikasi

### 1. Halaman Login

![Halaman Login](public/screenshots/LOGIN.jpeg)

### 2. Dashboard Utama

![Dashboard Utama](public/screenshots/DASHBOARD.jpeg)

### 3. Manajemen Inventaris & Peminjaman

![Data Inventaris](public/screenshots/DATA_IVENTARIS.jpeg)

---

## ✨ Fitur Utama

- **Autentikasi Pengguna:** Sistem Login, Register, dan Logout menggunakan Laravel Breeze dengan proteksi _middleware_ `auth`.
- **Dashboard Statistik Real-Time:** Menampilkan ringkasan total jenis barang, total stok tersedia, barang yang sedang dipinjam, barang yang sudah dikembalikan, serta 5 riwayat peminjaman terbaru.
- **Manajemen Kategori & Barang (CRUD):** Tambah, lihat, ubah, hapus, serta pencarian data inventaris berdasarkan nama atau kode barang beserta status kondisi (_Baik_, _Rusak Ringan_, _Perbaikan_).
- **Otomatisasi Stok Peminjaman & Pengembalian:**
    - Stok barang otomatis **berkurang** saat transaksi peminjaman dicatat (dilengkapi validasi agar jumlah pinjam tidak melebihi stok tersedia).
    - Stok barang otomatis **bertambah kembali** saat tombol _Kembalikan_ diklik pada transaksi peminjaman.

---

## 🗄️ Struktur Database (4 Tabel Berelasi)

1. **`users`**: Menyimpan data akun pengelola/admin laboratorium.
2. **`categories`**: Menyimpan data kategori barang (`id`, `name`, `description`).
3. **`items`**: Menyimpan data barang inventaris (`id`, `category_id`, `item_code`, `name`, `stock`, `condition`) — berelasi _Many-to-One_ ke `categories`.
4. **`loans`**: Menyimpan data transaksi peminjaman (`id`, `user_id`, `item_id`, `borrower_name`, `borrower_nim`, `borrower_phone`, `quantity`, `loan_date`, `return_date`, `status`) — berelasi _Many-to-One_ ke `users` dan `items`.

---

## 🚀 Cara Instalasi & Menjalankan Project di Lokal

Pastikan **PHP >= 8.2**, **Composer**, **Node.js**, dan **MySQL** (Laragon/XAMPP) sudah terpasang di perangkat Anda:

1. **Clone repositori ini:**
   ```bash
   git clone [https://github.com/rzii06/Kelompok-3-Pemrogaman-Web-HIHU.git](https://github.com/rzii06/Kelompok-3-Pemrogaman-Web-HIHU.git)
   cd Kelompok-3-Pemrogaman-Web-HIHU
   ```

2. **Install dependensi PHP & Frontend:**
   ```bash
   composer install
   npm install && npm run build
   ```

3. **Konfigurasi file environment (`.env`):**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Buka file `.env`, lalu sesuaikan pengaturan database MySQL Anda:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=invenlab
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. **Buat database & jalankan migrasi beserta data contoh (Seeder):**
   Buat database kosong bernama `invenlab` di MySQL/HeidiSQL/phpMyAdmin, lalu jalankan:
   ```bash
   php artisan migrate:fresh --seed
   ```

5. **Jalankan server lokal:**
   ```bash
   php artisan serve
   ```
   Buka browser dan akses **`http://127.0.0.1:8000`**.
