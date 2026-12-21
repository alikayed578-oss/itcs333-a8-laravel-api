<?php

namespace Database\Seeders;

use App\Models\Item;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    public function run(): void
    {
        Item::create(['name' => 'Pen', 'price' => 0.5, 'stock' => 100]);
        Item::create(['name' => 'Notebook', 'price' => 1.2, 'stock' => 50]);
        Item::create(['name' => 'Bag', 'price' => 8, 'stock' => 20]);
        Item::create(['name' => 'Ruler', 'price' => 0.3, 'stock' => 70]);
        Item::create(['name' => 'Calculator', 'price' => 6.5, 'stock' => 15]);
    }
}
