<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureStudentSession
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->session()->has('student_internship_id')) {
            return redirect()->route('student.login');
        }

        return $next($request);
    }
}
