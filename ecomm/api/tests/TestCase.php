<?php

namespace Tests;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use LaravelJsonApi\Testing\MakesJsonApiRequests;
use Tests\Traits\HasJsonApiData;
use Tests\Traits\HasJsonApiStructure;

abstract class TestCase extends BaseTestCase
{
    use HasJsonApiData,
        HasJsonApiStructure,
        MakesJsonApiRequests;

    protected Role $admin_role;

    protected User $admin;

    // protected Collection $permissions;

    public function setUp(): void
    {
        parent::setUp();

        $this->admin_role = Role::factory()
            ->create([
                'name' => 'admin',
                'guard_name' => 'api',
            ]);

        $this->admin = User::factory()
            ->hasAttached($this->admin_role)
            ->create();

        // $this->permissions = Permission::factory()
        //     ->count(2)
        //     ->create();
    }

    public static function __callStatic($name, $arg)
    {
        if (preg_match('/^jsonApiStructure/', $name, $m)) {
            $index = false;
            $relation = 0;

            $n = strtolower(preg_replace(
                '/(?<!^)[A-Z]/',
                ',$0',
                str_replace($m, '', $name)
            ));

            foreach (explode(',', $n) as $v) {
                switch ($v) {
                    case 'index':
                        $index = true;
                        break;

                    default:
                        $t = 'JSON_API_STRUCT_' . strtoupper($v);
                        if (defined("static::{$t}")) {
                            $relation = static::{$t};
                        }
                        break;
                }
            }

            return static::jsonApiStructureBin($index, $relation);
        }
    }
}
