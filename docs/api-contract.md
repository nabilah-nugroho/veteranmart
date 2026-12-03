# VeteranMart API Contract

Dokumen ini menjadi acuan bersama frontend dan backend VeteranMart. Perubahan endpoint, nama field, atau format response harus diperbarui di dokumen ini melalui pull request.

## 1. Konvensi API

Base URL lokal:

~~~text
http://127.0.0.1:8000/api
~~~

Request frontend menggunakan session authentication Laravel, header Accept: application/json, dan CSRF token untuk request yang mengubah data.

### Response berhasil

~~~json
{
  "data": {},
  "message": "Success"
}
~~~

### Response list

~~~json
{
  "data": [],
  "message": "Success",
  "meta": {
    "current_page": 1,
    "last_page": 1,
    "per_page": 12,
    "total": 0
  }
}
~~~

### Response error validasi

~~~json
{
  "message": "The given data was invalid.",
  "errors": {
    "email": [
      "The email field is required."
    ]
  }
}
~~~

### HTTP status

| Status | Arti |
|---|---|
| 200 | Request berhasil |
| 201 | Data berhasil dibuat |
| 204 | Data berhasil dihapus tanpa response body |
| 401 | User belum login |
| 403 | User tidak memiliki hak akses |
| 404 | Data tidak ditemukan |
| 409 | Konflik data |
| 422 | Validasi gagal |
| 500 | Kesalahan server |

## 2. Authentication

Route ini menggunakan web session Laravel.

| Method | Endpoint | Auth | Keterangan |
|---|---|---|---|
| GET | /login | Guest | Halaman login |
| POST | /login | Guest | Login user |
| POST | /logout | User | Logout user |

### POST /login

~~~json
{
  "email": "2510514020@mahasiswa.upnvj.ac.id",
  "password": "password",
  "remember": true
}
~~~

Ketentuan:

- Email wajib berdomain @upnvj.ac.id.
- Password wajib diisi.
- Login gagal mengembalikan error validasi.

## 3. Account dan Dashboard

| Method | Endpoint | Auth | Keterangan |
|---|---|---|---|
| GET | /me | User | Profil user yang sedang login |
| PATCH | /me | User | Mengubah profil sendiri |
| GET | /dashboard/summary | User | Ringkasan dashboard |

### PATCH /me

~~~json
{
  "name": "Nama Mahasiswa",
  "phone": "08123456789",
  "faculty": "Fakultas Ilmu Komputer",
  "study_program": "Informatika",
  "avatar_path": "avatars/user-1.png"
}
~~~

User tidak boleh mengubah id, email, role, status, atau password melalui endpoint ini.

## 3A. Registration dan Email Verification

| Method | Endpoint | Auth | Keterangan |
|---|---|---|---|
| GET | `/register` | Guest | Form signup |
| POST | `/register` | Guest | Membuat akun pending |
| GET | `/email/verify` | User | Halaman instruksi verifikasi |
| GET | `/email/verify/{id}/{hash}` | User | Memverifikasi email |
| POST | `/email/verification-notification` | User | Mengirim ulang email verifikasi |

Format email signup:

- Mahasiswa: 10 digit NIM diikuti `@mahasiswa.upnvj.ac.id`.
- Dosen/staf: username diikuti `@upnvj.ac.id`.
- Admin tidak dapat dibuat melalui signup dan hanya dibuat melalui seeder atau proses admin.

Role dibuat server-side berdasarkan domain:

- `@mahasiswa.upnvj.ac.id` menjadi `mahasiswa`.
- `@upnvj.ac.id` menjadi `dosen`.

Akun baru memiliki status `pending` sampai email berhasil diverifikasi. Setelah verifikasi, status berubah menjadi `active`.

## 4. Categories

| Method | Endpoint | Auth | Keterangan |
|---|---|---|---|
| GET | /categories | Public | Daftar kategori |
| POST | /admin/categories | Admin | Membuat kategori |
| PATCH | /admin/categories/{id} | Admin | Mengubah kategori |
| DELETE | /admin/categories/{id} | Admin | Menghapus kategori |

~~~json
{
  "name": "Perlengkapan Kuliah",
  "slug": "perlengkapan-kuliah"
}
~~~

name dan slug harus unik.

## 5. Products

| Method | Endpoint | Auth | Keterangan |
|---|---|---|---|
| GET | /products | Public | Katalog dengan filter dan pagination |
| GET | /products/{id} | Public | Detail produk |
| GET | /my-products | User | Produk milik user |
| POST | /products | User | Membuat produk |
| PATCH | /products/{id} | Owner | Mengubah produk sendiri |
| DELETE | /products/{id} | Owner | Menghapus produk sendiri |
| GET | /admin/products | Admin | Daftar semua produk |
| DELETE | /admin/products/{id} | Admin | Menghapus produk sebagai admin |

### Query parameter GET /products

~~~text
search
category_id
condition
min_price
max_price
sort
page
per_page
~~~

### POST /products

~~~json
{
  "category_id": 1,
  "title": "Buku Pemrograman",
  "description": "Buku bekas dalam kondisi baik",
  "price": 50000,
  "stock": 1,
  "condition": "bekas",
  "status": "aktif"
}
~~~

Ketentuan:

- price dan stock tidak boleh negatif.
- condition hanya baru atau bekas.
- status minimal aktif atau terjual.
- slug dibuat server-side dan unik.
- User hanya boleh mengubah produk miliknya sendiri.

## 6. Product Images

| Method | Endpoint | Auth | Keterangan |
|---|---|---|---|
| GET | /products/{id}/images | Public | Daftar gambar produk |
| POST | /products/{id}/images | Owner | Upload gambar |
| DELETE | /product-images/{id} | Owner | Hapus gambar |
| PATCH | /product-images/{id}/primary | Owner | Menjadikan gambar utama |

Upload menggunakan multipart/form-data dengan field image.

Ketentuan:

- Hanya pemilik produk yang boleh mengelola gambar.
- Format dan ukuran file divalidasi backend.
- Satu produk hanya boleh memiliki satu gambar utama.
- Penghapusan produk menghapus gambar terkait.

## 7. Favorites

| Method | Endpoint | Auth | Keterangan |
|---|---|---|---|
| GET | /favorites | User | Daftar favorit user |
| POST | /products/{id}/favorite | User | Menambahkan favorit |
| DELETE | /products/{id}/favorite | User | Menghapus favorit |

Kombinasi user dan produk tidak boleh dibuat dua kali.

## 8. Chat

Chat menggunakan percakapan 1-on-1 antara buyer dan seller. Percakapan dapat
dikaitkan dengan produk atau order. Implementasi awal menggunakan polling dari
frontend, sehingga belum membutuhkan WebSocket.

| Method | Endpoint | Auth | Keterangan |
|---|---|---|---|
| GET | /conversations | User | Daftar percakapan user |
| POST | /conversations | User | Membuat percakapan produk/order |
| GET | /conversations/{id} | Participant | Detail percakapan |
| GET | /conversations/{id}/messages | Participant | Daftar pesan |
| POST | /conversations/{id}/messages | Participant | Mengirim pesan |
| PATCH | /messages/{id}/read | Participant | Menandai pesan sudah dibaca |

User yang bukan buyer atau seller tidak dapat membaca percakapan maupun pesan.

## 9. Meeting Points

| Method | Endpoint | Auth | Keterangan |
|---|---|---|---|
| GET | /meeting-points | User | Meeting point aktif untuk checkout |
| GET | /admin/meeting-points | Admin | Semua meeting point |
| POST | /admin/meeting-points | Admin | Membuat meeting point |
| PATCH | /admin/meeting-points/{id} | Admin | Mengubah meeting point |
| DELETE | /admin/meeting-points/{id} | Admin | Menonaktifkan meeting point |

~~~json
{
  "name": "Lobby Gedung FIK",
  "description": "Area depan lobby utama",
  "is_active": true
}
~~~

## 10. Orders dan Checkout

| Method | Endpoint | Auth | Keterangan |
|---|---|---|---|
| POST | /orders | Buyer | Membuat order |
| GET | /orders | User | Daftar order sesuai user |
| GET | /orders/{id} | Buyer/Seller | Detail order terkait |
| PATCH | /orders/{id}/status | Buyer/Seller | Mengubah status sesuai aturan |

### POST /orders

Checkout membaca seluruh item dari cart user. Request tidak menerima harga,
total, atau daftar produk dari frontend.

~~~json
{
  "meeting_point_id": 1,
  "note": "Bertemu setelah jam kuliah",
  "meet_at": "2026-12-03 15:00:00"
}
~~~

Ketentuan:

- Harga dan total dihitung server-side dari cart dan tabel products.
- Cart dikunci selama checkout dan dikosongkan setelah seluruh order berhasil.
- Jika cart berisi produk dari beberapa seller, sistem membuat satu order untuk setiap seller.
- Stok dicek di dalam database transaction.
- Stok dikurangi setelah checkout berhasil.
- Stok tidak boleh negatif.
- Nama produk dan harga disimpan sebagai snapshot.
- Buyer tidak boleh membeli produk miliknya sendiri.
- Kode order dibuat server-side dan unik.

Status order:

~~~text
pending
confirmed
processing
completed
cancelled
rejected
~~~

## 11. Reviews

| Method | Endpoint | Auth | Keterangan |
|---|---|---|---|
| GET | /products/{id}/reviews | Public | Review produk |
| GET | /orders/{id}/reviews | User terkait | Review order |
| POST | /orders/{id}/reviews | Buyer | Membuat review |

### POST /orders/{id}/reviews

~~~json
{
  "rating": 5,
  "comment": "Transaksi berjalan lancar."
}
~~~

Ketentuan:

- Rating hanya 1 sampai 5.
- Review hanya setelah order completed.
- Satu reviewer hanya boleh review satu kali untuk satu order.

## 12. Reports

| Method | Endpoint | Auth | Keterangan |
|---|---|---|---|
| POST | /reports | User | Membuat laporan |
| GET | /admin/reports | Admin | Daftar laporan |
| GET | /admin/reports/{id} | Admin | Detail laporan |
| PATCH | /admin/reports/{id}/status | Admin | Mengubah status laporan |

### POST /reports

~~~json
{
  "product_id": 1,
  "reported_user_id": 4,
  "reason": "penipuan",
  "detail": "Deskripsi laporan dari user"
}
~~~

Status laporan:

~~~text
pending
reviewing
resolved
rejected
~~~

Hanya admin yang boleh melihat seluruh laporan, mengubah status, dan mengisi handled_by.

## 12. Checklist Perubahan API

- [ ] Endpoint sudah ditambahkan ke dokumen ini.
- [ ] Request body sudah didokumentasikan.
- [ ] Response sukses sudah disepakati.
- [ ] Response error sudah disepakati.
- [ ] Hak akses sudah ditentukan.
- [ ] Validasi backend sudah dibuat.
- [ ] Test endpoint sudah ditambahkan.

