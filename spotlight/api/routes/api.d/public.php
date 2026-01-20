<?php

use App\Http\Controllers\Api\V1\Public\PostController;
use LaravelJsonApi\Laravel\Facades\JsonApiRoute;
use LaravelJsonApi\Laravel\Http\Controllers\JsonApiController;
use LaravelJsonApi\Laravel\Routing\Relationships;
use LaravelJsonApi\Laravel\Routing\ResourceRegistrar;


JsonApiRoute::server('v1.public')
    ->prefix('v1/public')
    ->resources(function (ResourceRegistrar $server): void {
        $server->resource('files', JsonApiController::class)
            ->only('index', 'show', 'delete')
            ->middleware('auth:api')
            ->relationships(function (Relationships $relationship): void {
                $relationship->hasOne('user')->readOnly();
            });

        $server->resource('posts', PostController::class)
            ->middleware('auth:api')
            ->relationships(function (Relationships $relationship): void {
                $relationship->hasOne('user')->readOnly();
                $relationship->hasMany('files');
            });

        $server->resource('users', JsonApiController::class)
            ->only('index', 'show')
            ->middleware('auth:api')
            ->relationships(function (Relationships $relationship): void {
                $relationship->hasMany('files')->readOnly();
                $relationship->hasMany('posts')->readOnly();
            });
    });
