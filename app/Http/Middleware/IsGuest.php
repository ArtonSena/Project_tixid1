<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class IsGuest
{
        /**
         * Handle an incoming request.
         */
        public function handle(Request $request, Closure $next): Response
    {
            // Kalau udah login, lempar balik ke home
            if (Auth::check()) {
                return redirect()->route('home')->with('info', 'Anda sudah login!');
            }else{
            //jika blm login
            return $next($request);
        }
    }
}