<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifyUserToken
{
    /**
     * Resolve the user from the API token and make it available through $request->user().
     *
     * The token is read from the {token} route segment, a "token" input field,
     * or an "Authorization: Bearer" header, in that order.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->route('token') ?? $request->input('token') ?? $request->bearerToken();

        if (! is_string($token) || $token === '') {
            return response()->json(['message' => 'Token not found'], Response::HTTP_UNAUTHORIZED);
        }

        $user = User::findByApiToken($token);

        if (! $user) {
            return response()->json(['message' => 'Token / User not found'], Response::HTTP_UNAUTHORIZED);
        }

        $request->setUserResolver(fn () => $user);

        return $next($request);
    }
}
