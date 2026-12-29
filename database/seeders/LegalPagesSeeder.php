<?php

namespace Database\Seeders;

use App\Models\CmsPage;
use App\Models\Setting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;

class LegalPagesSeeder extends Seeder
{
    public function run(): void
    {
        $siteName = Setting::get('website_name', 'ApnaNest');
        $email = Setting::get('contact_email', '');
        $phone = Setting::get('contact_phone', '');
        $contactLine = $email ? "at <a href=\"mailto:{$email}\">{$email}</a>" : 'through our Contact Us page';
        if ($phone) {
            $contactLine .= " or call {$phone}";
        }

        $pages = [
            // --- LEGAL & POLICIES ---
            [
                'slug' => 'privacy-policy',
                'title' => 'Privacy Policy',
                'category' => 'legal',
                'sort_order' => 1,
                'is_system' => true,
                'seo_title' => "Privacy Policy | {$siteName}",
                'meta_description' => "Read how {$siteName} collects, uses, protects, and manages your personal information when browsing or listing properties.",
                'content' => <<<HTML
<p>At <strong>{$siteName}</strong>, we respect your privacy and are committed to safeguarding personal information shared while browsing verified rooms, PGs, flats, or managing listings.</p>
<h2>1. Information We Collect</h2>
<ul>
    <li><strong>Account Details:</strong> Name, email address, and phone number when you register, sign in, or submit an enquiry.</li>
    <li><strong>Property &amp; Search Preferences:</strong> Selected city, saved favourites, filters, and recently viewed listings.</li>
    <li><strong>Transaction Records:</strong> Payment status and invoice references when using paid platform features (card/UPI credentials are handled securely by the payment gateway).</li>
    <li><strong>Essential &amp; Optional Cookies:</strong> Technical cookies for login/CSRF security, plus optional cookies only with your explicit consent.</li>
</ul>
<h2>2. How We Use Your Information</h2>
<ul>
    <li>To display relevant verified rental listings in your chosen city.</li>
    <li>To connect seekers directly with property hosts and process contact unlocks or enquiries.</li>
    <li>To prevent fraud, duplicate spam submissions, and unauthorized access.</li>
    <li>To provide customer support and essential service updates.</li>
</ul>
<h2>3. Data Protection &amp; Sharing</h2>
<p>We do not sell your personal contact information to third-party telemarketers. Contact details are shared only when you explicitly unlock a listing, submit an enquiry, or when required by law.</p>
<h2>4. Your Choices &amp; Rights</h2>
<p>You can update your profile, delete saved items, manage optional cookies anytime from <strong>Cookie Settings</strong> in the footer, or request account assistance {$contactLine}.</p>
<h2>5. Policy Updates</h2>
<p>We may update this Privacy Policy periodically as platform features evolve. Continued use of {$siteName} after updates indicates acceptance of the revised policy.</p>
HTML,
            ],
            [
                'slug' => 'terms-and-conditions',
                'title' => 'Terms & Conditions',
                'category' => 'legal',
                'sort_order' => 2,
                'is_system' => true,
                'seo_title' => "Terms & Conditions | {$siteName}",
                'meta_description' => "Terms governing use of {$siteName}, property listings, enquiries, contact unlocks, and account responsibilities.",
                'content' => <<<HTML
<p>Welcome to <strong>{$siteName}</strong>. By accessing or using our website and services, you agree to comply with these Terms &amp; Conditions.</p>
<h2>1. Platform Role</h2>
<p>{$siteName} provides a digital discovery platform connecting property seekers with verified listings and property representatives. Unless explicitly stated otherwise, {$siteName} is not a party to rental agreements executed between users and property owners.</p>
<h2>2. User Accounts &amp; Conduct</h2>
<ul>
    <li>You must provide accurate information when creating an account or submitting enquiries.</li>
    <li>You are responsible for maintaining the confidentiality of your login credentials.</li>
    <li>Fraudulent listings, harassment, scraping, or misuse of contact information will result in immediate account suspension.</li>
</ul>
<h2>3. Listing Accuracy &amp; Verification</h2>
<p>While listings undergo moderation checks before going live, availability, rent amounts, and house rules can change. Always inspect any property physically and confirm terms in a written agreement before paying any deposit or token amount.</p>
<h2>4. Payments &amp; Fees</h2>
<p>Any applicable listing fee, subscription plan, or contact unlock fee is clearly displayed before checkout and processed via secure payment gateways.</p>
<h2>5. Limitation of Liability</h2>
<p>{$siteName} is not liable for indirect losses, disputes between tenants and landlords, or unauthorized offline payments made prior to physical inspection.</p>
<h2>6. Contact</h2>
<p>For questions regarding these terms, reach out {$contactLine}.</p>
HTML,
            ],
            [
                'slug' => 'refund-policy',
                'title' => 'Refund & Cancellation Policy',
                'category' => 'legal',
                'sort_order' => 3,
                'is_system' => false,
                'seo_title' => "Refund & Cancellation Policy | {$siteName}",
                'meta_description' => "Understand refund eligibility, failed payment handling, and cancellation terms for paid services on {$siteName}.",
                'content' => <<<HTML
<p>This Refund &amp; Cancellation Policy outlines how {$siteName} handles payments made for optional digital services such as contact unlocks, featured listings, or subscription plans.</p>
<h2>1. Contact Unlock &amp; Digital Services</h2>
<p>Once a verified owner/property contact is successfully unlocked and revealed, the service is considered delivered and is generally non-refundable.</p>
<h2>2. Failed or Duplicate Payments</h2>
<ul>
    <li>If an amount is debited from your bank/UPI account due to a network error without unlocking the service, it is typically auto-reversed by your bank or payment gateway within 5–7 business days.</li>
    <li>For duplicate successful charges on the same item, contact support with your transaction ID for manual review and refund processing.</li>
</ul>
<h2>3. How to Request Support</h2>
<p>Email your registered email address, payment ID, and issue summary {$contactLine}. Our support team reviews eligible refund claims within 2–3 business days.</p>
HTML,
            ],
            [
                'slug' => 'disclaimer',
                'title' => 'Disclaimer',
                'category' => 'legal',
                'sort_order' => 4,
                'is_system' => false,
                'seo_title' => "Disclaimer | {$siteName}",
                'meta_description' => "Important legal disclaimer regarding property information, pricing, images, and third-party links on {$siteName}.",
                'content' => <<<HTML
<p>All property details, monthly rent figures, deposit terms, floor areas, amenities, and photographs published on <strong>{$siteName}</strong> are provided for informational purposes only.</p>
<h2>Independent Verification</h2>
<p>Prospective tenants and seekers are strongly advised to independently verify property ownership documents, exact measurements, utility charges, local regulations, and physical condition before entering into any financial commitment or rental agreement.</p>
<h2>No Offline Payment Endorsement</h2>
<p>{$siteName} never asks users to pay visit charges, gate passes, or token advances before visiting a property in person.</p>
<h2>External Links</h2>
<p>Pages may occasionally link to external map services or reference websites. {$siteName} does not control or guarantee the accuracy of third-party sites.</p>
HTML,
            ],
            [
                'slug' => 'listing-guidelines',
                'title' => 'Listing Guidelines',
                'category' => 'legal',
                'sort_order' => 5,
                'is_system' => false,
                'seo_title' => "Listing Guidelines | {$siteName}",
                'meta_description' => "Quality, accuracy, and photography guidelines for posting verified rental listings on {$siteName}.",
                'content' => <<<HTML
<p>To keep <strong>{$siteName}</strong> trustworthy and spam-free, every submitted property listing must follow these quality guidelines before approval.</p>
<h2>Required Standards</h2>
<ul>
    <li><strong>Genuine Photos:</strong> Upload clear, recent images of the actual property — watermarked or misleading stock photos are rejected.</li>
    <li><strong>Honest Pricing:</strong> Mention accurate monthly rent, security deposit, and maintenance charges transparently.</li>
    <li><strong>Exact Location:</strong> Select the correct city and primary locality/landmark.</li>
    <li><strong>No Duplicate Posts:</strong> Do not post identical properties repeatedly to manipulate search results.</li>
</ul>
<p>Listings that violate these guidelines may be paused, rejected with feedback, or removed permanently.</p>
HTML,
            ],

            // --- GUIDES & SUPPORT ---
            [
                'slug' => 'about-us',
                'title' => 'About Us',
                'category' => 'guides',
                'sort_order' => 1,
                'is_system' => false,
                'seo_title' => "About Us | {$siteName}",
                'meta_description' => "Learn about {$siteName}'s mission to make finding verified rooms, PGs, and flats simple, transparent, and hassle-free.",
                'content' => <<<HTML
<p><strong>{$siteName}</strong> was built with a simple goal: making the search for a clean, safe, and fairly priced rental home straightforward and transparent.</p>
<h2>What Makes Us Different</h2>
<ul>
    <li><strong>Curated &amp; Moderated Listings:</strong> Every listing is reviewed for accurate pricing, locality, and clear photos before going live.</li>
    <li><strong>Transparent Pricing:</strong> Clear monthly rent, deposit, furnishing status, and amenities upfront — no guesswork.</li>
    <li><strong>Privacy First:</strong> Simple, honest contact workflows with zero spam calls and clear cookie controls.</li>
</ul>
<h2>Who We Serve</h2>
<p>Whether you are a college student moving to a new city, a working professional searching near your office, or a family looking for a comfortable flat, {$siteName} helps you shortlist smarter and move in with confidence.</p>
HTML,
            ],
            [
                'slug' => 'safety-tips',
                'title' => 'Safety Tips',
                'category' => 'guides',
                'sort_order' => 2,
                'is_system' => false,
                'seo_title' => "Safety Tips for Tenants | {$siteName}",
                'meta_description' => "Essential safety advice to avoid rental scams, advance token fraud, and unverified listings when renting a room or flat.",
                'content' => <<<HTML
<p>Your safety comes first. Follow these practical tips every time you search for a room, PG, or apartment online.</p>
<h2>Golden Rules for Safe Renting</h2>
<ul>
    <li><strong>Never Pay Before Visiting:</strong> Do not transfer token money, "visit card fees", or security deposits before inspecting the property in person.</li>
    <li><strong>Meet in Daytime:</strong> Schedule initial visits during daylight hours and inform a friend or family member of the location.</li>
    <li><strong>Verify Identity &amp; Agreement:</strong> Confirm the landlord's identity and sign a written rental agreement mentioning exact rent, deposit, and notice terms.</li>
    <li><strong>Use Traceable Payments:</strong> Prefer bank transfers or UPI with clear remarks instead of cash without receipts.</li>
    <li><strong>Report Suspicious Listings:</strong> Use the <em>Report Listing</em> button immediately if anything looks misleading or unsafe.</li>
</ul>
HTML,
            ],
            [
                'slug' => 'rental-guide',
                'title' => 'Tenant Rental Guide',
                'category' => 'guides',
                'sort_order' => 3,
                'is_system' => false,
                'seo_title' => "Tenant Rental Guide | {$siteName}",
                'meta_description' => "Step-by-step guide to budgeting, inspecting, finalizing agreements, and moving into your next rental property.",
                'content' => <<<HTML
<p>Relocating or upgrading your stay? Use this step-by-step guide to make your rental search smooth from day one.</p>
<h2>Step 1: Set Your Real Monthly Budget</h2>
<p>Plan for monthly rent plus electricity, Wi-Fi, water, maintenance, and daily commute costs so there are no surprises after moving in.</p>
<h2>Step 2: Shortlist by Locality &amp; Needs</h2>
<p>Use city, locality, budget, and furnishing filters on {$siteName} to compare realistic options near your workplace or college.</p>
<h2>Step 3: Inspect &amp; Compare</h2>
<p>Check ventilation, water pressure, mobile signal, safety locks, parking, and nearby grocery/medical shops.</p>
<h2>Step 4: Sign Clearly &amp; Move In</h2>
<p>Take move-in photos of the room condition, note electricity meter readings, and keep a signed copy of your rental agreement safely.</p>
HTML,
            ],
            [
                'slug' => 'help-center',
                'title' => 'Help Center',
                'category' => 'guides',
                'sort_order' => 4,
                'is_system' => false,
                'seo_title' => "Help Center & Support | {$siteName}",
                'meta_description' => "Get quick answers on searching listings, reporting issues, managing your account, and contacting {$siteName} support.",
                'content' => <<<HTML
<p>Need help using <strong>{$siteName}</strong>? Browse quick answers below or reach out to our support team directly.</p>
<h2>Common Topics</h2>
<ul>
    <li><strong>Finding a Property:</strong> Use the homepage search bar or filters on the listings page to narrow results by city, type, and monthly budget.</li>
    <li><strong>Reporting a Listing:</strong> Open the property detail page and click <em>Report</em> to flag incorrect details or availability issues.</li>
    <li><strong>Account &amp; Privacy:</strong> Update your account details from your profile dashboard, or customize cookies anytime via <em>Cookie Settings</em> in the footer.</li>
    <li><strong>Payment Queries:</strong> Share your transaction ID and registered email if a payment is stuck or duplicated.</li>
</ul>
<h2>Still Need Assistance?</h2>
<p>Contact our team {$contactLine}. We are happy to assist you.</p>
HTML,
            ],
        ];

        foreach ($pages as $page) {
            CmsPage::updateOrCreate(
                ['slug' => $page['slug']],
                [
                    'title' => $page['title'],
                    'content' => $page['content'],
                    'seo_title' => $page['seo_title'],
                    'meta_description' => $page['meta_description'],
                    'status' => 'published',
                    'sort_order' => $page['sort_order'],
                    'template' => 'default',
                    'category' => $page['category'],
                    'is_system' => $page['is_system'],
                ]
            );
        }

        Cache::forget('site.sitemap.xml');
    }
}
