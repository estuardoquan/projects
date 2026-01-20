<?php

namespace App\JsonApi\V1\Accounts\Users;

use App\Rules\CustomRule;
use Illuminate\Validation\Rule;
use LaravelJsonApi\Laravel\Http\Requests\ResourceRequest;
use LaravelJsonApi\Validation\Rule as JsonApiRule;


class UserRequest extends ResourceRequest
{

    /**
     * Get the validation rules for the resource.
     *
     * @return array
     */
    public function rules(): array
    {
        $unique = collect(['email', 'name'])
            ->mapWithKeys(
                function ($k) {
                    return [
                        $k => Rule::unique('users', $k)
                    ];
                }
            );

        if ($user_account = $this->model()) {
            $unique->each(
                function ($u) use ($user_account) {
                    return $u->ignore($user_account->toBase());
                }
            );
        }

        return [
            'name' => [
                'required',
                'string',
                $unique->get('name'),
                CustomRule::username(),
            ],
            'email' => [
                'email',
                'required',
                $unique->get('email'),
            ],
            'password' => [
                'min:8',
                'string',
                $user_account ? 'filled' : 'required',
                CustomRule::password(),
            ],
            'password_confirmation' => [
                'required_with:password',
                'same:password'
            ]
        ];
    }
}
