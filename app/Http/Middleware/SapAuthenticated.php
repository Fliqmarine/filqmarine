<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SapAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Get credentials from environment or config
        $username = config('sap.api_username');
        $password = config('sap.api_password');

        // Check if Authorization header exists
        if (!$request->hasHeader('Authorization')) {
            return $this->unauthorizedResponse();
        }

        // Get the Authorization header
        $authHeader = $request->header('Authorization');

        // Check if it's Basic auth
        if (!str_starts_with($authHeader, 'Basic ')) {
            return $this->unauthorizedResponse();
        }

        // Extract and decode credentials
        $credentials = base64_decode(substr($authHeader, 6));

        if (!$credentials || !str_contains($credentials, ':')) {
            return $this->unauthorizedResponse();
        }

        [$providedUsername, $providedPassword] = explode(':', $credentials, 2);

        // Verify credentials
        if ($providedUsername !== $username || $providedPassword !== $password) {
            return $this->unauthorizedResponse();
        }

        return $next($request);
    }

    /**
     * Return unauthorized response
     */
    private function unauthorizedResponse(): Response
    {
        return response()->json([
            'message' => 'You are not authorized to access this resource!',
        ], 401, [
            'WWW-Authenticate' => 'Basic realm="Restricted Area"'
        ]);
    }
}
