<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Kopi & Kakao Ekspor', 'slug' => 'kopi-kakao', 'description' => 'Biji kopi spesialti Gayo, kopi bubuk, dan biji kakao fermentasi Indonesia.'],
            ['name' => 'Batik & Wastra Nusantara', 'slug' => 'batik-wastra', 'description' => 'Baju batik, kain batik tulis/cap, dan tas batik karya pengrajin lokal.'],
            ['name' => 'Furnitur & Kerajinan', 'slug' => 'furnitur-kerajinan', 'description' => 'Furnitur kayu jati SVLK Jepara dan kerajinan tangan ekspor.'],
            ['name' => 'Rempah Nusantara', 'slug' => 'rempah-nusantara', 'description' => 'Pala, cengkeh, dan kayu manis pilihan dari petani Indonesia.'],
        ];

        $catMap = [];
        foreach ($categories as $cat) {
            $c = ProductCategory::updateOrCreate(['slug' => $cat['slug']], $cat);
            $catMap[$cat['slug']] = $c->id;
        }

        $products = [
            [
                'category_id' => $catMap['kopi-kakao'],
                'name' => 'Biji Kopi Gayo Arabika Grade 1',
                'sku' => 'CT-PROD-001',
                'description' => 'Biji kopi Arabika Gayo pilihan dari dataran tinggi Aceh Tengah, diproses full-washed dengan cita rasa cokelat dan rempah.',
                'price' => 165000,
                'stock' => 450,
                'unit' => 'kg',
                'origin_region' => 'Aceh Tengah',
                'image_path' => 'assets/images/products/kopi-gayo-biji.svg',
            ],
            [
                'category_id' => $catMap['kopi-kakao'],
                'name' => 'Kopi Gayo Bubuk Sangrai Medium',
                'sku' => 'CT-PROD-002',
                'description' => 'Kopi Gayo bubuk kemasan kedap udara siap seduh untuk pasar ritel dan kafe internasional.',
                'price' => 125000,
                'stock' => 320,
                'unit' => 'pack (500g)',
                'origin_region' => 'Takengon, Aceh',
                'image_path' => 'assets/images/products/kopi-gayo-bubuk.svg',
            ],
            [
                'category_id' => $catMap['batik-wastra'],
                'name' => 'Baju Batik Tulis Sutra Solo',
                'sku' => 'CT-PROD-003',
                'description' => 'Kemeja batik tulis motif Parang dan Kawung berbahan sutra alam, dikerjakan oleh pembatik tradisional Solo.',
                'price' => 850000,
                'stock' => 85,
                'unit' => 'pcs',
                'origin_region' => 'Surakarta, Jawa Tengah',
                'image_path' => 'assets/images/products/baju-batik.jpg',
            ],
            [
                'category_id' => $catMap['batik-wastra'],
                'name' => 'Kain Batik Cap Pewarna Alami Pekalongan',
                'sku' => 'CT-PROD-004',
                'description' => 'Kain batik katun primisima panjang 2,2 meter dengan pewarna alami soga dan indigo.',
                'price' => 340000,
                'stock' => 190,
                'unit' => 'lembar',
                'origin_region' => 'Pekalongan, Jawa Tengah',
                'image_path' => 'assets/images/products/kain-batik.svg',
            ],
            [
                'category_id' => $catMap['batik-wastra'],
                'name' => 'Tas Batik Artisan Kulit Kombinasi',
                'sku' => 'CT-PROD-005',
                'description' => 'Tas tangan etnik kombinasi kulit sapi asli dan kain batik tulis bermotif klasik.',
                'price' => 520000,
                'stock' => 60,
                'unit' => 'pcs',
                'origin_region' => 'Yogyakarta',
                'image_path' => 'assets/images/products/tas-batik.svg',
            ],
            [
                'category_id' => $catMap['furnitur-kerajinan'],
                'name' => 'Meja Konsol Kayu Jati SVLK Jepara',
                'sku' => 'CT-PROD-006',
                'description' => 'Furnitur kayu jati solid bersertifikat SVLK V-Legal siap ekspor dengan finishing natural matte.',
                'price' => 3450000,
                'stock' => 24,
                'unit' => 'unit',
                'origin_region' => 'Jepara, Jawa Tengah',
                'image_path' => 'assets/images/products/furnitur-jati.svg',
            ],
            [
                'category_id' => $catMap['kopi-kakao'],
                'name' => 'Biji Kakao Fermentasi Prima Sulawesi',
                'sku' => 'CT-PROD-007',
                'description' => 'Biji kakao fermentasi standar ekspor dengan kadar air rendah dan aroma kakao murni.',
                'price' => 98000,
                'stock' => 600,
                'unit' => 'kg',
                'origin_region' => 'Makassar, Sulawesi Selatan',
                'image_path' => 'assets/images/products/biji-kakao.svg',
            ],
            [
                'category_id' => $catMap['rempah-nusantara'],
                'name' => 'Paket Rempah Pala & Cengkeh Banda',
                'sku' => 'CT-PROD-008',
                'description' => 'Biji pala dan cengkeh kering grade ekspor langsung dari sentra rempah Maluku dan Sulawesi Utara.',
                'price' => 210000,
                'stock' => 280,
                'unit' => 'kg',
                'origin_region' => 'Bitung, Sulawesi Utara',
                'image_path' => 'assets/images/products/rempah-nusantara.svg',
            ],
        ];

        foreach ($products as $p) {
            Product::updateOrCreate(
                ['sku' => $p['sku']],
                array_merge($p, [
                    'slug' => Str::slug($p['name']),
                    'is_active' => true,
                ])
            );
        }
    }
}
