<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\CmsPage;

echo "Adding more CMS Pages...\n\n";

$pages = [

  // ==================== OWNER PAGES ====================

  [
    'title'            => 'How to List Your Property',
    'slug'             => 'how-to-list-property',
    'template'         => 'default',
    'status'           => 'published',
    'sort_order'       => 10,
    'is_system'        => false,
    'seo_title'        => 'How to List Your Property for Rent or Sale | ApnaNestSell',
    'meta_description' => 'Step-by-step guide for property owners to list their property for rent or sale on ApnaNestSell. Tips to create the perfect listing and get genuine enquiries fast.',
    'content'          => '<h2>How to List Your Property on ApnaNestSell</h2>
<p>Listing your property on ApnaNestSell is quick, easy and free! Follow this step-by-step guide to create the perfect listing and start receiving genuine enquiries.</p>

<h3>Step 1: Create Your Owner Account</h3>
<ul>
  <li>Click <strong>"Register"</strong> on the top-right corner of the website</li>
  <li>Select <strong>"Owner"</strong> as your account type</li>
  <li>Enter your name, email, phone number and create a password</li>
  <li>Verify your email and mobile number via OTP</li>
  <li>Your account is ready!</li>
</ul>

<h3>Step 2: Go to Your Dashboard</h3>
<p>After login, go to your <strong>Owner Dashboard</strong>. Click on <strong>"Add New Listing"</strong> to start the property listing process.</p>

<h3>Step 3: Choose Listing Purpose</h3>
<p>First, select the purpose of your listing:</p>
<ul>
  <li><strong>Rent Out</strong> — If you want to put your property on rent</li>
  <li><strong>Sell Property</strong> — If you want to sell your property</li>
</ul>
<p>Based on your selection, relevant fields will be shown automatically.</p>

<h3>Step 4: Fill Basic Information</h3>
<ul>
  <li>Property Title (make it descriptive and location-specific)</li>
  <li>Property Type — Flat, House, Villa, Shop, Office, Plot, etc.</li>
  <li>BHK / Configuration</li>
  <li>Full property description with highlights and nearby landmarks</li>
</ul>

<h3>Step 5: Add Location Details</h3>
<ul>
  <li>Full address, locality, city, state and pincode</li>
  <li>Landmark for easy navigation</li>
  <li>Pin location on map (optional but recommended)</li>
</ul>

<h3>Step 6: Property Specifications</h3>
<p>For <strong>Rent Out</strong>:</p>
<ul>
  <li>Number of bedrooms, bathrooms, balconies</li>
  <li>Carpet area and built-up area (in sq ft)</li>
  <li>Floor number and total floors in building</li>
  <li>Furnishing type — Furnished, Semi-Furnished, Unfurnished</li>
  <li>Available from date, preferred tenant type</li>
</ul>
<p>For <strong>Sell Property</strong>:</p>
<ul>
  <li>All above + Possession status, property age, RERA registration (if applicable)</li>
  <li>Ownership type — Freehold / Leasehold</li>
</ul>

<h3>Step 7: Amenities & Features</h3>
<p>Select all available amenities — Parking, Lift, Security, Power Backup, Swimming Pool, Gym, etc. More amenities = more enquiries!</p>

<h3>Step 8: Pricing Details</h3>
<p>For <strong>Rent</strong>: Monthly rent, security deposit, maintenance charges</p>
<p>For <strong>Sale</strong>: Asking price, price negotiability, other charges</p>

<h3>Step 9: Upload Photos</h3>
<ul>
  <li>Upload at least <strong>5–10 real photos</strong> of the property</li>
  <li>Cover all rooms — bedroom, living room, kitchen, bathroom, balcony</li>
  <li>Add exterior and building entrance photos</li>
  <li><strong>Tip:</strong> Good quality photos get 3x more enquiries!</li>
</ul>

<h3>Step 10: Submit & Wait for Approval</h3>
<p>Review all details, then click <strong>"Publish Listing"</strong>. Our admin team will verify your listing within <strong>24–48 hours</strong>. Once approved, your listing goes live and you start receiving enquiries!</p>

<h3>Pro Tips for More Enquiries</h3>
<ul>
  <li>Use a clear, specific title with location name</li>
  <li>Upload bright, clean photos (not dark or blurry)</li>
  <li>Respond to enquiries within 1 hour for best results</li>
  <li>Keep pricing competitive with similar properties nearby</li>
  <li>Update your listing regularly to stay at the top of search results</li>
</ul>',
  ],

  [
    'title'            => 'Owner Subscription & Plans',
    'slug'             => 'owner-plans',
    'template'         => 'default',
    'status'           => 'published',
    'sort_order'       => 11,
    'is_system'        => false,
    'seo_title'        => 'Owner Plans & Pricing | ApnaNestSell',
    'meta_description' => 'Explore free and premium plans for property owners on ApnaNestSell. List your property for rent or sale and reach thousands of genuine buyers and tenants.',
    'content'          => '<h2>Owner Plans & Pricing</h2>
<p>ApnaNestSell offers flexible plans for property owners — from completely free basic listings to premium boosted placements to reach more genuine seekers faster.</p>

<h3>🆓 Free Plan</h3>
<p>Perfect for owners with 1–2 properties who want to test the platform.</p>
<ul>
  <li>1 active listing at a time</li>
  <li>Basic listing with photos and description</li>
  <li>Standard search visibility</li>
  <li>Receive enquiries from verified seekers</li>
  <li>Access to owner dashboard</li>
  <li><strong>Price: Free forever</strong></li>
</ul>

<h3>⭐ Standard Plan</h3>
<p>Best for owners with multiple properties who want better visibility.</p>
<ul>
  <li>Up to <strong>5 active listings</strong></li>
  <li>Priority placement in search results</li>
  <li>Featured badge on listings</li>
  <li>SMS + Email notifications for new enquiries</li>
  <li>Listing performance analytics</li>
  <li><strong>Contact us for pricing</strong></li>
</ul>

<h3>💎 Premium Plan</h3>
<p>For owners with multiple properties who need maximum exposure.</p>
<ul>
  <li>Up to <strong>20 active listings</strong></li>
  <li>Top search placement (above regular listings)</li>
  <li>Homepage featured listing (rotation)</li>
  <li>Dedicated account manager support</li>
  <li>Priority admin verification (within 6 hours)</li>
  <li>Detailed analytics and reports</li>
  <li><strong>Contact us for pricing</strong></li>
</ul>

<p>To upgrade your plan or get a custom quote for multiple properties, please contact us at <strong>owners@apnanestsell.com</strong></p>',
  ],

  // ==================== BROKER PAGES ====================

  [
    'title'            => 'How to Become a Verified Broker',
    'slug'             => 'become-a-broker',
    'template'         => 'default',
    'status'           => 'published',
    'sort_order'       => 20,
    'is_system'        => false,
    'seo_title'        => 'Become a Verified Broker | ApnaNestSell',
    'meta_description' => 'Join ApnaNestSell as a verified real estate broker. List unlimited properties, get premium leads and grow your real estate business across India.',
    'content'          => '<h2>Become a Verified Broker on ApnaNestSell</h2>
<p>Are you a real estate agent or broker looking to grow your business? ApnaNestSell gives you access to thousands of genuine property seekers every day. Join our growing network of verified brokers across India!</p>

<h3>Why Join as a Broker?</h3>
<ul>
  <li>🏘️ List multiple properties for <strong>rent and sale</strong> from one dashboard</li>
  <li>📞 Get direct leads from <strong>verified property seekers</strong></li>
  <li>🌐 Reach buyers and tenants across <strong>500+ cities</strong> in India</li>
  <li>⭐ Build your personal brand with a <strong>verified broker profile</strong></li>
  <li>📊 Track all your listings and enquiries in one place</li>
  <li>💰 <strong>Zero commission</strong> to ApnaNestSell — earn your full brokerage</li>
</ul>

<h3>Eligibility Criteria</h3>
<ul>
  <li>Must be a licensed real estate professional or have relevant experience</li>
  <li>RERA registration is strongly preferred (and required for certain cities)</li>
  <li>Valid government-issued photo ID (Aadhaar, PAN, Passport)</li>
  <li>Active mobile number and email address</li>
</ul>

<h3>Step-by-Step Registration Process</h3>
<ol>
  <li>Click <strong>"Register"</strong> and select <strong>"Broker"</strong> as your account type</li>
  <li>Fill in your personal and professional details</li>
  <li>Upload your RERA certificate and government ID for verification</li>
  <li>Our team verifies your profile within <strong>24–48 hours</strong></li>
  <li>Once approved, you get access to the full Broker Dashboard</li>
  <li>Choose a subscription plan and start listing properties immediately</li>
</ol>

<h3>Broker Dashboard Features</h3>
<ul>
  <li>Manage all your property listings in one place</li>
  <li>View all enquiries with seeker contact details</li>
  <li>Track listing performance — views, clicks, enquiry count</li>
  <li>Save draft listings and publish when ready</li>
  <li>Manage your public broker profile and reviews</li>
  <li>Access to premium listing features (featured, boosted)</li>
</ul>

<h3>Ready to Join?</h3>
<p>Register today and start growing your real estate business with ApnaNestSell. For partnership enquiries, contact us at <strong>brokers@apnanestsell.com</strong></p>',
  ],

  [
    'title'            => 'Broker Guidelines',
    'slug'             => 'broker-guidelines',
    'template'         => 'default',
    'status'           => 'published',
    'sort_order'       => 21,
    'is_system'        => false,
    'seo_title'        => 'Broker Guidelines | ApnaNestSell',
    'meta_description' => 'Official guidelines for real estate brokers on ApnaNestSell. Learn listing standards, professional conduct rules and how to manage your broker account.',
    'content'          => '<h2>Broker Guidelines</h2>
<p>As a verified broker on ApnaNestSell, you represent both your personal brand and our platform to thousands of property seekers. Please follow these guidelines to maintain your account in good standing and provide the best experience to clients.</p>

<h3>1. Listing Standards</h3>
<ul>
  <li>Only list properties for which you have a <strong>valid mandate or written agreement</strong> from the property owner</li>
  <li>All property details must be <strong>accurate and up-to-date</strong></li>
  <li>Upload <strong>original, real photos</strong> of the property — no stock images or photos from other listings</li>
  <li>Pricing must be <strong>realistic and consistent</strong> with market rates</li>
  <li>Do not list the same property multiple times (duplicate listings will be removed)</li>
  <li>Mark properties as Rented/Sold immediately once the deal is closed</li>
</ul>

<h3>2. Professional Conduct</h3>
<ul>
  <li>Respond to all enquiries <strong>within 24 hours</strong></li>
  <li>Communicate professionally and respectfully with all clients</li>
  <li>Do not misrepresent property features, pricing or legal status to clients</li>
  <li>Never share personal financial details of clients without their explicit consent</li>
  <li>Disclose your brokerage fees to clients upfront and transparently</li>
</ul>

<h3>3. RERA Compliance</h3>
<ul>
  <li>Ensure all commercial projects you list have valid <strong>RERA registration</strong></li>
  <li>Display RERA registration number on applicable listings as required by law</li>
  <li>Keep your own RERA certificate updated and valid</li>
</ul>

<h3>4. Prohibited Activities</h3>
<ul>
  <li>Do NOT list properties without owner authorization</li>
  <li>Do NOT share client data with third parties</li>
  <li>Do NOT make false or exaggerated claims about any property</li>
  <li>Do NOT demand payment or commissions from property seekers using the ApnaNestSell platform</li>
  <li>Do NOT create multiple broker accounts</li>
</ul>

<h3>5. Account Suspension Policy</h3>
<p>ApnaNestSell reserves the right to suspend or permanently ban broker accounts for:</p>
<ul>
  <li>Repeated violations of listing standards</li>
  <li>Verified complaints from property seekers or owners</li>
  <li>Fraudulent or misleading listings</li>
  <li>Non-renewal of subscription without clearing outstanding dues</li>
</ul>

<h3>6. Support</h3>
<p>For any account or listing related issues, contact our Broker Support team at <strong>broker-support@apnanestsell.com</strong> or use the Help section in your dashboard.</p>',
  ],

  // ==================== USER / TENANT / BUYER PAGES ====================

  [
    'title'            => 'Renting a Property — Complete Guide',
    'slug'             => 'rental-guide',
    'template'         => 'default',
    'status'           => 'published',
    'sort_order'       => 30,
    'is_system'        => false,
    'seo_title'        => 'Complete Guide to Renting a Property in India | ApnaNestSell',
    'meta_description' => 'Everything you need to know about renting a property in India — from finding the right flat to signing the rental agreement. Your complete rental guide.',
    'content'          => '<h2>Complete Guide to Renting a Property in India</h2>
<p>Renting a home for the first time can feel overwhelming. This guide walks you through everything — from starting your search to moving in safely and legally.</p>

<h3>Step 1: Define Your Requirements</h3>
<p>Before you start searching, be clear about:</p>
<ul>
  <li><strong>Budget:</strong> Monthly rent you can afford (ideally not more than 30% of your income)</li>
  <li><strong>Location:</strong> Close to office, school or metro station</li>
  <li><strong>Size:</strong> BHK type — 1BHK, 2BHK, studio, independent floor?</li>
  <li><strong>Furnishing:</strong> Furnished, Semi-Furnished or Unfurnished</li>
  <li><strong>Preferred move-in date</strong></li>
</ul>

<h3>Step 2: Search Smartly on ApnaNestSell</h3>
<ul>
  <li>Use the search bar with your <strong>preferred location or pincode</strong></li>
  <li>Apply filters — BHK type, rent range, furnishing, amenities</li>
  <li>Use <strong>map view</strong> to check distance to key locations</li>
  <li>Shortlist at least 5–6 properties to compare</li>
  <li>Add favorites to your <strong>Wishlist</strong> for easy reference</li>
</ul>

<h3>Step 3: Visit Properties</h3>
<ul>
  <li>Schedule visits for at least 3 shortlisted properties</li>
  <li>Check water supply, electricity, ventilation, internet signal</li>
  <li>Inspect for seepage, broken fixtures, pest issues</li>
  <li>Check building amenities — parking, lift, security, power backup</li>
  <li>Speak to existing tenants for an honest review</li>
</ul>

<h3>Step 4: Negotiate Rent</h3>
<ul>
  <li>Compare with similar properties in the locality</li>
  <li>Negotiate security deposit (typically 2–6 months rent)</li>
  <li>Clarify who pays maintenance — owner or tenant</li>
  <li>Confirm notice period for vacating (typically 1–3 months)</li>
</ul>

<h3>Step 5: Sign the Rental Agreement</h3>
<p>A rental agreement is a legal document. Ensure it includes:</p>
<ul>
  <li>Full names of owner and tenant with IDs</li>
  <li>Complete property address</li>
  <li>Rent amount and due date</li>
  <li>Security deposit amount and refund terms</li>
  <li>Lease duration and renewal terms</li>
  <li>Maintenance responsibilities</li>
  <li>Notice period for early termination</li>
  <li>Rules for pet ownership, subletting, etc.</li>
</ul>
<p><strong>Get the agreement registered</strong> at your local Sub-Registrar office for properties with 11+ month leases — it adds legal protection for both parties.</p>

<h3>Step 6: Move In Checklist</h3>
<ul>
  <li>Take photos of the property condition before moving in</li>
  <li>Document any existing damage in writing with the owner</li>
  <li>Get all receipts for security deposit and rent payments</li>
  <li>Collect all keys and access cards</li>
  <li>Update your address for Aadhaar, bank accounts, etc.</li>
</ul>',
  ],

  [
    'title'            => 'Home Buying Guide',
    'slug'             => 'home-buying-guide',
    'template'         => 'default',
    'status'           => 'published',
    'sort_order'       => 31,
    'is_system'        => false,
    'seo_title'        => 'Home Buying Guide India | Tips for First-Time Buyers | ApnaNestSell',
    'meta_description' => 'Complete home buying guide for first-time buyers in India. Learn how to search, evaluate, finance and legally purchase a property with confidence on ApnaNestSell.',
    'content'          => '<h2>Home Buying Guide — Your Complete Reference</h2>
<p>Buying a home is one of the biggest financial decisions of your life. This guide will help you navigate the entire process — from setting a budget to getting the keys to your dream home.</p>

<h3>Step 1: Set Your Budget</h3>
<ul>
  <li>Calculate your total available funds — savings + home loan eligibility</li>
  <li>Home loan eligibility is typically <strong>60–70x your monthly salary</strong></li>
  <li>Keep additional budget for registration fees (5–7%), stamp duty (3–7%), GST (for under-construction), interior and moving costs</li>
  <li>Get a <strong>pre-approved home loan</strong> from your bank before starting property visits</li>
</ul>

<h3>Step 2: Choose the Right Property Type</h3>
<ul>
  <li><strong>Ready-to-move:</strong> Can move in immediately, no construction risk, GST not applicable</li>
  <li><strong>Under-construction:</strong> Lower price, pay in installments, but delivery risk and GST applicable</li>
  <li><strong>Resale property:</strong> Established neighbourhood, but check age and legal status carefully</li>
</ul>

<h3>Step 3: Research Locations</h3>
<ul>
  <li>Check proximity to workplace, schools, hospitals and metro connectivity</li>
  <li>Research planned infrastructure — metro expansion, expressways, commercial hubs</li>
  <li>Check flood, earthquake or pollution risk for the area</li>
  <li>Visit the locality at different times — morning, evening, weekends</li>
</ul>

<h3>Step 4: Verify Legal Documents</h3>
<p>This is the most critical step. Check:</p>
<ul>
  <li><strong>Title Deed</strong> — confirms seller has clear ownership</li>
  <li><strong>Encumbrance Certificate</strong> — confirms property is free from loans/legal disputes</li>
  <li><strong>RERA Registration</strong> — mandatory for new projects, check at your state RERA website</li>
  <li><strong>Approved Building Plan</strong> — ensure construction is as per approved plan</li>
  <li><strong>Occupancy Certificate (OC)</strong> — mandatory for completed buildings</li>
  <li><strong>No Objection Certificates (NOC)</strong> from electricity, water and other authorities</li>
</ul>
<p><strong>Always hire a real estate lawyer</strong> to verify documents before making payment.</p>

<h3>Step 5: Negotiate the Price</h3>
<ul>
  <li>Research recent sale prices of similar properties in the same locality</li>
  <li>Inspect for any repairs or renovation needed — use as negotiation leverage</li>
  <li>Negotiate stamp duty, registration charges and furniture inclusion</li>
</ul>

<h3>Step 6: Home Loan Application</h3>
<ul>
  <li>Apply to multiple banks/NBFCs and compare interest rates</li>
  <li>Submit: salary slips, ITR, bank statements, property documents</li>
  <li>The bank will conduct its own property valuation and legal check</li>
  <li>Loan disbursement for ready-to-move: one shot; Under-construction: stage-wise</li>
</ul>

<h3>Step 7: Registration & Possession</h3>
<ul>
  <li>Pay stamp duty and registration fees at the Sub-Registrar office</li>
  <li>Both buyer and seller must be present with original ID documents</li>
  <li>Get the Sale Deed registered — this makes you the legal owner</li>
  <li>Collect all original documents, keys and utility connection papers</li>
</ul>',
  ],

  // ==================== GENERAL / LEGAL PAGES ====================

  [
    'title'            => 'Disclaimer',
    'slug'             => 'disclaimer',
    'template'         => 'default',
    'status'           => 'published',
    'sort_order'       => 40,
    'is_system'        => false,
    'seo_title'        => 'Disclaimer | ApnaNestSell',
    'meta_description' => 'Read the disclaimer for ApnaNestSell. Understand the limitations of our platform and our role as an intermediary in property transactions.',
    'content'          => '<h2>Disclaimer</h2>
<p><strong>Last Updated: September 2026</strong></p>

<h3>Platform Role</h3>
<p>ApnaNestSell is an online property listing platform that acts as an <strong>intermediary</strong> between property owners, brokers and seekers. We do not own, sell, rent or manage any of the properties listed on our platform.</p>

<h3>Information Accuracy</h3>
<p>All property information, photos, pricing and details on ApnaNestSell are submitted by property owners and brokers. While we verify listings before publishing, we do not guarantee the absolute accuracy, completeness or current availability of any listing. Property details may change without notice.</p>
<p>Users are strongly advised to <strong>independently verify all property information</strong> before making any financial commitment or signing any agreement.</p>

<h3>No Legal Advice</h3>
<p>The guides, articles and information provided on ApnaNestSell are for general informational purposes only and do not constitute legal, financial or investment advice. Please consult a qualified professional for legal and financial decisions related to property transactions.</p>

<h3>Third-Party Links</h3>
<p>Our platform may contain links to third-party websites. We are not responsible for the content, privacy practices or accuracy of information on any external websites.</p>

<h3>Transaction Liability</h3>
<p>ApnaNestSell is not a party to any transaction between property owners, brokers and seekers. We are not liable for any loss, damage, fraud, dispute or dissatisfaction arising from property transactions conducted through connections made on our platform.</p>

<h3>Changes to Disclaimer</h3>
<p>We reserve the right to update this disclaimer at any time. Continued use of the platform after updates constitutes acceptance of the revised disclaimer.</p>

<h3>Contact</h3>
<p>For any queries, reach us at <strong>legal@apnanestsell.com</strong></p>',
  ],

  [
    'title'            => 'Cookie Policy',
    'slug'             => 'cookie-policy',
    'template'         => 'default',
    'status'           => 'published',
    'sort_order'       => 41,
    'is_system'        => false,
    'seo_title'        => 'Cookie Policy | ApnaNestSell',
    'meta_description' => 'Learn how ApnaNestSell uses cookies to improve your browsing experience and platform performance.',
    'content'          => '<h2>Cookie Policy</h2>
<p><strong>Last Updated: September 2026</strong></p>
<p>This Cookie Policy explains what cookies are, how ApnaNestSell uses them, and how you can manage your cookie preferences.</p>

<h3>What Are Cookies?</h3>
<p>Cookies are small text files stored on your device by your web browser when you visit a website. They help websites remember information about your visit, making your experience smoother and more personalized.</p>

<h3>Types of Cookies We Use</h3>

<h4>1. Essential Cookies</h4>
<p>These cookies are necessary for the platform to function properly. They include:</p>
<ul>
  <li>Session cookies to keep you logged in</li>
  <li>Security cookies to prevent CSRF attacks</li>
  <li>Preference cookies to remember your city and language settings</li>
</ul>
<p>You cannot disable essential cookies as they are required for core functionality.</p>

<h4>2. Analytics Cookies</h4>
<p>These help us understand how users interact with our platform — which pages are most visited, how users navigate, and where improvements are needed. We use this data in aggregate form only.</p>

<h4>3. Functional Cookies</h4>
<p>These cookies remember your preferences such as recently viewed properties, saved search filters and wishlist items to provide a personalized experience.</p>

<h4>4. Marketing Cookies</h4>
<p>These may be used to show relevant property advertisements on other websites you visit. We work with advertising partners who may set cookies for this purpose.</p>

<h3>How to Manage Cookies</h3>
<p>You can control and delete cookies through your browser settings:</p>
<ul>
  <li><strong>Chrome:</strong> Settings > Privacy and Security > Cookies</li>
  <li><strong>Firefox:</strong> Options > Privacy & Security > Cookies</li>
  <li><strong>Safari:</strong> Preferences > Privacy > Cookies</li>
  <li><strong>Edge:</strong> Settings > Privacy, search and services > Cookies</li>
</ul>
<p>Note: Disabling certain cookies may affect the functionality of ApnaNestSell.</p>

<h3>Contact</h3>
<p>For questions about our cookie practices, contact us at <strong>privacy@apnanestsell.com</strong></p>',
  ],

  [
    'title'            => 'Help & Support',
    'slug'             => 'help-support',
    'template'         => 'default',
    'status'           => 'published',
    'sort_order'       => 42,
    'is_system'        => false,
    'seo_title'        => 'Help & Support | ApnaNestSell',
    'meta_description' => 'Get help with your ApnaNestSell account, listings, enquiries and more. Contact our support team or browse common solutions.',
    'content'          => '<h2>Help & Support</h2>
<p>We are here to help! Whether you are a property seeker, owner or broker, our support team is available to assist you with any issue or question.</p>

<h3>Frequently Asked Questions</h3>
<p>Before contacting us, check our <a href="/faq">FAQ page</a> — most common questions are already answered there.</p>

<h3>Common Issues & Solutions</h3>

<h4>Account Issues</h4>
<ul>
  <li><strong>Forgot password?</strong> Click "Forgot Password" on the login page and reset via email OTP</li>
  <li><strong>Cannot verify phone?</strong> Check if you entered the correct number. Resend OTP after 60 seconds</li>
  <li><strong>Account suspended?</strong> Contact us at support@apnanestsell.com for details</li>
</ul>

<h4>Listing Issues (Owners & Brokers)</h4>
<ul>
  <li><strong>Listing under review for too long?</strong> Allow 24–48 hours. If not resolved, email us with your listing ID</li>
  <li><strong>Listing rejected?</strong> Check the rejection reason in your dashboard and correct the issue before resubmitting</li>
  <li><strong>Cannot upload photos?</strong> Ensure photos are JPG/PNG format and under 5MB each</li>
  <li><strong>Want to edit an approved listing?</strong> Go to My Listings > Edit. Edited listings may re-enter review</li>
</ul>

<h4>Enquiry Issues (Seekers)</h4>
<ul>
  <li><strong>Owner not responding?</strong> Try calling directly or send a follow-up message after 24 hours</li>
  <li><strong>Contact details not visible?</strong> Ensure you are logged in to view full contact details</li>
  <li><strong>Want to report a listing?</strong> Use the Report button on the property page</li>
</ul>

<h3>Contact Our Support Team</h3>
<p>If your issue is not listed above, reach us through:</p>
<ul>
  <li>📧 <strong>Email:</strong> support@apnanestsell.com</li>
  <li>📞 <strong>Phone:</strong> +91-XXXXX-XXXXX (Mon–Sat, 9 AM – 6 PM IST)</li>
  <li>💬 <strong>Live Chat:</strong> Available on the website (bottom-right corner)</li>
</ul>

<h3>Reporting Fraud</h3>
<p>If you suspect fraud or a fake listing, email us at <strong>safety@apnanestsell.com</strong> with the listing URL and details. We investigate all reports within 24 hours.</p>

<h3>Grievance Officer</h3>
<p>As per IT Act 2000, our Grievance Officer can be reached at:<br>
<strong>grievance@apnanestsell.com</strong><br>
Response time: within 5 business days</p>',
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
echo "Total CMS Pages now: " . CmsPage::count() . "\n";
echo "============================\n";
