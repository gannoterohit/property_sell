<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $data = [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'role' => $this->role,
            'avatar' => $this->avatar ? asset('storage/' . $this->avatar) : null,
            'is_blocked' => (bool) $this->is_blocked,
            'is_verified' => (bool) $this->is_verified,
            'verification_status' => $this->verification_status,
            'verified_at' => $this->verified_at,
            'is_broker_active' => (bool) $this->is_broker_active,
            'broker_verification_status' => $this->broker_verification_status,
            'agency_name' => $this->agency_name,
            'email_verified_at' => $this->email_verified_at,
            'created_at' => $this->created_at,
        ];

        if (\App\Models\Setting::isEnabled('wallet_enabled', true)) {
            $data['wallet_points'] = (float) ($this->wallet ?? 0);
            $data['wallet_balance'] = (float) ($this->wallet_balance ?? 0);
        }

        if (\App\Models\Setting::isEnabled('referral_enabled', true)) {
            $data['referral_code'] = $this->referral_code;
        }

        return $data;
    }
}
