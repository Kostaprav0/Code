<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IsAdmin
{
    public function handle(Request $request, Closure $next)
    {
        if (! Auth::check()) {
            return redirect()->route('login')->with('error', 'Пожалуйста, войдите в систему.');
        }

        if (! Auth::user()->isAdmin()) {
            abort(403, 'Доступ запрещён. Требуется роль администратора.');
        }

        return $next($request);
    }
}
