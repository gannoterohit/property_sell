<?php

use App\Http\Controllers\AnalyticsEventController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\LandingPageController;
use App\Http\Controllers\MapSearchController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ReferralController;
use App\Http\Controllers\RazorpayController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\SocialAuthController;
use App\Http\Controllers\UnlockController;
use App\Http\Controllers\WishlistController;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;

// Social authentication
Route::get('auth/{provider}/redirect', [SocialAuthController::class, 'redirect'])
    ->where('provider', 'google|facebook')
    ->name('social.redirect');
Route::get('auth/{provider}/callback', [SocialAuthController::class, 'callback'])
    ->where('provider', 'google|facebook')
    ->name('social.callback');

// Public pages and discovery
Route::get('/', [LandingPageController::class, 'index'])->name('home');
Route::get('/set-city', [RoomController::class, 'setCity'])->name('set-city');
Route::get('/sitemap', [SitemapController::class, 'html'])->name('seo.html-sitemap');
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
Route::get('/robots.txt', [SitemapController::class, 'robots'])->name('robots');
Route::get('/cookie-policy', [\App\Http\Controllers\CookieConsentController::class, 'policy'])->name('cookie-policy');
Route::get('/page/cookie-policy', fn () => redirect()->route('cookie-policy', [], 301));
Route::post('/cookie-consent', [\App\Http\Controllers\CookieConsentController::class, 'store'])
    ->middleware('throttle:30,1')
    ->name('cookie-consent.store');
Route::post('/analytics/events', [AnalyticsEventController::class, 'store'])
    ->middleware('throttle:60,1')
    ->name('analytics.events.store');
Route::get('/ref/{code}', [ReferralController::class, 'track'])
    ->name('referral.track');

Route::get('/dashboard', function () {
    return match (auth()->user()->role) {
        'admin' => redirect()->route('admin.dashboard'),
        'broker' => redirect()->route('agent.dashboard'),
        'owner' => redirect()->route('owner.dashboard'),
        'colony_owner' => redirect()->route('colony-owner.dashboard'),
        default => redirect()->route('home'),
    };
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/rooms', [RoomController::class, 'index'])->name('rooms.index');
Route::get('/buy', function () {
    if (!\App\Models\Setting::isSellEnabled()) {
        return redirect()->route('rooms.index');
    }
    return redirect()->route('rooms.index', ['purpose' => 'sell']);
})->name('rooms.buy');
Route::get('/rent', function () {
    if (!\App\Models\Setting::isRentEnabled()) {
        return redirect()->route('rooms.index');
    }
    return redirect()->route('rooms.index', ['purpose' => 'rent']);
})->name('rooms.rent');
Route::get('/properties-for-sale', function () {
    if (!\App\Models\Setting::isSellEnabled()) {
        return redirect()->route('rooms.index');
    }
    return redirect()->route('rooms.index', ['purpose' => 'sell']);
});
Route::get('/properties-for-rent', function () {
    if (!\App\Models\Setting::isRentEnabled()) {
        return redirect()->route('rooms.index');
    }
    return redirect()->route('rooms.index', ['purpose' => 'rent']);
});
Route::get('/api/localities/suggest', [RoomController::class, 'suggestLocalities'])->middleware('throttle:60,1')->name('api.localities.suggest');
Route::get('/rooms/compare', [RoomController::class, 'compare'])->name('rooms.compare');
Route::get('/rooms/{room}/brochure', [RoomController::class, 'brochure'])->name('rooms.brochure');
Route::get('/rooms/{room}', [RoomController::class, 'show'])->name('rooms.show');
Route::post('/rooms/{room}/report', [RoomController::class, 'report'])->name('rooms.report')->middleware(['auth', 'throttle:10,1']);
Route::post('/rooms/{room}/enquire', [RoomController::class, 'enquire'])->name('rooms.enquire')->middleware('throttle:20,1');
Route::get('/map-search', [MapSearchController::class, 'index'])->name('rooms.map');
Route::get('/agencies', [\App\Http\Controllers\AgencyController::class, 'index'])->name('agencies.index');
Route::redirect('/agencies-list', '/agencies', 301);
Route::get('/agency/{user}', [\App\Http\Controllers\AgencyController::class, 'show'])->name('agency.show');
Route::post('/agency/{user}/reviews', [\App\Http\Controllers\AgencyController::class, 'storeReview'])->middleware(['auth', 'throttle:10,1'])->name('agency.review.store');

// Dedicated Colony / Township / Society Showcase Module
Route::get('/colonies', [\App\Http\Controllers\ColonyController::class, 'index'])->name('colonies.index');
Route::get('/colony/{slug}', [\App\Http\Controllers\ColonyController::class, 'show'])->name('colonies.show');
Route::post('/colony/{colony}/enquire', [\App\Http\Controllers\ColonyController::class, 'enquire'])
    ->middleware('throttle:public_form')
    ->name('colonies.enquire');
Route::get('/colonies/by-city', [\App\Http\Controllers\ColonyController::class, 'coloniesByCity'])->name('colonies.by-city');
Route::get('/colony/{colony}/brochure', [\App\Http\Controllers\ColonyController::class, 'downloadBrochure'])->name('colonies.brochure');

// Backward compatibility redirects for /projects
Route::get('/projects', function () {
    if (!\App\Models\Setting::isColoniesEnabled()) {
        return redirect()->route('home');
    }
    return redirect()->route('colonies.index', request()->query(), 301);
});
Route::get('/projects/{slug}', function ($slug) {
    if (!\App\Models\Setting::isColoniesEnabled()) {
        return redirect()->route('home');
    }
    return redirect()->route('colonies.show', $slug, 301);
});
Route::get('/colonies/{slug}', function ($slug) {
    if (!\App\Models\Setting::isColoniesEnabled()) {
        return redirect()->route('home');
    }
    return redirect()->route('colonies.show', $slug, 301);
});

// Wishlist & coupon routes (accessible to all authenticated users: user, admin, owner, broker)
Route::middleware('auth')->group(function () {
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist/toggle/{roomId}', [WishlistController::class, 'toggle'])->name('wishlist.toggle');
    Route::post('/coupon/apply', [\App\Http\Controllers\CouponController::class, 'apply'])->name('coupon.apply');
});

// Role-specific route modules
require __DIR__.'/admin.php';
require __DIR__.'/owner.php';
require __DIR__.'/colony-owner.php';
require __DIR__.'/broker.php';
require __DIR__.'/user.php';

// Public content
Route::post('/unlock/{room}', [UnlockController::class, 'unlock'])->middleware('throttle:10,1')->name('unlock.contact');
Route::get('/blog', [BlogController::class, 'index'])->name('blogs.index');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blogs.show');

// Static admin-managed pages (separate admin panels)
Route::controller(PageController::class)->group(function () {
    Route::get('/faq', 'faq')->name('pages.faq');
    Route::get('/how-it-works', 'howItWorks')->name('pages.how-it-works');
    Route::get('/contact-us', 'contact')->name('pages.contact');
});

// Dynamic CMS pages from admin panel (footer/about/terms/etc.)
Route::get('/page/{slug}', [PageController::class, 'show'])
    ->where('slug', '[A-Za-z0-9\-_]+')
    ->name('pages.show');

// Contact form submission (stays fixed)
Route::post('/contact-us', [ContactController::class, 'store'])
    ->middleware('throttle:public_form')
    ->name('pages.contact.store');

// Newsletter subscription
Route::post('/newsletter/subscribe', [\App\Http\Controllers\SubscriberController::class, 'store'])
    ->middleware('throttle:public_form')
    ->name('newsletter.subscribe');

// External callbacks and framework auth routes
Route::post('/webhook/razorpay', [RazorpayController::class, 'webhook'])->name('razorpay.webhook');
require __DIR__.'/auth.php';

Route::get('/youtube-proxy/{videoId}', function ($videoId) {
    $response = Http::timeout(8)->get("https://img.youtube.com/vi/{$videoId}/hqdefault.jpg");
    abort_unless($response->successful(), 404, 'YouTube thumbnail not found');
    $contentType = strtolower((string) $response->header('Content-Type'));
    abort_unless(str_starts_with($contentType, 'image/'), 404, 'Invalid thumbnail content');
    return response($response->body())
        ->header('Content-Type', 'image/jpeg')
        ->header('Cache-Control', 'public, max-age=31536000');
})->where('videoId', '[A-Za-z0-9_-]{6,20}')->middleware('throttle:30,1')->name('youtube.proxy');

// ── SEO City Landing Pages (Rent, Sell, Flats, Plots) ─────────
Route::get('/{citySlug}/properties-for-sale', function ($citySlug) {
    if (!\App\Models\Setting::isSellEnabled()) return redirect()->route('rooms.index');
    $city = \App\Models\City::where('slug', $citySlug)->first();
    $cityName = $city ? $city->name : ucfirst(str_replace('-', ' ', $citySlug));
    return redirect()->route('rooms.index', ['city' => $cityName, 'purpose' => 'sell']);
})->where('citySlug', '[A-Za-z0-9\-_]+')->name('seo.city.sell');

Route::get('/{citySlug}/properties-for-rent', function ($citySlug) {
    if (!\App\Models\Setting::isRentEnabled()) return redirect()->route('rooms.index');
    $city = \App\Models\City::where('slug', $citySlug)->first();
    $cityName = $city ? $city->name : ucfirst(str_replace('-', ' ', $citySlug));
    return redirect()->route('rooms.index', ['city' => $cityName, 'purpose' => 'rent']);
})->where('citySlug', '[A-Za-z0-9\-_]+')->name('seo.city.rent');

Route::get('/{citySlug}/flats-for-sale', function ($citySlug) {
    if (!\App\Models\Setting::isSellEnabled()) return redirect()->route('rooms.index');
    $city = \App\Models\City::where('slug', $citySlug)->first();
    $cityName = $city ? $city->name : ucfirst(str_replace('-', ' ', $citySlug));
    return redirect()->route('rooms.index', ['city' => $cityName, 'purpose' => 'sell', 'search' => 'Flat']);
})->where('citySlug', '[A-Za-z0-9\-_]+')->name('seo.city.flats-sale');

Route::get('/{citySlug}/plots-for-sale', function ($citySlug) {
    if (!\App\Models\Setting::isSellEnabled()) return redirect()->route('rooms.index');
    $city = \App\Models\City::where('slug', $citySlug)->first();
    $cityName = $city ? $city->name : ucfirst(str_replace('-', ' ', $citySlug));
    return redirect()->route('rooms.index', ['city' => $cityName, 'purpose' => 'sell', 'search' => 'Plot']);
})->where('citySlug', '[A-Za-z0-9\-_]+')->name('seo.city.plots-sale');

Route::get('/{citySlug}/colonies', function ($citySlug) {
    if (!\App\Models\Setting::isColoniesEnabled()) return redirect()->route('home');
    $city = \App\Models\City::where('slug', $citySlug)->first();
    $cityName = $city ? $city->name : ucfirst(str_replace('-', ' ', $citySlug));
    return redirect()->route('colonies.index', ['city' => $cityName]);
})->where('citySlug', '[A-Za-z0-9\-_]+')->name('seo.city.colonies');

Route::get('/{citySlug}/townships-and-plots', function ($citySlug) {
    if (!\App\Models\Setting::isColoniesEnabled()) return redirect()->route('home');
    $city = \App\Models\City::where('slug', $citySlug)->first();
    $cityName = $city ? $city->name : ucfirst(str_replace('-', ' ', $citySlug));
    return redirect()->route('colonies.index', ['city' => $cityName]);
})->where('citySlug', '[A-Za-z0-9\-_]+')->name('seo.city.townships');

// City landing pages
Route::get('/{citySlug}', [LandingPageController::class, 'city'])
    ->where('citySlug', '[A-Za-z0-9\-_]+')->name('cities.show');

