<?php

namespace Tests\Unit;

use App\Services\ListingStatusPolicy;
use Tests\TestCase;

class ListingStatusPolicyTest extends TestCase
{
    public function test_new_member_submissions_always_wait_for_admin_approval(): void
    {
        $attributes = app(ListingStatusPolicy::class)->forNewSubmission();

        $this->assertSame('pending', $attributes['status']);
        $this->assertSame('pending', $attributes['listing_status']);
        $this->assertNull($attributes['approved_by']);
        $this->assertNull($attributes['approved_at']);
        $this->assertNull($attributes['published_at']);
        $this->assertFalse($attributes['listing_fee_paid']);
    }

    public function test_payment_does_not_activate_a_listing_until_it_is_approved(): void
    {
        $policy = app(ListingStatusPolicy::class);

        $this->assertSame('pending', $policy->statusAfterPayment('pending'));
        $this->assertSame('pending', $policy->statusAfterPayment('rejected'));
        $this->assertSame('active', $policy->statusAfterPayment('approved'));
    }
}
