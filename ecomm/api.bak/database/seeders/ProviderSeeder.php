<?php

namespace Database\Seeders;

use App\Models\File;
use App\Models\Provider;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProviderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        include 'database/seeders/data/providers.php';

        $map_fn = function ($v, $k) {
            $logo_client_original_name = Str::snake(strtolower($v['name']) . ' ' . 'logo.png', '_');

            $file = File::where('client_original_name', '=', $logo_client_original_name)->firstOrFail();

            return Provider::factory()
                ->active()
                ->hasAttached($file)
                ->create([
                    'name' => $v['name'],
                    'description' => $v['description'],
                    'slug' => Str::slug(strtolower($v['name']), '-'),
                ]);
        };

        $providers = collect($providers)->map($map_fn);
    }
}
