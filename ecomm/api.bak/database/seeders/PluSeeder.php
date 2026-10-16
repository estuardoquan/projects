<?php

namespace Database\Seeders;

use App\Models\Plu;
use Illuminate\Database\Seeder;

class PluSeeder extends Seeder
{
    public function map_fn(): \Closure
    {
        return fn($v, $k) => Plu::factory()
            ->create([
                'price' => $v['price'],
                'slug' => $v['slug'],
                'sku' => $v['sku'],
                'stock' => 20,
            ]);
    }
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        include 'database/seeders/data/plus.php';

        collect($plus)->each($this->map_fn());
    }
}
