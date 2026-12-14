<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\CustomerAuthService;
use App\Services\GuestCrmService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use InvalidArgumentException;

class CustomerAuthApiController extends Controller
{
    public function register(Request $request, CustomerAuthService $auth): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['required', 'string', 'min:10', 'max:25'],
            'state' => ['nullable', 'string', 'max:80'],
            'city' => ['nullable', 'string', 'max:80'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'whatsapp_consent' => ['nullable', 'boolean'],
        ]);

        $validated['source'] = 'flutter_app_registration';
        $result = $auth->registerGuest($validated);

        return response()->json([
            'success' => true,
            'message' => 'Account created! Please verify the 6-digit code sent to your email to confirm your account.',
            'data' => [
                'requires_email_verification' => true,
                'email' => $result['user']->email,
                'user' => $result['user'],
            ],
        ], 201);
    }

    public function verifyEmail(Request $request, CustomerAuthService $auth): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'otp' => ['required', 'digits:6'],
            'device_name' => ['nullable', 'string', 'max:100'],
        ]);

        $result = $auth->verifyEmailWithOtp(
            $validated['email'],
            $validated['otp'],
            $validated['device_name'] ?? 'HCN Flutter App'
        );

        return response()->json([
            'success' => true,
            'message' => 'Email verified! Your HCN Hospitality account is confirmed.',
            'data' => [
                'token' => $result['token'],
                'user' => $this->formatUserPayload($result['user']),
                'guest' => $result['guest'],
            ],
        ]);
    }

    public function resendVerification(Request $request, CustomerAuthService $auth): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
        ]);

        $user = $auth->findUserByIdentifier($validated['email']);
        if (! $user) {
            return response()->json(['success' => false, 'message' => 'No account matched that email address.'], 404);
        }

        if ($user->hasVerifiedEmailAccount()) {
            return response()->json(['success' => true, 'message' => 'This account email is already verified.']);
        }

        $auth->sendVerificationOtp($user);

        return response()->json([
            'success' => true,
            'message' => 'A fresh 6-digit email verification code has been emailed.',
        ]);
    }

    public function login(Request $request, CustomerAuthService $auth): JsonResponse
    {
        $validated = $request->validate([
            'identifier' => ['required', 'string', 'min:4', 'max:150'],
            'password' => ['required', 'string'],
            'device_name' => ['nullable', 'string', 'max:100'],
        ]);

        $result = $auth->attemptLogin(
            $validated['identifier'],
            $validated['password'],
            $validated['device_name'] ?? 'HCN Flutter App'
        );

        if ($result['requires_email_verification']) {
            return response()->json([
                'success' => false,
                'requires_email_verification' => true,
                'message' => 'Please verify your email address before signing in. A 6-digit verification code has been emailed.',
                'data' => [
                    'requires_email_verification' => true,
                    'email' => $result['email'],
                ],
            ], 403);
        }

        return response()->json([
            'success' => true,
            'message' => 'Signed in successfully.',
            'data' => [
                'token' => $result['token'],
                'user' => $this->formatUserPayload($result['user']),
                'guest' => $result['user']->guest,
            ],
        ]);
    }

    public function google(Request $request, CustomerAuthService $auth): JsonResponse
    {
        $validated = $request->validate([
            'id_token' => ['nullable', 'string'],
            'access_token' => ['nullable', 'string'],
            'device_name' => ['nullable', 'string', 'max:100'],
            'sandbox_profile' => ['nullable', 'array'],
            'sandbox_profile.email' => ['required_with:sandbox_profile', 'email'],
            'sandbox_profile.name' => ['nullable', 'string', 'max:120'],
            'sandbox_profile.sub' => ['nullable', 'string', 'max:120'],
        ]);

        try {
            $googleProfile = $auth->verifyGoogleTokenFromMobile(
                $validated['id_token'] ?? null,
                $validated['access_token'] ?? null,
                $validated['sandbox_profile'] ?? null
            );

            $result = $auth->authenticateWithGoogle(
                $googleProfile,
                $validated['device_name'] ?? 'HCN Flutter App (Google)'
            );

            return response()->json([
                'success' => true,
                'message' => 'Signed in with Google successfully.',
                'data' => [
                    'token' => $result['token'],
                    'user' => $this->formatUserPayload($result['user']),
                    'guest' => $result['guest'],
                    'is_new' => $result['is_new'],
                ],
            ]);
        } catch (InvalidArgumentException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    public function googleMobileStart(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'device_name' => ['nullable', 'string', 'max:100'],
        ]);

        $ticket = Str::random(40);
        Cache::put("google_mobile_ticket:{$ticket}", [
            'status' => 'pending',
            'device_name' => $validated['device_name'] ?? 'HCN Flutter App (Google)',
        ], now()->addMinutes(5));

        $authUrl = $request->getSchemeAndHttpHost().'/auth/google/redirect?mobile_ticket='.urlencode($ticket);

        return response()->json([
            'success' => true,
            'message' => 'Google OAuth mobile bridge initialized.',
            'data' => [
                'ticket' => $ticket,
                'auth_url' => $authUrl,
            ],
        ]);
    }

    public function googleMobilePoll(string $ticket): JsonResponse
    {
        $cleanTicket = preg_replace('/[^A-Za-z0-9]/', '', $ticket);
        if ($cleanTicket === '' || $cleanTicket !== $ticket) {
            return response()->json(['success' => false, 'message' => 'Invalid Google sign-in ticket.'], 422);
        }

        $key = "google_mobile_ticket:{$cleanTicket}";
        $payload = Cache::get($key);

        if (! is_array($payload)) {
            return response()->json(['success' => false, 'message' => 'Google sign-in session expired or not found.'], 404);
        }

        if (($payload['status'] ?? 'pending') !== 'completed') {
            return response()->json([
                'success' => true,
                'message' => 'Waiting for Google authorization.',
                'data' => [
                    'status' => 'pending',
                    'completed' => false,
                ],
            ]);
        }

        Cache::forget($key);

        return response()->json([
            'success' => true,
            'message' => 'Signed in with Google successfully.',
            'data' => [
                'status' => 'completed',
                'completed' => true,
                'token' => $payload['token'] ?? null,
                'user' => $payload['user'] ?? null,
                'guest' => $payload['guest'] ?? null,
                'is_new' => (bool) ($payload['is_new'] ?? false),
            ],
        ]);
    }

    public function forgotPassword(Request $request, CustomerAuthService $auth): JsonResponse
    {
        $validated = $request->validate([
            'identifier' => ['required', 'string', 'min:4', 'max:150'],
        ]);

        $user = $auth->sendPasswordResetOtp($validated['identifier']);

        return response()->json([
            'success' => true,
            'message' => 'If a matching account exists, a 6-digit password reset code has been sent via email.',
            'data' => [
                'email' => $user?->email,
            ],
        ]);
    }

    public function resetPassword(Request $request, CustomerAuthService $auth): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'otp' => ['required', 'digits:6'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $auth->resetPasswordWithOtp($validated['email'], $validated['otp'], $validated['password']);

        return response()->json([
            'success' => true,
            'message' => 'Password updated successfully. You may now sign in with your new password.',
        ]);
    }

    public function me(Request $request, CustomerAuthService $auth): JsonResponse
    {
        $user = $request->user()->load('guest');
        $userPayload = $user->toArray();
        $userPayload['avatar_url'] = $user->resolvedAvatarUrl();
        $bookingsQuery = $auth->bookingsForUserQuery($user);

        return response()->json([
            'success' => true,
            'message' => 'Authenticated profile loaded.',
            'data' => [
                'user' => $userPayload,
                'guest' => $user->guest,
                'stats' => [
                    'bookings_count' => (clone $bookingsQuery)->count(),
                    'total_paid' => round((float) (clone $bookingsQuery)->sum('paid_amount'), 2),
                    'balance_due' => round((float) (clone $bookingsQuery)->where('status', '!=', 'cancelled')->where('status', '!=', 'enquiry')->sum('balance_due'), 2),
                ],
            ],
        ]);
    }

    public function updateProfile(Request $request, CustomerAuthService $auth, GuestCrmService $crm): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'min:2', 'max:120'],
            'phone' => ['sometimes', 'required', 'string', 'min:10', 'max:25'],
            'state' => ['sometimes', 'required', 'string', 'max:80'],
            'city' => ['nullable', 'string', 'max:80'],
            'address_line' => ['nullable', 'string', 'max:250'],
            'company_name' => ['nullable', 'string', 'max:150'],
            'company_gstin' => ['nullable', 'string', 'max:25'],
            'nationality' => ['nullable', 'string', 'max:60'],
            'avatar_url' => ['nullable', 'string', 'max:500'],
            'avatar_base64' => ['nullable', 'string'],
            'avatar' => ['nullable', 'image', 'max:4096'],
            'remove_avatar' => ['nullable', 'boolean'],
        ]);

        $user = $request->user();
        $guest = $auth->ensureGuestProfileForUser($user);

        $nextName = $validated['name'] ?? $user->name;
        $nextPhone = $validated['phone'] ?? ($user->phone ?: $guest->phone);
        $nextState = $validated['state'] ?? ($guest->state ?: 'West Bengal');
        $normalizedPhone = $nextPhone ? $crm->normalizePhone((string) $nextPhone) : $user->normalized_phone;

        $avatarPath = $user->avatar_url;
        if (! empty($validated['remove_avatar'])) {
            $avatarPath = null;
        } elseif ($request->hasFile('avatar')) {
            $stored = $request->file('avatar')->store('avatars/users', 'public');
            $avatarPath = '/storage/'.ltrim($stored, '/');
        } elseif (! empty($validated['avatar_base64'])) {
            $rawB64 = (string) $validated['avatar_base64'];
            $ext = 'png';
            if (preg_match('#^data:image/(\w+);base64,#i', $rawB64, $matches)) {
                $ext = strtolower($matches[1]) === 'jpeg' ? 'jpg' : strtolower($matches[1]);
                $rawB64 = substr($rawB64, strpos($rawB64, ',') + 1);
            }
            $decoded = base64_decode($rawB64, true);
            if ($decoded !== false && strlen($decoded) > 0 && strlen($decoded) <= 4 * 1024 * 1024) {
                $filename = 'avatars/users/user_'.$user->id.'_'.Str::random(10).'.'.$ext;
                Storage::disk('public')->put($filename, $decoded);
                $avatarPath = '/storage/'.$filename;
            }
        } elseif (array_key_exists('avatar_url', $validated)) {
            $trimmedUrl = trim((string) ($validated['avatar_url'] ?? ''));
            $avatarPath = $trimmedUrl !== '' ? $trimmedUrl : null;
        }

        $user->update([
            'name' => $nextName,
            'phone' => $nextPhone,
            'normalized_phone' => $normalizedPhone,
            'avatar_url' => $avatarPath,
        ]);

        $guest->update([
            'full_name' => $nextName,
            'profile_photo_path' => $avatarPath,
            'phone' => $nextPhone,
            'normalized_phone' => $normalizedPhone,
            'state' => $nextState,
            'city' => array_key_exists('city', $validated) ? $validated['city'] : $guest->city,
            'address_line' => array_key_exists('address_line', $validated) ? $validated['address_line'] : $guest->address_line,
            'company_name' => array_key_exists('company_name', $validated) ? $validated['company_name'] : $guest->company_name,
            'company_gstin' => array_key_exists('company_gstin', $validated)
                ? (! empty($validated['company_gstin']) ? strtoupper($validated['company_gstin']) : null)
                : $guest->company_gstin,
            'nationality' => $validated['nationality'] ?? $guest->nationality,
        ]);

        $freshUser = $user->fresh('guest');
        $userPayload = $freshUser->toArray();
        $userPayload['avatar_url'] = $freshUser->resolvedAvatarUrl();

        return response()->json([
            'success' => true,
            'message' => 'Profile, avatar & billing details updated.',
            'data' => [
                'user' => $userPayload,
                'guest' => $guest->fresh(),
            ],
        ]);
    }

    public function updatePassword(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $request->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Password updated successfully.',
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $tokenId = $request->attributes->get('current_auth_token_id');
        if ($tokenId) {
            $request->user()->authTokens()->whereKey($tokenId)->delete();
        }

        return response()->json([
            'success' => true,
            'message' => 'Signed out successfully.',
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function formatUserPayload(User $user): array
    {
        $user->loadMissing('guest');
        $payload = $user->toArray();
        $payload['avatar_url'] = $user->resolvedAvatarUrl();

        return $payload;
    }
}
