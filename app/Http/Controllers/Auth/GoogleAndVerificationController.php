<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\CustomerAuthService;
use App\Services\GoogleOAuthConfigService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\View\View;

class GoogleAndVerificationController extends Controller
{
    public function verifyEmailLink(Request $request, int $id, string $hash, CustomerAuthService $auth): RedirectResponse
    {
        $user = User::query()->findOrFail($id);

        if (! $auth->verifyEmailViaSignedLink($user, $hash)) {
            abort(403, 'Invalid verification signature.');
        }

        Auth::login($user);
        $request->session()->regenerate();
        $request->session()->forget('pending_verification_email');

        return redirect()
            ->route($user->isStaffAccount() ? 'admin.dashboard' : 'guest.portal')
            ->with('status', 'Email verified successfully! Welcome to HCN Hospitality.');
    }

    public function redirectToGoogle(Request $request, GoogleOAuthConfigService $googleConfig): RedirectResponse|View
    {
        $mobileTicket = $this->sanitizeTicket((string) $request->query('mobile_ticket', ''));

        if ($googleConfig->isLiveConfigured()) {
            $state = Str::random(40);
            $request->session()->put('google_oauth_state', $state);
            if ($mobileTicket !== '') {
                $request->session()->put('google_oauth_mobile_ticket', $mobileTicket);
            }

            Cache::put("google_oauth_state:{$state}", [
                'mobile_ticket' => $mobileTicket,
            ], now()->addMinutes(10));

            $query = http_build_query([
                'client_id' => $googleConfig->clientId(),
                'redirect_uri' => $googleConfig->redirectUri($request),
                'response_type' => 'code',
                'scope' => 'openid email profile',
                'state' => $state,
                'access_type' => 'online',
                'prompt' => 'select_account',
            ]);

            return redirect()->away('https://accounts.google.com/o/oauth2/v2/auth?'.$query);
        }

        if ($googleConfig->isSandboxAvailable()) {
            return view('auth.google-sandbox-picker', [
                'mobileTicket' => $mobileTicket,
            ]);
        }

        return redirect()
            ->route('guest.login')
            ->with('error', 'Google Sign-In client credentials are not configured on this server.');
    }

    public function handleGoogleCallback(
        Request $request,
        CustomerAuthService $auth,
        GoogleOAuthConfigService $googleConfig
    ): RedirectResponse|View {
        $incomingState = (string) $request->query('state', '');
        $sessionState = (string) $request->session()->pull('google_oauth_state', '');
        $sessionTicket = $this->sanitizeTicket((string) $request->session()->pull('google_oauth_mobile_ticket', ''));

        $cachedStatePayload = $incomingState !== '' ? Cache::pull("google_oauth_state:{$incomingState}") : null;
        $sessionMatches = $sessionState !== '' && $incomingState !== '' && hash_equals($sessionState, $incomingState);
        $cacheMatches = is_array($cachedStatePayload) && $incomingState !== '';

        if (! $sessionMatches && ! $cacheMatches) {
            return redirect()->route('guest.login')->with('error', 'Google OAuth state verification failed. Please retry.');
        }

        $mobileTicket = $this->sanitizeTicket(
            (string) (($cachedStatePayload['mobile_ticket'] ?? '') ?: $sessionTicket)
        );

        $code = (string) $request->query('code', '');
        if ($code === '') {
            return redirect()->route('guest.login')->with('error', 'Google sign-in was cancelled.');
        }

        $tokenResponse = Http::asForm()->timeout(12)->post('https://oauth2.googleapis.com/token', [
            'code' => $code,
            'client_id' => $googleConfig->clientId(),
            'client_secret' => $googleConfig->clientSecret(),
            'redirect_uri' => $googleConfig->redirectUri($request),
            'grant_type' => 'authorization_code',
        ]);

        if (! $tokenResponse->successful()) {
            return redirect()->route('guest.login')->with('error', 'Unable to exchange Google authorization code.');
        }

        $accessToken = (string) ($tokenResponse->json('access_token') ?? '');
        $profileResponse = Http::withToken($accessToken)->timeout(10)->get('https://www.googleapis.com/oauth2/v3/userinfo');

        if (! $profileResponse->successful()) {
            return redirect()->route('guest.login')->with('error', 'Unable to retrieve your Google profile.');
        }

        return $this->completeGoogleAuthResponse($request, $auth, $profileResponse->json(), $mobileTicket);
    }

    public function handleGoogleSandbox(
        Request $request,
        CustomerAuthService $auth,
        GoogleOAuthConfigService $googleConfig
    ): RedirectResponse|View {
        if (! $googleConfig->isSandboxAvailable()) {
            abort(403, 'Google OAuth sandbox is disabled.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'sub' => ['nullable', 'string', 'max:120'],
            'mobile_ticket' => ['nullable', 'string', 'max:64'],
        ]);

        $mobileTicket = $this->sanitizeTicket((string) ($validated['mobile_ticket'] ?? ''));

        return $this->completeGoogleAuthResponse($request, $auth, [
            'sub' => $validated['sub'] ?: 'google_sbx_'.md5(strtolower($validated['email'])),
            'name' => $validated['name'],
            'email' => $validated['email'],
        ], $mobileTicket);
    }

    private function completeGoogleAuthResponse(
        Request $request,
        CustomerAuthService $auth,
        array $googleProfile,
        string $mobileTicket
    ): RedirectResponse|View {
        if ($mobileTicket !== '') {
            $ticketKey = "google_mobile_ticket:{$mobileTicket}";
            $ticketPayload = Cache::get($ticketKey);
            $deviceName = is_array($ticketPayload)
                ? (string) ($ticketPayload['device_name'] ?? 'HCN Flutter App (Google)')
                : 'HCN Flutter App (Google)';

            $result = $auth->authenticateWithGoogle($googleProfile, $deviceName);
            $user = $result['user'];

            Cache::put($ticketKey, [
                'status' => 'completed',
                'token' => $result['token'],
                'user' => $user->toArray(),
                'guest' => $result['guest']?->toArray(),
                'is_new' => $result['is_new'],
            ], now()->addMinutes(3));

            return view('auth.google-mobile-complete', [
                'ticket' => $mobileTicket,
                'userName' => $user->name,
                'userEmail' => $user->email,
            ]);
        }

        $result = $auth->authenticateWithGoogle($googleProfile);
        $user = $result['user'];

        Auth::login($user, true);
        $request->session()->regenerate();

        return redirect()
            ->route($user->isStaffAccount() ? 'admin.dashboard' : 'guest.portal')
            ->with('status', 'Signed in seamlessly via Google.');
    }

    private function sanitizeTicket(string $ticket): string
    {
        return preg_replace('/[^A-Za-z0-9]/', '', trim($ticket)) ?? '';
    }
}
