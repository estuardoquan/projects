<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder  extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $role = Role::factory()->create([
            'name' => 'admin',
            'guard_name' => 'api'
        ]);

        $admin = User::factory()->create([
            'name' => 'AdminUser',
            'email' => 'user@admin.com',
        ]);

        $admin->roles()->attach($role);

        $this->call([
            FileSeeder::class,
            ProviderSeeder::class,
            DepartmentSeeder::class,
            CategorySeeder::class,
            SubcategorySeeder::class,
            PluSeeder::class,
            ProductSeeder::class,
        ]);
    }
}
