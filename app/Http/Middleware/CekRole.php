<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CekRole
{
    public function handle(Request $request, Closure $next, $role): Response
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

        if (session('role') != $role) {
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

        return $next($request);
    }
}