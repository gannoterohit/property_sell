<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\HowItWorksItem;
use App\Models\HomeFeature;
use App\Models\CmsPage;
use App\Models\Setting;

// 1. HOW IT WORKS
echo "Seeding How It Works...\n";
HowItWorksItem::truncate();
$items = [
  ['group'=>'hero_feature','title'=>'Verified Properties','description'=>'Every listing is manually reviewed and verified by our team before going live. Zero fake listings, 100% trust.','icon'=>'fa-shield-check','badge'=>'Trusted','sort_order'=>1,'is_active'=>true],
  ['group'=>'hero_feature','title'=>'Direct Owner Connect','description'=>'Connect directly with owners and brokers. No middlemen, no hidden charges. Save time and money.','icon'=>'fa-phone-volume','badge'=>'Zero Commission','sort_order'=>2,'is_active'=>true],
  ['group'=>'hero_feature','title'=>'Pan-India Listings','description'=>'Search across hundreds of cities for rent and sale properties. From 1BHK flats to luxury villas.','icon'=>'fa-map-location-dot','badge'=>'500+ Cities','sort_order'=>3,'is_active'=>true],
  ['group'=>'seeker_step','title'=>'Search by Location','description'=>'Enter your desired city, locality or landmark to browse available properties for rent or sale in seconds.','icon'=>'fa-magnifying-glass-location','badge'=>'Step 1','sort_order'=>1,'is_active'=>true],
  ['group'=>'seeker_step','title'=>'Filter and Shortlist','description'=>'Apply filters like budget, BHK type, furnishing and amenities to narrow down properties that match your needs.','icon'=>'fa-sliders','badge'=>'Step 2','sort_order'=>2,'is_active'=>true],
  ['group'=>'seeker_step','title'=>'Schedule a Visit','description'=>'Contact the owner or broker directly, schedule a site visit at your convenience and make an informed decision.','icon'=>'fa-calendar-check','badge'=>'Step 3','sort_order'=>3,'is_active'=>true],
  ['group'=>'owner_step','title'=>'Create Your Listing','description'=>'Register as an owner and post your property details including title, location, photos, rent or price, amenities and more in minutes.','icon'=>'fa-pen-to-square','badge'=>'Step 1','sort_order'=>1,'is_active'=>true],
  ['group'=>'owner_step','title'=>'Admin Verification','description'=>'Our team reviews your listing to ensure accuracy and authenticity. Approved listings go live immediately.','icon'=>'fa-user-shield','badge'=>'Step 2','sort_order'=>2,'is_active'=>true],
  ['group'=>'owner_step','title'=>'Get Genuine Enquiries','description'=>'Receive enquiries from verified seekers. Manage all contacts from your dashboard and close deals faster.','icon'=>'fa-handshake','badge'=>'Step 3','sort_order'=>3,'is_active'=>true],
  ['group'=>'owner_cta','title'=>'Free Listing','description'=>'Post your first property listing absolutely free. No upfront payment required.','icon'=>'fa-gift','badge'=>null,'sort_order'=>1,'is_active'=>true],
  ['group'=>'owner_cta','title'=>'Wide Reach','description'=>'Your listing is visible to thousands of verified property seekers across India every day.','icon'=>'fa-bullseye','badge'=>null,'sort_order'=>2,'is_active'=>true],
  ['group'=>'owner_cta','title'=>'Quick Response','description'=>'Get notified instantly when someone enquires about your property. Never miss a potential buyer or tenant.','icon'=>'fa-bolt','badge'=>null,'sort_order'=>3,'is_active'=>true],
];
foreach($items as $item) { HowItWorksItem::create($item); echo "  + ".$item['title']."\n"; }

$settings = [
  'hiw_hero_eyebrow'=>'Simple and Transparent Process',
  'hiw_hero_title'=>'Find or List Your Property',
  'hiw_hero_highlight'=>'the Smart Way',
  'hiw_hero_description'=>'ApnaNestSell connects property seekers directly with owners and brokers across India. No hidden fees, no fake listings. Just a smooth, transparent experience to find your perfect home or sell your property fast.',
  'hiw_primary_button_label'=>'Search Properties',
  'hiw_secondary_button_label'=>'List Your Property',
  'hiw_seeker_eyebrow'=>'For Property Seekers',
  'hiw_seeker_title'=>'Find Your Dream Home in 3 Easy Steps',
  'hiw_seeker_description'=>'Whether you are looking to rent a cozy flat or buy your dream home, our platform makes property search simple, fast, and completely free for seekers.',
  'hiw_owner_eyebrow'=>'For Owners and Brokers',
  'hiw_owner_title'=>'List Your Property and Get Genuine Buyers',
  'hiw_owner_description'=>'Post your residential or commercial property for rent or sale and connect with thousands of serious buyers and tenants every day. Our verified listing system ensures only genuine enquiries reach you.',
  'hiw_owner_button_label'=>'Start Listing Now',
  'hiw_safety_title'=>'Your Safety is Our Priority',
  'hiw_safety_description'=>'ApnaNestSell employs robust verification checks on all listings and users. We verify owner identity, property documents and broker credentials to ensure a safe, fraud-free experience for everyone.',
  'hiw_safety_button_label'=>'View Safety Tips',
];
foreach($settings as $k=>$v) { Setting::set($k, $v); }
echo "  Settings updated\n";
echo "HowItWorks total: " . HowItWorksItem::count() . "\n\n";

// 2. HOME FEATURES
echo "Seeding Home Features...\n";
HomeFeature::truncate();
$features = [
  ['title'=>'Zero Brokerage for Seekers','description'=>'Property seekers pay absolutely nothing to browse, shortlist and contact owners. Our platform is 100% free for renters and buyers.','icon'=>'fa-circle-dollar-to-slot','sort_order'=>1,'is_active'=>true],
  ['title'=>'Verified and Trusted Listings','description'=>'Every property is reviewed by our quality team before going live. We check photos, pricing and ownership to ensure authenticity.','icon'=>'fa-shield-halved','sort_order'=>2,'is_active'=>true],
  ['title'=>'Rent and Sale in One Platform','description'=>'Find properties for rent and sale all in one place. Residential flats, villas, commercial shops, offices and plots across India.','icon'=>'fa-building-circle-check','sort_order'=>3,'is_active'=>true],
  ['title'=>'Smart Search and Filters','description'=>'Our advanced search lets you filter by budget, BHK type, furnishing, area, amenities and more to find exactly what you need.','icon'=>'fa-magnifying-glass-chart','sort_order'=>4,'is_active'=>true],
  ['title'=>'Direct Owner Contact','description'=>'No intermediaries. Contact property owners and verified brokers directly. Schedule visits and negotiate on your own terms.','icon'=>'fa-comments','sort_order'=>5,'is_active'=>true],
  ['title'=>'Pan-India Coverage','description'=>'From metro cities like Delhi, Mumbai and Bangalore to tier-2 and tier-3 cities. We cover 500+ cities across India.','icon'=>'fa-earth-asia','sort_order'=>6,'is_active'=>true],
  ['title'=>'Dedicated Broker Network','description'=>'Partner with our network of RERA-verified brokers who bring premium listings, local expertise and professional support.','icon'=>'fa-user-tie','sort_order'=>7,'is_active'=>true],
  ['title'=>'Instant Enquiry and Alerts','description'=>'Get real-time notifications when new properties matching your criteria are listed. Never miss the perfect deal.','icon'=>'fa-bell','sort_order'=>8,'is_active'=>true],
];
foreach($features as $f) { HomeFeature::create($f); echo "  + ".$f['title']."\n"; }
echo "HomeFeatures total: " . HomeFeature::count() . "\n\n";

// 3. FAQ PAGE
echo "Seeding FAQ Page...\n";
$faqContent = json_encode([
  ['question'=>'What is ApnaNestSell?','answer'=>'<p>ApnaNestSell is India\'s trusted property listing platform where owners, brokers, and property seekers connect directly. You can list residential and commercial properties for <strong>rent or sale</strong>, and seekers can browse thousands of verified listings across 500+ cities without paying any brokerage.</p>'],
  ['question'=>'Is it free to search for properties on ApnaNestSell?','answer'=>'<p>Yes! Searching, browsing, and contacting property owners or brokers on ApnaNestSell is <strong>completely free</strong> for property seekers. There are no hidden charges or commissions charged to buyers or tenants.</p>'],
  ['question'=>'How do I list my property for rent or sale?','answer'=>'<p>Listing your property is simple:</p><ol><li>Register as an <strong>Owner</strong> or <strong>Broker</strong></li><li>Go to your dashboard and click <strong>Add New Listing</strong></li><li>Fill in property details including type, location, photos, price, and amenities</li><li>Submit for admin verification</li><li>Once approved, your listing goes live instantly. Your first listing is free!</li></ol>'],
  ['question'=>'What types of properties can I list or find on ApnaNestSell?','answer'=>'<p>We support a wide range of property types:</p><ul><li><strong>Residential:</strong> 1BHK, 2BHK, 3BHK flats, independent houses, villas, studio apartments, PG accommodations</li><li><strong>Commercial:</strong> Office spaces, shops, showrooms, warehouses, co-working spaces</li><li><strong>Plots and Land:</strong> Residential plots, agricultural land, commercial plots</li></ul><p>All available for both rent and sale.</p>'],
  ['question'=>'How does the property verification process work?','answer'=>'<p>Every listing goes through our <strong>manual verification process</strong>. Our team reviews property details, photos, and pricing. We verify owner identity and check property information. Listings that pass are marked as <strong>Verified</strong> and go live. Suspicious listings are rejected with reasons provided to the owner.</p>'],
  ['question'=>'What is the difference between an Owner and a Broker account?','answer'=>'<p><strong>Owner Account:</strong> For individual property owners who want to list their own property for rent or sale directly.</p><p><strong>Broker Account:</strong> For real estate agents and brokers who list properties on behalf of owners. Brokers can list multiple properties and access premium features through subscription plans.</p>'],
  ['question'=>'How can I contact a property owner or broker?','answer'=>'<p>On any property listing page, you will find the owner or broker contact details. You can call directly using the displayed phone number, send an enquiry message through our platform, or request a callback. All contact information is visible after you create a free account.</p>'],
  ['question'=>'Can I save properties to view later?','answer'=>'<p>Yes! You can add any property to your <strong>Wishlist</strong> by clicking the heart icon on the listing card. All your saved properties are accessible from your account dashboard under My Wishlist.</p>'],
  ['question'=>'What should I do if I find a fake or misleading listing?','answer'=>'<p>If you come across a suspicious or fraudulent listing, please report it immediately using the Report this Listing button on the property page. Our moderation team will investigate and take appropriate action within 24 hours.</p>'],
  ['question'=>'Is my personal information safe on ApnaNestSell?','answer'=>'<p>Absolutely. ApnaNestSell follows industry-standard data protection practices. Your personal information is never sold to third parties. We use it only to improve your experience on our platform.</p>'],
]);

CmsPage::updateOrCreate(
  ['slug'=>'faq'],
  [
    'title'=>'Frequently Asked Questions',
    'slug'=>'faq',
    'content'=>$faqContent,
    'seo_title'=>'FAQ - Frequently Asked Questions | ApnaNestSell',
    'meta_description'=>'Find answers to common questions about ApnaNestSell — how to search, list, or contact property owners. Everything you need to know about our platform.',
    'status'=>'published',
    'template'=>'faq',
    'sort_order'=>1,
    'is_system'=>true,
  ]
);
echo "  FAQ page created/updated with 10 FAQs\n";
echo "FAQ total: " . CmsPage::where('slug','faq')->count() . "\n\n";

echo "============================\n";
echo "ALL DONE!\n";
echo "  HowItWorks: " . HowItWorksItem::count() . "\n";
echo "  HomeFeatures: " . HomeFeature::count() . "\n";
echo "  FAQ: " . CmsPage::where('slug','faq')->count() . "\n";
echo "============================\n";
