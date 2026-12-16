<?php

namespace App\Services;

class ListingStatusPolicy
{
    public function forNewSubmission(): array
    {
        return [
            'status' => 'pending',
            'listing_status' => 'pending',
            'approved_by' => null,
            'approved_at' => null,
            'published_at' => null,
            'listing_fee_paid' => false,
        ];
    }

    public function statusAfterPayment(string $listingStatus): string
    {
        return $listingStatus === 'approved' ? 'active' : 'pending';
    }
}
