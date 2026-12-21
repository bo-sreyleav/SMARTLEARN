<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsTeacher
{
    public function handle(Request $request, Closure $next): Response
    {
        // Check whether the logged-in user is a teacher
        if ($request->user()->role !== 'teacher') {
            abort(403, 'Access denied. Teachers only.');
        }

        // Allow teachers to continue
        return $next($request);
    }
}
