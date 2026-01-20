<?php

use LaravelJsonApi\Laravel\Facades\JsonApiRoute;
use LaravelJsonApi\Laravel\Http\Controllers\JsonApiController;
use LaravelJsonApi\Laravel\Routing\Relationships;
use LaravelJsonApi\Laravel\Routing\ResourceRegistrar;

JsonApiRoute::server('v1.admins')
    ->prefix('v1/admins')
    ->middleware('auth:api')
    ->resources(function (ResourceRegistrar $server): void {
        $server->resource('categories', JsonApiController::class)
            ->relationships(function (Relationships $relationship): void {
                $relationship->hasMany('products');
                $relationship->hasOne('department');
            });

        $server->resource('departments', JsonApiController::class)
            ->relationships(function (Relationships $relationship): void {
                $relationship->hasMany('categories');
                $relationship->hasMany('products')->readOnly();
            });

        $server->resource('orders', JsonApiController::class)->except('update')
            ->relationships(function (Relationships $relationship) {
                $relationship->hasOne('user');
                $relationship->hasMany('order-details')->readOnly();
                $relationship->hasMany('addresses');
            });

        $server->resource('order-details', JsonApiController::class)
            ->relationships(function (Relationships $relationship) {
                $relationship->hasOne('order')->readOnly();
                $relationship->hasOne('product')->readOnly();
                $relationship->hasMany('plus')->readOnly();
            });

        $server->resource('plus', JsonApiController::class)
            ->relationships(function (Relationships $relationship) {
                $relationship->hasMany('products')->except('update');
                $relationship->hasMany('product-variants')->except('update');
                $relationship->hasMany('order-details')->readOnly();
            });

        $server->resource('products', JsonApiController::class)
            ->relationships(function (Relationships $relationship) {
                $relationship->hasOne('category');
                $relationship->hasMany('plus');
                $relationship->hasMany('variants')->readOnly();
            });

        $server->resource('product-variants', JsonApiController::class)->relationships(function (Relationships $relationship): void {
            $relationship->hasOne('product')->readOnly();
            $relationship->hasMany('plus');
        });

        $server->resource('roles', JsonApiController::class);

        $server->resource('users', JsonApiController::class)->readOnly()
            ->relationships(function (Relationships $relationship): void {
                $relationship->hasMany('orders')->readOnly();
                $relationship->hasMany('addresses')->readOnly();
            });
    });
