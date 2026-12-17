<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Enquiry extends Model
{
    protected $fillable = [
        'user_id',
        'room_id',
        'guest_name',
        'guest_phone',
        'guest_email',
        'payment_id',
        'unlocked',
        'unlocked_at',
        'status',
        'notes',
        'enquiry_type',
        'preferred_date',
        'preferred_time_slot',
        'offer_amount',
        'need_home_loan',
        'message',
    ];

    protected $casts = [
        'unlocked'        => 'boolean',
        'unlocked_at'     => 'datetime',
        'need_home_loan'  => 'boolean',
        'preferred_date'  => 'date',
        'offer_amount'    => 'integer',
    ];

    public function typeLabel(): string
    {
        return match ($this->enquiry_type) {
            'site_visit'      => 'Site Visit Request',
            'loan_assistance' => 'Home Loan Assistance',
            'offer_price'     => 'Price Offer',
            default           => 'Contact / Lead Unlock',
        };
    }

    public function isSiteVisit(): bool
    {
        return $this->enquiry_type === 'site_visit';
    }

    public function isLoanInquiry(): bool
    {
        return $this->enquiry_type === 'loan_assistance' || (bool) $this->need_home_loan;
    }

    public function isOffer(): bool
    {
        return $this->enquiry_type === 'offer_price' && $this->offer_amount > 0;
    }

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function room() {
        return $this->belongsTo(Room::class);
    }

    public function payment() {
        return $this->belongsTo(Payment::class);
    }
}

