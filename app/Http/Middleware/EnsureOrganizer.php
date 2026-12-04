<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureOrganizer
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user() || $request->user()->role !== 'organizer') {
            abort(403, 'Akses ditolak. Halaman ini hanya untuk Penyelenggara Acara (Organisasi).');
        }
        if (! $request->user()->is_active) {
            $adminEmail = User::where('role', 'admin')->value('email') ?? 'admin@univents.com';
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors([
                'email' => "Akun Anda sedang dinonaktifkan oleh Administrator. Untuk pengaduan atau pengaktifan kembali, silakan hubungi email admin: {$adminEmail}",
            ]);
        }
        return $next($request);
    }
}
