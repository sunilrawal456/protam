<?php

use Illuminate\Foundation\Application;
use Modules\Admin\Http\Middleware\AdminAuthAccess;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
   
   ->withMiddleware(function (Middleware $middleware) {
    $middleware->prependToGroup('adminAuth', [
        \Modules\Admin\Http\Middleware\AdminAuthAccess::class,
    ]);

    $middleware->prependToGroup('customerAuth', [
        \App\Http\Middleware\CustomerAuthAccess::class

    ]);

   
})

    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
