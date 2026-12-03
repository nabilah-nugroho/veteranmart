# VeteranMart API Contract

Dokumen ini menjadi acuan bersama frontend dan backend. Perubahan endpoint,
field, response, atau hak akses harus diperbarui dalam Pull Request yang sama.

## 1. Konvensi

Base URL API lokal: `http://127.0.0.1:8000/api`

API menggunakan session authentication Laravel.

- Request mutasi data wajib mengirim cookie session dan CSRF token.
- Gunakan header `Accept: application/json`.
- Endpoint private membutuhkan login dan email terverifikasi.
- Harga, total, role, status, dan stok ditentukan backend.

### Response

Sukses menggunakan format Laravel Resource:

```json
{ "data": {} }
```

Response list ter-paginate memiliki tambahan `links` dan `meta` Laravel.

Error validasi:

```json
{
  "message": "The given data was invalid.",
  "errors": { "quantity": ["Jumlah melebihi stok tersedia."] }
}
```

| Status | Keterangan |
|---|---|
| 200 | Berhasil |
| 201 | Data berhasil dibuat |
| 204 | Berhasil tanpa response body |
| 401 | Belum login |
| 403 | Tidak memiliki hak akses |
| 404 | Data tidak ditemukan atau bukan milik user |
| 409 | Konflik data |
| 419 | CSRF token tidak valid |
| 422 | Validasi gagal atau stok tidak cukup |
| 429 | Terlalu banyak request |

## 2. Authentication dan Registration

Authentication menggunakan route web, bukan `/api`.

| Method | Endpoint | Auth | Keterangan |
|---|---|---|---|
| GET | `/login` | Guest | Form login |
| POST | `/login` | Guest | Login session |
| POST | `/logout` | User | Logout |
| GET | `/register` | Guest | Form registrasi |
| POST | `/register` | Guest | Membuat akun pending |
| GET | `/email/verify` | User | Instruksi verifikasi |
| GET | `/email/verify/{id}/{hash}` | User | Verifikasi email |
| POST | `/email/verification-notification` | User | Kirim ulang verifikasi |

Contoh POST `/register`:

```json
{
  "name": "Nama Mahasiswa",
  "email": "2510514020@mahasiswa.upnvj.ac.id",
  "phone": "081234567890",
  "nim": "2510514020",
  "faculty": "Fakultas Ilmu Komputer",
  "study_program": "Informatika",
  "password": "password123",
  "password_confirmation": "password123"
}
```

Mahasiswa memakai format `10 digit NIM@mahasiswa.upnvj.ac.id`. Dosen/staf
memakai email `@upnvj.ac.id`. Nomor telepon menerima format `08...`, `62...`,
atau `+62...`. Role ditentukan backend dan admin tidak dapat dibuat melalui
registrasi.

## 3. Categories

| Method | Endpoint | Auth | Keterangan |
|---|---|---|---|
| GET | `/categories` | Public | Daftar kategori |
| POST | `/admin/categories` | Admin | Membuat kategori |
| PATCH | `/admin/categories/{id}` | Admin | Mengubah kategori |
| DELETE | `/admin/categories/{id}` | Admin | Menghapus kategori |

Request create/update: `{ "name": "Perlengkapan Kuliah", "slug": "perlengkapan-kuliah" }`.
Slug boleh dikosongkan karena dibuat backend. Name dan slug harus unik.

## 4. Products

| Method | Endpoint | Auth | Keterangan |
|---|---|---|---|
| GET | `/products` | Public | Katalog produk aktif |
| GET | `/products/{id}` | Public | Detail produk |
| GET | `/my-products` | User | Produk milik user |
| POST | `/products` | User | Membuat produk |
| PUT/PATCH | `/products/{id}` | Owner/Admin | Mengubah produk |
| DELETE | `/products/{id}` | Owner/Admin | Menghapus produk |

Query `GET /products`: `search`, `category_id`, `condition`, `sort` (`price_asc`
atau `price_desc`), `page`, dan `per_page` maksimal 50.

```json
{
  "category_id": 1,
  "title": "Buku Pemrograman",
  "description": "Buku bekas dalam kondisi baik",
  "price": 50000,
  "stock": 1,
  "condition": "bekas"
}
```

Harga minimal 1, stok tidak negatif, dan condition hanya `baru` atau `bekas`.
Slug, seller_id, dan status ditentukan backend. Produk baru berstatus `aktif`.

## 5. Product Images

Upload dilakukan melalui `POST /products` atau `PUT/PATCH /products/{id}` dengan
`multipart/form-data`. Field-nya adalah `image` atau `images[]`. Format JPG,
JPEG, PNG, WEBP, maksimal 2 MB per file. Hanya owner/admin yang dapat mengelola
gambar melalui update produk.

## 6. Favorites

| Method | Endpoint | Auth | Keterangan |
|---|---|---|---|
| GET | `/favorites` | User | Daftar favorit |
| POST | `/favorites` | User | Menambahkan favorit |
| DELETE | `/favorites/{productId}` | User | Menghapus favorit |

Request POST: `{ "product_id": 1 }`. Duplikasi mengembalikan status `409`.

## 7. Cart

| Method | Endpoint | Auth | Keterangan |
|---|---|---|---|
| GET | `/cart` | User | Melihat cart aktif |
| POST | `/cart/items` | User | Menambahkan produk |
| PATCH | `/cart/items/{cartItem}` | User | Mengubah quantity |
| DELETE | `/cart/items/{cartItem}` | User | Menghapus item |
| DELETE | `/cart` | User | Mengosongkan cart |

Request tambah item: `{ "product_id": 1, "quantity": 2 }`.
Produk harus aktif, quantity minimal 1, dan tidak boleh melebihi stok.
Subtotal dihitung backend berdasarkan harga produk terbaru.

## 8. Chat

Chat adalah percakapan 1-on-1 buyer dan seller. Implementasi awal memakai
polling frontend dan belum menggunakan WebSocket.

| Method | Endpoint | Auth | Keterangan |
|---|---|---|---|
| GET | `/conversations` | User | Daftar percakapan |
| POST | `/conversations` | User | Membuat percakapan |
| GET | `/conversations/{id}` | Participant | Detail percakapan |
| GET | `/conversations/{id}/messages` | Participant | Daftar pesan |
| POST | `/conversations/{id}/messages` | Participant | Mengirim pesan |
| PATCH | `/messages/{id}/read` | Participant | Menandai pesan terbaca |

Percakapan harus memiliki `product_id` atau `order_id`:
`{ "product_id": 1 }`. Pesan menggunakan `{ "body": "Apakah barangnya tersedia?" }`.
User yang bukan buyer atau seller menerima `404`.

## 9. Orders dan Checkout

| Method | Endpoint | Auth | Keterangan |
|---|---|---|---|
| GET | `/orders` | User | Order sebagai buyer/seller |
| POST | `/orders/checkout` | Buyer | Checkout dari cart |
| GET | `/orders/{id}` | Buyer/Seller | Detail order |
| PATCH | `/orders/{id}/status` | Buyer/Seller | Mengubah status |

Checkout tidak menerima harga, total, atau daftar produk dari frontend. Backend
membaca seluruh item dari cart.

```json
{
  "meeting_point_id": 1,
  "note": "Bertemu setelah jam kuliah",
  "meet_at": "2026-12-03 15:00:00"
}
```

Harga dan total dihitung dari database. Stok dikunci dalam transaction. Cart
dikosongkan hanya setelah seluruh order berhasil. Produk dari seller berbeda
dibuat menjadi order berbeda. Nama produk dan harga disimpan sebagai snapshot.

Status order: `pending`, `confirmed`, `processing`, `completed`, `cancelled`,
atau `rejected`.

## 10. Reviews

| Method | Endpoint | Auth | Keterangan |
|---|---|---|---|
| GET | `/reviews` | User | Daftar review dengan filter |
| POST | `/reviews` | Buyer | Membuat review |

Request POST: `{ "order_id": 1, "rating": 5, "comment": "Transaksi lancar." }`.
Review hanya dapat dibuat buyer setelah order `completed`, rating 1–5, dan satu
buyer hanya dapat review satu order sekali.

## 11. Reports

| Method | Endpoint | Auth | Keterangan |
|---|---|---|---|
| POST | `/reports` | User | Membuat laporan |
| GET | `/reports` | Admin | Daftar laporan |
| GET | `/reports/{id}` | Admin | Detail laporan |
| PATCH | `/reports/{id}/status` | Admin | Mengubah status |

Minimal salah satu dari `product_id` atau `reported_user_id` harus diisi.
Status laporan: `pending`, `reviewing`, `resolved`, atau `rejected`.

## 12. Meeting Points

Pengelolaan meeting point saat ini tersedia sebagai halaman web admin di
`/admin/meeting-points`. Endpoint API meeting point belum tersedia. Checkout
menerima `meeting_point_id` yang berasal dari data meeting point valid.

## 13. Checklist Perubahan API

- [ ] Endpoint ditambahkan ke dokumen ini.
- [ ] Request body dan query parameter ditulis.
- [ ] Response sukses dan error disepakati.
- [ ] Hak akses ditentukan.
- [ ] Validasi backend dibuat.
- [ ] Test endpoint ditambahkan.
- [ ] Frontend contract diperbarui jika tampilan berubah.
