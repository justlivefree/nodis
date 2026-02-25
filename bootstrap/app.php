<?php

use App\Exceptions\BadRequestException;
use App\Exceptions\ExternalServiceException;
use App\Exceptions\InvalidCredentialsException;
use App\Exceptions\NotFoundException;
use App\Http\Middleware\LogRequestIdMiddleware;
use App\Http\Middleware\LocalizationMiddleware;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->append(LogRequestIdMiddleware::class);
        $middleware->append(LocalizationMiddleware::class);
        $middleware->removeFromGroup('web', [
            StartSession::class,
            ShareErrorsFromSession::class,
            ValidateCsrfToken::class
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->dontReport(
            [
                BadRequestException::class,
                ExternalServiceException::class,
                InvalidCredentialsException::class,
                NotFoundException::class
            ]
        );
    })->create();
