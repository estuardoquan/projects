<?php

namespace Database\Seeders;

use App\Models\File;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FileSeeder extends Seeder
{
    public function map_fn(): \Closure
    {
        return fn($v, $k) => File::factory()
            ->create([
                'client_original_name' => $v['client_original_name'],
                'path' => $v['path'] . $v['client_original_name'],
            ]);
    }

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        include 'database/seeders/data/files.php';

        collect($logos)->each($this->map_fn());
        collect($products)->each($this->map_fn());
    }
}
