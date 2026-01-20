<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DepartmentSeeder extends Seeder
{
    public function map_fn(): \Closure
    {
        return fn($v, $k) => Department::factory()
            ->active()
            ->create([
                'name' => $v['name'],
                'description' => $v['description'],
                'slug' => Str::slug(strtolower($v['name'])),
            ]);
    }

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        include 'database/seeders/data/departments.php';

        $departments = collect($departments)->map($this->map_fn());
    }
}
