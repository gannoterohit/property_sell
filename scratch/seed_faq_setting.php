<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Setting;

echo "Seeding FAQ Content Setting...\n";

$faqs = [
  [
    'question' => 'What is ApnaNestSell?',
    'answer' => '<p>ApnaNestSell is India\'s trusted property listing platform where owners, brokers, and property seekers connect directly. You can list residential and commercial properties for <strong>rent or sale</strong>, and seekers can browse thousands of verified listings across 500+ cities without paying any brokerage.</p>',
  ],
  [
    'question' => 'Is it free to search for properties on ApnaNestSell?',
    'answer' => '<p>Yes! Searching, browsing, and contacting property owners or brokers on ApnaNestSell is <strong>completely free</strong> for property seekers. There are no hidden charges or commissions charged to buyers or tenants.</p>',
  ],
  [
    'question' => 'How do I list my property for rent or sale?',
    'answer' => '<p>Listing your property is very simple:</p><ol><li>Register as an <strong>Owner</strong> or <strong>Broker</strong> on ApnaNestSell</li><li>Go to your dashboard and click <strong>"Add New Listing"</strong></li><li>Select your listing purpose — <strong>Rent Out</strong> or <strong>Sell Property</strong></li><li>Fill in all property details — type, location, photos, price, amenities</li><li>Submit for admin verification. Once approved, your listing goes live instantly!</li></ol><p><strong>Your first listing is completely free.</strong></p>',
  ],
  [
    'question' => 'What types of properties can I list or find on ApnaNestSell?',
    'answer' => '<p>We support a wide range of property types:</p><ul><li><strong>Residential:</strong> 1BHK, 2BHK, 3BHK flats, independent houses, villas, studio apartments, PG accommodations, rooms</li><li><strong>Commercial:</strong> Office spaces, shops, showrooms, warehouses, co-working spaces</li><li><strong>Plots & Land:</strong> Residential plots, agricultural land, commercial plots</li></ul><p>All available for both <strong>Rent</strong> and <strong>Sale</strong>.</p>',
  ],
  [
    'question' => 'How does the property verification process work?',
    'answer' => '<p>Every listing submitted on ApnaNestSell goes through our <strong>manual verification process</strong>:</p><ol><li>Our admin team carefully reviews the property details, photos, and pricing</li><li>We verify owner or broker identity and cross-check property information</li><li>Listings that pass verification are marked as <strong>Verified</strong> and published immediately</li><li>Incomplete or suspicious listings are <strong>rejected</strong> with specific reasons shared with the owner so they can resubmit after corrections</li></ol>',
  ],
  [
    'question' => 'What is the difference between an Owner account and a Broker account?',
    'answer' => '<p><strong>Owner Account:</strong> Designed for individual property owners who want to list their own residential or commercial property directly for rent or sale. Best for people with 1–2 properties.</p><p><strong>Broker Account:</strong> Designed for professional real estate agents and brokers who manage listings for multiple clients. Brokers get access to premium features, higher listing limits, and subscription-based plans to grow their business.</p>',
  ],
  [
    'question' => 'How can I contact a property owner or broker?',
    'answer' => '<p>On any property listing detail page, you will find the contact details of the owner or broker. You can:</p><ul><li><strong>Call directly</strong> using the phone number displayed on the listing</li><li><strong>Send an enquiry</strong> message through the platform</li><li><strong>Request a site visit</strong> or callback at a time convenient for you</li></ul><p>All contact information is visible once you create a free account and log in.</p>',
  ],
  [
    'question' => 'Can I save properties to view or compare later?',
    'answer' => '<p>Yes! You can save any property to your <strong>Wishlist</strong> by clicking the heart (♡) icon on any listing card or detail page. All your saved properties are accessible from your account dashboard under <strong>"My Wishlist"</strong>, making it easy to compare and revisit them anytime.</p>',
  ],
  [
    'question' => 'What should I do if I find a fake or misleading listing?',
    'answer' => '<p>If you come across a suspicious or fraudulent listing, please report it immediately using the <strong>"Report this Listing"</strong> button available on the property detail page. Our moderation team will investigate and take appropriate action within <strong>24 hours</strong>. Helping us keep the platform clean and genuine is a shared responsibility — thank you for your support!</p>',
  ],
  [
    'question' => 'Is my personal information safe on ApnaNestSell?',
    'answer' => '<p>Absolutely. ApnaNestSell follows strict industry-standard data protection and privacy practices. Your personal information is <strong>never sold</strong> to third parties and is used only to improve your experience on our platform. We use secure encryption for all transactions and communications. For complete details, please read our <a href="/privacy-policy">Privacy Policy</a>.</p>',
  ],
];

$json = json_encode(array_values($faqs));

// Use Setting::set if available, else updateOrCreate
$existing = Setting::where('key', 'faq_content')->first();
if ($existing) {
    $existing->update(['value' => $json]);
    echo "  Updated existing faq_content setting\n";
} else {
    Setting::create([
        'key'   => 'faq_content',
        'value' => $json,
        'type'  => 'textarea',
        'group' => 'pages',
    ]);
    echo "  Created new faq_content setting\n";
}

// Clear cache if method exists
if (method_exists(Setting::class, 'clearCache')) {
    Setting::clearCache();
    echo "  Cache cleared\n";
}

echo "\n============================\n";
echo "FAQ Content Added: 10 FAQs\n";
echo "============================\n";
