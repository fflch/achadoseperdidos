<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckAuthorized
{
    public function handle(Request $request, Closure $next): Response
    {
        $codpes = (string) $request->user()->codpes;

        $admins = config('senhaunica.admins', []);
        $gerentes = config('senhaunica.gerentes', []);

        $authorized = in_array($codpes, $admins, true) || in_array($codpes, $gerentes, true);

        if (! $authorized) {
            auth()->guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect('/')->with('warning', 'Seu usuário não tem permissão para acessar o sistema.');
        }

        return $next($request);
    }
}
