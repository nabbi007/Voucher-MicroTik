<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class UseApiTokenFromCookie
{
    /**
     * Copy bearer token from HTTP-only cookie into Authorization header.
     *
     * @param \Closure(\Illuminate\Http\Request): mixed $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        if (! $request->bearerToken()) {
            $token = $request->cookie('access_token');

            if (! empty($token)) {
                $request->headers->set('Authorization', 'Bearer '.urldecode((string) $token));
            }
        }

        return $next($request);
    }
}
