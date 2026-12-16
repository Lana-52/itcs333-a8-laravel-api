<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Item;

class ItemSeeder extends Seeder
{
    public function run(): void
    {
        Item::create([
            'name' => 'Laptop',
            'price' => 250,
            'stock' => 10
        ]);

        Item::create([
            'name' => 'Phone',
            'price' => 150,
            'stock' => 20
        ]);

        Item::create([
            'name' => 'Keyboard',
            'price' => 15,
            'stock' => 30
        ]);

        Item::create([
            'name' => 'Mouse',
            'price' => 8,
            'stock' => 25
        ]);

        Item::create([
            'name' => 'Monitor',
            'price' => 100,
            'stock' => 12
        ]);
    }
}
