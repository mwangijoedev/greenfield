<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\Response;

class EnsureIsStudent
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check() && Gate::allows('view-admin', Auth::user())) {
            return redirect('/admin/courses');
        }

        return $next($request);
    }
}