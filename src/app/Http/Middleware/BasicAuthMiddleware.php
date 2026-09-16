<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class BasicAuthMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (config('app.basic_auth_enabled', env('BASIC_AUTH_ENABLED', false))) {
            $username = env('BASIC_AUTH_USER', 'admin');
            $password = env('BASIC_AUTH_PASSWORD', 'secret');

            if ($request->getUser() !== $username || $request->getPassword() !== $password) {
                $headers = ['WWW-Authenticate' => 'Basic realm="Enter credentials"'];
                return response('Unauthorized', 401, $headers);
            }
        }

        return $next($request);
    }
}
