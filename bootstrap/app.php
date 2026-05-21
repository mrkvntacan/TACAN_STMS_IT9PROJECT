<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'role' => \App\Http\Middleware\RoleMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (\Illuminate\Database\Eloquent\ModelNotFoundException $e, $request) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Resource not found.'], 404);
            }
            return redirect()->back()->withErrors(['error' => 'The requested resource was not found.']);
        });

        $exceptions->render(function (\Illuminate\Database\QueryException $e, $request) {
            if (str_contains($e->getMessage(), 'FOREIGN KEY constraint')) {
                if ($request->expectsJson()) {
                    return response()->json(['message' => 'Cannot delete: resource is in use.'], 409);
                }
                return redirect()->back()->withErrors(['error' => 'Cannot delete this resource because it is referenced by other records.']);
            }
            if ($request->expectsJson()) {
                return response()->json(['message' => 'A database error occurred.'], 500);
            }
            return redirect()->back()->withErrors(['error' => 'A database error occurred. Please try again.']);
        });
    })->create();
