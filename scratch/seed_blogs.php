<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Blog;
use Illuminate\Support\Str;

$blogsData = [
    [
        'title' => '10 Essential Things to Check Before Renting a Flat in India',
        'slug' => '10-essential-things-to-check-before-renting-a-flat-in-india',
        'image' => 'https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?auto=format&fit=crop&w=1200&q=80',
        'meta_title' => 'Checklist for Renting an Apartment: What Tenants Must Inspect',
        'meta_description' => 'Moving into a new rental flat? Here is a comprehensive 10-point checklist covering water supply, electricals, security deposit terms, and agreement clauses.',
        'meta_keywords' => 'renting flat, tenant checklist, rent agreement, apartment rent tips, security deposit India',
        'is_published' => true,
        'content' => <<<EOT
<p class="lead font-medium text-slate-700 mb-4">Finding the perfect rental home can be thrilling, but signing a lease without inspecting the critical fine print can turn your dream home into an everyday headache. Here is a definitive checklist every tenant must verify before transferring any deposit money.</p>

<h3 class="text-lg font-bold text-slate-900 mt-6 mb-2">1. Water Supply & Pressure</h3>
<p class="mb-4">Always turn on the bathroom and kitchen taps during your visit. Check if water is available 24x7 or only during restricted morning and evening hours. Ask if the building relies on Municipal Corporation water, borewell supply, or private water tankers during summer months.</p>

<h3 class="text-lg font-bold text-slate-900 mt-6 mb-2">2. Mobile Network & High-Speed Internet Connectivity</h3>
<p class="mb-4">With remote working and streaming being routine, test your mobile network signal in every bedroom and the balcony. Check which fiber optic broadband providers (such as JioFiber, Airtel Xstream, or local cable) have active junction boxes in the building.</p>

<h3 class="text-lg font-bold text-slate-900 mt-6 mb-2">3. Maintenance Charges: Included or Extra?</h3>
<p class="mb-4">Clarify with the landlord whether the monthly rent includes the society maintenance charges. Unexpected monthly maintenance bills of ₹2,000–₹5,000 can disrupt your planned monthly budget.</p>

<h3 class="text-lg font-bold text-slate-900 mt-6 mb-2">4. Electricity Meter & Pending Utility Dues</h3>
<p class="mb-4">Verify the separate sub-meter or consumer number. Check whether the previous tenant has cleared all electricity and piped gas (PNG) dues to prevent disconnection notices later.</p>

<h3 class="text-lg font-bold text-slate-900 mt-6 mb-2">5. Security Deposit Deductions and Refund Terms</h3>
<p class="mb-4">Ensure the agreement clearly defines painting deductions and expected wear-and-tear. Avoid ambiguous verbal commitments; make sure the refund timeline is documented in the rental agreement.</p>
EOT
    ],
    [
        'title' => 'Step-by-Step Guide to Buying Your First Home: From Budgeting to Registry',
        'slug' => 'step-by-step-guide-to-buying-your-first-home-in-india',
        'image' => 'https://images.unsplash.com/photo-1560518883-ce09059eeffa?auto=format&fit=crop&w=1200&q=80',
        'meta_title' => 'First-Time Home Buyer Guide: From Loan Approval to Final Registry',
        'meta_description' => 'A complete beginner roadmap for buying property in India: financial budgeting, loan pre-approval, RERA checks, document verification, and legal registry.',
        'meta_keywords' => 'first home buyer, property buying guide, home loan pre-approval, property registry, stamp duty India',
        'is_published' => true,
        'content' => <<<EOT
<p class="lead font-medium text-slate-700 mb-4">Purchasing your first home is one of the most substantial financial milestones in life. Navigating legal documents, bank approvals, and builder agreements can seem daunting without a structured approach.</p>

<h3 class="text-lg font-bold text-slate-900 mt-6 mb-2">Phase 1: Financial Preparedness & Loan Pre-Approval</h3>
<p class="mb-4">Before touring properties, assess your total budget. Most banks finance up to 80-85% of property value. Keep at least 15-20% saved for the down payment, plus an additional 7-10% for stamp duty, registration charges, and interior setup.</p>

<h3 class="text-lg font-bold text-slate-900 mt-6 mb-2">Phase 2: RERA Verification & Title Search</h3>
<p class="mb-4">Always verify the project's unique RERA registration ID on the state RERA portal. Check that the builder has valid sanctions, land title clearance, and environmental approvals without pending litigation.</p>

<h3 class="text-lg font-bold text-slate-900 mt-6 mb-2">Phase 3: Ready-to-Move vs Under-Construction</h3>
<p class="mb-4">While ready-to-move homes save you rental costs and eliminate construction delivery risks, under-construction properties often offer flexible milestone payment schemes and lower entry rates.</p>

<h3 class="text-lg font-bold text-slate-900 mt-6 mb-2">Phase 4: Sale Deed & Sub-Registrar Registration</h3>
<p class="mb-4">Execute the final sale deed at the local sub-registrar office in the presence of two witnesses. Ensure mutation of property records (Namantaran) is completed in municipal records promptly after registry.</p>
EOT
    ],
    [
        'title' => 'Why RERA Registration is Critical for Every Property Buyer',
        'slug' => 'why-rera-registration-is-critical-for-property-buyers',
        'image' => 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=1200&q=80',
        'meta_title' => 'Understanding RERA: How the Law Protects Real Estate Buyers',
        'meta_description' => 'Learn how RERA protects homebuyers against construction delays, misleading carpet area claims, and builder fund diversion.',
        'meta_keywords' => 'RERA act, RERA registered property, homebuyer rights, carpet area RERA, builder delays',
        'is_published' => true,
        'content' => <<<EOT
<p class="lead font-medium text-slate-700 mb-4">Prior to the enactment of the Real Estate (Regulation and Development) Act (RERA), homebuyers frequently faced prolonged possession delays, ambiguous super-built-up loading, and funds diversion by developers.</p>

<h3 class="text-lg font-bold text-slate-900 mt-6 mb-2">1. Standardization of Carpet Area</h3>
<p class="mb-4">Under RERA, developers are legally obligated to quote prices based strictly on net usable carpet area rather than ambiguous super-built-up areas, ensuring buyers only pay for space they actually occupy.</p>

<h3 class="text-lg font-bold text-slate-900 mt-6 mb-2">2. Mandatory 70% Escrow Account Requirement</h3>
<p class="mb-4">Developers must deposit 70% of collections from buyers into a dedicated project escrow account. This money can only be withdrawn for construction and land costs, eliminating project stalling due to fund diversion.</p>

<h3 class="text-lg font-bold text-slate-900 mt-6 mb-2">3. Penalties for Possession Delays</h3>
<p class="mb-4">If a builder fails to deliver the property within the committed RERA deadline, buyers have the legal right to claim full refund with interest or monthly compensation until possession is delivered.</p>
EOT
    ],
    [
        'title' => 'How to Price Your Property Accurately for Fast Sale or Rent',
        'slug' => 'how-to-price-your-property-accurately-for-fast-sale-or-rent',
        'image' => 'https://images.unsplash.com/photo-1554224155-8d04cb21cd6c?auto=format&fit=crop&w=1200&q=80',
        'meta_title' => 'Property Valuation Guide: Setting the Right Rent or Sale Price',
        'meta_description' => 'Avoid overpricing traps that leave properties vacant for months. Proven strategies to benchmark competitive market rates and attract serious inquiries.',
        'meta_keywords' => 'property pricing, rental valuation, sell property faster, real estate appraisal, market value',
        'is_published' => true,
        'content' => <<<EOT
<p class="lead font-medium text-slate-700 mb-4">One of the most frequent mistakes property owners make is emotional overpricing. Overpriced listings linger on portals for months, eventually acquiring a stale reputation that forces steep discounts later.</p>

<h3 class="text-lg font-bold text-slate-900 mt-6 mb-2">1. Analyze Recent Comparable Deals (Not Asking Rates)</h3>
<p class="mb-4">Don't base your price on wishlist asking prices of other portals. Speak with active local brokers or check verified recent registry records for actual transacted rates per square foot in your immediate sub-locality.</p>

<h3 class="text-lg font-bold text-slate-900 mt-6 mb-2">2. Factor in Floor Rise and Facing Premiums</h3>
<p class="mb-4">East-facing, corner units, or properties facing central landscaped gardens naturally command a 5-10% valuation premium. Similarly, top floors in high-rises with panoramic views attract higher pricing.</p>

<h3 class="text-lg font-bold text-slate-900 mt-6 mb-2">3. The 30-Day Golden Window</h3>
<p class="mb-4">A property receives maximum organic buyer interest within the first 30 days of listing. Setting a competitive, realistic price during this window sparks bidding interest and speeds up closures.</p>
EOT
    ],
    [
        'title' => 'Rent Agreement vs Lease Deed: Legal Differences Every Owner & Tenant Must Know',
        'slug' => 'rent-agreement-vs-lease-deed-legal-differences',
        'image' => 'https://images.unsplash.com/photo-1450133064473-71024230f91b?auto=format&fit=crop&w=1200&q=80',
        'meta_title' => 'Rent Agreement vs Lease Agreement: Key Legal Differences Explained',
        'meta_description' => 'Understand why standard rental agreements run for 11 months, stamp duty implications, and legal distinctions between leave & license versus formal lease deeds.',
        'meta_keywords' => 'rent agreement, lease deed, 11 month agreement, leave and license, tenancy laws India',
        'is_published' => true,
        'content' => <<<EOT
<p class="lead font-medium text-slate-700 mb-4">In Indian real estate, terms like 'Rent Agreement', 'Leave and License', and 'Lease Deed' are frequently interchanged, but they represent very different legal frameworks.</p>

<h3 class="text-lg font-bold text-slate-900 mt-6 mb-2">The 11-Month Convention</h3>
<p class="mb-4">Under the Registration Act of 1908, any lease exceeding 11 months mandates compulsory registration and substantial stamp duty. Executing an 11-month Leave & License agreement simplifies documentation while safeguarding the owner's possession rights.</p>

<h3 class="text-lg font-bold text-slate-900 mt-6 mb-2">Leave & License vs Tenancy Rights</h3>
<p class="mb-4">A license merely grants permissive occupancy without transferring any proprietary tenancy rights to the occupant. This makes recovering possession significantly smoother in case of lease termination or non-payment.</p>

<h3 class="text-lg font-bold text-slate-900 mt-6 mb-2">Mandatory Police Verification</h3>
<p class="mb-4">Most urban police jurisdictions require landlords to submit tenant background details either online or at the local police station. Compliance protects both the owner and neighborhood safety.</p>
EOT
    ],
    [
        'title' => 'Top 7 Amenities That Maximize Your Property’s Rental Yield',
        'slug' => 'top-amenities-that-maximize-property-rental-yield',
        'image' => 'https://images.unsplash.com/photo-1512917774080-9991f1c4c750?auto=format&fit=crop&w=1200&q=80',
        'meta_title' => 'High ROI Amenities: How to Boost Rental Income from Your Property',
        'meta_description' => 'Discover the top 7 high-impact home amenities and upgrades that attract premium corporate tenants and increase monthly rental returns.',
        'meta_keywords' => 'rental yield, high ROI amenities, furnished apartment rent, property investment returns, smart home rent',
        'is_published' => true,
        'content' => <<<EOT
<p class="lead font-medium text-slate-700 mb-4">Looking to maximize your monthly rental cash flow? Strategic small investments in specific amenities can fetch you up to 25-35% higher rent and reduce tenant turnover.</p>

<h3 class="text-lg font-bold text-slate-900 mt-6 mb-2">1. Inverter or 100% DG Power Backup</h3>
<p class="mb-4">With hybrid and work-from-home models here to stay, reliable power backup for Wi-Fi routers and workstations is a non-negotiable amenity for young professionals.</p>

<h3 class="text-lg font-bold text-slate-900 mt-6 mb-2">2. Modular Kitchen Storage & Chimney</h3>
<p class="mb-4">A sleek modular kitchen with functional pull-out baskets and an electric chimney creates an instant premium first impression during property walkthroughs.</p>

<h3 class="text-lg font-bold text-slate-900 mt-6 mb-2">3. Covered Reserved Parking</h3>
<p class="mb-4">Car owners routinely pass on otherwise great apartments if parking requires street maneuvering. A designated stilt or basement spot adds solid value.</p>
EOT
    ],
    [
        'title' => 'Commercial Real Estate Investment 101: Shops, Showrooms & Office Spaces',
        'slug' => 'commercial-real-estate-investment-guide-for-beginners',
        'image' => 'https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1200&q=80',
        'meta_title' => 'Commercial Real Estate Guide: Yields, Leases, and Due Diligence',
        'meta_description' => 'Explore the advantages of commercial property investing in India: 7-9% rental yields, long-term corporate leases, and location selection criteria.',
        'meta_keywords' => 'commercial real estate, office space investment, retail shop yield, pre leased property, commercial returns',
        'is_published' => true,
        'content' => <<<EOT
<p class="lead font-medium text-slate-700 mb-4">While residential apartments yield an average of 2-3.5% rental returns in India, commercial properties routinely deliver 7-9% net rental yields along with multi-year institutional leases.</p>

<h3 class="text-lg font-bold text-slate-900 mt-6 mb-2">1. The Power of Long-Term Leases</h3>
<p class="mb-4">Unlike residential rentals that turn over annually, commercial leases typically span 3+3+3 or 5+5 years with contracted 15% rent escalation clauses every 3 years.</p>

<h3 class="text-lg font-bold text-slate-900 mt-6 mb-2">2. Road Frontage and Footfall Density</h3>
<p class="mb-4">For retail shops and showrooms, street-level visibility and generous road frontage (minimum 18-25 ft) are the primary determinants of tenant success and sustained high rent.</p>

<h3 class="text-lg font-bold text-slate-900 mt-6 mb-2">3. Triple Net Leases (NNN)</h3>
<p class="mb-4">In prime commercial assets, tenants typically manage routine interior maintenance, fit-outs, and utility operational costs, lowering the landlord's active overhead.</p>
EOT
    ],
    [
        'title' => 'Carpet Area, Built-up Area, and Super Area: How to Not Get Misled',
        'slug' => 'carpet-area-vs-built-up-vs-super-built-up-area-explained',
        'image' => 'https://images.unsplash.com/photo-1503387762-592deb58ef4e?auto=format&fit=crop&w=1200&q=80',
        'meta_title' => 'Carpet Area vs Built-Up Area: The Real Estate Area Guide',
        'meta_description' => 'Understand the exact technical and legal differences between carpet area, built-up area, and super built-up loading before signing your builder agreement.',
        'meta_keywords' => 'carpet area, built up area, super built up, RERA carpet area, apartment loading percentage',
        'is_published' => true,
        'content' => <<<EOT
<p class="lead font-medium text-slate-700 mb-4">A common surprise for new property buyers is discovering that their 1,500 sq ft apartment actually feels like 1,050 sq ft inside. Understanding area measurements protects you from paying for air space.</p>

<h3 class="text-lg font-bold text-slate-900 mt-6 mb-2">Carpet Area</h3>
<p class="mb-4">Simply put, carpet area is the net usable floor area where you can literally lay a carpet, measured within the inner faces of external walls. Under RERA, this is the legal benchmark for property transactions.</p>

<h3 class="text-lg font-bold text-slate-900 mt-6 mb-2">Built-up Area</h3>
<p class="mb-4">Built-up area encompasses the carpet area plus the thickness of internal and external walls, along with exclusive attached utility areas and balconies.</p>

<h3 class="text-lg font-bold text-slate-900 mt-6 mb-2">Super Built-up Area (Loading)</h3>
<p class="mb-4">Super built-up area includes a proportionate share of common community spaces: staircases, lift lobbies, corridors, generator rooms, and clubhouses. Excessive loading (>30%) significantly inflates per-sq-ft rates.</p>
EOT
    ],
    [
        'title' => 'Home Loan Pre-Approval: Benefits, Eligibility & Essential Checklist',
        'slug' => 'home-loan-pre-approval-benefits-eligibility-checklist',
        'image' => 'https://images.unsplash.com/photo-1579621970563-ebec7560ff3e?auto=format&fit=crop&w=1200&q=80',
        'meta_title' => 'Why You Should Get Home Loan Pre-Approved Before Property Hunting',
        'meta_description' => 'Learn how pre-approved loans strengthen your negotiation power, CIBIL score benchmarks, and the documentation needed for swift bank sanction.',
        'meta_keywords' => 'home loan pre-approval, CIBIL score for home loan, home loan eligibility, housing finance India',
        'is_published' => true,
        'content' => <<<EOT
<p class="lead font-medium text-slate-700 mb-4">Searching for homes before knowing your exact bank borrowing eligibility is putting the cart before the horse. Here is why pre-approval gives you a tremendous tactical advantage.</p>

<h3 class="text-lg font-bold text-slate-900 mt-6 mb-2">1. Superior Negotiation Leverage with Sellers</h3>
<p class="mb-4">Sellers and brokers prioritize buyers who have a verified bank sanction letter in hand, knowing the transaction will not stall due to last-minute loan rejections.</p>

<h3 class="text-lg font-bold text-slate-900 mt-6 mb-2">2. CIBIL Score Benchmarks</h3>
<p class="mb-4">A credit score of 750 or above unlocks the most competitive interest rates from leading public and private lenders. Maintain low credit card utilization before applying.</p>

<h3 class="text-lg font-bold text-slate-900 mt-6 mb-2">3. Realistic Search Parameters</h3>
<p class="mb-4">Pre-approval sets a clear ceiling on your total budget, preventing wasted time touring properties that fall outside comfortable EMI affordability limits.</p>
EOT
    ],
    [
        'title' => 'How to Take Stunning Property Photos That Attract 3X More Inquiries',
        'slug' => 'how-to-take-stunning-property-photos-for-higher-inquiries',
        'image' => 'https://images.unsplash.com/photo-1513694203232-719a280e022f?auto=format&fit=crop&w=1200&q=80',
        'meta_title' => 'Real Estate Photography: How to Capture Photos That Sell Properties',
        'meta_description' => 'Master simple smartphone photography techniques: lighting, angles, decluttering, and cover photo selection to triple your buyer and tenant leads.',
        'meta_keywords' => 'property photography, real estate listing photos, smartphone interior photos, sell property fast, online listing tips',
        'is_published' => true,
        'content' => <<<EOT
<p class="lead font-medium text-slate-700 mb-4">Over 90% of home seekers judge a property within the first 3 seconds based purely on its cover photograph. Blurry, dark, or cluttered photos drastically reduce genuine buyer inquiries.</p>

<h3 class="text-lg font-bold text-slate-900 mt-6 mb-2">1. Shoot in Daytime Natural Light (Golden Hours)</h3>
<p class="mb-4">Open all curtains and windows. Morning light (8 AM - 11 AM) or late afternoon light creates bright, welcoming spaces without harsh shadows.</p>

<h3 class="text-lg font-bold text-slate-900 mt-6 mb-2">2. Shoot from Corner Perspectives (Eye-Level)</h3>
<p class="mb-4">Position yourself in the room's corner and hold your camera at chest level. This perspective captures three walls simultaneously, providing viewers with an accurate sense of depth and room proportions.</p>

<h3 class="text-lg font-bold text-slate-900 mt-6 mb-2">3. Declutter Ruthlessly Before Snapping</h3>
<p class="mb-4">Remove clothes from hooks, personal toiletries from bathroom counters, and loose cables. Clean, tidy spaces feel significantly more spacious and move-in ready.</p>
EOT
    ],
];

$count = 0;
foreach ($blogsData as $b) {
    $blog = Blog::updateOrCreate(
        ['slug' => $b['slug']],
        $b
    );
    $count++;
    echo "[{$count}/10] Added Blog: {$blog->title} (ID: {$blog->id})\n";
}

\Illuminate\Support\Facades\Cache::flush();
echo "\nSuccessfully seeded {$count} published blogs in DB!\n";
