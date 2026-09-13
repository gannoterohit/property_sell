<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\City;
use App\Models\Room;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Cache;

// STEP 1: CREATE / FIND OWNER ACCOUNT
$owner = User::where('email', 'priyankalongre371@gmail.com')->first();
if (!$owner) {
    $owner = User::create([
        'name'              => 'Priyanka Longre',
        'email'             => 'priyankalongre371@gmail.com',
        'phone'             => '9876543210',
        'password'          => Hash::make('Password@123'),
        'role'              => 'owner',
        'status'            => 'active',
        'email_verified_at' => now(),
        'phone_verified_at' => now(),
        'city'              => 'Bhopal',
        'state'             => 'Madhya Pradesh',
    ]);
    echo "Created Owner: {$owner->name} (ID: {$owner->id})\n";
} else {
    if ($owner->role !== 'owner') {
        $owner->update(['role' => 'owner']);
    }
    echo "Found Owner: {$owner->name} (ID: {$owner->id}, Role: {$owner->role})\n";
}

// STEP 2: ENSURE CITIES
$cities = [
    ['name'=>'Bhopal',   'slug'=>'bhopal',   'state'=>'Madhya Pradesh','is_active'=>true,'is_default'=>true, 'latitude'=>23.2599,'longitude'=>77.4126,'sort_order'=>1],
    ['name'=>'Indore',   'slug'=>'indore',   'state'=>'Madhya Pradesh','is_active'=>true,'is_default'=>false,'latitude'=>22.7196,'longitude'=>75.8577,'sort_order'=>2],
    ['name'=>'Jabalpur', 'slug'=>'jabalpur', 'state'=>'Madhya Pradesh','is_active'=>true,'is_default'=>false,'latitude'=>23.1815,'longitude'=>79.9864,'sort_order'=>4],
];
foreach ($cities as $c) {
    City::updateOrCreate(['slug' => $c['slug']], $c);
}
echo "Cities verified.\n\n";

// Clear previous rooms by this owner if any to prevent duplicates during re-runs
Room::where('user_id', $owner->id)->delete();

$properties = [
    // ==========================================
    // 5 RENT PROPERTIES (Owner Direct - Zero Brokerage)
    // ==========================================
    [
        'purpose' => 'rent',
        'title' => 'Spacious 2BHK Semi-Furnished Flat in Arera Colony Bhopal',
        'property_type_id' => 3, // Flat
        'property_category_id' => 9, // 2BHK
        'city' => 'Bhopal',
        'state' => 'Madhya Pradesh',
        'pincode' => '462016',
        'address' => 'Flat 204, Shree Residency, E-7/45, Arera Colony',
        'landmarks' => ['Near 10 No. Market Bhopal', '5 min from Habibganj Railway Station'],
        'latitude' => 23.2185,
        'longitude' => 77.4308,
        'rent' => 18000,
        'price' => 18000,
        'deposit' => 36000,
        'area_sqft' => 1050,
        'possession_status' => null,
        'ownership_type' => null,
        'furnishing_option_id' => 63, // Semi Furnished
        'tenant_option_id' => 66, // Family
        'is_featured' => true,
        'broker_fee' => 0,
        'photos' => [
            'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?auto=format&fit=crop&w=1200&q=80',
            'https://images.unsplash.com/photo-1484154218962-a197022b5858?auto=format&fit=crop&w=1200&q=80',
            'https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?auto=format&fit=crop&w=1200&q=80'
        ],
        'amenities' => ['Car & Bike Parking', 'Lift / Elevator', 'Power Backup', '24x7 Security Guard', 'CCTV Surveillance', 'Piped Gas (PNG)'],
        'description' => 'Well-maintained 2BHK semi-furnished flat in prime Arera Colony, Bhopal. 2nd floor of 5-storey building. Spacious bedrooms with wardrobes, modular kitchen, 2 bathrooms and balcony. Zero brokerage — direct owner listing.',
        'features' => [
            'bedrooms' => 2,
            'bathrooms' => 2,
            'balconies' => 1,
            'floor_no' => 2,
            'total_floors' => 5,
            'carpet_area' => 920,
            'super_builtup_area' => 1050,
            'age_of_property' => '1-5 Years',
            'facing' => 'East',
            'is_pets_allowed' => false,
            'available_from' => '2026-10-01',
            'monthly_maintenance' => 800
        ]
    ],
    [
        'purpose' => 'rent',
        'title' => 'Cozy 1BHK Fully Furnished Flat in Vijay Nagar Indore',
        'property_type_id' => 3, // Flat
        'property_category_id' => 8, // 1BHK
        'city' => 'Indore',
        'state' => 'Madhya Pradesh',
        'pincode' => '452010',
        'address' => 'Flat 101, Mangal Bhavan, Near Vijay Nagar Square, Scheme 54',
        'landmarks' => ['2 min from Vijay Nagar Square', 'Near C21 Mall Indore'],
        'latitude' => 22.7548,
        'longitude' => 75.8968,
        'rent' => 12000,
        'price' => 12000,
        'deposit' => 24000,
        'area_sqft' => 580,
        'possession_status' => null,
        'ownership_type' => null,
        'furnishing_option_id' => 62, // Fully Furnished
        'tenant_option_id' => 65, // Anyone
        'is_featured' => false,
        'broker_fee' => 0,
        'photos' => [
            'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?auto=format&fit=crop&w=1200&q=80',
            'https://images.unsplash.com/photo-1493809842364-78817add7ffb?auto=format&fit=crop&w=1200&q=80',
            'https://images.unsplash.com/photo-1556020685-ae41abfc9365?auto=format&fit=crop&w=1200&q=80'
        ],
        'amenities' => ['Lift / Elevator', 'Power Backup', 'CCTV Surveillance', 'High-speed WiFi', 'Air Conditioner', 'Car & Bike Parking'],
        'description' => 'Compact fully-furnished 1BHK ideal for working professionals in Vijay Nagar, Indore. Equipped with bed, wardrobe, sofa, AC, refrigerator and geyser. Zero brokerage.',
        'features' => [
            'bedrooms' => 1,
            'bathrooms' => 1,
            'balconies' => 1,
            'floor_no' => 1,
            'total_floors' => 4,
            'carpet_area' => 490,
            'super_builtup_area' => 580,
            'age_of_property' => '1-5 Years',
            'facing' => 'North',
            'is_pets_allowed' => false,
            'available_from' => '2026-09-20',
            'monthly_maintenance' => 500
        ]
    ],
    [
        'purpose' => 'rent',
        'title' => '3BHK Independent House with Garden in Kolar Road Bhopal',
        'property_type_id' => 4, // House
        'property_category_id' => 12, // Independent House
        'city' => 'Bhopal',
        'state' => 'Madhya Pradesh',
        'pincode' => '462042',
        'address' => 'Plot No. 45, Shivaji Nagar, Kolar Road',
        'landmarks' => ['Near Kolar Road Main Market', 'Close to Ryan International School'],
        'latitude' => 23.1890,
        'longitude' => 77.4519,
        'rent' => 22000,
        'price' => 22000,
        'deposit' => 44000,
        'area_sqft' => 1800,
        'possession_status' => null,
        'ownership_type' => null,
        'furnishing_option_id' => 63, // Semi Furnished
        'tenant_option_id' => 66, // Family
        'is_featured' => true,
        'broker_fee' => 0,
        'photos' => [
            'https://images.unsplash.com/photo-1570129477492-45c003edd2be?auto=format&fit=crop&w=1200&q=80',
            'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?auto=format&fit=crop&w=1200&q=80',
            'https://images.unsplash.com/photo-1523217582562-09d0def993a6?auto=format&fit=crop&w=1200&q=80'
        ],
        'amenities' => ['Car & Bike Parking', 'Park / Green Area', '24hr Water Supply', 'CCTV Surveillance', 'Power Backup'],
        'description' => 'Spacious G+1 independent house with private garden in Shivaji Nagar, Kolar Road, Bhopal. 3 bedrooms, 3 bathrooms, large balcony. 24x7 water supply. No brokerage, direct owner deal.',
        'features' => [
            'bedrooms' => 3,
            'bathrooms' => 3,
            'balconies' => 2,
            'floor_no' => 0,
            'total_floors' => 2,
            'carpet_area' => 1550,
            'super_builtup_area' => 1800,
            'age_of_property' => '5-10 Years',
            'facing' => 'West',
            'is_pets_allowed' => true,
            'available_from' => '2026-10-15',
            'monthly_maintenance' => 0
        ]
    ],
    [
        'purpose' => 'rent',
        'title' => 'Single Room Set with Kitchen in Govindpura Bhopal',
        'property_type_id' => 1, // Room
        'property_category_id' => 3, // Room Set
        'city' => 'Bhopal',
        'state' => 'Madhya Pradesh',
        'pincode' => '462023',
        'address' => 'H.No. 22, Patel Nagar, Govindpura Industrial Area',
        'landmarks' => ['Near Govindpura Bus Stand', 'Walking distance from Govindpura Market'],
        'latitude' => 23.2746,
        'longitude' => 77.4591,
        'rent' => 6500,
        'price' => 6500,
        'deposit' => 13000,
        'area_sqft' => 300,
        'possession_status' => null,
        'ownership_type' => null,
        'furnishing_option_id' => 63, // Semi Furnished
        'tenant_option_id' => 67, // Bachelor
        'is_featured' => false,
        'broker_fee' => 0,
        'photos' => [
            'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?auto=format&fit=crop&w=1200&q=80',
            'https://images.unsplash.com/photo-1555041469-a586c61ea9bc?auto=format&fit=crop&w=1200&q=80'
        ],
        'amenities' => ['Power Backup', '24hr Water Supply', 'Car & Bike Parking', 'High-speed WiFi'],
        'description' => 'Clean room set with separate kitchen in Govindpura, Bhopal. Ideal for students and bachelors. Attached washroom with geyser. Ground floor with bike parking. Direct owner listing.',
        'features' => [
            'bedrooms' => 1,
            'bathrooms' => 1,
            'balconies' => 0,
            'floor_no' => 0,
            'total_floors' => 2,
            'carpet_area' => 260,
            'super_builtup_area' => 300,
            'age_of_property' => '5-10 Years',
            'facing' => 'South',
            'is_pets_allowed' => false,
            'available_from' => '2026-09-15',
            'monthly_maintenance' => 0
        ]
    ],
    [
        'purpose' => 'rent',
        'title' => 'Prime Road-Facing Shop for Rent in Sadar Bazar Jabalpur',
        'property_type_id' => 5, // Shop
        'property_category_id' => 15, // Road Facing
        'city' => 'Jabalpur',
        'state' => 'Madhya Pradesh',
        'pincode' => '482001',
        'address' => 'Shop No. 7, Ground Floor, Sadar Bazar Main Road, Jabalpur',
        'landmarks' => ['Opp. Sadar Police Station', 'Near Jabalpur Court Complex'],
        'latitude' => 23.1644,
        'longitude' => 79.9336,
        'rent' => 25000,
        'price' => 25000,
        'deposit' => 75000,
        'area_sqft' => 450,
        'possession_status' => null,
        'ownership_type' => null,
        'furnishing_option_id' => 64, // Unfurnished
        'tenant_option_id' => 70, // Company Lease
        'is_featured' => false,
        'broker_fee' => 0,
        'photos' => [
            'https://images.unsplash.com/photo-1441986300917-64674bd600d8?auto=format&fit=crop&w=1200&q=80',
            'https://images.unsplash.com/photo-1604328698692-f76ea9498e76?auto=format&fit=crop&w=1200&q=80'
        ],
        'amenities' => ['Power Backup', 'CCTV Surveillance', '24hr Water Supply', 'Car & Bike Parking'],
        'description' => 'Premium road-facing commercial shop in Sadar Bazar, Jabalpur. Ground floor, 20-foot frontage. High footfall area. Ideal for retail showroom, pharmacy, or office. Direct from owner.',
        'features' => [
            'carpet_area' => 380,
            'super_builtup_area' => 450,
            'commercial_type' => 'Shop',
            'frontage_width_ft' => 20,
            'is_main_road_facing' => true,
            'is_corner_property' => false,
            'suitable_for' => ['Retail', 'Pharma Store', 'Bank Branch'],
            'price_negotiable' => true,
            'possession_date' => 'Immediate',
            'property_age' => '5-10 Years'
        ]
    ],

    // ==========================================
    // 5 SELL PROPERTIES (Owner Direct - Zero Brokerage)
    // ==========================================
    [
        'purpose' => 'sell',
        'title' => '2BHK Ready-to-Move Flat for Sale in Ashoka Garden Bhopal',
        'property_type_id' => 3, // Flat
        'property_category_id' => 9, // 2BHK
        'city' => 'Bhopal',
        'state' => 'Madhya Pradesh',
        'pincode' => '462023',
        'address' => 'Flat 305, Ashoka Garden Society, Plot No. 12, Sector B',
        'landmarks' => ['Near Ashoka Garden Bus Stop', 'Close to DB Mall Bhopal'],
        'latitude' => 23.2301,
        'longitude' => 77.4085,
        'rent' => 5200000,
        'price' => 5200000,
        'deposit' => null,
        'area_sqft' => 1050,
        'possession_status' => 'ready_to_move',
        'ownership_type' => 'Freehold',
        'furnishing_option_id' => 63, // Semi Furnished
        'tenant_option_id' => null,
        'is_featured' => true,
        'broker_fee' => 0,
        'photos' => [
            'https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?auto=format&fit=crop&w=1200&q=80',
            'https://images.unsplash.com/photo-1586023492125-27b2c045efd7?auto=format&fit=crop&w=1200&q=80',
            'https://images.unsplash.com/photo-1560185007-cde436f6a4d0?auto=format&fit=crop&w=1200&q=80'
        ],
        'amenities' => ['Car & Bike Parking', 'Lift / Elevator', 'Power Backup', '24x7 Security Guard', 'Park / Green Area'],
        'description' => 'Ready-to-move 2BHK semi-furnished flat in Ashoka Garden, Bhopal. 3rd floor, east-facing with great ventilation. Modular kitchen, built-in wardrobes, all title documents clear. Direct owner sale with zero brokerage.',
        'features' => [
            'bedrooms' => 2,
            'bathrooms' => 2,
            'balconies' => 1,
            'floor_no' => 3,
            'total_floors' => 7,
            'carpet_area' => 920,
            'super_builtup_area' => 1050,
            'age_of_property' => '1-5 Years',
            'facing' => 'East',
            'ownership_type' => 'Freehold',
            'possession_status' => 'ready_to_move',
            'is_bank_loan_approved' => true,
            'price_negotiable' => true,
            'rera_id' => 'P-MP-22-1145'
        ]
    ],
    [
        'purpose' => 'sell',
        'title' => '3BHK Duplex Villa for Sale in Bawadia Kalan Bhopal',
        'property_type_id' => 4, // House
        'property_category_id' => 14, // Duplex
        'city' => 'Bhopal',
        'state' => 'Madhya Pradesh',
        'pincode' => '462039',
        'address' => 'Plot 18, Green Valley Villas, Bawadia Kalan',
        'landmarks' => ['Near ISBT Bhopal Bus Stand', 'Close to Bawadia Kalan Bypass'],
        'latitude' => 23.2890,
        'longitude' => 77.3708,
        'rent' => 8500000,
        'price' => 8500000,
        'deposit' => null,
        'area_sqft' => 2200,
        'possession_status' => 'ready_to_move',
        'ownership_type' => 'Freehold',
        'furnishing_option_id' => 64, // Unfurnished
        'tenant_option_id' => null,
        'is_featured' => true,
        'broker_fee' => 0,
        'photos' => [
            'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1200&q=80',
            'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?auto=format&fit=crop&w=1200&q=80',
            'https://images.unsplash.com/photo-1512917774080-9991f1c4c750?auto=format&fit=crop&w=1200&q=80'
        ],
        'amenities' => ['Car & Bike Parking', 'Park / Green Area', '24hr Water Supply', 'CCTV Surveillance', '24x7 Security Guard'],
        'description' => 'Stunning G+1 duplex villa in Green Valley, Bawadia Kalan, Bhopal. 3 bedrooms, 3 bathrooms, private garden, 2 car parking spaces. Clear freehold registry title. RERA approved.',
        'features' => [
            'bedrooms' => 3,
            'bathrooms' => 3,
            'balconies' => 2,
            'floor_no' => 0,
            'total_floors' => 2,
            'carpet_area' => 1900,
            'super_builtup_area' => 2200,
            'age_of_property' => 'New Construction',
            'facing' => 'North',
            'ownership_type' => 'Freehold',
            'possession_status' => 'ready_to_move',
            'is_bank_loan_approved' => true,
            'price_negotiable' => true,
            'rera_id' => 'P-MP-23-0712'
        ]
    ],
    [
        'purpose' => 'sell',
        'title' => 'Residential Plot 1200 Sqft for Sale in Misrod Bhopal',
        'property_type_id' => 9, // Plot / Land
        'property_category_id' => 29, // Residential Plot
        'city' => 'Bhopal',
        'state' => 'Madhya Pradesh',
        'pincode' => '462047',
        'address' => 'Plot No. 88, Sector C, Anand Nagar Colony, Misrod',
        'landmarks' => ['Near Misrod Bus Stop', '2 km from Ratibad Highway'],
        'latitude' => 23.1547,
        'longitude' => 77.5012,
        'rent' => 2800000,
        'price' => 2800000,
        'deposit' => null,
        'area_sqft' => 1200,
        'possession_status' => 'ready_to_move',
        'ownership_type' => 'Freehold',
        'furnishing_option_id' => null,
        'tenant_option_id' => null,
        'is_featured' => false,
        'broker_fee' => 0,
        'photos' => [
            'https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=1200&q=80',
            'https://images.unsplash.com/photo-1418985991508-e47386d96a71?auto=format&fit=crop&w=1200&q=80'
        ],
        'amenities' => ['Park / Green Area', '24hr Water Supply'],
        'description' => 'Prime residential plot measuring 1200 sqft (30x40 ft) in Anand Nagar Colony, Misrod, South Bhopal. Clear title, registered deed. BDA approved colony layout with electricity and wide road connectivity.',
        'features' => [
            'plot_area_sqft' => 1200,
            'plot_dimension' => '30x40 feet',
            'plot_type' => 'Residential',
            'facing' => 'East',
            'road_width_ft' => 30,
            'corner_plot' => true,
            'ownership_type' => 'Freehold',
            'price_negotiable' => true,
            'possession_date' => 'Immediate'
        ]
    ],
    [
        'purpose' => 'sell',
        'title' => '4BHK Luxury Flat for Sale in Kohefiza Bhopal — Lake View',
        'property_type_id' => 3, // Flat
        'property_category_id' => 11, // 4BHK
        'city' => 'Bhopal',
        'state' => 'Madhya Pradesh',
        'pincode' => '462001',
        'address' => 'Flat 801, Infinity Towers, Kohefiza Road, Near Upper Lake',
        'landmarks' => ['Overlooking Upper Lake Bhopal', '5 min from VIP Road'],
        'latitude' => 23.2460,
        'longitude' => 77.3921,
        'rent' => 14500000,
        'price' => 14500000,
        'deposit' => null,
        'area_sqft' => 2600,
        'possession_status' => 'ready_to_move',
        'ownership_type' => 'Freehold',
        'furnishing_option_id' => 62, // Fully Furnished
        'tenant_option_id' => null,
        'is_featured' => true,
        'broker_fee' => 0,
        'photos' => [
            'https://images.unsplash.com/photo-1545324418-cc1a3fa10c00?auto=format&fit=crop&w=1200&q=80',
            'https://images.unsplash.com/photo-1512918728675-ed5a9ecdebfd?auto=format&fit=crop&w=1200&q=80',
            'https://images.unsplash.com/photo-1567767292278-a4f21aa2d36e?auto=format&fit=crop&w=1200&q=80'
        ],
        'amenities' => ['Swimming Pool', 'Fitness Gym', 'Club House', 'Car & Bike Parking', 'Power Backup', 'Lift / Elevator', '24x7 Security Guard'],
        'description' => 'Exquisite 4BHK luxury penthouse-style flat on 8th floor of Infinity Towers, Kohefiza — direct panoramic Upper Lake views. Premium Italian marble, fully modular kitchen, air-conditioned rooms, infinity pool and clubhouse in society.',
        'features' => [
            'bedrooms' => 4,
            'bathrooms' => 4,
            'balconies' => 3,
            'floor_no' => 8,
            'total_floors' => 15,
            'carpet_area' => 2200,
            'super_builtup_area' => 2600,
            'age_of_property' => '1-5 Years',
            'facing' => 'West',
            'ownership_type' => 'Freehold',
            'possession_status' => 'ready_to_move',
            'is_bank_loan_approved' => true,
            'price_negotiable' => false,
            'rera_id' => 'P-MP-21-0889'
        ]
    ],
    [
        'purpose' => 'sell',
        'title' => 'Corner Commercial Shop for Sale in Vijay Nagar Indore',
        'property_type_id' => 5, // Shop
        'property_category_id' => 17, // Corner Shop
        'city' => 'Indore',
        'state' => 'Madhya Pradesh',
        'pincode' => '452010',
        'address' => 'Shop 12, Ground Floor, Fortune Square, Vijay Nagar Main Road',
        'landmarks' => ['Adjacent to Vijay Nagar Square', 'Near Orbit Mall Indore'],
        'latitude' => 22.7541,
        'longitude' => 75.8952,
        'rent' => 8500000,
        'price' => 8500000,
        'deposit' => null,
        'area_sqft' => 600,
        'possession_status' => 'ready_to_move',
        'ownership_type' => 'Freehold',
        'furnishing_option_id' => 64, // Unfurnished
        'tenant_option_id' => null,
        'is_featured' => false,
        'broker_fee' => 0,
        'photos' => [
            'https://images.unsplash.com/photo-1441986300917-64674bd600d8?auto=format&fit=crop&w=1200&q=80',
            'https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1200&q=80'
        ],
        'amenities' => ['Power Backup', 'CCTV Surveillance', 'Car & Bike Parking', '24hr Water Supply'],
        'description' => 'Rare corner commercial shop for sale in Fortune Square, Vijay Nagar — Indore busiest commercial zone. Ground floor, 25-foot frontage on two sides. High footfall and excellent rental yield potential. Direct from owner.',
        'features' => [
            'carpet_area' => 600,
            'super_builtup_area' => 720,
            'commercial_type' => 'Corner Shop',
            'frontage_width_ft' => 25,
            'is_main_road_facing' => true,
            'is_corner_property' => true,
            'suitable_for' => ['Retail', 'Bank Branch', 'Restaurant', 'Showroom'],
            'price_negotiable' => true,
            'possession_date' => 'Immediate',
            'property_age' => '5-10 Years',
            'ownership_type' => 'Freehold',
            'is_bank_loan_approved' => true
        ]
    ],
];

$count = 0;
foreach ($properties as $prop) {
    $slug = Room::generateUniqueSlug($prop['title']);
    $photos = $prop['photos'];
    $room = Room::create([
        'slug'                 => $slug,
        'user_id'              => $owner->id,
        'broker_id'            => null,
        'listing_type'         => 'owner',
        'status'               => 'active',
        'listing_status'       => 'approved',
        'listing_fee_paid'     => true,
        'is_featured'          => $prop['is_featured'],
        'title'                => $prop['title'],
        'description'          => $prop['description'],
        'purpose'              => $prop['purpose'],
        'rent'                 => $prop['rent'],
        'price'                => $prop['price'],
        'deposit'              => $prop['deposit'],
        'area_sqft'            => $prop['area_sqft'],
        'city'                 => $prop['city'],
        'state'                => $prop['state'],
        'country'              => 'India',
        'address'              => $prop['address'],
        'landmarks'            => $prop['landmarks'],
        'latitude'             => $prop['latitude'],
        'longitude'            => $prop['longitude'],
        'property_type_id'     => $prop['property_type_id'],
        'property_category_id' => $prop['property_category_id'],
        'furnishing_option_id' => $prop['furnishing_option_id'],
        'tenant_option_id'     => $prop['tenant_option_id'],
        'amenities'            => $prop['amenities'],
        'features'             => $prop['features'],
        'broker_fee'           => $prop['broker_fee'],
        'photo'                => $photos[0] ?? null,
        'photos'               => $photos,
        'possession_status'    => $prop['possession_status'] ?? null,
        'ownership_type'       => $prop['ownership_type'] ?? null,
        'pincode'              => $prop['pincode'],
        'expires_at'           => now()->addDays(90),
    ]);
    $count++;
    $label = strtoupper($prop['purpose']);
    echo "[{$count}/10] {$label}: {$room->title}\n";
    echo "       City: {$room->city} | ₹" . number_format($prop['price']) . " | Slug: {$room->slug}\n";
}

Cache::flush();

echo "\n============================================\n";
echo "SUCCESS!\n";
echo "  Owner Name: {$owner->name}\n";
echo "  Owner Email: {$owner->email}\n";
echo "  Owner Password: Password@123\n";
echo "  Total Properties: {$count} (5 Rent + 5 Sell)\n";
echo "============================================\n";
