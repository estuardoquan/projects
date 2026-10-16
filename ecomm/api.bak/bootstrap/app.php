<?php

use App\Http\Middleware\HandleInertiaRequests;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use LaravelJsonApi\Core\Exceptions\JsonApiException;
use LaravelJsonApi\Exceptions\ExceptionParser;
use Symfony\Component\HttpFoundation\Request;

$proxy_headers = Request::HEADER_X_FORWARDED_FOR
    | Request::HEADER_X_FORWARDED_HOST
    | Request::HEADER_X_FORWARDED_PORT
    | Request::HEADER_X_FORWARDED_PROTO
    | Request::HEADER_X_FORWARDED_AWS_ELB;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: [
            'api' => __DIR__ . '/../routes/api.php',
            'json_api_shop' => __DIR__ . '/../routes/JsonApi/shop.php',
            'json_api_admins' => __DIR__ . '/../routes/JsonApi/admins.php',
        ],
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) use ($proxy_headers) {

        $middleware->web(append: [
            HandleInertiaRequests::class,
        ]);

        $middleware->trustProxies(at: '*', headers: $proxy_headers);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->dontReport(
            JsonApiException::class,
        );
        $exceptions->render(
            ExceptionParser::renderer(),
        );
    })->create();
