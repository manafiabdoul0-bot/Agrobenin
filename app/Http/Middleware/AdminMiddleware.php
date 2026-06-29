<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        if (!Auth::user()->isAdmin()) {
            abort(403, 'Accès non autorisé. Vous devez être administrateur.');
        }

        // Log de l'action
        if (auth()->check()) {
            \App\Models\Log::create([
                'user_id' => auth()->id(),
                'action' => $request->route()->getName() ?? 'unknown',
                'description' => "Accès à la page: " . $request->path(),
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'data' => json_encode([
                    'method' => $request->method(),
                    'url' => $request->fullUrl(),
                ]),
            ]);
        }

        return $next($request);
    }
}