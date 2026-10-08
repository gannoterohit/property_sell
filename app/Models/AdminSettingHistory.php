<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdminSettingHistory extends Model
{
    protected $table = 'admin_settings_histories';

    protected $fillable = [
        'setting_key',
        'old_value',
        'new_value',
        'changed_by',
        'ip_address',
        'user_agent',
        'reason',
    ];

    public function changer()
    {
        return $this->belongsTo(User::class, 'changed_by')->withTrashed();
    }
}
