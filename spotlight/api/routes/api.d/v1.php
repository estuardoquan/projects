<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Uploads\S3UploadController;
use Illuminate\Http\Request;
use Illuminate\Routing\Router;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;


Route::name('api.')
    ->group(function (Router $router): void {

        $router->name('check')
            ->middleware('guest')
            ->get('/check', function (Request $request) {

                $auth = null;

                if ($check = Auth::guard('api')->check()) {
                    $auth = [
                        'check' => $check,
                        'id' => $request->user()->id,
                    ];
                }
                return response()->json([
                    'response' => 'success',
                    'auth' => $auth,
                ]);
            });

        $router->group([
            'middleware' => ['auth:api']
        ], function (Router $router): void {
            $router->name('logout')
                ->post('/logout', [
                    AuthController::class,
                    'logout'
                ]);

            $router->group([
                'prefix' => 'upload',
                'as' => 'upload.'
            ], function (Router $router): void {
                $router->name('file')
                    ->post('file', [
                        S3UploadController::class,
                        's3_store'
                    ]);
            });
        });
    });
