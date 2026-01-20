<?php

use LaravelJsonApi\Laravel\Facades\JsonApiRoute;
use LaravelJsonApi\Laravel\Http\Controllers\JsonApiController;
use LaravelJsonApi\Laravel\Routing\Relationships;
use LaravelJsonApi\Laravel\Routing\ResourceRegistrar;

JsonApiRoute::server('v1.accounts')
    ->prefix('v1/accounts')
    ->resources(function (ResourceRegistrar $server): void {
        $server->resource('users', JsonApiController::class)
            ->only('store')
            ->middleware('guest')
            ->relationships(function (Relationships $relationship): void {
                $relationship->hasOne('profile')->readOnly();
            });

        $server->resource('users', JsonApiController::class)
            ->only('index', 'show', 'update', 'delete')
            ->middleware('auth:api')
            ->relationships(function (Relationships $relationship): void {
                $relationship->hasOne('profile')->readOnly();
            });

        $server->resource('user-profiles', JsonApiController::class)
            ->only('index', 'show', 'update')
            ->middleware('auth:api')
            ->relationships(function (Relationships $relationship) {
                $relationship->hasOne('user')->readOnly();
            });
    });
