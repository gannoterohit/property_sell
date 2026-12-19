<?php

use App\Http\Controllers\ColonyOwner\ColonyOwnerController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:colony_owner'])
    ->prefix('colony-owner')
    ->name('colony-owner.')
    ->group(function () {
        Route::get('/dashboard', [ColonyOwnerController::class, 'dashboard'])->name('dashboard');
        Route::get('/profile', [ColonyOwnerController::class, 'profile'])->name('profile');
        Route::patch('/profile', [ColonyOwnerController::class, 'updateProfile'])->name('profile.update');
        Route::get('/notifications', [ColonyOwnerController::class, 'notifications'])->name('notifications.index');
        Route::post('/notifications/{notification}/read', [ColonyOwnerController::class, 'markNotificationRead'])->name('notifications.read');
        Route::get('/activities', [ColonyOwnerController::class, 'activities'])->name('activities.index');
        Route::get('/colonies/check-duplicate', [ColonyOwnerController::class, 'checkDuplicate'])->name('colonies.check-duplicate');
        Route::get('/colonies', [ColonyOwnerController::class, 'index'])->name('colonies.index');
        Route::get('/colonies/create', [ColonyOwnerController::class, 'create'])->name('colonies.create');
        Route::post('/colonies', [ColonyOwnerController::class, 'store'])->name('colonies.store');
        Route::get('/colonies/leads/export', [ColonyOwnerController::class, 'exportLeads'])->name('colonies.leads.export');
        Route::get('/colonies/leads', [ColonyOwnerController::class, 'leads'])->name('colonies.leads');
        Route::post('/colonies/leads/{enquiry}/status', [ColonyOwnerController::class, 'updateLeadStatus'])->name('colonies.leads.status');
        Route::get('/colonies/{colony}', [ColonyOwnerController::class, 'show'])->name('colonies.show');
        Route::get('/colonies/{colony}/edit', [ColonyOwnerController::class, 'edit'])->name('colonies.edit');
        Route::put('/colonies/{colony}', [ColonyOwnerController::class, 'update'])->name('colonies.update');
        Route::delete('/colonies/{colony}', [ColonyOwnerController::class, 'destroy'])->name('colonies.destroy');
    });
