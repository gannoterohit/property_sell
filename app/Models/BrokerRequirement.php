<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BrokerRequirement extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'purpose',
        'property_type',
        'city',
        'locality',
        'budget_min',
        'budget_max',
        'tenant_type',
        'possession_timeline',
        'commission_split',
        'description',
        'phone',
        'whatsapp',
        'status',
        'expires_at',
    ];

    protected $casts = [
        'budget_min' => 'integer',
        'budget_max' => 'integer',
        'expires_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function scopeOpen($query)
    {
        return $query->where('status', 'open');
    }

    public function scopeForCity($query, ?string $city)
    {
        if (!empty($city)) {
            return $query->where('city', $city);
        }
        return $query;
    }

    public function displayBudget(): string
    {
        $formatNum = function ($num) {
            if ($num >= 10000000) {
                return '₹' . round($num / 10000000, 2) . ' Cr';
            } elseif ($num >= 100000) {
                return '₹' . round($num / 100000, 2) . ' Lakh';
            }
            return '₹' . number_format($num);
        };

        if ($this->budget_min && $this->budget_min > 0) {
            return $formatNum($this->budget_min) . ' - ' . $formatNum($this->budget_max) . ($this->purpose === 'rent' ? ' / mo' : '');
        }

        return 'Up to ' . $formatNum($this->budget_max) . ($this->purpose === 'rent' ? ' / mo' : '');
    }

    public function displayPropertyType(): string
    {
        $types = [
            '1rk' => '1 RK / Single Room',
            '1bhk' => '1 BHK Flat',
            '2bhk' => '2 BHK Flat',
            '3bhk' => '3 BHK Flat',
            '4bhk_plus' => '4+ BHK / Penthouse',
            'independent_house' => 'Independent House / Villa',
            'commercial_shop' => 'Commercial Shop',
            'office_space' => 'Office Space',
            'plot' => 'Residential / Commercial Plot',
            'warehouse' => 'Godown / Warehouse',
            'other' => 'Other Property',
        ];

        return $types[$this->property_type] ?? strtoupper(str_replace('_', ' ', $this->property_type));
    }

    public function displayPossession(): string
    {
        $timelines = [
            'immediate' => 'Immediate Move-in',
            'within_15_days' => 'Within 15 Days',
            'within_month' => 'Within 30 Days',
            'flexible' => 'Flexible Timeline',
        ];

        return $timelines[$this->possession_timeline] ?? ucfirst(str_replace('_', ' ', $this->possession_timeline));
    }

    public function displayCommission(): string
    {
        $splits = [
            '50_50' => '50:50 Commission Share',
            'standard' => 'Standard Local Terms',
            'negotiable' => 'Negotiable Split',
        ];

        return $splits[$this->commission_split] ?? ucfirst(str_replace('_', ' ', $this->commission_split));
    }

    public function whatsappUrl(): string
    {
        $phone = preg_replace('/[^0-9]/', '', $this->whatsapp ?: ($this->phone ?: ($this->user?->phone ?? '')));
        if (empty($phone)) {
            return '#';
        }
        if (strlen($phone) === 10) {
            $phone = '91' . $phone;
        }

        $agencyName = $this->user?->agency_name ?: ($this->user?->name ?: 'Partner');
        $text = "Hi {$agencyName}, I saw your client requirement on ApnaNest B2B Network for {$this->displayPropertyType()} in {$this->locality}, {$this->city} (Budget {$this->displayBudget()}). I have matching inventory available. Let's collaborate!";

        return 'https://wa.me/' . $phone . '?text=' . rawurlencode($text);
    }
}
