<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

use Illuminate\Support\Facades\Auth;

class AdminAuth
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    

    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        if ($user->status !== 'active') {
            Auth::logout();

            return redirect()->route('login')
                ->with('error', 'Your account is inactive.');
        }

        if ($user->must_change_password) {
            return redirect()->route('password.change');
        }

        if (in_array($user->role, [
            'admin',
            'super_admin',
            'manager',
            'salesperson',
        ], true)) {
            return $next($request);
        }

        return redirect('/')
            ->with('error', 'You do not have admin access.');
    }

    
}
