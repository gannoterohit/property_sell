<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Mobile API Routes — RoomRental (Modular Monolith Style)
|--------------------------------------------------------------------------
|
| This file imports modular route definitions from routes/api/v1/*.php
| structure making it easy to add new modules (e.g., cars, hostels).
|
*/

Route::prefix('v1')->group(function () {

    // 1. PUBLIC Endpoints (Settings, Auth, Global Browse)
    require __DIR__ . '/api/v1/public.php';

    // 2. USER Endpoints (Auth, Profile, Wallet, Wishlist, Unlocks)
    require __DIR__ . '/api/v1/user.php';

    // 3. OWNER Endpoints (Dashboard, Room Management, Leads)
    require __DIR__ . '/api/v1/owner.php';

    // 4. BROKER Endpoints (Dashboard, Properties, Payments)
    require __DIR__ . '/api/v1/broker.php';

    // Colony Owner endpoints
    require __DIR__ . '/api/v1/colony-owner.php';


    // 5. WEBHOOKS (External Callbacks)
    Route::post('/webhook/razorpay', [\App\Http\Controllers\RazorpayController::class, 'webhook'])
         ->name('api.webhook.razorpay');

});

// Dynamic Active Theme API (powered by Appearance Settings)
Route::get('/theme/active', function () {
    return response()->json([
        'success' => true,
        'colors' => \App\Models\Setting::themePalette(),
        'presets' => \App\Models\Setting::THEME_PRESETS,
    ]);
})->name('api.theme.active');

Route::middleware(['auth:sanctum', 'role:admin', 'admin.permission'])
    ->put('/admin/theme', function (\Illuminate\Http\Request $request) {
        $rules = [];
        foreach (array_keys(\App\Models\Setting::THEME_DEFAULTS) as $key) {
            $rules[$key] = ['nullable', 'regex:/^#[0-9A-Fa-f]{6}$/'];
        }
        $data = $request->validate($rules);
        foreach ($data as $key => $hex) {
            if ($hex !== null) {
                \App\Models\Setting::set($key, strtoupper($hex), 'Updated theme color via API');
            }
        }
        \App\Models\Setting::clearCache();

        return response()->json([
            'success' => true,
            'message' => 'Theme updated successfully.',
            'colors' => \App\Models\Setting::themePalette(),
        ]);
    })->name('api.admin.theme.update');
