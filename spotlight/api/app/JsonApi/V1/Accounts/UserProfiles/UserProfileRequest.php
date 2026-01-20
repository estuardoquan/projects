<?php

namespace App\JsonApi\V1\Accounts\UserProfiles;

use Illuminate\Validation\Rule;
use LaravelJsonApi\Laravel\Http\Requests\ResourceRequest;
use LaravelJsonApi\Validation\Rule as JsonApiRule;

class UserProfileRequest extends ResourceRequest
{

    /**
     * Get the validation rules for the resource.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'firstname' => [
                'string',
            ],
            'lastname' => [
                'string',
            ],
            'location' => [
                'array',
            ],
            'location.address' => [
                'string',
            ],
            'location.lat' => [
                'decimal:0,10',
            ],
            'location.long' => [
                'decimal:0,10',
            ],
            'phone' => [
                'array',
            ],
            'phone.area_code' => [
                'numeric'
            ],
            'phone.number' => [
                'numeric'
            ]
        ];
    }
}
