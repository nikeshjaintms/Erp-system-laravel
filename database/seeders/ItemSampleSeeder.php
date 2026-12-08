<?php

namespace Database\Seeders;

use App\Models\Item;
use Illuminate\Database\Seeder;

class ItemSampleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        for ($i = 1; $i <= 15; $i++) {
            Item::firstOrCreate(
                ['item_code' => 'SKU-'.str_pad((string) $i, 4, '0', STR_PAD_LEFT)],
                [
                    'name' => 'Industrial Component Type-'.$i,
                    'unit' => 'PCS',
                    'current_stock' => rand(15, 250),
                    'reorder_level' => 10,
                    'cost_price' => rand(50, 500),
                    'unit_price' => rand(60, 650),
                    'is_active' => true,
                ]
            );
        }
    }
}
