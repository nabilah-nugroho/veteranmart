# VeteranMart Database Contract

Dokumen ini menjadi acuan struktur database VeteranMart. Migration, model, seeder, dan endpoint harus mengikuti nama kolom, relasi, serta constraint di dokumen ini.

## 1. Aturan Umum

- Primary key menggunakan id auto increment unsigned bigint, kecuali tabel pivot favorites.
- Foreign key menggunakan foreignId.
- Semua tabel utama memiliki created_at dan updated_at.
- Nilai uang disimpan sebagai integer Rupiah tanpa desimal.
- Status dan condition divalidasi di backend.
- Seeder wajib idempotent dan aman dijalankan lebih dari satu kali.
- Penghapusan data harus mempertimbangkan data transaksi dan audit.

## 2. Struktur Tabel

### users

| Kolom | Tipe | Constraint | Keterangan |
|---|---|---|---|
| id | bigint unsigned | PK | Identitas user |
| name | string | required | Nama user |
| email | string | unique, required | Wajib domain @upnvj.ac.id |
| password | string | required | Password ter-hash |
| role | string | default mahasiswa | mahasiswa, dosen, atau admin |
| phone | string | nullable | Nomor telepon |
| faculty | string | nullable | Fakultas |
| study_program | string | nullable | Program studi |
| avatar_path | string | nullable | Path avatar |
| is_active | boolean | default true | Status akun |
| created_at | timestamp | nullable | Waktu dibuat |
| updated_at | timestamp | nullable | Waktu diubah |

### categories

| Kolom | Tipe | Constraint | Keterangan |
|---|---|---|---|
| id | bigint unsigned | PK | Identitas kategori |
| name | string | unique, required | Nama kategori |
| slug | string | unique, required | URL-friendly name |
| created_at | timestamp | nullable | Waktu dibuat |
| updated_at | timestamp | nullable | Waktu diubah |

### products

| Kolom | Tipe | Constraint | Keterangan |
|---|---|---|---|
| id | bigint unsigned | PK | Identitas produk |
| user_id | bigint unsigned | FK users, cascade delete | Pemilik produk |
| category_id | bigint unsigned | FK categories, restrict delete | Kategori produk |
| title | string | required | Nama produk |
| slug | string | unique, required | URL-friendly title |
| description | text | nullable | Deskripsi produk |
| price | unsigned integer | required | Harga Rupiah |
| stock | unsigned integer | default 1 | Stok tersedia |
| condition | string | default bekas | baru atau bekas |
| status | string | default aktif | aktif atau terjual |
| created_at | timestamp | nullable | Waktu dibuat |
| updated_at | timestamp | nullable | Waktu diubah |

### product_images

| Kolom | Tipe | Constraint | Keterangan |
|---|---|---|---|
| id | bigint unsigned | PK | Identitas gambar |
| product_id | bigint unsigned | FK products, cascade delete | Produk terkait |
| path | string | required | Lokasi file |
| is_primary | boolean | default false | Penanda gambar utama |
| created_at | timestamp | nullable | Waktu dibuat |
| updated_at | timestamp | nullable | Waktu diubah |

### favorites

| Kolom | Tipe | Constraint | Keterangan |
|---|---|---|---|
| user_id | bigint unsigned | PK, FK users, cascade delete | User yang menyimpan |
| product_id | bigint unsigned | PK, FK products, cascade delete | Produk yang disimpan |
| created_at | timestamp | nullable | Waktu dibuat |
| updated_at | timestamp | nullable | Waktu diubah |

Primary key gabungan:

~~~text
PRIMARY KEY (user_id, product_id)
~~~

### meeting_points

| Kolom | Tipe | Constraint | Keterangan |
|---|---|---|---|
| id | bigint unsigned | PK | Identitas lokasi |
| name | string | required | Nama meeting point |
| description | text | nullable | Detail lokasi |
| is_active | boolean | default true | Bisa dipilih saat checkout |
| created_at | timestamp | nullable | Waktu dibuat |
| updated_at | timestamp | nullable | Waktu diubah |

### orders

| Kolom | Tipe | Constraint | Keterangan |
|---|---|---|---|
| id | bigint unsigned | PK | Identitas order |
| code | string | unique, required | Kode order |
| buyer_id | bigint unsigned | FK users | User pembeli |
| seller_id | bigint unsigned | FK users | User penjual |
| meeting_point_id | bigint unsigned | FK meeting_points | Lokasi transaksi |
| status | string | default pending | Status order |
| total_price | unsigned integer | required | Total harga Rupiah |
| note | text | nullable | Catatan buyer |
| meet_at | datetime | nullable | Waktu bertemu |
| created_at | timestamp | nullable | Waktu dibuat |
| updated_at | timestamp | nullable | Waktu diubah |

buyer_id dan seller_id sama-sama mengarah ke users.id, tetapi memiliki arti berbeda.

### order_items

| Kolom | Tipe | Constraint | Keterangan |
|---|---|---|---|
| id | bigint unsigned | PK | Identitas item |
| order_id | bigint unsigned | FK orders, cascade delete | Order terkait |
| product_id | bigint unsigned | FK products, restrict delete | Produk terkait |
| product_title | string | required | Snapshot nama produk |
| price | unsigned integer | required | Snapshot harga checkout |
| quantity | unsigned integer | required | Jumlah dibeli |
| created_at | timestamp | nullable | Waktu dibuat |
| updated_at | timestamp | nullable | Waktu diubah |

product_title dan price wajib disimpan sebagai snapshot agar riwayat transaksi tidak berubah ketika produk diedit.

### reviews

| Kolom | Tipe | Constraint | Keterangan |
|---|---|---|---|
| id | bigint unsigned | PK | Identitas review |
| order_id | bigint unsigned | FK orders, cascade delete | Order yang direview |
| reviewer_id | bigint unsigned | FK users | User pemberi review |
| reviewee_id | bigint unsigned | FK users | User penerima review |
| rating | unsigned tiny integer | required | Nilai 1 sampai 5 |
| comment | text | nullable | Komentar review |
| created_at | timestamp | nullable | Waktu dibuat |
| updated_at | timestamp | nullable | Waktu diubah |

Constraint yang direkomendasikan:

~~~text
UNIQUE (order_id, reviewer_id)
CHECK (rating BETWEEN 1 AND 5)
~~~

### reports

| Kolom | Tipe | Constraint | Keterangan |
|---|---|---|---|
| id | bigint unsigned | PK | Identitas laporan |
| reporter_id | bigint unsigned | FK users | User pembuat laporan |
| product_id | bigint unsigned | FK products, nullable | Produk yang dilaporkan |
| reported_user_id | bigint unsigned | FK users, nullable | User yang dilaporkan |
| reason | string | required | Alasan laporan |
| detail | text | nullable | Detail laporan |
| status | string | default pending | Status laporan |
| handled_by | bigint unsigned | FK users, nullable | Admin yang menangani |
| created_at | timestamp | nullable | Waktu dibuat |
| updated_at | timestamp | nullable | Waktu diubah |

## 3. Relasi Antar Tabel

~~~mermaid
erDiagram
    direction LR

    USERS ||--o{ PRODUCTS : sells
    CATEGORIES ||--o{ PRODUCTS : categorizes
    PRODUCTS ||--o{ PRODUCT_IMAGES : has
    USERS ||--o{ FAVORITES : creates
    PRODUCTS ||--o{ FAVORITES : receives
    USERS ||--o{ ORDERS : buys
    USERS ||--o{ ORDERS : sells
    MEETING_POINTS ||--o{ ORDERS : used_by
    ORDERS ||--|{ ORDER_ITEMS : contains
    PRODUCTS ||--o{ ORDER_ITEMS : included_in
    ORDERS ||--o{ REVIEWS : has
    USERS ||--o{ REVIEWS : writes
    USERS ||--o{ REVIEWS : receives
    USERS ||--o{ REPORTS : submits
    PRODUCTS ||--o{ REPORTS : concerns
    USERS ||--o{ REPORTS : is_reported
    USERS ||--o{ REPORTS : handles
~~~

## 4. Aturan Integritas Data

### Products

- Produk harus memiliki user pemilik dan kategori valid.
- Kategori tidak boleh dihapus jika masih digunakan produk.
- Penghapusan user menghapus produk miliknya.
- Harga dan stok tidak boleh negatif.

### Product images

- Penghapusan produk menghapus seluruh gambar terkait.
- Satu produk hanya boleh memiliki satu gambar utama.
- Format dan ukuran file harus divalidasi.

### Favorites

- Kombinasi user dan produk harus unik.
- Penghapusan user atau produk menghapus favorite terkait.

### Orders

- Buyer dan seller harus merupakan user valid.
- Buyer tidak boleh membeli produk miliknya sendiri.
- Checkout harus menggunakan database transaction.
- Stok tidak boleh menjadi negatif.
- Total order dihitung dari snapshot harga dan quantity.
- Order yang sudah selesai tidak boleh dihapus sembarangan.

### Reviews

- Review hanya dapat dibuat untuk order completed.
- Satu reviewer hanya boleh membuat satu review untuk satu order.
- Rating harus berada di antara 1 dan 5.

### Reports

- Hanya admin yang dapat melihat seluruh laporan.
- Hanya admin yang dapat mengubah status laporan.
- handled_by harus mengarah ke user dengan role admin.

## 5. Urutan Migration

~~~text
1. users
2. categories
3. products
4. product_images
5. favorites
6. meeting_points
7. orders
8. order_items
9. reviews
10. reports
~~~

## 6. Checklist Database

- [ ] Semua foreign key memiliki tipe yang sesuai.
- [ ] Semua unique field memiliki unique index.
- [ ] Favorites memakai composite primary key.
- [ ] Review memiliki unique (order_id, reviewer_id).
- [ ] Rating dibatasi 1 sampai 5.
- [ ] Stok dan harga tidak boleh negatif.
- [ ] Checkout memakai database transaction.
- [ ] Seeder dapat dijalankan dua kali tanpa duplikasi.
- [ ] Migration berhasil dengan php artisan migrate:fresh --seed.

