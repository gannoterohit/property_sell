<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StaffAssignment extends Model
{
    protected $table = 'staff_assignments';

    protected $fillable = [
        'user_id',
        'scope_type', // 'city', 'colony', 'property', 'broker', 'team'
        'scope_value', // value/ID
        'scope_label', // display title
        'assigned_by',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function assignedBy()
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }
}
