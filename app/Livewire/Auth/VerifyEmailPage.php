<?php

namespace App\Livewire\Auth;

use App\Services\CustomerAuthService;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.public')]
#[Title('Verify Your Email | HCN Hospitality')]
class VerifyEmailPage extends Component
{
    public string $email = '';

    public string $otp = '';

    public ?string $statusMessage = null;

    public function mount(): void
    {
        $this->email = (string) (request()->query('email')
            ?: session('pending_verification_email')
            ?: Auth::user()?->email
            ?: '');

        $this->statusMessage = session('verification_flash');
    }

    public function verifyCode(CustomerAuthService $auth): void
    {
        $this->validate([
            'email' => ['required', 'email'],
            'otp' => ['required', 'digits:6'],
        ]);

        $result = $auth->verifyEmailWithOtp($this->email, $this->otp);
        $user = $result['user'];

        Auth::login($user, true);
        request()->session()->regenerate();
        request()->session()->forget(['pending_verification_email', 'verification_flash']);

        session()->flash('status', 'Email confirmed! Welcome to your HCN Hospitality Portal.');
        $this->redirectRoute($user->isStaffAccount() ? 'admin.dashboard' : 'guest.portal', navigate: true);
    }

    public function resendOtp(CustomerAuthService $auth): void
    {
        $this->validate(['email' => ['required', 'email']]);

        $user = $auth->findUserByIdentifier($this->email);
        if ($user && ! $user->hasVerifiedEmailAccount()) {
            $auth->sendVerificationOtp($user);
        }

        $this->statusMessage = 'A fresh 6-digit email verification code has been sent to '.$this->email.'.';
    }

    public function render()
    {
        return view('livewire.auth.verify-email-page');
    }
}
