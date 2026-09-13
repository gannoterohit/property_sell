<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\CmsPage;

CmsPage::truncate();
echo "Seeding CMS Pages...\n\n";

$pages = [

  // 1. ABOUT US
  [
    'title'            => 'About Us',
    'slug'             => 'about-us',
    'template'         => 'default',
    'status'           => 'published',
    'sort_order'       => 1,
    'is_system'        => true,
    'seo_title'        => 'About Us | ApnaNestSell - Trusted Property Platform India',
    'meta_description' => 'Learn about ApnaNestSell — India\'s trusted platform connecting property owners, brokers and seekers for rent and sale. Our mission, vision and story.',
    'content'          => '<h2>About ApnaNestSell</h2>
<p>Welcome to <strong>ApnaNestSell</strong> — India\'s one of the fastest-growing and most trusted online property listing platforms. We connect <strong>property owners</strong>, <strong>verified brokers</strong>, and <strong>property seekers</strong> directly — making the process of finding or listing a property simple, transparent, and completely hassle-free.</p>

<h3>Our Mission</h3>
<p>Our mission is to democratize real estate in India by eliminating unnecessary middlemen, reducing fraud, and empowering every Indian to find their perfect home or investment property — regardless of budget or location.</p>

<h3>What We Do</h3>
<p>ApnaNestSell is a comprehensive property portal where you can:</p>
<ul>
  <li>Search for <strong>residential and commercial properties</strong> for rent and sale across 500+ cities in India</li>
  <li>List your property as an <strong>owner</strong> — free and without any commission</li>
  <li>Connect with <strong>RERA-verified brokers</strong> who bring local expertise and professional support</li>
  <li>Explore properties with advanced filters — BHK type, budget, furnishing, amenities and more</li>
  <li>Enjoy a <strong>zero-brokerage experience</strong> as a property seeker</li>
</ul>

<h3>Why Choose ApnaNestSell?</h3>
<p>Unlike other platforms, we put <strong>trust and transparency</strong> at the center of everything we do. Every listing goes through a strict verification process before it goes live. We verify owner identity, cross-check property details and ensure zero tolerance for fake or misleading listings.</p>

<h3>Our Story</h3>
<p>ApnaNestSell was founded with a simple belief — that finding a home should be as joyful as living in one. We started with a small team of passionate real estate and technology professionals who were frustrated with the opacity, fraud and commission-heavy models of traditional property search. Today, we are proud to serve lakhs of users across India every month.</p>

<h3>Our Values</h3>
<ul>
  <li><strong>Transparency:</strong> No hidden charges, no fake listings</li>
  <li><strong>Trust:</strong> Every listing and user is verified</li>
  <li><strong>Simplicity:</strong> Easy-to-use platform for all age groups</li>
  <li><strong>Empowerment:</strong> Giving owners and seekers equal power in the transaction</li>
</ul>

<p>We are constantly growing, improving and adding new features to serve you better. Thank you for choosing <strong>ApnaNestSell</strong> — <em>Apna Ghar, Apna Sapna.</em></p>',
  ],

  // 2. TERMS & CONDITIONS
  [
    'title'            => 'Terms & Conditions',
    'slug'             => 'terms-and-conditions',
    'template'         => 'default',
    'status'           => 'published',
    'sort_order'       => 2,
    'is_system'        => true,
    'seo_title'        => 'Terms & Conditions | ApnaNestSell',
    'meta_description' => 'Read the Terms and Conditions governing the use of ApnaNestSell. Understand your rights and responsibilities as a user, owner, or broker on our platform.',
    'content'          => '<h2>Terms & Conditions</h2>
<p><strong>Last Updated: September 2026</strong></p>
<p>Welcome to ApnaNestSell. By accessing or using our platform, you agree to be bound by the following terms and conditions. Please read them carefully before proceeding.</p>

<h3>1. Acceptance of Terms</h3>
<p>By registering, accessing or using any part of ApnaNestSell ("Platform"), you confirm that you are at least 18 years of age, legally capable of entering into a binding contract, and agree to these Terms & Conditions and our Privacy Policy.</p>

<h3>2. User Roles</h3>
<p>ApnaNestSell offers three types of user accounts:</p>
<ul>
  <li><strong>Property Seekers:</strong> Users who browse and enquire about listed properties</li>
  <li><strong>Owners:</strong> Individual property owners who list their own properties</li>
  <li><strong>Brokers:</strong> Licensed real estate agents who manage listings on behalf of owners</li>
</ul>

<h3>3. Listing Guidelines</h3>
<p>All users who submit listings agree that:</p>
<ul>
  <li>The information provided is accurate, complete and up-to-date</li>
  <li>They have the legal right to list the property</li>
  <li>No fraudulent, misleading or duplicate listings will be submitted</li>
  <li>Listings are subject to approval by ApnaNestSell administrators</li>
  <li>Approved listings may be removed without notice if found to be in violation of these terms</li>
</ul>

<h3>4. Prohibited Activities</h3>
<p>Users must not:</p>
<ul>
  <li>Submit false, misleading or fraudulent property information</li>
  <li>Use the platform for spam, phishing or any illegal activities</li>
  <li>Harass, threaten or abuse other users or our staff</li>
  <li>Attempt to bypass or hack the platform security</li>
  <li>Scrape or reproduce platform content without written permission</li>
</ul>

<h3>5. Platform Liability</h3>
<p>ApnaNestSell acts as an intermediary platform and is not a party to any transaction between property owners, brokers and seekers. We do not guarantee the accuracy of user-submitted listings. We are not liable for any loss, damage or dispute arising from property transactions conducted through our platform.</p>

<h3>6. Intellectual Property</h3>
<p>All content on ApnaNestSell including logo, design, text and software is the intellectual property of ApnaNestSell. Unauthorized reproduction or distribution is strictly prohibited.</p>

<h3>7. Modifications</h3>
<p>ApnaNestSell reserves the right to modify these Terms & Conditions at any time. Continued use of the platform after changes constitutes acceptance of the revised terms.</p>

<h3>8. Governing Law</h3>
<p>These terms are governed by the laws of India. Any dispute arising shall be subject to the exclusive jurisdiction of the courts in India.</p>

<h3>9. Contact</h3>
<p>For any questions regarding these terms, please contact us at <strong>legal@apnanestsell.com</strong></p>',
  ],

  // 3. PRIVACY POLICY
  [
    'title'            => 'Privacy Policy',
    'slug'             => 'privacy-policy',
    'template'         => 'default',
    'status'           => 'published',
    'sort_order'       => 3,
    'is_system'        => true,
    'seo_title'        => 'Privacy Policy | ApnaNestSell',
    'meta_description' => 'Learn how ApnaNestSell collects, uses and protects your personal information. Your privacy and data security are our top priority.',
    'content'          => '<h2>Privacy Policy</h2>
<p><strong>Last Updated: September 2026</strong></p>
<p>At ApnaNestSell, your privacy is extremely important to us. This Privacy Policy explains how we collect, use, store and protect your personal information when you use our platform.</p>

<h3>1. Information We Collect</h3>
<p>We collect the following types of information:</p>
<ul>
  <li><strong>Registration Data:</strong> Name, email address, phone number, and password when you create an account</li>
  <li><strong>Profile Data:</strong> Profile photo, address, and professional details (for brokers)</li>
  <li><strong>Listing Data:</strong> Property details, photos, pricing and location submitted by owners and brokers</li>
  <li><strong>Usage Data:</strong> Pages visited, search queries, properties viewed and interaction history</li>
  <li><strong>Device Data:</strong> IP address, browser type, device type and operating system</li>
  <li><strong>Communication Data:</strong> Enquiry messages, contact form submissions and support requests</li>
</ul>

<h3>2. How We Use Your Information</h3>
<p>We use your information to:</p>
<ul>
  <li>Create and manage your account on ApnaNestSell</li>
  <li>Display and manage property listings</li>
  <li>Facilitate communication between property seekers, owners and brokers</li>
  <li>Send important notifications about your listings or enquiries</li>
  <li>Improve our platform features and user experience</li>
  <li>Detect and prevent fraud, spam and unauthorized access</li>
  <li>Comply with legal obligations</li>
</ul>

<h3>3. Information Sharing</h3>
<p>We do <strong>not sell</strong> your personal information to third parties. We may share your information only in the following circumstances:</p>
<ul>
  <li>With property seekers who request contact details of a listing owner/broker</li>
  <li>With payment processors for subscription or transaction processing</li>
  <li>With law enforcement when required by law</li>
  <li>With trusted service providers who assist in platform operations (under strict confidentiality agreements)</li>
</ul>

<h3>4. Data Security</h3>
<p>We implement industry-standard security measures including SSL encryption, secure servers, and regular security audits to protect your data from unauthorized access, alteration or disclosure.</p>

<h3>5. Cookies</h3>
<p>We use cookies and similar technologies to improve your browsing experience, remember your preferences and analyze platform usage. You can control cookie settings through your browser.</p>

<h3>6. Your Rights</h3>
<p>You have the right to:</p>
<ul>
  <li>Access, update or correct your personal information at any time via your account settings</li>
  <li>Request deletion of your account and associated data</li>
  <li>Opt out of marketing communications</li>
  <li>Lodge a complaint with the relevant data protection authority</li>
</ul>

<h3>7. Data Retention</h3>
<p>We retain your personal data for as long as your account is active or as required to provide services. After account deletion, we may retain certain data for legal compliance purposes for up to 3 years.</p>

<h3>8. Contact Us</h3>
<p>For privacy-related concerns or to exercise your rights, please contact our Data Protection Officer at <strong>privacy@apnanestsell.com</strong></p>',
  ],

  // 4. REFUND & CANCELLATION POLICY
  [
    'title'            => 'Refund & Cancellation Policy',
    'slug'             => 'condition-policy',
    'template'         => 'default',
    'status'           => 'published',
    'sort_order'       => 4,
    'is_system'        => true,
    'seo_title'        => 'Refund & Cancellation Policy | ApnaNestSell',
    'meta_description' => 'Understand the refund and cancellation policy for ApnaNestSell subscriptions and paid services.',
    'content'          => '<h2>Refund & Cancellation Policy</h2>
<p><strong>Last Updated: September 2026</strong></p>
<p>This policy outlines the terms for refunds and cancellations for paid services on ApnaNestSell, including broker subscription plans and listing boosts.</p>

<h3>1. Free Services</h3>
<p>Basic property searching and listing on ApnaNestSell is <strong>completely free</strong> for property seekers and owners. No refund policy applies to free services.</p>

<h3>2. Paid Subscription Plans (Brokers)</h3>
<p>Brokers may purchase premium subscription plans to access additional features and higher listing limits.</p>
<ul>
  <li><strong>Cancellation:</strong> You can cancel your subscription at any time. Cancellation takes effect at the end of the current billing period.</li>
  <li><strong>Refunds:</strong> Subscription fees are <strong>non-refundable</strong> once the billing cycle has commenced and platform access has been granted.</li>
  <li><strong>Exception:</strong> A full refund will be issued if you cancel within <strong>24 hours</strong> of purchase and have not used any premium features.</li>
</ul>

<h3>3. Listing Boosts & Featured Listings</h3>
<ul>
  <li>Fees paid for listing boosts or featured placements are <strong>non-refundable</strong> once the boost is activated.</li>
  <li>If a boost fails due to a platform error, we will issue a full refund or equivalent credit within 7 business days.</li>
</ul>

<h3>4. Refund Process</h3>
<p>To request a refund (where eligible), contact us at <strong>billing@apnanestsell.com</strong> within the eligible timeframe with your order details. Approved refunds are processed within <strong>7–10 business days</strong> to your original payment method.</p>

<h3>5. Account Suspension</h3>
<p>If your account is suspended or terminated due to a violation of our Terms & Conditions, no refund will be issued for any unused subscription period.</p>

<h3>6. Contact</h3>
<p>For billing and refund enquiries, email us at <strong>billing@apnanestsell.com</strong> or call our support line during business hours.</p>',
  ],

  // 5. SAFETY TIPS
  [
    'title'            => 'Safety Tips',
    'slug'             => 'safety-tips',
    'template'         => 'default',
    'status'           => 'published',
    'sort_order'       => 5,
    'is_system'        => true,
    'seo_title'        => 'Property Safety Tips | ApnaNestSell',
    'meta_description' => 'Stay safe while searching or listing properties on ApnaNestSell. Follow our essential safety tips to avoid fraud and scams in real estate transactions.',
    'content'          => '<h2>Safety Tips for Property Seekers & Owners</h2>
<p>At ApnaNestSell, your safety is our top priority. While we work hard to verify all listings and users on our platform, it is important to stay vigilant. Follow these safety tips to protect yourself during property transactions.</p>

<h3>🔍 For Property Seekers</h3>
<ul>
  <li><strong>Always verify the property in person</strong> before making any payment or signing any agreement</li>
  <li><strong>Never pay money upfront</strong> (token, advance, deposit) to someone you have not met in person and whose identity you have not verified</li>
  <li><strong>Verify owner/broker identity</strong> — ask for government-issued photo ID and cross-check listing details</li>
  <li><strong>Be cautious of prices that seem too good to be true</strong> — extremely low rents or prices in prime locations are often scam indicators</li>
  <li><strong>Avoid wire transfers or cryptocurrency payments</strong> for property transactions — use traceable methods</li>
  <li><strong>Visit the property multiple times</strong> — during different times of day, if possible</li>
  <li><strong>Read all documents carefully</strong> before signing a rent agreement or sale deed</li>
  <li><strong>Report suspicious listings</strong> using the "Report" button on any listing page</li>
</ul>

<h3>🏠 For Property Owners</h3>
<ul>
  <li><strong>Verify tenant/buyer identity</strong> — request government-issued photo ID and do a background check</li>
  <li><strong>Use a written rental agreement</strong> — a legal agreement protects both parties</li>
  <li><strong>Do not share sensitive documents</strong> like property ownership papers with unverified parties</li>
  <li><strong>Meet potential tenants/buyers in a safe, public place first</strong> before inviting them to the property</li>
  <li><strong>Trust your instincts</strong> — if something feels off about a prospect, it usually is</li>
  <li><strong>Do not accept advance payments</strong> without a proper receipt and legal agreement</li>
</ul>

<h3>🚨 Red Flags to Watch Out For</h3>
<ul>
  <li>Requests to deal outside the platform to avoid verification</li>
  <li>Pressure to make quick decisions or payments</li>
  <li>Property owners or brokers who refuse to meet in person</li>
  <li>Requests for personal financial information (bank account, OTPs)</li>
  <li>Listings with stolen or stock photos that do not match the actual property</li>
</ul>

<h3>📞 Report Fraud</h3>
<p>If you encounter any suspicious activity or fraudulent listing on ApnaNestSell, please report it immediately:</p>
<ul>
  <li>Use the <strong>"Report Listing"</strong> button on any property page</li>
  <li>Email us at <strong>safety@apnanestsell.com</strong></li>
  <li>Call our support team during business hours</li>
</ul>
<p>Together, we can keep ApnaNestSell safe and fraud-free for everyone.</p>',
  ],

  // 6. OWNER GUIDELINES
  [
    'title'            => 'Owner Guidelines',
    'slug'             => 'owner-guidelines',
    'template'         => 'default',
    'status'           => 'published',
    'sort_order'       => 6,
    'is_system'        => true,
    'seo_title'        => 'Property Owner Guidelines | ApnaNestSell',
    'meta_description' => 'Guidelines for property owners listing on ApnaNestSell. Learn how to create quality listings, manage enquiries and maintain your account properly.',
    'content'          => '<h2>Property Owner Guidelines</h2>
<p>Welcome to ApnaNestSell! As a property owner, following these guidelines will ensure your listing gets maximum visibility, genuine enquiries and quick approval from our verification team.</p>

<h3>1. Creating a Quality Listing</h3>
<ul>
  <li><strong>Write a clear, descriptive title</strong> — include property type, BHK, and location (e.g., "2BHK Furnished Flat for Rent in Koramangala, Bangalore")</li>
  <li><strong>Add a detailed description</strong> — mention unique features, nearby landmarks, connectivity and special amenities</li>
  <li><strong>Upload high-quality photos</strong> — add at least 5–10 real photos of all rooms, bathrooms, kitchen and exterior. Avoid stock images or photos from the internet.</li>
  <li><strong>Set a realistic price</strong> — research similar properties in your area to price competitively</li>
  <li><strong>Fill all required fields accurately</strong> — property type, area, floor, furnishing status, available date, etc.</li>
</ul>

<h3>2. Listing Approval</h3>
<p>After submission, your listing will be reviewed by our admin team within <strong>24–48 hours</strong>. Listings may be rejected if:</p>
<ul>
  <li>Photos are unclear, irrelevant, or taken from the internet</li>
  <li>Property details are incomplete or inaccurate</li>
  <li>Pricing is unrealistically high or suspiciously low</li>
  <li>Contact details are shared in the description (not allowed)</li>
</ul>

<h3>3. Managing Your Listing</h3>
<ul>
  <li>Keep your listing <strong>updated</strong> — mark it as rented/sold once the deal is done</li>
  <li>Respond to enquiries <strong>promptly</strong> — faster response leads to better visibility</li>
  <li>Update pricing seasonally to stay competitive</li>
  <li>Add new photos if the property has been renovated or furnished</li>
</ul>

<h3>4. Prohibited Content</h3>
<ul>
  <li>Do not list properties you do not own or have no legal authority to list</li>
  <li>Do not include phone numbers, emails or external links in the property description</li>
  <li>Do not post duplicate listings for the same property</li>
  <li>Do not use misleading photos or property details</li>
</ul>

<h3>5. Account Responsibility</h3>
<p>You are responsible for all activity under your account. Keep your login credentials secure. Report unauthorized access immediately to <strong>support@apnanestsell.com</strong></p>',
  ],

  // 7. USER / TENANT GUIDELINES
  [
    'title'            => 'Tenant & Buyer Guidelines',
    'slug'             => 'user-guidelines',
    'template'         => 'default',
    'status'           => 'published',
    'sort_order'       => 7,
    'is_system'        => true,
    'seo_title'        => 'Tenant & Buyer Guidelines | ApnaNestSell',
    'meta_description' => 'Guidelines for property seekers, tenants and buyers using ApnaNestSell. How to search, contact owners and stay safe during your property hunt.',
    'content'          => '<h2>Tenant & Buyer Guidelines</h2>
<p>Finding your perfect home or investment property is exciting! Follow these guidelines to get the best experience on ApnaNestSell and stay safe throughout your property search.</p>

<h3>1. Searching for Properties</h3>
<ul>
  <li>Use <strong>filters smartly</strong> — narrow down by location, BHK type, budget, furnishing type and amenities to find the best matches</li>
  <li><strong>Shortlist multiple properties</strong> — add your favourites to Wishlist and compare before deciding</li>
  <li>Use the <strong>map view</strong> to check proximity to your workplace, schools and metro stations</li>
  <li>Read the full property description and check all photos before contacting the owner</li>
</ul>

<h3>2. Contacting Owners & Brokers</h3>
<ul>
  <li>Be <strong>professional and respectful</strong> when communicating with owners and brokers</li>
  <li>Clearly state your requirements — move-in date, number of occupants, budget flexibility</li>
  <li>Do not share unnecessary personal or financial information in initial conversations</li>
  <li>Always confirm appointments before visiting a property</li>
</ul>

<h3>3. Property Visits</h3>
<ul>
  <li><strong>Visit before you commit</strong> — never rent or buy a property you have not personally visited</li>
  <li>Visit during daylight hours for a clearer view of the property and surroundings</li>
  <li>Check water supply, electricity, internet connectivity and building facilities during the visit</li>
  <li>If possible, meet existing tenants in the building to get an honest review</li>
</ul>

<h3>4. Making a Decision</h3>
<ul>
  <li>Do not make payments or sign agreements under pressure — take your time</li>
  <li>Always <strong>get everything in writing</strong> — rent agreement, payment receipts, terms agreed upon</li>
  <li>For sale properties, verify all <strong>legal documents</strong> (title deed, encumbrance certificate, RERA registration) before proceeding</li>
  <li>Consider consulting a local real estate lawyer for sale transactions</li>
</ul>

<h3>5. Responsible Use of Platform</h3>
<ul>
  <li>Do not submit fake enquiries or spam owners/brokers</li>
  <li>Report listings that appear fake, misleading or suspicious</li>
  <li>Do not share your ApnaNestSell account login with others</li>
</ul>',
  ],

  // 8. CAREERS
  [
    'title'            => 'Careers at ApnaNestSell',
    'slug'             => 'careers',
    'template'         => 'default',
    'status'           => 'published',
    'sort_order'       => 8,
    'is_system'        => false,
    'seo_title'        => 'Careers | Join the ApnaNestSell Team',
    'meta_description' => 'Join the ApnaNestSell team! We are hiring passionate people in technology, sales, marketing and operations to help us transform real estate in India.',
    'content'          => '<h2>Careers at ApnaNestSell</h2>
<p>At <strong>ApnaNestSell</strong>, we are on a mission to make property search in India simpler, smarter and more transparent. We are a fast-growing team of passionate individuals who believe technology can transform the real estate sector for millions of Indians.</p>
<p>If you are driven, creative and want to build something meaningful — we would love to have you on our team!</p>

<h3>🚀 Why Work With Us?</h3>
<ul>
  <li>Work on a product that <strong>impacts millions of people</strong> across India every day</li>
  <li><strong>Fast-paced, startup environment</strong> with room to grow quickly</li>
  <li>Competitive salary, performance bonuses and ESOPs for core team members</li>
  <li>Flexible working hours and remote-friendly culture</li>
  <li>Learning-first culture — we invest in your growth</li>
  <li>A team that is collaborative, diverse and fun to work with</li>
</ul>

<h3>📋 Current Openings</h3>

<h4>Technology</h4>
<ul>
  <li>Full Stack Laravel Developer (2–4 years experience)</li>
  <li>React / Vue.js Frontend Developer</li>
  <li>Mobile App Developer (React Native)</li>
  <li>DevOps & Cloud Engineer</li>
</ul>

<h4>Product & Design</h4>
<ul>
  <li>Product Manager</li>
  <li>UI/UX Designer</li>
</ul>

<h4>Sales & Business Development</h4>
<ul>
  <li>City Sales Executive (Multiple Cities)</li>
  <li>Broker Partnership Manager</li>
  <li>Enterprise Sales Manager</li>
</ul>

<h4>Marketing</h4>
<ul>
  <li>Digital Marketing Executive (SEO/SEM)</li>
  <li>Social Media Manager</li>
  <li>Content Writer (Real Estate)</li>
</ul>

<h4>Customer Support</h4>
<ul>
  <li>Customer Success Executive</li>
  <li>Community Manager</li>
</ul>

<h3>📩 How to Apply</h3>
<p>Send your resume and a brief cover letter to <strong>careers@apnanestsell.com</strong> with the subject line: <em>"Application — [Job Title]"</em></p>
<p>We review all applications and respond within 5–7 business days. We are an equal opportunity employer and welcome candidates from all backgrounds.</p>',
  ],

];

foreach ($pages as $page) {
    CmsPage::updateOrCreate(
        ['slug' => $page['slug']],
        $page
    );
    echo "  ✓ " . $page['title'] . " ({$page['slug']})\n";
}

echo "\n============================\n";
echo "Total CMS Pages: " . CmsPage::count() . "\n";
echo "============================\n";
