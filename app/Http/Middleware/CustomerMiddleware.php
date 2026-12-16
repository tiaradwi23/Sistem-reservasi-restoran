<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CustomerMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->guest(route('login'));
        }

        if ($user->isAdmin()) {
            $message = $request->is('status-reservasi')
                ? 'Anda masuk sebagai admin. Gunakan Kelola Reservasi untuk melihat status reservasi pelanggan.'
                : 'Anda masuk sebagai admin. Reservasi pelanggan dilakukan melalui akun pelanggan.';

            return redirect()->route('admin.dashboard')->with('success', $message);
        }

        if (! $user->isCustomer()) {
            abort(403, 'Halaman ini hanya untuk pelanggan Restoran Cipta Nuansa.');
        }

        return $next($request);
    }
}
