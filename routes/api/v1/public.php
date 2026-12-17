<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ApiAuthController;
use App\Http\Controllers\Api\ApiRoomController;
use App\Http\Controllers\Api\ApiGeneralController;
use App\Http\Controllers\Api\ApiSettingsController;
use App\Http\Controllers\Api\ApiRoomOptionController;
use App\Http\Controllers\Api\ApiPropertyCatalogController;

// ── App Settings & Unified Home ─────────────
Route::get('/settings', [ApiSettingsController::class, 'index']);
Route::get('/home',     [ApiGeneralController::class, 'home']);

// ── Authentication ────────────────────────
Route::post('/auth/send-otp',  [ApiAuthController::class, 'sendOtp'])->middleware('throttle:strict_otp');
Route::post('/auth/register',  [ApiAuthController::class, 'register'])->middleware('throttle:strict_login');
Route::post('/auth/login',     [ApiAuthController::class, 'login'])->middleware('throttle:strict_login');
Route::post('/auth/social-login', [ApiAuthController::class, 'socialLogin'])->middleware('throttle:strict_login');
Route::post('/auth/forgot-password', [ApiAuthController::class, 'sendPasswordResetLink'])->middleware('throttle:strict_login');
Route::post('/auth/reset-password', [ApiAuthController::class, 'resetPassword'])->middleware('throttle:strict_login');

// ── Rooms (Public Browse) ─────────────────
Route::get('/rooms/compare',            [ApiRoomController::class, 'compare']);
Route::get('/localities/suggest',       [\App\Http\Controllers\RoomController::class, 'suggestLocalities']);
Route::get('/rooms',                    [ApiRoomController::class, 'index']);
Route::get('/rooms/{room}',             [ApiRoomController::class, 'show']);
Route::get('/rooms/{room}/brochure',    [ApiRoomController::class, 'brochure']);
Route::get('/rooms/{room}/similar',     [ApiRoomController::class, 'similar']);
Route::post('/rooms/{room}/enquire',    [ApiRoomController::class, 'enquire'])->middleware('throttle:public_form');
Route::post('/rooms/detect-city',       [ApiRoomController::class, 'detectCity']);
Route::get('/rooms-map-search',        [ApiRoomController::class, 'mapSearch']);
Route::get('/cities',                  [ApiRoomController::class, 'getCities']);
Route::get('/room-options',            [ApiRoomOptionController::class, 'index']);
Route::get('/property-types',          [ApiPropertyCatalogController::class, 'propertyTypes']);
Route::get('/property-categories',     [ApiPropertyCatalogController::class, 'propertyCategories']);

// ── Agencies & Brokers (Public Directory) ────
Route::get('/agencies',                [\App\Http\Controllers\AgencyController::class, 'index']);
Route::get('/agency/{user}',           [\App\Http\Controllers\AgencyController::class, 'show']);

// ── Colonies & Townships (Public Showcase) ──
Route::get('/colonies',                             [\App\Http\Controllers\Api\ApiColonyController::class, 'index']);
Route::get('/colonies/by-city',                     [\App\Http\Controllers\Api\ApiColonyController::class, 'byCity']);
Route::get('/colonies/{colony}',                    [\App\Http\Controllers\Api\ApiColonyController::class, 'show']);
Route::get('/colonies/{colony}/properties',         [\App\Http\Controllers\Api\ApiColonyController::class, 'properties']);
Route::post('/colonies/{colony}/enquire',           [\App\Http\Controllers\Api\ApiColonyController::class, 'enquire'])->middleware('throttle:public_form');
Route::get('/colonies/{colony}/brochure',          [\App\Http\Controllers\Api\ApiColonyController::class, 'downloadBrochure']);

// ── Blogs ─────────────────────────────────
Route::get('/blogs',           [ApiGeneralController::class, 'blogs']);
Route::get('/blogs/{slug}',    [ApiGeneralController::class, 'blogShow']);

// ── Static Pages ──────────────────────────
Route::get('/pages/{slug}',    [ApiGeneralController::class, 'page']);

// ── FAQ ───────────────────────────────────
Route::get('/faq',             [ApiGeneralController::class, 'faq']);

// ── Newsletter ────────────────────────────
Route::post('/newsletter/subscribe', [ApiGeneralController::class, 'subscribeNewsletter'])->middleware('throttle:public_form');

// ── Contact Us Form ───────────────────────
Route::post('/contact',        [ApiGeneralController::class, 'contactSubmit'])->middleware('throttle:public_form');

// ── Active Offers ─────────────────────────
Route::get('/offers',          [ApiGeneralController::class, 'offers']);

// ── Referral Code Validation (mobile deep links) ──
Route::get('/referral/{code}',   [ApiGeneralController::class, 'validateReferral']);
Route::post('/referral/track',   [ApiGeneralController::class, 'trackReferral']);

// ── Analytics Events (Web & Mobile) ──────────
Route::post('/analytics/events', [\App\Http\Controllers\AnalyticsEventController::class, 'store'])->middleware('throttle:60,1');
