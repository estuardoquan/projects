<?php

namespace App\JsonApi\V1\Accounts;

use App\Models\Scopes\BelongsToAuthScope;
use App\Models\Scopes\IsAuthScope;
use App\Models\User;
use App\Models\UserProfile;
use App\Observers\AccountsUserObserver;
use LaravelJsonApi\Core\Server\Server as BaseServer;

class Server extends BaseServer
{

    /**
     * The base URI namespace for this server.
     *
     * @var string
     */
    protected string $baseUri = '/api/v1/accounts';

    /**
     * Bootstrap the server when it is handling an HTTP request.
     *
     * @return void
     */
    public function serving(): void
    {
        User::addGlobalScope(new IsAuthScope());
        User::observe(AccountsUserObserver::class);

        UserProfile::addGlobalScope(new BelongsToAuthScope());
    }

    /**
     * Get the server's list of schemas.
     *
     * @return array
     */
    protected function allSchemas(): array
    {
        return [
            Users\UserSchema::class,
            UserProfiles\UserProfileSchema::class,
        ];
    }
}
