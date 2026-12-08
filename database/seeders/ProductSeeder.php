<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $seller = User::where('role', 'mahasiswa')->first() ?? User::first();
        $categories = Category::query()->pluck('id')->values();

        if (! $seller || $categories->isEmpty()) {
            $this->command?->warn('ProductSeeder dilewati: user atau kategori belum tersedia.');

            return;
        }

        $products = [
            'Jaket almamater UPN Veteran Jakarta',
            'Buku Pengantar Ekonomi',
            'Laptop ASUS VivoBook',
            'Kemeja putih mahasiswa',
            'Kalkulator scientific Casio',
            'Tas ransel kuliah',
            'Headset Bluetooth',
            'Keyboard mechanical',
            'Mouse wireless',
            'Power bank 10000 mAh',
            'Buku catatan A5',
            'Pulpen gel hitam satu set',
            'Flashdisk 64GB',
            'Monitor LED 22 inch',
            'Webcam USB',
            'Sepatu sneakers casual',
            'Hoodie hitam polos',
            'Celana jeans biru',
            'Kamera digital bekas',
            'Tripod kamera mini',
            'Lampu meja belajar',
            'Kipas USB portable',
            'Botol minum stainless',
            'Kotak makan portable',
            'Buku pemrograman Laravel',
            'Buku desain UI/UX',
            'Stabilo warna-warni',
            'Map folder kuliah',
            'Printer inkjet bekas',
            'Kabel data type C',
            'Charger laptop universal',
            'Smartwatch',
            'Earphone kabel',
            'Rak buku minimalis',
            'Kursi belajar',
            'Meja laptop lipat',
            'Jasa desain poster',
            'Jasa edit video',
            'Jasa pembuatan presentasi',
            'Jasa fotografi acara',
        ];

        foreach ($products as $index => $title) {
            $slug = Str::slug($title) . '-' . ($index + 1);

            Product::updateOrCreate(
                ['slug' => $slug],
                [
                    'seller_id' => $seller->id,
                    'category_id' => $categories[$index % $categories->count()],
                    'title' => $title,
                    'description' => 'Produk contoh VeteranMart untuk kebutuhan mahasiswa.',
                    'price' => ( ($index + 2) * 25000 ),
                    'stock' => ($index % 5) + 1,
                    'condition' => $index % 3 === 0 ? 'baru' : 'bekas',
                    'status' => $index % 10 === 0 ? 'terjual' : 'aktif',
                ],
            );
        }

        $demoProducts = [
            [
                'title' => 'Bakso Goreng',
                'category' => 'Makanan & Minuman',
                'description' => 'Bakso goreng renyah dengan saus, cocok untuk camilan di kampus.',
                'price' => 15000,
                'stock' => 20,
                'image' => 'bakso-goreng.png',
            ],
            [
                'title' => 'ScamShield',
                'category' => 'Jasa',
                'description' => 'Layanan pelaporan dan verifikasi penipuan digital berbasis komunitas.',
                'price' => 100000,
                'stock' => 1,
                'image' => 'scamshield.png',
            ],
            [
                'title' => 'Photocard K-pop',
                'category' => 'Aksesoris',
                'description' => 'Photocard K-pop untuk koleksi dan hadiah.',
                'price' => 25000,
                'stock' => 10,
                'image' => 'photocard-kpop.png',
                'seller_email' => '2510514021@mahasiswa.upnvj.ac.id',
            ],
        ];

        foreach ($demoProducts as $demoProduct) {
            $demoSellerId = isset($demoProduct['seller_email'])
                ? User::where('email', $demoProduct['seller_email'])->value('id')
                : $seller->id;

            if (! $demoSellerId) {
                $this->command?->warn("Penjual untuk {$demoProduct['title']} belum tersedia.");
                continue;
            }

            $product = Product::updateOrCreate(
                ['slug' => Str::slug($demoProduct['title']) . '-demo'],
                [
                    'seller_id' => $demoSellerId,
                    'category_id' => Category::where('name', $demoProduct['category'])->value('id'),
                    'title' => $demoProduct['title'],
                    'description' => $demoProduct['description'],
                    'price' => $demoProduct['price'],
                    'stock' => $demoProduct['stock'],
                    'condition' => 'baru',
                    'status' => 'aktif',
                ],
            );

            $sourceImage = public_path('images/products/' . $demoProduct['image']);
            if (! is_file($sourceImage)) {
                $this->command?->warn("Gambar untuk {$demoProduct['title']} belum tersedia.");
                continue;
            }

            $path = 'products/' . $demoProduct['image'];
            if (! Storage::disk('public')->exists($path)) {
                Storage::disk('public')->put(
                    $path,
                    file_get_contents($sourceImage),
                );
            }

            $product->images()->firstOrCreate(
                ['path' => $path],
                ['is_primary' => ! $product->images()->exists()],
            );
        }
    }
}
