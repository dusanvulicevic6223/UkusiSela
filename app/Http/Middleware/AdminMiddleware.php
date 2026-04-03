<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param Closure(Request): (Response) $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!$request->session()->has('user')) {
            return redirect()->route("loginPage")
                ->with("error", "Morate biti prijavljeni da biste pristupili ovoj stranici.");
        }

        $user = $request->session()->get('user');
        if (!$user->is_admin) {
            return redirect()->route("home")
                ->with("error", "Nemate ovlašćenje za pristup admin panelu.");
        }

        return $next($request);
    }
}
