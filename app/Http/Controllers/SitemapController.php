<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\City;
use App\Models\CmsPage;
use App\Models\Colony;
use App\Models\Room;
use App\Models\Setting;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class SitemapController extends Controller
{
    public function html(): View
    {
        $siteName = Setting::get('website_name', 'ApnaNest');

        $cities = City::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get(['id', 'name', 'slug']);

        $rooms = Room::publicVisible()
            ->orderByDesc('updated_at')
            ->get(['id', 'slug', 'title', 'city', 'purpose', 'property_category_id', 'updated_at']);

        $roomsByCity = $rooms->groupBy(fn ($r) => $r->city ?: 'Other Locations');

        $blogs = Blog::published()
            ->orderByDesc('updated_at')
            ->get(['id', 'slug', 'title', 'updated_at']);

        $cmsPages = CmsPage::where('status', 'published')
            ->orderBy('sort_order')
            ->orderBy('title')
            ->get(['id', 'slug', 'title', 'category']);

        $colonies = Setting::isColoniesEnabled()
            ? Colony::active()->orderByDesc('updated_at')->get(['id', 'slug', 'name', 'city'])
            : collect();

        $counts = [
            'listings' => $rooms->count(),
            'cities' => $cities->count(),
            'blogs' => $blogs->count(),
            'pages' => $cmsPages->count() + 4, // Home, Rent/Rooms, Contact, Cookie Policy
        ];

        $seo = [
            'title' => "Sitemap | {$siteName}",
            'description' => "Browse all verified property listings, cities, blog articles, and information pages on {$siteName}.",
            'canonical' => route('seo.html-sitemap'),
            'robots' => 'index, follow',
        ];

        return view('pages.html-sitemap', compact(
            'siteName',
            'cities',
            'rooms',
            'roomsByCity',
            'blogs',
            'cmsPages',
            'colonies',
            'counts',
            'seo'
        ));
    }

    public function index()
    {
        $xml = Cache::remember('site.sitemap.xml', 3600, function () {
            $rooms = Room::publicVisible()
                ->orderBy('updated_at', 'desc')
                ->get(['id', 'slug', 'purpose', 'title', 'photo', 'updated_at']);
            $baseUrl = $this->baseUrl();
            $publicUrl = fn (string $path) => $baseUrl . '/' . ltrim($path, '/');
            $latestRoomDate = optional($rooms->first()?->updated_at)->toAtomString() ?? now()->toAtomString();

            $urls = [];
            $seen = [];
            $addUrl = function (array $entry) use (&$urls, &$seen) {
                $loc = rtrim((string) $entry['loc'], '/');
                if ($loc === '' || isset($seen[$loc])) {
                    return;
                }
                $seen[$loc] = true;
                $urls[] = $entry;
            };

            $addUrl([
                'loc' => $baseUrl,
                'lastmod' => $latestRoomDate,
                'changefreq' => 'daily',
                'priority' => '1.0',
            ]);

            $addUrl([
                'loc' => $publicUrl('rooms'),
                'lastmod' => $latestRoomDate,
                'changefreq' => 'daily',
                'priority' => '0.9',
            ]);

            $addUrl([
                'loc' => $publicUrl('sitemap'),
                'lastmod' => $latestRoomDate,
                'changefreq' => 'weekly',
                'priority' => '0.4',
            ]);

            $addUrl([
                'loc' => $publicUrl('contact-us'),
                'lastmod' => $latestRoomDate,
                'changefreq' => 'monthly',
                'priority' => '0.5',
            ]);

            $addUrl([
                'loc' => $publicUrl('cookie-policy'),
                'lastmod' => optional(\Carbon\Carbon::parse(Setting::get('cookie_policy_updated_at', now()->toDateString())))->toAtomString() ?? $latestRoomDate,
                'changefreq' => 'monthly',
                'priority' => '0.4',
            ]);

            foreach (CmsPage::where('status', 'published')->orderBy('sort_order')->get(['slug', 'updated_at']) as $page) {
                $addUrl([
                    'loc' => $publicUrl('page/' . $page->slug),
                    'lastmod' => optional($page->updated_at)->toAtomString() ?? $latestRoomDate,
                    'changefreq' => 'monthly',
                    'priority' => '0.5',
                ]);
            }

            if (Setting::isColoniesEnabled()) {
                $activeColonies = Colony::active()->orderByDesc('updated_at')->get(['slug', 'updated_at']);
                $addUrl([
                    'loc' => $publicUrl('colonies'),
                    'lastmod' => optional($activeColonies->first()?->updated_at)->toAtomString() ?? $latestRoomDate,
                    'changefreq' => 'daily',
                    'priority' => '0.8',
                ]);
                foreach ($activeColonies as $colonyItem) {
                    $addUrl([
                        'loc' => $publicUrl('colony/' . $colonyItem->slug),
                        'lastmod' => optional($colonyItem->updated_at)->toAtomString() ?? $latestRoomDate,
                        'changefreq' => 'weekly',
                        'priority' => '0.7',
                    ]);
                }
            }

            foreach (City::where('is_active', true)->orderBy('sort_order')->orderBy('name')->get(['slug', 'updated_at']) as $city) {
                $addUrl([
                    'loc' => $publicUrl($city->slug),
                    'lastmod' => optional($city->updated_at)->toAtomString() ?? $latestRoomDate,
                    'changefreq' => 'daily',
                    'priority' => '0.8',
                ]);
            }

            $publishedBlogs = Blog::published()->orderBy('updated_at', 'desc')->get(['slug', 'updated_at']);
            $addUrl([
                'loc' => $publicUrl('blog'),
                'lastmod' => optional($publishedBlogs->first()?->updated_at)->toAtomString() ?? $latestRoomDate,
                'changefreq' => 'weekly',
                'priority' => '0.7',
            ]);

            foreach ($publishedBlogs as $blog) {
                $addUrl([
                    'loc' => $publicUrl('blog/' . $blog->slug),
                    'lastmod' => optional($blog->updated_at)->toAtomString() ?? $latestRoomDate,
                    'changefreq' => 'monthly',
                    'priority' => '0.6',
                ]);
            }

            foreach ($rooms as $room) {
                $entry = [
                    'loc' => $publicUrl('rooms/' . ($room->slug ?: $room->id)),
                    'lastmod' => optional($room->updated_at)->toAtomString() ?? $latestRoomDate,
                    'changefreq' => 'weekly',
                    'priority' => '0.8',
                ];
                if (!empty($room->photo) && !str_starts_with($room->photo, 'http')) {
                    $entry['image'] = asset('storage/' . ltrim($room->photo, '/'));
                    $entry['title'] = $room->title;
                }
                $addUrl($entry);
            }

            return view('sitemap.index', compact('urls'))->render();
        });

        return response($xml, 200)
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    public function robots()
    {
        if (!app()->environment('production')) {
            $content = "# Non-production environment: prevent accidental indexing\n"
                . "User-agent: *\n"
                . "Disallow: /\n\n"
                . "Sitemap: " . $this->baseUrl() . "/sitemap.xml\n";

            return response($content)->header('Content-Type', 'text/plain; charset=UTF-8');
        }

        $content = "User-agent: *\n"
            . "Allow: /\n"
            . "Disallow: /admin/\n"
            . "Disallow: /search\n"
            . "Disallow: /portal/\n"
            . "Disallow: /owner/\n"
            . "Disallow: /agent/\n"
            . "Disallow: /colony-owner/\n"
            . "Disallow: /dashboard\n"
            . "Disallow: /profile/\n"
            . "Disallow: /wallet\n"
            . "Disallow: /wishlist\n"
            . "Disallow: /unlocked-contacts\n"
            . "Disallow: /refer-and-earn\n"
            . "Disallow: /notifications\n"
            . "Disallow: /complaints\n"
            . "Disallow: /login\n"
            . "Disallow: /register\n"
            . "Disallow: /api/\n"
            . "Disallow: /*?*q=\n"
            . "Disallow: /*?*search=\n"
            . "Disallow: /*?*sort_by=\n\n"
            . "Sitemap: " . $this->baseUrl() . "/sitemap.xml\n";

        return response($content)->header('Content-Type', 'text/plain; charset=UTF-8');
    }

    private function baseUrl(): string
    {
        $configuredUrl = trim((string) Setting::get('website_url', ''));
        return rtrim($configuredUrl !== '' ? $configuredUrl : url('/'), '/');
    }
}
