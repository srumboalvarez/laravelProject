<?php

namespace App\Http\Middleware;

use App\RolsEnum;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if(!$user){
            abort(401);
        }

        $allowed = array_map(fn ($r) => RolsEnum::from($r), $roles);

        if(! in_array($user->rol, $allowed, true)){
            abort(403);
        }

        return $next($request);
    }
}
