<?php

namespace Database\Seeders;

use App\Models\Item;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Item::query()->firstOrCreate(
            ['sku' => 'BRG-001'],
            ['name' => 'Kertas A4', 'unit' => 'rim', 'stock' => 25, 'minimum_stock' => 10]
        );

        Item::query()->firstOrCreate(
            ['sku' => 'BRG-002'],
            ['name' => 'Tinta Printer Hitam', 'unit' => 'botol', 'stock' => 8, 'minimum_stock' => 5]
        );
    }
}
