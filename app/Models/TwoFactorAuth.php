<?php

namespace App\Models;

use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Crypt;

class TwoFactorAuth extends Model
{
    protected $table = 'two_factor_auth';

    protected $fillable = [
        'user_id',
        'secret',
        'is_enabled',
        'recovery_codes',
        'enabled_at',
    ];

    protected $hidden = [
        'secret',
        'recovery_codes',
    ];

    protected $casts = [
        'is_enabled' => 'boolean',
        'recovery_codes' => 'array',
        'enabled_at' => 'datetime',
    ];

    public function getSecretAttribute($value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        try {
            return Crypt::decryptString((string) $value);
        } catch (DecryptException) {
            // Backward compatibility for legacy plain Base32 secrets created before encryption was enabled.
            return (string) $value;
        }
    }

    public function setSecretAttribute($value): void
    {
        if ($value === null || $value === '') {
            $this->attributes['secret'] = null;
            return;
        }

        $this->attributes['secret'] = Crypt::encryptString((string) $value);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
