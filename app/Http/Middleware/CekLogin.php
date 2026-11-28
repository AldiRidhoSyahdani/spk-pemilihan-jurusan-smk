<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CekLogin
{
    public function handle(Request $request, Closure $next): Response
    {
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

        return $next($request);
    }
}