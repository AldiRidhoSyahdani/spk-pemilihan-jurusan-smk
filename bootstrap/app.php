<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function ($middleware) {

    $middleware->alias([
        'login' => \App\Http\Middleware\CekLogin::class,
        'role' => \App\Http\Middleware\CekRole::class,
    ]);

})
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*'),
        );

        $exceptions->render(function (\Symfony\Component\HttpKernel\Exception\HttpException $e, Request $request) {
            if ($e->getStatusCode() === 403) {
                if (!session()->has('role')) {
                    $loginRoute = 'admin.login';
                    if ($request->is('guru*')) {
                        $loginRoute = 'guru.login';
                    } elseif ($request->is('siswa*')) {
                        $loginRoute = 'siswa.login';
                    }

                    return redirect()->route($loginRoute)
                        ->with('swal_title', 'Akses Ditolak!')
                        ->with('swal_error', 'Silakan login terlebih dahulu.');
                }

                $userRole = session('role');
                $dashboardRoute = match ($userRole) {
                    'admin' => 'admin.dashboard',
                    'guru'  => 'guru.dashboard',
                    'siswa' => 'siswa.dashboard',
                    default => 'admin.login',
                };

                return redirect()->route($dashboardRoute)
                    ->with('swal_title', 'Akses Ditolak!')
                    ->with('swal_error', 'Anda tidak memiliki hak akses untuk membuka halaman tersebut.');
            }
        });

        $exceptions->render(function (\Illuminate\Auth\Access\AuthorizationException $e, Request $request) {
            if (!session()->has('role')) {
                $loginRoute = 'admin.login';
                if ($request->is('guru*')) {
                    $loginRoute = 'guru.login';
                } elseif ($request->is('siswa*')) {
                    $loginRoute = 'siswa.login';
                }

                return redirect()->route($loginRoute)
                    ->with('swal_title', 'Akses Ditolak!')
                    ->with('swal_error', 'Silakan login terlebih dahulu.');
            }

            $userRole = session('role');
            $dashboardRoute = match ($userRole) {
                'admin' => 'admin.dashboard',
                'guru'  => 'guru.dashboard',
                'siswa' => 'siswa.dashboard',
                default => 'admin.login',
            };

            return redirect()->route($dashboardRoute)
                ->with('swal_title', 'Akses Ditolak!')
                ->with('swal_error', 'Anda tidak memiliki hak akses untuk membuka halaman tersebut.');
        });
    })->create();
