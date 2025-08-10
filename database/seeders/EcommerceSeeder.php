<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Setting;
use App\Models\BankAccount;
use App\Models\Category;

class EcommerceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create default settings
        Setting::create([
            'website_name' => 'Oleh-Oleh Sampit',
            'email' => 'info@oleh-oleh-sampit.com',
            'phone' => '+62 812-3456-7890',
            'address' => 'Jl. Raya Sampit No. 123, Sampit, Kalimantan Tengah',
            'facebook' => 'https://facebook.com/oleh-oleh-sampit',
            'instagram' => 'https://instagram.com/oleh_oleh_sampit',
        ]);

        // Create bank accounts for manual payments
        BankAccount::create([
            'bank_name' => 'Bank BCA',
            'account_number' => '1234567890',
            'account_holder' => 'Oleh-Oleh Sampit',
            'branch' => 'Sampit',
            'is_active' => true,
        ]);

        BankAccount::create([
            'bank_name' => 'Bank Mandiri',
            'account_number' => '0987654321',
            'account_holder' => 'Oleh-Oleh Sampit',
            'branch' => 'Sampit',
            'is_active' => true,
        ]);

        // Create sample categories
        $categories = [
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

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
