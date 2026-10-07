<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ApiBrokerController;
use App\Http\Controllers\Api\ApiRoomController;
use App\Http\Controllers\Api\ApiRoomDraftController;

Route::middleware(['auth:sanctum', 'role:broker'])->prefix('broker')->group(function () {

    Route::get('/dashboard',    [ApiBrokerController::class, 'dashboard']);
    Route::get('/pending',      [ApiBrokerController::class, 'pending']);
    Route::get('/plans',        [\App\Http\Controllers\Api\ApiSubscriptionController::class, 'plans']);
    Route::get('/requirements', [\App\Http\Controllers\Api\ApiBrokerRequirementController::class, 'index']);

    Route::middleware('broker.active')->group(function () {
    Route::post('/requirements',                         [\App\Http\Controllers\Api\ApiBrokerRequirementController::class, 'store']);
    Route::patch('/requirements/{requirement}/status',    [\App\Http\Controllers\Api\ApiBrokerRequirementController::class, 'updateStatus']);
    Route::post('/requirements/{requirement}/status',     [\App\Http\Controllers\Api\ApiBrokerRequirementController::class, 'updateStatus']);
    Route::delete('/requirements/{requirement}',         [\App\Http\Controllers\Api\ApiBrokerRequirementController::class, 'destroy']);
    Route::get('/requirements/{requirement}/matches',    [\App\Http\Controllers\Api\ApiBrokerRequirementController::class, 'matches']);

    Route::get('/properties',   [ApiBrokerController::class, 'properties']);
    Route::get('/enquiries',    [ApiBrokerController::class, 'enquiries']);
    Route::patch('/enquiries/{enquiry}/status', [ApiBrokerController::class, 'updateEnquiryStatus']);
    Route::post('/enquiries/{enquiry}/status',  [ApiBrokerController::class, 'updateEnquiryStatus']); // POST fallback for mobile
    Route::get('/payments',     [ApiBrokerController::class, 'payments']);
    Route::get('/transactions', [ApiBrokerController::class, 'transactions']);
    Route::get('/profile',      [ApiBrokerController::class, 'profile']);
    Route::patch('/profile',    [ApiBrokerController::class, 'updateProfile']);
    Route::post('/profile',     [ApiBrokerController::class, 'updateProfile']); // POST for multipart avatar upload
    Route::get('/rooms/drafts', [ApiRoomDraftController::class, 'index']);
    Route::get('/rooms/drafts/latest', [ApiRoomDraftController::class, 'latest']);
    Route::get('/rooms/drafts/{id}', [ApiRoomDraftController::class, 'show']);
    Route::post('/rooms/drafts/save', [ApiRoomDraftController::class, 'save']);
    Route::delete('/rooms/drafts/{id}', [ApiRoomDraftController::class, 'destroy']);

    // ── Room Management (Broker) ────────────
    Route::get('/rooms',                        [ApiRoomController::class, 'myRooms']);
    Route::get('/rooms/{room}',                 [ApiRoomController::class, 'ownerShow']);
    Route::post('/rooms',                       [ApiRoomController::class, 'store']);
    Route::put('/rooms/{room}',                 [ApiRoomController::class, 'update']);
    Route::post('/rooms/{room}',                [ApiRoomController::class, 'update']);
    Route::delete('/rooms/{room}',              [ApiRoomController::class, 'destroy']);
    Route::post('/rooms/{room}/toggle-status',    [ApiRoomController::class, 'toggleStatus']);
    Route::post('/rooms/{room}/inventory-status', [ApiRoomController::class, 'markInventoryStatus']);
    Route::post('/rooms/{room}/booked',           [ApiRoomController::class, 'markBooked']);
    Route::post('/rooms/{room}/sold',             [ApiRoomController::class, 'markBooked']);
    Route::post('/rooms/{room}/rented',           [ApiRoomController::class, 'markBooked']);
    Route::post('/rooms/{room}/available',        [ApiRoomController::class, 'markAvailable']);
    Route::post('/rooms/{room}/feature',          [ApiRoomController::class, 'makeFeatured']);

    // ── Colony / Township Management (Broker) ──
    Route::get('/colonies',                          [\App\Http\Controllers\Api\ApiBrokerColonyController::class, 'index']);
    Route::get('/colonies/options',                  [\App\Http\Controllers\Api\ApiBrokerColonyController::class, 'options']);
    Route::post('/colonies',                         [\App\Http\Controllers\Api\ApiBrokerColonyController::class, 'store']);
    Route::get('/colonies/leads',                    [\App\Http\Controllers\Api\ApiBrokerColonyController::class, 'leads']);
    Route::patch('/colonies/leads/{enquiry}/status', [\App\Http\Controllers\Api\ApiBrokerColonyController::class, 'updateLeadStatus']);
    Route::post('/colonies/leads/{enquiry}/status',  [\App\Http\Controllers\Api\ApiBrokerColonyController::class, 'updateLeadStatus']);
    Route::get('/colonies/{colony}',                 [\App\Http\Controllers\Api\ApiBrokerColonyController::class, 'show']);
    Route::put('/colonies/{colony}',                 [\App\Http\Controllers\Api\ApiBrokerColonyController::class, 'update']);
    Route::post('/colonies/{colony}',                [\App\Http\Controllers\Api\ApiBrokerColonyController::class, 'update']);
    Route::delete('/colonies/{colony}',              [\App\Http\Controllers\Api\ApiBrokerColonyController::class, 'destroy']);
    });
});
