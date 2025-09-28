<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPermission
{
    
   public function handle(Request $request, Closure $next, $permission)
    {
        $user = auth()->user();

        if (!$user || !$user->role || !$user->role->{'can_'.$permission}) {
            return redirect('/dashboard')->withErrors('You do not have permission.');
        }

        return $next($request);
    }
}
