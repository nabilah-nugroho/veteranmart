# VeteranMart

Proyek akhir Pemrograman Web - S1 Sains Data UPN Veteran Jakarta.

VeteranMart adalah aplikasi marketplace berbasis web yang memfasilitasi
kegiatan jual beli antar mahasiswa UPN Veteran Jakarta. Aplikasi ini
menyediakan fitur katalog produk, manajemen produk, favorit, keranjang,
checkout, pesanan, ulasan, chat, notifikasi, dan dashboard admin.

## Kebutuhan

- PHP 8.2 atau lebih baru dalam seri 8.x
- Composer 2
- MySQL (XAMPP)
- Node.js 22.13 atau lebih baru dalam seri 22
- npm
- Git

## Cara Menjalankan dari Nol

1. Clone repository dari branch `main`.

   ```powershell
   git clone --branch main https://github.com/nabilah-nugroho/veteranmart.git
   cd veteranmart
   ```

2. Aktifkan Apache dan MySQL melalui XAMPP, kemudian buat database
   bernama `db_veteranmart` di phpMyAdmin.

3. Salin file `.env.example` menjadi `.env`.

   ```powershell
   Copy-Item .env.example .env
   ```

4. Sesuaikan konfigurasi database pada file `.env`.

   ```dotenv
   APP_URL=http://127.0.0.1:8000
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=db_veteranmart
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. Instal dependency dan siapkan aplikasi.

   ```powershell
   composer install
   npm.cmd ci
   php artisan key:generate
   php artisan migrate --seed
   php artisan storage:link
   ```

6. Jalankan Laravel pada terminal pertama.

   ```powershell
   php artisan serve
   ```

7. Jalankan Vite pada terminal kedua.

   ```powershell
   npm.cmd run dev
   ```

8. Buka aplikasi melalui http://127.0.0.1:8000.

## Akun Demo

| Role | Email | Password |
|---|---|---|
| Buyer | 2510514020@mahasiswa.upnvj.ac.id | password |
| Seller | 2510514021@mahasiswa.upnvj.ac.id | password |
| Admin | admin@upnvj.ac.id | password |

## Pembagian Tugas

| Nama | NIM | Bagian yang dikerjakan |
|---|---|---|
| Nabilah Nur Aisyah Nugroho (Ketua) | 2510514020 | Kerangka proyek, autentikasi, otorisasi, chat buyer dan seller (VMART 18), backend notifikasi (VMART 19), seeder, design system, landing page, code review, penggabungan PR, dan bug fixing.  migration tabel produk (VMART 2), Product Controller dan Route (VMART 4), model dan relasi produk (VMART 7), integrasi seluruh fitur (VMART 10), |
| Nazla Aliza Pasya | 2510514002 | Validasi input produk (VMART 5), fitur Produk Saya dan manajemen gambar produk (VMART 15). |
| Jelli Wanti Eriska Pardosi | 2510514010 | Transaksi dan meeting points (VMART 11), katalog dan detail produk (VMART 14). |
| Muhammad Diyar Razaqa Aditya | 2510514031 | Category Controller dan Route (VMART 3), fitur produk favorit (VMART 8), dashboard dan profil pengguna (VMART 13). |
| Ananda Darryl Putra Ardianti | 2510514028 | Migration, model, dan seeder kategori (VMART 1), orders, order items, reviews, dan reports (VMART 12), favorit, cart, checkout, order, dan review (VMART 16), lonceng notifikasi marketplace (VMART 20). |
| Raissa Ariya Antya | 2510514011 | Fitur gambar produk (VMART 6), keamanan ownership, eager loading, dan integrasi Product Controller (VMART 9), admin dashboard dan manajemen data (VMART 17). |
