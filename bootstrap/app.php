<?php

use App\Http\Resources\ErrorResource;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(function (Request $request, Throwable $e) {
            return $request->is('api/*') || $request->expectsJson();
        });

        $exceptions->render(function (Throwable $e, Request $request) {
            $status = 500;
            $message = 'Server error';
            $errors = null;

            if ($e instanceof ValidationException) {
                $status = 422;
                $message = 'Validation failed';
                $errors = $e->errors();
            } elseif ($e instanceof ModelNotFoundException) {
                $status = 404;
                $message = 'Resource not found';
            } elseif ($e instanceof AuthorizationException) {
                $status = 403;
                $message = 'This action is unauthorized.';
            } elseif ($e instanceof NotFoundHttpException || $e instanceof HttpExceptionInterface) {
                $status = ($e instanceof HttpExceptionInterface) ? $e->getStatusCode() : 404;
                $message = $status === 404
                    ? (config('app.debug') ? $e->getMessage() : 'Endpoint not found')
                    : ($e->getMessage() ?: (\Symfony\Component\HttpFoundation\Response::$statusTexts[$status] ?? 'HTTP Error'));
            } elseif (config('app.debug')) {
                $message = $e->getMessage() ?: $message;
            }

            $payload = [
                'code' => $status,
                'message' => $message,
                'errors' => $errors,
            ];

            if (config('app.debug')) {
                $payload['debug'] = [
                    'exception' => get_class($e),
                    'file' => $e->getFile(),
                    'line' => $e->getLine(),
                    'trace' => collect($e->getTrace())->map(fn($t) => Arr::only($t, ['file','line','function','class']))->all(),
                ];
            }
            ErrorResource::withoutWrapping();

            return (new ErrorResource($payload))->response()->setStatusCode($status);
        });
    })->create();
