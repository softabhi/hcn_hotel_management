<?php

namespace Modules\SmsAndWhatsapp\Models;

use Illuminate\Database\Eloquent\Model;

class MessagingProviderConfig extends Model
{
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'is_enabled' => 'boolean',
            'is_default' => 'boolean',
            'credentials_json' => 'encrypted:array',
            'credential_fields_json' => 'array',
            'last_dispatched_at' => 'datetime',
        ];
    }

    public function hasLiveCredentials(): bool
    {
        $creds = is_array($this->credentials_json) ? $this->credentials_json : [];
        $required = is_array($this->credential_fields_json) ? array_keys($this->credential_fields_json) : [];
        if (empty($required)) {
            return ! empty(array_filter($creds));
        }

        foreach ($required as $field) {
            if (trim((string) ($creds[$field] ?? '')) === '') {
                return false;
            }
        }

        return true;
    }
}
