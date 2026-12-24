<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CookieConsentLog extends Model
{
    protected $fillable = [
        'consent_id',
        'status',
        'categories',
        'policy_version',
        'consented_at',
        'expires_at',
    ];

    protected $casts = [
        'categories' => 'array',
        'consented_at' => 'datetime',
        'expires_at' => 'datetime',
    ];
}
