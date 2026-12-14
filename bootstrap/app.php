<?php

use App\Http\Middleware\CheckAuthorized;
use App\Http\Middleware\SecurityHeaders;
use App\Http\Resources\ApiResponse;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->append(SecurityHeaders::class);

        $middleware->alias([
            'authorized' => CheckAuthorized::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->dontFlash([
            'current_password',
            'password',
            'password_confirmation',
        ]);

        $exceptions->render(function (AuthenticationException $e, $request) {
            if ($request->wantsJson()) {
                return ApiResponse::unauthorized('Sessão expirada. Faça login novamente.');
            }

            return redirect()->guest(route('login'));
        });

        $exceptions->render(function (ValidationException $e, $request) {
            if ($request->wantsJson()) {
                return ApiResponse::validationError($e->errors());
            }
        });

        $exceptions->render(function (ModelNotFoundException $e, $request) {
            if ($request->wantsJson()) {
                return ApiResponse::notFound('Recurso não encontrado');
            }
        });

        $exceptions->render(function (NotFoundHttpException $e, $request) {
            if ($request->wantsJson()) {
                return ApiResponse::notFound('Rota não encontrada');
            }
        });

        $exceptions->render(function (AuthorizationException $e, $request) {
            if ($request->wantsJson()) {
                return ApiResponse::forbidden($e->getMessage() ?: 'Acesso negado');
            }
        });
    })->create();
