<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Department;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;


class CategorySeeder extends Seeder
{
    public function map_fn(): \Closure
    {
        return function ($v, $k) {
            $data = collect($v)->map(fn($u) => [
                'name' => $u['name'],
                'description' => $u['description'],
                'slug' => Str::slug(strtolower($k . '-' . $u['name'])),
            ]);

            return Category::factory()
                ->active()
                ->for(Department::where('slug', $k)->firstOrFail())
                ->count($data->count())
                ->state(new Sequence(...$data->toArray()))
                ->create();
        };
    }

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        include 'database/seeders/data/categories.php';

        collect($categories)->each($this->map_fn());
    }
}
