<?php

namespace App\Http\Middleware;

use App\Models\User;
use App\Models\UserAuthToken;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateCustomerToken
{
    public function handle(Request $request, Closure $next, ?string $mode = null): Response
    {
        $user = $request->user();

        if (! $user && ($bearer = $request->bearerToken())) {
            $hash = hash('sha256', $bearer);

            $tokenRecord = UserAuthToken::query()
                ->with('user')
                ->where('token_hash', $hash)
                ->where(fn ($q) => $q->whereNull('expires_at')->orWhere('expires_at', '>', now()))
                ->first();

            if ($tokenRecord && $tokenRecord->user) {
                $user = $tokenRecord->user;
                $tokenRecord->forceFill(['last_used_at' => now()])->save();
                $request->attributes->set('current_auth_token_id', $tokenRecord->id);
            } else {
                $user = User::query()->where('api_token_hash', $hash)->where('is_active', true)->first();
            }

            if ($user) {
                Auth::setUser($user);
            }
        }

        if (! $user || ! $user->is_active) {
            return $request->expectsJson()
                ? response()->json(['success' => false, 'message' => 'Unauthenticated. Please sign in to continue.'], 401)
                : redirect()->route('guest.login');
        }

        if ($mode !== 'allow_unverified' && $user->isGuestAccount() && ! $user->hasVerifiedEmailAccount()) {
            return $request->expectsJson()
                ? response()->json([
                    'success' => false,
                    'requires_email_verification' => true,
                    'email' => $user->email,
                    'message' => 'Please verify your email address to confirm your account.',
                ], 403)
                : redirect()->route('verification.notice');
        }

        return $next($request);
    }
}
