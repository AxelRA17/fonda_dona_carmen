<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Table;
use App\Models\Category;
use App\Models\Product;
use Spatie\Permission\Models\Role;  // 👈 este es el que faltaba

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Roles
        Role::create(['name' => 'admin']);
        Role::create(['name' => 'cliente']);

        // Admin
        $admin = User::create([
            'name'     => 'Doña Carmen',
            'email'    => 'admin@fondacarmen.com',
            'password' => bcrypt('password'),
        ]);
        $admin->assignRole('admin');

        // Mesas
        foreach ([2, 2, 4, 4, 6, 6, 8] as $i => $capacity) {
            Table::create(['number' => $i + 1, 'capacity' => $capacity]);
        }

        // Categorías y garnachas
        $cat     = Category::create(['name' => 'Garnachas', 'slug' => 'garnachas']);
        $bebidas = Category::create(['name' => 'Bebidas',   'slug' => 'bebidas']);

        foreach ([
            ['name' => 'Tlayuda',            'price' => 45],
            ['name' => 'Quesillo con tasajo', 'price' => 55],
            ['name' => 'Memela',             'price' => 35],
            ['name' => 'Tostada de tinga',   'price' => 30],
            ['name' => 'Gordita de frijoles','price' => 28],
        ] as $product) {
            Product::create([...$product, 'category_id' => $cat->id]);
        }

        foreach ([
            ['name' => 'Agua de jamaica',  'price' => 20],
            ['name' => 'Agua de horchata', 'price' => 20],
        ] as $product) {
            Product::create([...$product, 'category_id' => $bebidas->id]);
        }
    }
}