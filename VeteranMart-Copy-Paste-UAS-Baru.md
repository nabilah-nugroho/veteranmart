# VeteranMart | Panduan Copy-Paste Demo UAS (5:40)

Pakai urutan pembicara di naskah terakhir. Salin **isi blok kode saja**, tanpa pagar Markdown atau prompt terminal. Untuk blok Tinker dengan beberapa baris, jalankan baris demi baris; dua blok hitung query masing-masing sudah berupa satu baris. **PowerShell** untuk `php artisan` dan `git`; **Tinker** untuk PHP. Biarkan Tinker terbuka sampai bagian Raissa. Gunakan tab PowerShell lain untuk Git.

## Setup dari nol (Windows + XAMPP) · sebelum ujian

Lakukan di laptop utama **dan** cadangan. Persiapan ini tidak menjalankan migrasi atau seeder. [README VeteranMart](https://github.com/nabilah-nugroho/veteranmart#menjalankan-proyek) adalah acuan dependensi; waktu migrasi mengikuti instruksi dosen.

### 1. Cek alat dan clone branch main (kalau belum ada clone)

**PowerShell** di folder tempat mau menyimpan project:

```powershell
git --version
php -v
composer --version
node -v
npm -v
```

Project memerlukan PHP **8.2+**. Kalau `php` tidak ditemukan atau salah versi, cek `where.exe php` dan pastikan PHP XAMPP yang sesuai ada di PATH.

```powershell
git clone --branch main https://github.com/nabilah-nugroho/veteranmart.git veteranmart-uas
cd veteranmart-uas
git branch --show-current
git log -1 --oneline
```

Pastikan hasilnya **main** dan commit terakhir sama di kedua laptop. Kalau sudah punya clone, **nggak perlu clone lagi**. Masuk ke folder yang berisi `artisan`, cek `git status` dan `git branch --show-current`. Kalau sudah di `main`, working tree bersih, dan perlu update, jalankan `git pull --ff-only origin main`. Kalau Git menolak, jangan pakai force.

### 2. Instal dependensi dan buat .env lokal

**PowerShell** dari root repo (folder yang ada file `artisan`). Jalankan baris berikut berurutan:

```powershell
composer install
if (-not (Test-Path .env)) { Copy-Item .env.example .env }
php artisan key:generate
npm ci
npm run build
```

Jalankan `key:generate` sekali untuk .env demo yang baru dibuat. Cek build selesai tanpa error. Dengan aset yang sudah dibuild, tidak perlu menyalakan `npm run dev` saat demo.

### 3. Pakai database MySQL yang sudah ada

Nyalakan **MySQL** di XAMPP. Nyalakan **Apache** juga kalau mau cek lewat phpMyAdmin. Pastikan `db_veteranmart` sudah ada pada MySQL lokal di tiap laptop. **Tidak perlu bikin ulang.**

Kalau ada data yang masih dibutuhkan, ekspor cadangan SQL sebelum demo. `migrate:fresh --seed` akan menghapus semua tabel di database yang terhubung.

Buka .env lokal:

```powershell
notepad .env
```

**Ganti baris yang sudah ada** dengan nilai berikut. Contoh `root` dan password kosong hanya untuk XAMPP lokal yang memang dikonfigurasi begitu; sesuaikan bila berbeda. Jangan mengubah `APP_KEY` yang baru dibuat.

```dotenv
APP_URL=http://127.0.0.1:8000
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_veteranmart
DB_USERNAME=root
DB_PASSWORD=
SESSION_DRIVER=file
CACHE_STORE=file
```

`SESSION_DRIVER=file` dan `CACHE_STORE=file` menghindari ketergantungan sesi/cache pada tabel sebelum migrasi. Halaman yang membaca produk atau akun tetap butuh tabel dan data. Jangan commit .env.

### 4. Cek koneksi lalu nyalakan server

**PowerShell**:

```powershell
php artisan config:clear
php artisan tinker --execute="dump(DB::selectOne('SELECT DATABASE() AS nama_database'));"
```

Hasil harus menunjukkan **db_veteranmart**. Kalau tidak, berhenti dan periksa host, port, nama database, dan kredensial di .env. Setelah itu:

```powershell
php artisan storage:link
php artisan serve --host=127.0.0.1 --port=8000
```

Biarkan server berjalan di tab ini. Buka `http://127.0.0.1:8000/login` dan siapkan tab katalog, admin, ringkasan serta GitHub. Pada database yang masih kosong, halaman yang membutuhkan data baru bisa dimuat setelah migrasi dan seeding. Jangan mencoba login sebelum akun demo tersedia. Untuk latihan penuh sebelumnya, gunakan database latihan terpisah.

**Titik berhenti sebelum ujian: server sudah jalan, koneksi ke database yang sudah ada sudah dicek, belum menjalankan `migrate:fresh --seed`.** Lanjut ke naskah di bawah saat dipanggil. Menjelang reset, cek lagi bahwa nama database masih **db_veteranmart**.

## Sebelum giliran demo

- Siapkan dua laptop dengan branch `main`, dependensi sudah terpasang, dan koneksi ke **`db_veteranmart` lokal** yang isinya boleh di-reset. Pastikan koneksi Laravel tidak mengarah ke database produksi atau data penting: `migrate:fresh` menghapus semua tabel pada koneksi yang dipakai.
- Jalankan server dari root repo di tab PowerShell tersendiri:

```powershell
php artisan serve
```

- Siapkan tab katalog/daftar, admin, ringkasan, GitHub Branches, PR yang sudah di-approve anggota lain, dan README. Buka buyer, seller, dan admin di **profil browser terpisah** agar logout tidak memutus sesi yang lain. Siapkan login lokal, JPG kecil, dan JPG lebih dari 2 MB.
- **Jangan jalankan `migrate:fresh --seed` sebelum giliran di depan dosen.** Kalau mau latihan reset, pakai database latihan yang terpisah.
- Jika dosen mewajibkan urutan 1–9, ikuti urutan resmi dan ambil blok yang sesuai dari sini.

## 00:00–00:10 | Nabilah: pembukaan

Tampilkan landing page. Operator siap di tab PowerShell untuk langkah berikutnya.

## 00:10–01:10 | Darryl: migration, seeder, count, transaksi

**PowerShell · jalankan saat diminta dosen, setelah memastikan koneksi ke `db_veteranmart` lokal dan data lama boleh dihapus.** Tunggu migrasi dan seeder selesai sebelum membuka Tinker. Kalau ada error, jangan lanjut ke count.


```powershell
php artisan migrate:fresh --seed
```
git pull origin main
php artisan storage:link
php artisan db:seed --class=ProductSeeder
```powershell
php artisan tinker
```

**Tinker · hitung baris tabel utama.**

```php
collect(['users', 'categories', 'products', 'orders'])->mapWithKeys(fn ($table) => [$table => \Illuminate\Support\Facades\DB::table($table)->count()])->all();
```

Bacakan angka aktual. Lalu pindah ke sesi **buyer**: katalog → masuk keranjang → checkout → buka pesanan → tunjukkan lonceng di akun penerima. Pilih produk aktif dan masih ada stok yang **bukan milik buyer**. Kalau sesi hilang setelah reset, login ulang saat giliran demo.

## 01:10–01:40 | Nabilah: nama tabel, primary key, timestamps, cast, relasi

**Tinker yang sama · jalankan satu baris sekali, lalu lihat output.** Baris pertama menetapkan `$p` untuk bagian Diyar.

```php
$p = \App\Models\Product::orderBy('id')->firstOrFail();
[$p->getTable(), $p->getKeyName(), $p->usesTimestamps()];
[$p->getCasts()['price'], gettype($p->price)];
[$p->title, $p->category->name, $p->category->products()->whereKey($p->id)->exists()];
```

Tunjukkan tabel dan key, apakah timestamps aktif, cast `price`, serta hasil `true` untuk pengecekan kategori → produk yang sama.

## 01:40–02:15 | Diyar: attach/detach, dashboard, logout

**Tinker · lanjut setelah `$p` dari bagian Nabilah tersedia.** Pertama, siapkan akun demo dan bersihkan pasangan favorit itu kalau sudah ada.

```php
$u = \App\Models\User::where('name', 'Mahasiswa Buyer')->firstOrFail();
$u->favorites()->detach($p->id);
```

**Tunjukkan attach → `true`.**

```php
$u->favorites()->attach($p->id);
$u->favorites()->whereKey($p->id)->exists();
```

**Tunjukkan detach → `false`.**

```php
$u->favorites()->detach($p->id);
$u->favorites()->whereKey($p->id)->exists();
```

**Browser ·** buka **Dashboard Mahasiswa** → tunjukkan **jumlah produk (`count`), harga rata-rata (`avg`), harga terendah (`min`), dan harga tertinggi (`max`)** yang tampil. Baru logout → buka alamat dashboard lagi di **profil yang baru logout**, bukan profil admin/seller. Tunjukkan redirect ke login. Jika buyer dipakai lagi untuk chat, siapkan login ulang.

```text
http://127.0.0.1:8000/dashboard
```

Pakai host/port aktual kalau alamat server berbeda.

## 02:15–02:35 | Jelli: katalog, detail, meeting point

Buka katalog → pilih produk → tunjukkan harga, stok, penjual, dan lokasi pilihan meeting point. Siapkan layar yang benar bila pemilihan meeting point ada di checkout.

## 02:35–03:50 | Nazla: CRUD, validasi, gambar

- **Produk Saya → Tambah:** kosongkan judul sambil mengisi field wajib yang lain → simpan → tunjukkan pesan error → isi judul → simpan.
- Edit stok/harga **tanpa mengganti judul/atribut unik** → simpan → hapus produk sementara yang baru dibuat.
- Pakai produk seller lain yang tidak dihapus: unggah JPG kecil → tunjukkan fotonya → coba JPG di atas 2 MB → tunjukkan penolakan → klik tautan unduh untuk foto yang berhasil diunggah.

## 03:50–04:40 | Raissa: Dashboard Admin dan query sebelum/sesudah `with()`

**Browser ·** buka **Dashboard Admin** dari profil admin. Setelah itu, pindah ke Tinker untuk membandingkan jumlah query. Empat angka ringkasan sudah ditunjukkan Diyar.

**Tinker · sebelum eager loading. Salin satu baris utuh.**

```php
\Illuminate\Support\Facades\DB::enableQueryLog(); \Illuminate\Support\Facades\DB::flushQueryLog(); \App\Models\Product::orderBy('id')->limit(5)->get()->each(fn ($product) => $product->category); dump(count(\Illuminate\Support\Facades\DB::getQueryLog()));
```

**Tinker · sesudah eager loading. Salin satu baris utuh.**

```php
\Illuminate\Support\Facades\DB::flushQueryLog(); \App\Models\Product::with('category')->orderBy('id')->limit(5)->get()->each(fn ($product) => $product->category); dump(count(\Illuminate\Support\Facades\DB::getQueryLog()));
```

Bacakan **dua angka yang muncul**, bukan angka hafalan. Dengan lima produk berkategori dan tanpa query tambahan, biasanya **6 → 2**. Kedua percobaan memilih produk dengan urutan ID yang sama dan masing-masing mengosongkan log.

## 04:40–05:40 | Nabilah: chat, notifikasi, GitHub, penutup

1. Di buyer, buka produk dan kirim chat singkat. Di akun seller, buka lonceng dulu untuk menunjukkan notifikasi belum dibaca, lalu buka chat untuk menunjukkan pesannya.
2. Tampilkan GitHub **Branches** → satu **PR yang disetujui anggota lain**.
3. Buka **PowerShell**, bukan Tinker, dari root repo. Salin:

```powershell
git log --all -- .env
```

Jika kosong, katakan: “Tidak ada commit untuk path `.env` di riwayat Git yang tercakup oleh referensi lokal ini.” Jangan membuka file `.env` saat demo.
4. Buka README → tunjukkan panduan setup, akun demo lokal, dan pembagian tugas → tutup.

---

**Kalau Tinker terlanjur tertutup:** buka lagi dengan `php artisan tinker`, lalu ulangi baris yang menetapkan `$p` atau `$u` bila diperlukan. **Jangan ulang `migrate:fresh --seed`** hanya untuk membuka Tinker kembali.
