<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\File;
use App\Models\Plu;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Provider;
use App\Models\Subcategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{

    public function map_fn(Category $category, Provider $provider, Subcategory $subcategory)
    {
        return function ($v, $k) use ($category, $provider, $subcategory) {
            $variants = collect($v['variants'])->flatMap(
                fn($u, $key) => collect($u)->map(
                    fn($value) => [
                        'key' => $key,
                        'value' => $value
                    ]
                )
            );

            $product_slug = Str::slug(strtolower($v['name']));
            $product_snake = str_replace('-', '_', $product_slug);

            $files = File::where('client_original_name', 'LIKE', '%' . $product_snake . '%')
                ->get();

            if ($variants->filter(fn($a) => $a['value'] === '20 Lt')->isNotEmpty()) {
                if (str_contains(strtolower($v['name']), $n = 'atf power')) {
                    $name = Str::snake($n . '_20_lt.png');
                }
                if (str_contains(strtolower($v['name']), $n = 'autogear power')) {
                    $name = Str::snake($n . '_20_lt.png');
                }

                if (str_contains(strtolower($v['name']), $n = 'glacier coolant')) {
                    $name = Str::snake($n . '_20_lt.png');
                }

                if (str_contains(strtolower($v['name']), $n = 'tidal power')) {
                    $name = Str::snake($n . '_20_lt.png');
                }

                if (str_contains(strtolower($v['name']), $n = 'wave power')) {
                    $name = Str::snake($n . '_20_lt.png');
                }

                $file = File::where('client_original_name', $name)->get();
                $files = $files->merge($file);
            }

            if ($variants->filter(fn($a) => $a['value'] === '200 Lt')->isNotEmpty()) {
                $file = File::where('client_original_name', 'nsl_200_lt.png')->get();
                $files = $files->merge($file);
            }

            $plus = Plu::where('slug', 'LIKE', '%' . $product_slug . '%')->get();

            $product = Product::factory()
                ->active()
                ->for($category)
                ->for($provider)
                ->for($subcategory)
                ->hasAttached($plus)
                ->hasAttached($files)
                ->create([
                    'name' => $v['name'],
                    'description' => $v['description'],
                    'slug' => $product_slug,
                ]);

            $variants->each(fn($u) => ProductVariant::factory()
                ->for($product)
                ->hasAttached($plus->firstOrFail(
                    fn($value) => $value->slug === $product_slug . '-' . Str::slug($u['value'])
                ))->create([
                    'key' => $u['key'],
                    'value' => $u['value'],
                ]));

            return $product;
        };
    }

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        include 'database/seeders/data/products.php';

        $category = Category::where(
            'slug',
            $category_slug = 'automotriz-lubricantes'
        )->firstOrFail();

        $provider = Provider::where('slug', 'north-sea-lubricants')
            ->firstOrFail();

        $lubricantes = collect($lubricantes)->each(function ($v, $k) use ($category, $provider) {
            $subcategory = Subcategory::where(
                'slug',
                $category->slug . '-' . $k
            )->firstOrFail();
            collect($v)->each($this->map_fn($category, $provider, $subcategory));
        });
    }
}
