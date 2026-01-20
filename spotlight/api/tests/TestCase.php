<?php

namespace Tests;

use App\Models\User;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use LaravelJsonApi\Testing\MakesJsonApiRequests;

abstract class TestCase extends BaseTestCase
{
    use MakesJsonApiRequests;

    protected $jsonapi_data_structure;

    public function setUp(): void
    {
        parent::setUp();

        $this->jsonapi_data_structure = [
            'type',
            'id',
            'attributes' => [],
            'links' => [
                'self',
            ],
        ];
    }
}
