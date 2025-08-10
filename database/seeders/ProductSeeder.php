<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;
use App\Models\ProductImage;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Sample products data for oleh-oleh Sampit
        $products = [
            [
                'name' => 'Kerupuk Rambak Sampit',
                'description' => 'Kerupuk rambak khas Sampit yang renyah dan gurih. Dibuat dari kulit sapi pilihan dengan bumbu tradisional yang kaya rasa. Cocok sebagai camilan atau pelengkap makan.',
                'short_description' => 'Kerupuk rambak renyah khas Sampit dengan bumbu tradisional',
                'price' => 25000,
                'discount_price' => 22000,
                'stock' => 50,
                'weight' => 250,
                'is_discount' => true,
                'is_active' => true,
                'is_featured' => true,
                'categories' => ['Makanan Ringan'],
                'images' => [
                    'https://images.unsplash.com/photo-1599490659213-e2b9527bd087?w=600&h=600&fit=crop&crop=center',
                    'https://images.unsplash.com/photo-1585032226651-759b368d7246?w=600&h=600&fit=crop&crop=center'
                ]
            ],
            [
                'name' => 'Dodol Betawi Sampit',
                'description' => 'Dodol betawi dengan cita rasa manis legit yang khas. Terbuat dari santan kelapa, gula merah, dan tepung ketan pilihan. Tekstur kenyal dan rasa yang autentik membuat dodol ini menjadi favorit.',
                'short_description' => 'Dodol betawi manis legit dengan tekstur kenyal',
                'price' => 35000,
                'stock' => 30,
                'weight' => 300,
                'is_discount' => false,
                'is_active' => true,
                'is_featured' => true,
                'categories' => ['Makanan Ringan'],
                'images' => [
                    'https://images.unsplash.com/photo-1578985545062-69928b1d9587?w=600&h=600&fit=crop&crop=center',
                    'https://images.unsplash.com/photo-1571115764595-644a1f56a55c?w=600&h=600&fit=crop&crop=center'
                ]
            ],
            [
                'name' => 'Amplang Ikan Haruan',
                'description' => 'Amplang ikan haruan khas Kalimantan Tengah. Dibuat dari ikan haruan segar yang diolah dengan bumbu rempah pilihan. Rasa gurih dan tekstur renyah yang menggugah selera.',
                'short_description' => 'Amplang ikan haruan renyah khas Kalimantan Tengah',
                'price' => 45000,
                'discount_price' => 40000,
                'stock' => 25,
                'weight' => 200,
                'is_discount' => true,
                'is_active' => true,
                'is_featured' => false,
                'categories' => ['Makanan Ringan'],
                'images' => [
                    'https://images.unsplash.com/photo-1544025162-d76694265947?w=600&h=600&fit=crop&crop=center',
                    'https://images.unsplash.com/photo-1565299624946-b28f40a0ca4b?w=600&h=600&fit=crop&crop=center'
                ]
            ],
            [
                'name' => 'Kue Cucur Gula Merah',
                'description' => 'Kue cucur tradisional dengan gula merah asli. Tekstur lembut di dalam dan renyah di luar. Dibuat dengan resep turun temurun yang mempertahankan cita rasa autentik.',
                'short_description' => 'Kue cucur tradisional dengan gula merah asli',
                'price' => 20000,
                'stock' => 40,
                'weight' => 150,
                'is_discount' => false,
                'is_active' => true,
                'is_featured' => false,
                'categories' => ['Makanan Ringan'],
                'images' => [
                    'https://images.unsplash.com/photo-1586985289688-ca3cf47d3e6e?w=600&h=600&fit=crop&crop=center'
                ]
            ],
            [
                'name' => 'Sambal Roa Manado',
                'description' => 'Sambal roa khas Manado dengan ikan roa asap pilihan. Pedas dan gurih dengan aroma smoky yang khas. Cocok sebagai pelengkap nasi atau sebagai oleh-oleh untuk keluarga.',
                'short_description' => 'Sambal roa pedas gurih dengan ikan roa asap',
                'price' => 55000,
                'discount_price' => 50000,
                'stock' => 20,
                'weight' => 250,
                'is_discount' => true,
                'is_active' => true,
                'is_featured' => true,
                'categories' => ['Bumbu & Rempah'],
                'images' => [
                    'https://images.unsplash.com/photo-1596040033229-a9821ebd058d?w=600&h=600&fit=crop&crop=center',
                    'https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=600&h=600&fit=crop&crop=center'
                ]
            ],
            [
                'name' => 'Keripik Pisang Manis',
                'description' => 'Keripik pisang dengan rasa manis yang pas. Dibuat dari pisang kepok pilihan yang diiris tipis dan digoreng hingga renyah. Tanpa pengawet dan pewarna buatan.',
                'short_description' => 'Keripik pisang renyah dengan rasa manis alami',
                'price' => 18000,
                'stock' => 60,
                'weight' => 100,
                'is_discount' => false,
                'is_active' => true,
                'is_featured' => false,
                'categories' => ['Makanan Ringan'],
                'images' => [
                    'https://images.unsplash.com/photo-1571771894821-ce9b6c11b08e?w=600&h=600&fit=crop&crop=center'
                ]
            ],
            [
                'name' => 'Rendang Daging Sapi',
                'description' => 'Rendang daging sapi khas Padang dengan bumbu lengkap. Daging empuk dengan bumbu meresap sempurna. Tahan lama dan cocok sebagai oleh-oleh atau lauk istimewa.',
                'short_description' => 'Rendang daging sapi empuk dengan bumbu khas Padang',
                'price' => 85000,
                'discount_price' => 75000,
                'stock' => 15,
                'weight' => 500,
                'is_discount' => true,
                'is_active' => true,
                'is_featured' => true,
                'categories' => ['Makanan Ringan'],
                'images' => [
                    'https://images.unsplash.com/photo-1565299507177-b0ac66763828?w=600&h=600&fit=crop&crop=center',
                    'https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=600&h=600&fit=crop&crop=center'
                ]
            ],
            [
                'name' => 'Kopi Robusta Lampung',
                'description' => 'Kopi robusta premium dari Lampung dengan cita rasa kuat dan aroma yang harum. Dipanggang dengan teknik khusus untuk menghasilkan rasa yang optimal. Kemasan 250 gram.',
                'short_description' => 'Kopi robusta premium dengan cita rasa kuat',
                'price' => 65000,
                'stock' => 35,
                'weight' => 250,
                'is_discount' => false,
                'is_active' => true,
                'is_featured' => false,
                'categories' => ['Makanan Ringan'],
                'images' => [
                    'https://images.unsplash.com/photo-1559056199-641a0ac8b55e?w=600&h=600&fit=crop&crop=center',
                    'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=600&h=600&fit=crop&crop=center'
                ]
            ],
            [
                'name' => 'Abon Ikan Tuna',
                'description' => 'Abon ikan tuna dengan tekstur halus dan rasa gurih. Dibuat dari ikan tuna segar tanpa pengawet. Kaya protein dan cocok untuk segala usia. Kemasan praktis dan higienis.',
                'short_description' => 'Abon ikan tuna halus dan gurih tanpa pengawet',
                'price' => 42000,
                'discount_price' => 38000,
                'stock' => 28,
                'weight' => 200,
                'is_discount' => true,
                'is_active' => true,
                'is_featured' => false,
                'categories' => ['Makanan Ringan'],
                'images' => [
                    'https://images.unsplash.com/photo-1544025162-d76694265947?w=600&h=600&fit=crop&crop=center'
                ]
            ],
            [
                'name' => 'Manisan Mangga Muda',
                'description' => 'Manisan mangga muda dengan rasa asam manis yang segar. Dibuat dari mangga muda pilihan dengan bumbu rujak tradisional. Cocok sebagai camilan sehat dan menyegarkan.',
                'short_description' => 'Manisan mangga muda segar dengan bumbu rujak',
                'price' => 15000,
                'stock' => 45,
                'weight' => 150,
                'is_discount' => false,
                'is_active' => true,
                'is_featured' => false,
                'categories' => ['Makanan Ringan'],
                'images' => [
                    'https://images.unsplash.com/photo-1553279768-865429fa0078?w=600&h=600&fit=crop&crop=center'
                ]
            ]
        ];

        // Get existing categories (don't create new ones to avoid conflicts)
        $existingCategories = Category::whereIn('name', [
            'Makanan Ringan', 'Kerajinan Tangan', 'Bumbu & Rempah', 'Pakaian Tradisional'
        ])->get()->keyBy('name');

        $categories = [];
        foreach ($existingCategories as $name => $category) {
            $categories[$name] = $category;
        }

        // If categories don't exist yet, create them with the provided structure
        if ($existingCategories->isEmpty()) {
            $categoryData = [
                [
                    'name' => 'Makanan Ringan',
                    'slug' => 'makanan-ringan',
                    'description' => 'Berbagai macam makanan ringan khas Sampit',
                    'is_active' => true,
                    'sort_order' => 1,
                ],
                [
                    'name' => 'Kerajinan Tangan',
                    'slug' => 'kerajinan-tangan',
                    'description' => 'Kerajinan tangan tradisional Kalimantan Tengah',
                    'is_active' => true,
                    'sort_order' => 2,
                ],
                [
                    'name' => 'Bumbu & Rempah',
                    'slug' => 'bumbu-rempah',
                    'description' => 'Bumbu dan rempah-rempah khas daerah',
                    'is_active' => true,
                    'sort_order' => 3,
                ],
                [
                    'name' => 'Pakaian Tradisional',
                    'slug' => 'pakaian-tradisional',
                    'description' => 'Pakaian tradisional Dayak dan Kalimantan',
                    'is_active' => true,
                    'sort_order' => 4,
                ],
            ];

            foreach ($categoryData as $catData) {
                $category = Category::create($catData);
                $categories[$catData['name']] = $category;
            }
        }

        // Create products
        foreach ($products as $productData) {
            // Extract categories and images from product data
            $productCategories = $productData['categories'];
            $productImages = $productData['images'];
            unset($productData['categories'], $productData['images']);

            // Create product
            $product = Product::create($productData);

            // Attach categories
            foreach ($productCategories as $categoryName) {
                if (isset($categories[$categoryName])) {
                    $product->categories()->attach($categories[$categoryName]->id);
                }
            }

            // Create product images
            foreach ($productImages as $index => $imagePath) {
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => $imagePath,
                    'alt_text' => $product->name . ' - Gambar ' . ($index + 1),
                    'sort_order' => $index,
                    'is_primary' => $index === 0 // First image is primary
                ]);
            }
        }

        $this->command->info('Products seeded successfully!');
    }
}
