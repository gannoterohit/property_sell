<?php

use App\Http\Controllers\Api\ApiColonyOwnerController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum', 'role:colony_owner'])
    ->prefix('colony-owner')
    ->group(function () {
        Route::get('/dashboard', [ApiColonyOwnerController::class, 'index']);
        Route::get('/colonies/options', [ApiColonyOwnerController::class, 'options']);
        Route::get('/colonies', [ApiColonyOwnerController::class, 'index']);
        Route::post('/colonies', [ApiColonyOwnerController::class, 'store']);
        Route::get('/colonies/leads', [ApiColonyOwnerController::class, 'leads']);
        Route::patch('/colonies/leads/{enquiry}/status', [ApiColonyOwnerController::class, 'updateLeadStatus']);
        Route::post('/colonies/leads/{enquiry}/status', [ApiColonyOwnerController::class, 'updateLeadStatus']);
        Route::get('/colonies/{colony}', [ApiColonyOwnerController::class, 'show']);
        Route::put('/colonies/{colony}', [ApiColonyOwnerController::class, 'update']);
        Route::post('/colonies/{colony}', [ApiColonyOwnerController::class, 'update']);
        Route::delete('/colonies/{colony}', [ApiColonyOwnerController::class, 'destroy']);
    });
