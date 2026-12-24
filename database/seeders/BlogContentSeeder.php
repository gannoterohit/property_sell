<?php

namespace Database\Seeders;

use App\Models\Blog;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class BlogContentSeeder extends Seeder
{
    public function run(): void
    {
        $posts = [
            [
                'title' => 'Complete Guide to Finding a Safe Room for Rent in Bhopal',
                'image' => 'blogs/blog-01.jpg',
                'meta_title' => 'Safe Room for Rent in Bhopal – Complete Guide',
                'meta_description' => 'Learn how to find a verified, budget-friendly room or PG in Bhopal with zero brokerage and practical inspection tips.',
                'meta_keywords' => 'room for rent bhopal, safe pg bhopal, zero brokerage rooms',
                'content' => <<<'HTML'
<p>Finding the right rental room in Bhopal starts with narrowing down your daily commute, monthly budget, and essential amenities. Whether you are a student, IT professional, or relocating with family, checking a few practical details early saves both time and money.</p>
<h2>1. Pick the Right Locality First</h2>
<p>Shortlist neighborhoods close to your college, coaching center, or workplace. Popular areas such as MP Nagar, Arera Colony, Kolar Road, Shahpura, and Indrapuri each offer different rental price points and connectivity options.</p>
<h2>2. Inspect Before Paying Anything</h2>
<p>Always visit the property in person before paying a token amount or security deposit. Verify water supply timings, ventilation, mobile network strength, backup power, and natural lighting.</p>
<ul>
<li>Check locks, windows, and entry security at night.</li>
<li>Confirm electricity and water bill calculations in writing.</li>
<li>Ask clearly about notice period and deposit refund terms.</li>
</ul>
<h2>3. Prefer Verified Direct Listings</h2>
<p>Choosing verified listings helps you connect directly with genuine owners, compare real photographs, and avoid surprise brokerage charges.</p>
HTML,
            ],
            [
                'title' => 'MP Nagar vs Arera Colony: Best Area to Live in Bhopal',
                'image' => 'blogs/blog-02.jpg',
                'meta_title' => 'MP Nagar vs Arera Colony – Best Area in Bhopal',
                'meta_description' => 'Compare rent prices, connectivity, markets, and lifestyle between MP Nagar and Arera Colony in Bhopal.',
                'meta_keywords' => 'mp nagar room rent, arera colony flat rent, best area bhopal',
                'content' => <<<'HTML'
<p>MP Nagar and Arera Colony are two of the most sought-after residential pockets in Bhopal, yet they suit very different lifestyles and budgets.</p>
<h2>MP Nagar: Best for Commute &amp; Coaching</h2>
<p>MP Nagar is ideal for students and office-goers who want quick access to DB City Mall, Rani Kamalapati Railway Station, coaching hubs, and city buses. Single rooms and PGs are widely available at competitive monthly rents.</p>
<h2>Arera Colony: Best for Quiet Family Living</h2>
<p>Arera Colony offers wider tree-lined streets, parks, hospitals, and well-maintained 1BHK to 3BHK flats. It is a great choice if you prefer a calmer neighborhood and longer-term stays.</p>
<h2>Quick Comparison</h2>
<ul>
<li><strong>Budget:</strong> MP Nagar offers more economy single rooms; Arera Colony leans mid-to-premium flats.</li>
<li><strong>Lifestyle:</strong> Bustling commercial access vs peaceful residential streets.</li>
</ul>
HTML,
            ],
            [
                'title' => '10 Essential Questions to Ask a Landlord Before Renting',
                'image' => 'blogs/blog-03.jpg',
                'meta_title' => '10 Questions to Ask Before Renting a Room or Flat',
                'meta_description' => 'Avoid hidden charges and disputes by asking these 10 practical questions before signing any rental agreement.',
                'meta_keywords' => 'questions to ask landlord, rental checklist india, tenant tips',
                'content' => <<<'HTML'
<p>A quick five-minute conversation before moving in can prevent months of avoidable stress. Keep this checklist handy during your next property visit.</p>
<h2>Financial Clarity</h2>
<ul>
<li>Is maintenance included in the monthly rent?</li>
<li>How is electricity billed — separate sub-meter or fixed unit rate?</li>
<li>What is the exact security deposit refund timeline?</li>
</ul>
<h2>House Rules &amp; Repairs</h2>
<ul>
<li>Are visitors, pets, or late-night entries allowed?</li>
<li>Who handles plumbing, electrical, or appliance repairs?</li>
<li>What is the minimum lock-in period and notice period?</li>
</ul>
<p>Always record agreed answers inside a written rental agreement before handing over your deposit.</p>
HTML,
            ],
            [
                'title' => 'Security Deposit Rules Every Tenant Should Know',
                'image' => 'blogs/blog-04.jpg',
                'meta_title' => 'Security Deposit Rules for Tenants in India',
                'meta_description' => 'Understand standard deposit amounts, move-in photo checklists, and how to get your full rental deposit back smoothly.',
                'meta_keywords' => 'security deposit refund, rental agreement deposit, tenant guide',
                'content' => <<<'HTML'
<p>Security deposits protect landlords against unpaid bills or accidental damage, while clear documentation protects tenants when moving out.</p>
<h2>Document Condition on Day One</h2>
<p>Take clear, dated photographs of walls, flooring, bathroom fittings, kitchen cabinets, and appliances before shifting your luggage. Share them on email or chat so both sides have the same reference.</p>
<h2>Standard Refund Practices</h2>
<ul>
<li>Normal wear and tear (such as minor paint fading) should not result in unfair deductions.</li>
<li>Pay deposits via traceable bank transfer or UPI — avoid unreceipted cash.</li>
<li>Serve written notice on time to ensure smooth settlement at handover.</li>
</ul>
HTML,
            ],
            [
                'title' => 'Single Room vs PG vs 1BHK: Which Rental Suits You Best?',
                'image' => 'blogs/blog-05.jpg',
                'meta_title' => 'Single Room vs PG vs 1BHK – How to Choose',
                'meta_description' => 'Compare privacy, monthly food costs, furnishing, and flexibility across single rooms, PGs, and 1BHK flats.',
                'meta_keywords' => 'single room vs pg, 1bhk rent tips, student accommodation',
                'content' => <<<'HTML'
<p>Choosing between a single room, paying guest (PG) stay, and a 1BHK flat depends on how much privacy, cooking freedom, and flexibility you need.</p>
<h2>PG Accommodation</h2>
<p>Best for short-term stays and newcomers. Meals, Wi-Fi, and housekeeping are often bundled into one predictable monthly bill.</p>
<h2>Single Room / Room Set</h2>
<p>A balanced option offering privacy and low rent. Ideal if you prefer managing your own meals and schedule without paying for extra bedrooms.</p>
<h2>1BHK Flat</h2>
<p>Best for working professionals, couples, or anyone working from home who wants a dedicated kitchen, living area, and full independence.</p>
HTML,
            ],
            [
                'title' => 'How to Save Money on Your Monthly Rent Without Compromising Safety',
                'image' => 'blogs/blog-06.jpg',
                'meta_title' => 'Smart Ways to Save on Monthly Rent',
                'meta_description' => 'Practical tips to lower your rental housing expenses including choosing nearby localities, shared stays, and direct owner listings.',
                'meta_keywords' => 'save money on rent, budget rooms bhopal, zero brokerage',
                'content' => <<<'HTML'
<p>Rent is typically the largest monthly expense for students and young professionals. A few smart choices can reduce costs significantly while keeping safety intact.</p>
<ul>
<li><strong>Look 1–2 km outside peak hubs:</strong> Streets slightly away from main commercial squares often cost 15–25% less.</li>
<li><strong>Skip unnecessary brokerage:</strong> Connect directly with owners whenever possible.</li>
<li><strong>Choose semi-furnished if staying long-term:</strong> Renting unfurnished or semi-furnished saves thousands over a 12-month lease.</li>
<li><strong>Compare total cost:</strong> Always add electricity, Wi-Fi, water, and commute fare before deciding.</li>
</ul>
HTML,
            ],
            [
                'title' => 'Rental Agreement Checklist: Clauses You Must Read Carefully',
                'image' => 'blogs/blog-07.jpg',
                'meta_title' => 'Rental Agreement Checklist for Tenants & Owners',
                'meta_description' => 'Review the most important clauses in an Indian rental agreement including lock-in period, rent escalation, and maintenance duties.',
                'meta_keywords' => 'rental agreement checklist, lease agreement india, tenant rights',
                'content' => <<<'HTML'
<p>A clear rental agreement protects both tenant and owner from misunderstandings. Never sign in a hurry without checking these core sections.</p>
<h2>Key Clauses to Verify</h2>
<ul>
<li><strong>Rent &amp; Due Date:</strong> Monthly rent, payment method, and late fee rules.</li>
<li><strong>Annual Escalation:</strong> Standard annual increase percentage upon renewal.</li>
<li><strong>Lock-in &amp; Notice Period:</strong> Usually 1 month's written notice for residential stays.</li>
<li><strong>Inventory List:</strong> Exact count of fans, lights, AC, geyser, beds, or wardrobes provided.</li>
</ul>
<p>Keep a signed copy accessible for address proof and future reference.</p>
HTML,
            ],
            [
                'title' => 'Best Family-Friendly Neighborhoods to Rent a 2BHK in Bhopal',
                'image' => 'blogs/blog-08.jpg',
                'meta_title' => 'Best Family Neighborhoods for 2BHK Rent in Bhopal',
                'meta_description' => 'Explore Kolar Road, Shahpura, Arera Colony, and nearby residential areas ideal for families looking for spacious 2BHK flats.',
                'meta_keywords' => '2bhk flat bhopal, family apartments bhopal, kolar road rent',
                'content' => <<<'HTML'
<p>Families searching for a 2BHK flat usually prioritize schools, hospitals, daily markets, parking, and peaceful surroundings over nightlife.</p>
<h2>Top Picks for Families</h2>
<ul>
<li><strong>Kolar Road:</strong> Affordable gated societies, wide roads, and expanding schools and supermarkets.</li>
<li><strong>Shahpura:</strong> Close to Shahpura Lake, Bansal Hospital, and clean walking parks.</li>
<li><strong>Arera Colony:</strong> Established residential charm with reliable civic infrastructure.</li>
</ul>
<p>Check dedicated car parking, lift backup, and society maintenance rules during your visit.</p>
HTML,
            ],
            [
                'title' => 'Smart Interior Tips to Make a Rented Room Feel Like Home',
                'image' => 'blogs/blog-09.jpg',
                'meta_title' => 'Budget Decor Tips for Rented Rooms & Flats',
                'meta_description' => 'Easy, landlord-friendly ways to personalize your rented room with lighting, plants, storage, and rugs without losing your deposit.',
                'meta_keywords' => 'rented room decor, apartment interior tips, budget home ideas',
                'content' => <<<'HTML'
<p>You do not need expensive renovations or wall drilling to make a rented room feel warm, calm, and organized.</p>
<h2>Deposit-Safe Upgrades</h2>
<ul>
<li><strong>Warm Lighting:</strong> Replace harsh white bulbs with warm table or floor lamps for a cozy evening vibe.</li>
<li><strong>Indoor Plants:</strong> Low-maintenance greens like snake plants or pothos instantly brighten compact spaces.</li>
<li><strong>Removable Hooks:</strong> Hang curtains, fairy lights, or lightweight frames without damaging paint.</li>
<li><strong>Vertical Storage:</strong> Use slim racks or under-bed bins to keep floors uncluttered.</li>
</ul>
HTML,
            ],
            [
                'title' => 'Moving Day Checklist: Shift Into Your New Rental Stress-Free',
                'image' => 'blogs/blog-10.jpg',
                'meta_title' => 'Moving Day Checklist for Renters',
                'meta_description' => 'Step-by-step shifting checklist covering packing essentials, utility readings, key handover, and address updates.',
                'meta_keywords' => 'moving checklist india, shifting house tips, new apartment guide',
                'content' => <<<'HTML'
<p>A little planning turns moving day from chaotic to effortless. Follow this simple sequence to settle into your new home smoothly.</p>
<h2>Before Moving Day</h2>
<ul>
<li>Pack one "first-night box" with chargers, toiletries, bedsheet, snacks, and documents.</li>
<li>Confirm lift timings and entry permission with the building guard.</li>
</ul>
<h2>On Arrival</h2>
<ul>
<li>Note down opening electricity meter readings with a photo.</li>
<li>Test all taps, switches, locks, and Wi-Fi connections right away.</li>
<li>Update your delivery and bank addresses once settled.</li>
</ul>
HTML,
            ],
        ];

        foreach ($posts as $post) {
            $slug = Str::slug($post['title']);
            Blog::updateOrCreate(
                ['slug' => $slug],
                [
                    'title' => $post['title'],
                    'image' => $post['image'],
                    'content' => $post['content'],
                    'meta_title' => $post['meta_title'],
                    'meta_description' => $post['meta_description'],
                    'meta_keywords' => $post['meta_keywords'],
                    'is_published' => true,
                ]
            );
        }

        Cache::forget('home.latest_blogs');
        Cache::forget('site.sitemap.xml');
    }
}
