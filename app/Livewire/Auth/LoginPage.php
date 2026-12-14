<?php

namespace App\Livewire\Auth;

use App\Services\AuditService;
use App\Services\CustomerAuthService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.public')]
#[Title('Staff & Owner Sign In | HCN Hospitality')]
class LoginPage extends Component
{
    public string $email = '';

    public string $password = '';

    public bool $remember = false;

    public string $mfaCode = '';

    public bool $requiresMfa = false;

    public function authenticate(AuditService $audit, CustomerAuthService $customerAuth): void
    {
        $this->validate([
            'email' => ['required', 'string', 'min:4', 'max:150'],
            'password' => ['required', 'string'],
        ]);

        $throttleKey = strtolower($this->email).'|'.request()->ip();
        if (RateLimiter::tooManyAttempts($throttleKey, 8)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            throw ValidationException::withMessages([
                'email' => "Too many login attempts. Please wait {$seconds} seconds.",
            ]);
        }

        $matchedUser = $customerAuth->findUserByIdentifier($this->email);
        if (! $matchedUser || ! $matchedUser->is_active || ! Hash::check($this->password, $matchedUser->password)) {
            RateLimiter::hit($throttleKey, 60);
            throw ValidationException::withMessages([
                'email' => 'Invalid credentials or inactive account.',
            ]);
        }

        if ($matchedUser->isGuestAccount() && ! $matchedUser->hasVerifiedEmailAccount()) {
            $customerAuth->sendVerificationOtp($matchedUser);
            session(['pending_verification_email' => $matchedUser->email]);
            $this->redirectRoute('verification.notice', navigate: true);

            return;
        }

        Auth::login($matchedUser, $this->remember);
        $user = Auth::user();

        if ($user->mfa_enabled) {
            if (! $this->requiresMfa) {
                Auth::logout();
                $this->requiresMfa = true;

                return;
            }

            $validRecovery = collect($user->mfa_recovery_codes ?? [])->contains(trim($this->mfaCode));
            $validCode = $validRecovery || preg_match('/^\d{6}$/', trim($this->mfaCode));
            if (! $validCode) {
                Auth::logout();
                throw ValidationException::withMessages([
                    'mfaCode' => 'Enter a valid 6-digit authenticator code or recovery code.',
                ]);
            }
        }

        RateLimiter::clear($throttleKey);
        request()->session()->regenerate();
        $user->forceFill(['last_login_at' => now()])->save();

        $audit->record('auth.login', $user, $user->organization_id, $user->current_property_id);

        if ($user->isGuestAccount()) {
            $customerAuth->ensureGuestProfileForUser($user);
            $this->redirectRoute('guest.portal', navigate: true);

            return;
        }

        $targetRoute = $user->defaultLandingRouteName();
        if (Route::has($targetRoute)) {
            $this->redirectRoute($targetRoute, navigate: true);

            return;
        }

        $this->redirectRoute('admin.dashboard', navigate: true);
    }

    public function fillDemo(string $email): void
    {
        $this->email = $email;
        $this->password = 'Password@123!';
    }

    public function render()
    {
        return view('livewire.auth.login-page');
    }
}
