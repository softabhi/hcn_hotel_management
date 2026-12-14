<?php

namespace App\Livewire\Auth;

use App\Services\CustomerAuthService;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.public')]
#[Title('Reset Account Password | HCN Hospitality')]
class ForgotPasswordPage extends Component
{
    public string $email = '';

    public string $otp = '';

    public string $password = '';

    public string $password_confirmation = '';

    public int $step = 1;

    public ?string $statusMessage = null;

    public function mount(): void
    {
        if (request()->filled('email')) {
            $this->email = (string) request()->query('email');
            $this->step = 2;
        }
    }

    public function sendResetLink(CustomerAuthService $auth): void
    {
        $this->validate(['email' => ['required', 'string', 'min:4', 'max:150']]);

        $user = $auth->sendPasswordResetOtp($this->email);
        if ($user) {
            $this->email = $user->email;
        }

        $this->step = 2;
        $this->statusMessage = 'If an active account matches that email/phone, a 6-digit password reset code has been emailed.';
    }

    public function completeReset(CustomerAuthService $auth): void
    {
        $this->validate([
            'email' => ['required', 'email'],
            'otp' => ['required', 'digits:6'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        try {
            $auth->resetPasswordWithOtp($this->email, $this->otp, $this->password);
        } catch (ValidationException $e) {
            throw $e;
        }

        session()->flash('status', 'Your password has been updated. Please sign in with your new password.');
        $this->redirectRoute('guest.login', navigate: true);
    }

    public function render()
    {
        return view('livewire.auth.forgot-password-page');
    }
}
