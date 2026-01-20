<?php

use App\Http\Controllers\Auth\AuthenticatedApiController;
use App\Http\Controllers\Uploads\PublicUploadController;
use Illuminate\Http\Request;
use Illuminate\Routing\Router;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::name('api.')->group(function (Router $router): void {
    $router->name('check')
        ->post('/check', function (Request $request) {
            if ($check = Auth::guard('api')->check()) {
                $auth = [
                    'check' => $check,
                    'id' => $request->user()->id,
                ];
            }
            return response()->json([
                'response' => 'success',
                'auth' => $auth ?? null,
            ]);
        });

    $router->name('logout')
        ->middleware('auth:api')
        ->post('/logout', [
            AuthenticatedApiController::class,
            'destroy'
        ]);

    $router->group([
        'prefix' => 'upload',
        'as' => 'upload.'
    ], function (Router $router): void {
        $router->name('file')
            ->post('file', [
                PublicUploadController::class,
                'store'
            ]);
    });
});
