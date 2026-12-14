<?php

namespace App\Livewire\Auth;

use App\Services\CustomerAuthService;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.public')]
#[Title('Create Guest Account | HCN Hospitality')]
class GuestRegisterPage extends Component
{
    public string $name = '';

    public string $email = '';

    public string $phone = '';

    public string $state = 'West Bengal';

    public string $password = '';

    public string $password_confirmation = '';

    public bool $whatsappConsent = true;

    public ?string $statusNotice = null;

    public function mount(): void
    {
        if (Auth::check()) {
            $user = Auth::user();
            $this->redirectRoute($user->isStaffAccount() ? 'admin.dashboard' : 'guest.portal', navigate: true);
        }

        if (session('error')) {
            $this->statusNotice = (string) session('error');
        }
    }

    public function register(CustomerAuthService $auth): void
    {
        $this->validate([
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['required', 'string', 'min:10', 'max:20'],
            'state' => ['required', 'string', 'max:80'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $result = $auth->registerGuest([
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'state' => $this->state,
            'password' => $this->password,
            'whatsapp_consent' => $this->whatsappConsent,
            'source' => 'web_registration',
        ]);

        session([
            'pending_verification_email' => $result['user']->email,
            'verification_flash' => 'A 6-digit verification code and confirmation button have been sent to '.$result['user']->email.'. Please verify your email before signing in.',
        ]);

        $this->redirectRoute('verification.notice', navigate: true);
    }

    public function render()
    {
        return view('livewire.auth.guest-register-page');
    }
}
