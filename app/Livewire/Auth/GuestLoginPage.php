<?php

namespace App\Livewire\Auth;

use App\Services\CustomerAuthService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.public')]
#[Title('Guest Sign In | HCN Hospitality')]
class GuestLoginPage extends Component
{
    public string $identifier = '';

    public string $password = '';

    public bool $remember = true;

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

    public function authenticate(CustomerAuthService $auth): void
    {
        $this->validate([
            'identifier' => ['required', 'string', 'min:4', 'max:150'],
            'password' => ['required', 'string'],
        ]);

        try {
            $result = $auth->attemptLogin($this->identifier, $this->password);
        } catch (ValidationException $e) {
            throw $e;
        }

        if ($result['requires_email_verification']) {
            session(['pending_verification_email' => $result['email']]);
            $this->redirectRoute('verification.notice', navigate: true);

            return;
        }

        $user = $result['user'];
        Auth::login($user, $this->remember);
        request()->session()->regenerate();

        $this->redirectRoute($user->isStaffAccount() ? 'admin.dashboard' : 'guest.portal', navigate: true);
    }

    public function fillDemoGuest(string $identifier): void
    {
        $this->identifier = $identifier;
        $this->password = 'Password@123!';
    }

    public function render()
    {
        return view('livewire.auth.guest-login-page');
    }
}
