<?php

use App\Ecomiq\ApiError;
use App\Shop\Shop;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->preventRequestForgery(except: ['orders/*/payment-return']);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(fn (ApiError $error) => response()->view('message', [
            'layout' => Shop::fallbackLayout(),
            'heading' => 'Algo salió mal',
            'message' => 'No pudimos cargar la tienda. Inténtalo de nuevo en unos segundos.',
        ], 502));
    })->create();
