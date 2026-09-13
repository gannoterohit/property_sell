<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\RejectionReason;

$reasons = [
    'Invalid, blurry, or low-resolution property photos uploaded',
    'Direct contact number, email, or WhatsApp shared in title/description',
    'Incomplete, vague, or incorrect property address and locality',
    'Unrealistic, misleading, or deceptive pricing entered',
    'Duplicate property listing already active on the platform',
    'Fake, unverified, or non-existent property details',
    'Property listed under incorrect category or property type',
    'Missing or invalid RERA registration / ownership credentials',
    'Inappropriate, offensive, or discriminatory content in description',
    'Property reported as already booked, rented out, or sold',
];

$count = 0;
foreach ($reasons as $reasonText) {
    $r = RejectionReason::firstOrCreate(
        ['reason' => $reasonText],
        ['is_active' => true]
    );
    $count++;
    echo "[{$count}/10] {$r->id}. {$r->reason} (Active: " . ($r->is_active ? 'Yes' : 'No') . ")\n";
}

echo "\nTotal Rejection Reasons in DB: " . RejectionReason::count() . "\n";
