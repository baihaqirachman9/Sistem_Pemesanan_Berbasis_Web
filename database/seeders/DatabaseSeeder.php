<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'owner@pempek86.com'],
            [
                'name' => 'Owner Pempek86',
                'password' => Hash::make('password'),
                'role' => 'owner',
                'is_active' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'cashier@pempek86.com'],
            [
                'name' => 'Kasir Pempek86',
                'password' => Hash::make('password'),
                'role' => 'cashier',
                'is_active' => true,
            ]
        );

        $categories = collect([
            ['name' => 'Pempek', 'description' => 'Menu pempek khas Palembang dengan cuko segar.'],
            ['name' => 'Frozen', 'description' => 'Produk beku siap goreng untuk stok di rumah.'],
            ['name' => 'Snack/Minuman', 'description' => 'Pelengkap makan dan minuman ringan.'],
        ])->mapWithKeys(function (array $category) {
            $model = Category::updateOrCreate(
                ['slug' => Str::slug($category['name'])],
                [
                    'name' => $category['name'],
                    'description' => $category['description'],
                    'is_active' => true,
                ]
            );

            return [$model->name => $model];
        });

        $products = [
            ['Pempek Kapal Selam', 'Pempek besar isi telur, gurih, dan cocok untuk porsi kenyang.', 18000, 30, 'Pempek'],
            ['Pempek Campur', 'Paket isi lenjer, telur kecil, kulit, dan adaan.', 22000, 25, 'Pempek'],
            ['Pempek Telur', 'Pempek kecil isi telur dengan tekstur lembut.', 7000, 40, 'Pempek'],
            ['Pempek Lenjer', 'Pempek lenjer ikan tenggiri, nikmat digoreng garing.', 7000, 45, 'Pempek'],
            ['Pempek Kulit', 'Pempek kulit renyah di luar dan gurih di dalam.', 6500, 35, 'Pempek'],
            ['Pempek Adaan', 'Pempek bulat dengan aroma bawang yang khas.', 6500, 35, 'Pempek'],
            ['Pempek Crispy', 'Pempek goreng krispi untuk camilan praktis.', 12000, 25, 'Pempek'],
            ['Otak-otak Panggang', 'Otak-otak panggang harum daun, disajikan dengan sambal kacang.', 10000, 25, 'Pempek'],
            ['Otak-otak Goreng', 'Otak-otak goreng gurih untuk teman makan pempek.', 10000, 25, 'Pempek'],
            ['Lenggang', 'Pempek telur dadar khas Palembang dengan cuko.', 18000, 20, 'Pempek'],
            ['Tekwan', 'Sup ikan ringan dengan kuah segar dan bengkuang.', 17000, 20, 'Pempek'],
            ['Cireng Salju', 'Cireng renyah dengan bumbu rujak pedas manis.', 12000, 30, 'Snack/Minuman'],
            ['Frozen Pempek', 'Paket pempek beku isi 10 pcs, cocok untuk oleh-oleh.', 55000, 18, 'Frozen'],
        ];

        foreach ($products as [$name, $description, $price, $stock, $categoryName]) {
            Product::updateOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'category_id' => $categories[$categoryName]->id,
                    'name' => $name,
                    'description' => $description,
                    'price' => $price,
                    'stock' => $stock,
                    'is_active' => true,
                ]
            );
        }
    }
}
