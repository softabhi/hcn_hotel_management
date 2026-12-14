<?php

namespace App\Http\Middleware;

use App\Models\Booking;
use App\Models\GuestDocument;
use App\Models\Property;
use App\Models\User;
use App\Models\UserAuthToken;
use App\Services\AuditService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsurePropertyScope
{
    public function __construct(private readonly AuditService $audit) {}

    public function handle(Request $request, Closure $next, ?string $permission = null): Response
    {
        $user = $request->user();

        if (! $user && $bearer = $request->bearerToken()) {
            $hash = hash('sha256', $bearer);
            $user = User::query()->where('api_token_hash', $hash)->where('is_active', true)->first();

            if (! $user) {
                $tokenRecord = UserAuthToken::query()
                    ->with('user')
                    ->where('token_hash', $hash)
                    ->where(fn ($q) => $q->whereNull('expires_at')->orWhere('expires_at', '>', now()))
                    ->first();

                if ($tokenRecord?->user?->is_active) {
                    $user = $tokenRecord->user;
                }
            }

            if ($user) {
                Auth::setUser($user);
            }
        }

        if (! $user || ! $user->is_active) {
            return $request->expectsJson()
                ? response()->json(['success' => false, 'message' => 'Unauthenticated.'], 401)
                : redirect()->route('login');
        }

        if ($user->isGuestAccount()) {
            return $request->expectsJson()
                ? response()->json(['success' => false, 'message' => 'Staff authorization required.'], 403)
                : redirect()->route('guest.portal');
        }

        $targetPropertyId = $this->extractTargetPropertyId($request);

        if ($targetPropertyId !== null && ! $user->canAccessProperty($targetPropertyId)) {
            $this->audit->recordBlockedAccess($user, $targetPropertyId, $request->path());

            return $request->expectsJson()
                ? response()->json(['success' => false, 'message' => 'Cross-property access is forbidden.'], 403)
                : abort(403, 'You are not authorized to access this property.');
        }

        if ($permission !== null) {
            $scopeCheckId = $targetPropertyId ?? $user->current_property_id;
            if (! $user->hasPermission($permission, $scopeCheckId ? (int) $scopeCheckId : null)) {
                $this->audit->record('security.permission_denied', $user, $user->organization_id, $scopeCheckId ? (int) $scopeCheckId : null, null, null, [
                    'permission' => $permission,
                    'path' => $request->path(),
                ]);

                return $request->expectsJson()
                    ? response()->json(['success' => false, 'message' => "Forbidden: missing permission {$permission}."], 403)
                    : abort(403, "Missing permission: {$permission}");
            }
        }

        return $next($request);
    }

    private function extractTargetPropertyId(Request $request): ?int
    {
        $routeProperty = $request->route('property');
        if ($routeProperty instanceof Property) {
            return (int) $routeProperty->id;
        }
        if (is_numeric($routeProperty)) {
            return (int) $routeProperty;
        }

        $routeBooking = $request->route('booking');
        if ($routeBooking instanceof Booking) {
            return (int) $routeBooking->property_id;
        }
        if (is_numeric($routeBooking)) {
            return Booking::query()->whereKey((int) $routeBooking)->value('property_id');
        }

        $routeDoc = $request->route('guestDocument');
        if ($routeDoc instanceof GuestDocument) {
            return (int) $routeDoc->property_id;
        }
        if (is_numeric($routeDoc)) {
            return GuestDocument::query()->whereKey((int) $routeDoc)->value('property_id');
        }

        if ($request->filled('property_id')) {
            return (int) $request->input('property_id');
        }

        return null;
    }
}
