<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminAuthenticated
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->session()->get('is_admin_authenticated')) {
            return redirect()
                ->route('login')
                ->withErrors([
                    'username' => 'Please log in as admin to continue.',
                ]);
        }

        return $next($request);
    }
}
