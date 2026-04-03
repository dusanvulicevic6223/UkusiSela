<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = DB::table('categories')->pluck('id', 'name')->toArray();

        $products = [
            [
                'name' => 'Domaći med bagrem',
                'description' => 'Prirodni bagremov med sa sela.',
                'price' => 1200.00,
                'category' => 'Medi i džemovi',
                'image' => 'med_bagrem.jpg'
            ],
            [
                'name' => 'Domaći ajvar blagi',
                'description' => 'Tradicionalni ajvar iz Srbije.',
                'price' => 800.00,
                'category' => 'Ajvar i turšija',
                'image' => 'ajvar_blagi.jpg'
            ],
            [
                'name' => 'Domaći sir',
                'description' => 'Tradicionalni beli sir.',
                'price' => 650.00,
                'category' => 'Sirevi',
                'image' => 'sir.jpg'
            ],
            [
                'name' => 'Šljivovica',
                'description' => 'Domaća rakija od šljiva.',
                'price' => 2500.00,
                'category' => 'Rakije',
                'image' => 'sljivovica.jpg'
            ],
            [
                'name' => 'Hleb sa semenkama',
                'description' => 'Svež domaći hleb sa raznim semenkama.',
                'price' => 300.00,
                'category' => 'Hleb i peciva',
                'image' => 'hleb_semenka.jpg'
            ],
            [
                'name' => 'Čaj od nane',
                'description' => 'Prirodni čaj od sveže nane.',
                'price' => 200.00,
                'category' => 'Čajevi i začini',
                'image' => 'caj_nana.jpg'
            ],
            [
                'name' => 'Domaći med lipa',
                'description' => 'Svež med od lipovog cveta.',
                'price' => 1300.00,
                'category' => 'Medi i džemovi',
                'image' => 'med_lipa.jpg'
            ],
            [
                'name' => 'Domaći ajvar ljuti',
                'description' => 'Ljuti ajvar za prave gurmane.',
                'price' => 850.00,
                'category' => 'Ajvar i turšija',
                'image' => 'ajvar_ljuti.jpg'
            ],
            [
                'name' => 'Kajmak',
                'description' => 'Svež domaći kajmak sa seoske farme.',
                'price' => 600.00,
                'category' => 'Sirevi',
                'image' => 'kajmak.jpg'
            ],
            [
                'name' => 'Domaća loza',
                'description' => 'Rakija od domaće loze.',
                'price' => 2400.00,
                'category' => 'Rakije',
                'image' => 'loza.jpg'
            ],
        ];

        foreach ($products as $product) {
            $productId = DB::table('products')->insertGetId([
                'name' => $product['name'],
                'description' => $product['description'],
                'price' => $product['price'],
                'image' => $product['image'],
                'category_id' => $categories[$product['category']],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
