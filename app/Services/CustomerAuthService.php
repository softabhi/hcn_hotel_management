<?php

namespace App\Services;

use App\Mail\PasswordResetOtpMail;
use App\Mail\VerifyGuestAccountMail;
use App\Mail\WelcomeConfirmedAccountMail;
use App\Models\Booking;
use App\Models\Guest;
use App\Models\Organization;
use App\Models\Property;
use App\Models\User;
use App\Models\UserAuthToken;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use InvalidArgumentException;

class CustomerAuthService
{
    public function __construct(
        private readonly GuestCrmService $crm,
        private readonly AuditService $audit,
    ) {}

    public function registerGuest(array $data): array
    {
        $normalizedEmail = $this->crm->normalizeEmail((string) $data['email']);
        $normalizedPhone = $this->crm->normalizePhone((string) $data['phone'], (string) ($data['country_code'] ?? '+91'));

        if (! $normalizedEmail) {
            throw ValidationException::withMessages(['email' => 'A valid email address is required.']);
        }

        if (User::query()->whereRaw('LOWER(email) = ?', [$normalizedEmail])->exists()) {
            throw ValidationException::withMessages(['email' => 'An account with this email already exists. Please sign in or reset your password.']);
        }

        if ($this->findUserByPhone($normalizedPhone)) {
            throw ValidationException::withMessages(['phone' => 'An account with this phone number is already registered. Please sign in instead.']);
        }

        $user = DB::transaction(function () use ($data, $normalizedEmail, $normalizedPhone): User {
            $orgId = Organization::query()->value('id');
            $defaultPropertyId = Property::query()->active()->value('id') ?? Property::query()->value('id');

            $guest = $this->crm->upsertGuest((int) $orgId, (int) $defaultPropertyId, [
                'full_name' => trim((string) $data['name']),
                'email' => $normalizedEmail,
                'phone' => trim((string) $data['phone']),
                'country_code' => (string) ($data['country_code'] ?? '+91'),
                'state' => $data['state'] ?? 'West Bengal',
                'city' => $data['city'] ?? null,
                'whatsapp_consent' => (bool) ($data['whatsapp_consent'] ?? true),
                'email_consent' => true,
                'consent_source' => $data['source'] ?? 'guest_registration',
            ]);

            return User::query()->create([
                'organization_id' => $orgId,
                'account_type' => 'guest',
                'guest_id' => $guest->id,
                'name' => trim((string) $data['name']),
                'email' => $normalizedEmail,
                'phone' => trim((string) $data['phone']),
                'normalized_phone' => $normalizedPhone,
                'password' => (string) $data['password'],
                'email_verified_at' => null,
                'is_super_admin' => false,
                'is_active' => true,
            ]);
        });

        $this->sendVerificationOtp($user);

        $this->audit->record('guest.registered', $user, $user->organization_id, null, $user, null, [
            'email' => $user->email,
            'phone' => $user->normalized_phone,
        ]);

        return [
            'user' => $user->fresh('guest'),
            'requires_email_verification' => true,
        ];
    }

    public function sendVerificationOtp(User $user): string
    {
        $otp = str_pad((string) random_int(100000, 999999), 6, '0', STR_PAD_LEFT);

        $user->forceFill([
            'email_verification_code_hash' => hash('sha256', $otp),
            'email_verification_sent_at' => now(),
            'email_verification_expires_at' => now()->addMinutes(30),
        ])->save();

        $verificationUrl = URL::temporarySignedRoute(
            'verification.verify.link',
            now()->addMinutes(30),
            ['id' => $user->id, 'hash' => sha1($user->email)]
        );

        Mail::to($user->email)->send(new VerifyGuestAccountMail($user, $otp, $verificationUrl));

        return $otp;
    }

    public function verifyEmailWithOtp(string $email, string $otp, ?string $deviceName = null): array
    {
        $normalizedEmail = $this->crm->normalizeEmail($email);
        $user = $normalizedEmail
            ? User::query()->whereRaw('LOWER(email) = ?', [$normalizedEmail])->first()
            : null;

        if (! $user) {
            throw ValidationException::withMessages(['email' => 'No account found with that email address.']);
        }

        if ($user->hasVerifiedEmailAccount()) {
            $guest = $this->ensureGuestProfileForUser($user);
            $token = $deviceName ? $this->issueToken($user, $deviceName) : null;

            return ['user' => $user->fresh('guest'), 'guest' => $guest, 'token' => $token];
        }

        $cleanOtp = preg_replace('/\D+/', '', $otp);
        if (strlen($cleanOtp) !== 6
            || ! $user->email_verification_code_hash
            || ! $user->email_verification_expires_at
            || $user->email_verification_expires_at->isPast()
            || ! hash_equals($user->email_verification_code_hash, hash('sha256', $cleanOtp))) {
            throw ValidationException::withMessages([
                'otp' => 'Invalid or expired 6-digit verification code. Please request a fresh code.',
            ]);
        }

        $user->forceFill([
            'email_verified_at' => now(),
            'email_verification_code_hash' => null,
            'email_verification_expires_at' => null,
        ])->save();

        $guest = $this->ensureGuestProfileForUser($user);

        try {
            Mail::to($user->email)->send(new WelcomeConfirmedAccountMail($user, url('/account')));
        } catch (\Throwable) {
        }

        $this->audit->record('guest.email_verified', $user, $user->organization_id, null, $user);

        $token = $deviceName ? $this->issueToken($user, $deviceName) : null;

        return [
            'user' => $user->fresh('guest'),
            'guest' => $guest,
            'token' => $token,
        ];
    }

    public function verifyEmailViaSignedLink(User $user, string $hash): bool
    {
        if (! hash_equals(sha1((string) $user->email), $hash)) {
            return false;
        }

        $wasVerified = $user->hasVerifiedEmailAccount();

        $user->forceFill([
            'email_verified_at' => $user->email_verified_at ?? now(),
            'email_verification_code_hash' => null,
            'email_verification_expires_at' => null,
        ])->save();

        $this->ensureGuestProfileForUser($user);

        if (! $wasVerified) {
            try {
                Mail::to($user->email)->send(new WelcomeConfirmedAccountMail($user, url('/account')));
            } catch (\Throwable) {
            }
            $this->audit->record('guest.email_verified_link', $user, $user->organization_id, null, $user);
        }

        return true;
    }

    public function attemptLogin(string $identifier, string $password, ?string $deviceName = null): array
    {
        $user = $this->findUserByIdentifier($identifier);

        if (! $user || ! $user->is_active || ! Hash::check($password, $user->password)) {
            throw ValidationException::withMessages([
                'identifier' => 'Invalid email/phone or password.',
            ]);
        }

        if ($user->isGuestAccount() && ! $user->hasVerifiedEmailAccount()) {
            if (! $user->email_verification_expires_at || $user->email_verification_expires_at->isPast()) {
                $this->sendVerificationOtp($user);
            }

            return [
                'authenticated' => false,
                'requires_email_verification' => true,
                'email' => $user->email,
                'user' => $user,
                'token' => null,
            ];
        }

        if ($user->isGuestAccount()) {
            $this->ensureGuestProfileForUser($user);
        }

        $user->forceFill(['last_login_at' => now()])->save();
        $token = $deviceName ? $this->issueToken($user, $deviceName) : null;

        $this->audit->record('auth.login', $user, $user->organization_id, $user->current_property_id);

        return [
            'authenticated' => true,
            'requires_email_verification' => false,
            'email' => $user->email,
            'user' => $user->fresh('guest'),
            'token' => $token,
        ];
    }

    public function authenticateWithGoogle(array $googleProfile, ?string $deviceName = null): array
    {
        $email = $this->crm->normalizeEmail((string) ($googleProfile['email'] ?? ''));
        $googleId = trim((string) ($googleProfile['sub'] ?? $googleProfile['google_id'] ?? ''));
        $name = trim((string) ($googleProfile['name'] ?? 'HCN Guest'));
        $avatar = $googleProfile['picture'] ?? $googleProfile['avatar_url'] ?? null;

        if (! $email) {
            throw new InvalidArgumentException('Google account did not share a verified email address.');
        }

        $user = $googleId !== ''
            ? User::query()->where('google_id', $googleId)->first()
            : null;

        if (! $user) {
            $user = User::query()->whereRaw('LOWER(email) = ?', [$email])->first();
        }

        $isNew = false;

        if (! $user) {
            $isNew = true;
            $orgId = Organization::query()->value('id');
            $user = User::query()->create([
                'organization_id' => $orgId,
                'account_type' => 'guest',
                'name' => $name ?: Str::before($email, '@'),
                'email' => $email,
                'google_id' => $googleId ?: null,
                'avatar_url' => $avatar,
                'email_verified_at' => now(),
                'password' => Str::random(32),
                'is_super_admin' => false,
                'is_active' => true,
                'last_login_at' => now(),
            ]);
        } else {
            $user->forceFill([
                'google_id' => $googleId !== '' ? $googleId : $user->google_id,
                'avatar_url' => $avatar ?: $user->avatar_url,
                'email_verified_at' => $user->email_verified_at ?? now(),
                'email_verification_code_hash' => null,
                'last_login_at' => now(),
            ])->save();
        }

        $guest = $user->isGuestAccount() ? $this->ensureGuestProfileForUser($user) : null;
        if ($guest && $avatar && empty($guest->profile_photo_path)) {
            $guest->update(['profile_photo_path' => $avatar]);
        }

        if ($isNew) {
            try {
                Mail::to($user->email)->send(new WelcomeConfirmedAccountMail($user, url('/account')));
            } catch (\Throwable) {
            }
        }

        $this->audit->record('auth.google_login', $user, $user->organization_id, $user->current_property_id, $user, null, [
            'is_new' => $isNew,
        ]);

        $token = $deviceName ? $this->issueToken($user, $deviceName) : null;

        return [
            'user' => $user->fresh('guest'),
            'guest' => $guest,
            'token' => $token,
            'is_new' => $isNew,
        ];
    }

    public function verifyGoogleTokenFromMobile(?string $idToken, ?string $accessToken, ?array $sandboxProfile = null): array
    {
        $googleConfig = app(GoogleOAuthConfigService::class);

        if (! empty($idToken)) {
            $resp = Http::timeout(10)->get('https://oauth2.googleapis.com/tokeninfo', ['id_token' => $idToken]);
            if (! $resp->successful()) {
                throw new InvalidArgumentException('Google ID token verification failed.');
            }
            $data = $resp->json();
            $allowedClientIds = $googleConfig->allowedAudienceClientIds();
            $aud = (string) ($data['aud'] ?? '');
            $azp = (string) ($data['azp'] ?? '');

            if (! empty($allowedClientIds)
                && ! in_array($aud, $allowedClientIds, true)
                && ! in_array($azp, $allowedClientIds, true)) {
                throw new InvalidArgumentException('Google token audience mismatch.');
            }
            if (filter_var($data['email_verified'] ?? true, FILTER_VALIDATE_BOOLEAN) === false) {
                throw new InvalidArgumentException('Your Google email is not verified.');
            }

            return [
                'sub' => (string) ($data['sub'] ?? ''),
                'email' => (string) ($data['email'] ?? ''),
                'name' => (string) ($data['name'] ?? ($data['given_name'] ?? 'Guest')),
                'picture' => $data['picture'] ?? null,
            ];
        }

        if (! empty($accessToken)) {
            $resp = Http::withToken($accessToken)->timeout(10)->get('https://www.googleapis.com/oauth2/v3/userinfo');
            if (! $resp->successful()) {
                throw new InvalidArgumentException('Google access token verification failed.');
            }
            $data = $resp->json();

            return [
                'sub' => (string) ($data['sub'] ?? ''),
                'email' => (string) ($data['email'] ?? ''),
                'name' => (string) ($data['name'] ?? 'Guest'),
                'picture' => $data['picture'] ?? null,
            ];
        }

        if ($sandboxProfile && $googleConfig->isSandboxAvailable()) {
            return [
                'sub' => (string) ($sandboxProfile['sub'] ?? 'google_sbx_'.md5((string) ($sandboxProfile['email'] ?? ''))),
                'email' => (string) ($sandboxProfile['email'] ?? ''),
                'name' => (string) ($sandboxProfile['name'] ?? 'Google Guest'),
                'picture' => $sandboxProfile['picture'] ?? null,
            ];
        }

        throw new InvalidArgumentException('Missing Google authentication credential.');
    }

    public function sendPasswordResetOtp(string $identifier): ?User
    {
        $user = $this->findUserByIdentifier($identifier);
        if (! $user || ! $user->is_active) {
            return null;
        }

        $otp = str_pad((string) random_int(100000, 999999), 6, '0', STR_PAD_LEFT);
        $user->forceFill([
            'password_reset_code_hash' => hash('sha256', $otp),
            'password_reset_expires_at' => now()->addMinutes(30),
        ])->save();

        Mail::to($user->email)->send(new PasswordResetOtpMail($user, $otp, url('/forgot-password?email='.urlencode($user->email))));

        return $user;
    }

    public function resetPasswordWithOtp(string $email, string $otp, string $newPassword): User
    {
        $normalizedEmail = $this->crm->normalizeEmail($email);
        $user = $normalizedEmail
            ? User::query()->whereRaw('LOWER(email) = ?', [$normalizedEmail])->first()
            : null;

        $cleanOtp = preg_replace('/\D+/', '', $otp);

        if (! $user
            || strlen($cleanOtp) !== 6
            || ! $user->password_reset_code_hash
            || ! $user->password_reset_expires_at
            || $user->password_reset_expires_at->isPast()
            || ! hash_equals($user->password_reset_code_hash, hash('sha256', $cleanOtp))) {
            throw ValidationException::withMessages([
                'otp' => 'Invalid or expired password reset code.',
            ]);
        }

        $user->forceFill([
            'password' => $newPassword,
            'password_reset_code_hash' => null,
            'password_reset_expires_at' => null,
        ])->save();

        $user->authTokens()->delete();
        $this->audit->record('auth.password_reset_otp', $user, $user->organization_id, null, $user);

        return $user;
    }

    public function issueToken(User $user, string $deviceName = 'HCN Mobile App'): string
    {
        $plain = 'hcn_'.Str::random(48);

        UserAuthToken::query()->create([
            'user_id' => $user->id,
            'device_name' => Str::limit($deviceName, 115),
            'token_hash' => hash('sha256', $plain),
            'abilities_json' => ['guest:read', 'guest:book', 'guest:pay'],
            'last_used_at' => now(),
            'expires_at' => now()->addDays(60),
        ]);

        return $plain;
    }

    public function findUserByIdentifier(string $identifier): ?User
    {
        $trimmed = trim($identifier);
        if ($trimmed === '') {
            return null;
        }

        if (str_contains($trimmed, '@')) {
            return User::query()->whereRaw('LOWER(email) = ?', [mb_strtolower($trimmed)])->first();
        }

        return $this->findUserByPhone($trimmed);
    }

    public function findUserByPhone(string $rawPhone): ?User
    {
        $digits = preg_replace('/\D+/', '', $rawPhone);
        if (strlen($digits) < 7) {
            return null;
        }

        $normalized = $this->crm->normalizePhone($rawPhone);
        $last10 = strlen($digits) >= 10 ? substr($digits, -10) : $digits;

        return User::query()
            ->where(function (Builder $q) use ($normalized, $last10, $rawPhone): void {
                $q->where('normalized_phone', $normalized)
                    ->orWhere('phone', trim($rawPhone))
                    ->orWhere('normalized_phone', 'like', '%'.$last10)
                    ->orWhere('phone', 'like', '%'.$last10);
            })
            ->first();
    }

    public function ensureGuestProfileForUser(User $user): Guest
    {
        if ($user->guest_id && ($existing = Guest::query()->find($user->guest_id))) {
            return $existing;
        }

        $normalizedEmail = $this->crm->normalizeEmail($user->email);
        $normalizedPhone = $user->normalized_phone
            ?: ($user->phone ? $this->crm->normalizePhone($user->phone) : '+91000'.str_pad((string) $user->id, 7, '0', STR_PAD_LEFT));

        $matchedGuest = Guest::query()
            ->whereNull('merged_into_guest_id')
            ->where(function (Builder $q) use ($normalizedEmail, $normalizedPhone, $user): void {
                if ($normalizedEmail) {
                    $q->where('normalized_email', $normalizedEmail);
                }
                if ($user->phone || $user->normalized_phone) {
                    $q->orWhere('normalized_phone', $normalizedPhone);
                }
            })
            ->first();

        if (! $matchedGuest) {
            $orgId = $user->organization_id ?? Organization::query()->value('id');
            $propId = Property::query()->active()->value('id') ?? Property::query()->value('id');

            $matchedGuest = Guest::query()->create([
                'organization_id' => $orgId,
                'primary_property_id' => $propId,
                'full_name' => $user->name,
                'email' => $normalizedEmail,
                'normalized_email' => $normalizedEmail,
                'country_code' => '+91',
                'phone' => $user->phone ?: $normalizedPhone,
                'normalized_phone' => $normalizedPhone,
                'nationality' => 'Indian',
                'state' => 'West Bengal',
                'country' => 'India',
            ]);
        }

        $user->forceFill([
            'guest_id' => $matchedGuest->id,
            'normalized_phone' => $user->normalized_phone ?: ($user->phone ? $this->crm->normalizePhone($user->phone) : null),
        ])->save();

        return $matchedGuest;
    }

    public function guestIdsForUser(User $user): array
    {
        $ids = [];
        if ($user->guest_id) {
            $ids[] = (int) $user->guest_id;
        }

        $normalizedEmail = $this->crm->normalizeEmail($user->email);
        $last10 = null;
        if ($user->phone || $user->normalized_phone) {
            $digits = preg_replace('/\D+/', '', (string) ($user->normalized_phone ?: $user->phone));
            if (strlen($digits) >= 10) {
                $last10 = substr($digits, -10);
            }
        }

        $matching = Guest::query()
            ->whereNull('merged_into_guest_id')
            ->where(function (Builder $q) use ($normalizedEmail, $last10): void {
                if ($normalizedEmail) {
                    $q->where('normalized_email', $normalizedEmail);
                }
                if ($last10) {
                    $q->orWhere('normalized_phone', 'like', '%'.$last10);
                }
            })
            ->pluck('id')
            ->all();

        return array_values(array_unique(array_merge($ids, $matching)));
    }

    public function bookingsForUserQuery(User $user): Builder
    {
        $guestIds = $this->guestIdsForUser($user);
        if (empty($guestIds)) {
            return Booking::query()->whereRaw('1 = 0');
        }

        return Booking::query()->whereIn('guest_id', $guestIds);
    }
}
