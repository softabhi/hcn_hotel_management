<?php

namespace App\Services;

use App\Models\IntegrationConfig;
use App\Models\Organization;
use Illuminate\Http\Request;
use Throwable;

class GoogleOAuthConfigService
{
    private ?IntegrationConfig $cachedConfig = null;

    private bool $configLoaded = false;

    public function configRecord(): ?IntegrationConfig
    {
        if ($this->configLoaded) {
            return $this->cachedConfig;
        }

        $this->configLoaded = true;

        try {
            $orgId = Organization::query()->value('id');
            if (! $orgId) {
                return null;
            }

            $this->cachedConfig = IntegrationConfig::query()
                ->where('organization_id', $orgId)
                ->whereNull('property_id')
                ->where('provider_key', 'google_oauth')
                ->first();
        } catch (Throwable) {
            $this->cachedConfig = null;
        }

        return $this->cachedConfig;
    }

    public function refresh(): void
    {
        $this->configLoaded = false;
        $this->cachedConfig = null;
    }

    public function clientId(): string
    {
        $record = $this->configRecord();
        if ($record && $record->is_enabled && $record->mode === 'live') {
            $creds = $record->encrypted_credentials_json ?? [];
            $fromDb = trim((string) ($creds['client_id'] ?? ''));
            if ($fromDb !== '') {
                return $fromDb;
            }
        }

        return trim((string) config('services.google.client_id', ''));
    }

    public function clientSecret(): string
    {
        $record = $this->configRecord();
        if ($record && $record->is_enabled && $record->mode === 'live') {
            $creds = $record->encrypted_credentials_json ?? [];
            $fromDb = trim((string) ($creds['client_secret'] ?? ''));
            if ($fromDb !== '') {
                return $fromDb;
            }
        }

        return trim((string) config('services.google.client_secret', ''));
    }

    public function androidClientId(): string
    {
        $record = $this->configRecord();
        if ($record && $record->is_enabled && $record->mode === 'live') {
            $creds = $record->encrypted_credentials_json ?? [];
            $fromDb = trim((string) ($creds['android_client_id'] ?? ''));
            if ($fromDb !== '') {
                return $fromDb;
            }
        }

        return trim((string) config('services.google.android_client_id', ''));
    }

    public function iosClientId(): string
    {
        $record = $this->configRecord();
        if ($record && $record->is_enabled && $record->mode === 'live') {
            $creds = $record->encrypted_credentials_json ?? [];
            $fromDb = trim((string) ($creds['ios_client_id'] ?? ''));
            if ($fromDb !== '') {
                return $fromDb;
            }
        }

        return trim((string) config('services.google.ios_client_id', ''));
    }

    /**
     * @return list<string>
     */
    public function allowedAudienceClientIds(): array
    {
        return array_values(array_unique(array_filter([
            $this->clientId(),
            $this->androidClientId(),
            $this->iosClientId(),
        ], static fn (string $val): bool => $val !== '')));
    }

    public function isLiveConfigured(): bool
    {
        return $this->clientId() !== '' && $this->clientSecret() !== '';
    }

    public function isSandboxAvailable(): bool
    {
        if ($this->isLiveConfigured()) {
            return false;
        }

        if (! app()->environment(['local', 'testing'])) {
            return false;
        }

        $record = $this->configRecord();
        $dbSandbox = $record?->settings_json['sandbox_enabled'] ?? null;

        if ($dbSandbox !== null) {
            return (bool) $dbSandbox;
        }

        return (bool) config('services.google.sandbox_enabled', true);
    }

    public function redirectUri(?Request $request = null): string
    {
        $configured = trim((string) config('services.google.redirect', '/auth/google/callback'));
        if ($configured === '') {
            $configured = '/auth/google/callback';
        }

        if (str_starts_with($configured, 'http://') || str_starts_with($configured, 'https://')) {
            return $configured;
        }

        $path = '/'.ltrim($configured, '/');
        $base = $request ? $request->getSchemeAndHttpHost() : rtrim((string) config('app.url', 'http://localhost:8000'), '/');

        return $base.$path;
    }
}
