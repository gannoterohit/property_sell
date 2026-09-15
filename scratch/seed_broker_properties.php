<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\City;
use App\Models\PropertyType;
use App\Models\PropertyCategory;
use App\Models\Room;
use App\Models\RoomOption;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

$broker = User::where('email', 'gannoterohit@gmail.com')->first();
if (!$broker) {
    echo "ERROR: Broker gannoterohit@gmail.com not found!\n";
    exit(1);
}

echo "Found Broker: {$broker->name} (ID: {$broker->id}, Email: {$broker->email})\n";

// Ensure Cities exist (Bhopal, Indore, Pune)
$citiesData = [
    [
        'name' => 'Bhopal',
        'slug' => 'bhopal',
        'state' => 'Madhya Pradesh',
        'is_active' => true,
        'is_default' => true,
        'latitude' => 23.2599,
        'longitude' => 77.4126,
        'sort_order' => 1,
    ],
    [
        'name' => 'Indore',
        'slug' => 'indore',
        'state' => 'Madhya Pradesh',
        'is_active' => true,
        'is_default' => false,
        'latitude' => 22.7196,
        'longitude' => 75.8577,
        'sort_order' => 2,
    ],
    [
        'name' => 'Pune',
        'slug' => 'pune',
        'state' => 'Maharashtra',
        'is_active' => true,
        'is_default' => false,
        'latitude' => 18.5204,
        'longitude' => 73.8567,
        'sort_order' => 3,
    ],
];

foreach ($citiesData as $c) {
    City::updateOrCreate(['slug' => $c['slug']], $c);
}

// Clear any previous rooms by this broker to keep it clean and fresh
// Room::where('user_id', $broker->id)->delete();

$properties = [
    // ==========================================
    // 5 RENT PROPERTIES
    // ==========================================
    [
        'purpose' => 'rent',
        'title' => 'Luxurious 3BHK Semi-Furnished Apartment in Arera Colony',
        'property_type_id' => 3, // Flat
        'property_category_id' => 10, // 3BHK
        'city' => 'Bhopal',
        'state' => 'Madhya Pradesh',
        'pincode' => '462016',
        'address' => 'Flat 302, Emerald Heights, E-3/45, Arera Colony',
        'landmarks' => ['Near 10 No. Market', 'Opposite Habibganj Metro Station'],
        'latitude' => 23.2185,
        'longitude' => 77.4328,
        'rent' => 24000,
        'price' => null,
        'deposit' => 48000,
        'area_sqft' => 1350,
        'furnishing_option_id' => 63, // Semi Furnished
        'tenant_option_id' => 66, // Family
        'is_featured' => true,
        'broker_fee' => 12000,
        'photos' => [
            'https://images.unsplash.com/photo-1545324418-cc1a3fa10c00?auto=format&fit=crop&w=1200&q=80',
            'https://images.unsplash.com/photo-1512917774080-9991f1c4c750?auto=format&fit=crop&w=1200&q=80',
            'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1200&q=80',
        ],
        'amenities' => ['High-speed WiFi', 'Car & Bike Parking', 'Air Conditioner', 'Power Backup', 'Lift / Elevator', '24x7 Security Guard', 'CCTV Surveillance', '24hr Water Supply'],
        'description' => "Stunning 3BHK semi-furnished luxury apartment located in the prime posh neighborhood of E-3 Arera Colony. Features expansive living area with vitrified flooring, 3 attached modern bathrooms, 2 spacious balconies with green park views, and modular kitchen with pipeline gas connection. 24x7 security guard, automatic lift, covered car parking, and 100% DG power backup. Just 2 mins walk from 10 No. Market and Metro.",
        'features' => [
            'carpet_area' => 1350,
            'super_builtup_area' => 1650,
            'bathrooms' => 3,
            'balconies' => 2,
            'floor_no' => 3,
            'total_floors' => 7,
            'facing' => 'North-East',
            'parking_type' => 'Covered Car + Bike',
            'water_supply' => '24 Hours Corporation',
            'available_from' => date('Y-m-d'),
            'maintenance_charges' => 1800,
            'maintenance_type' => 'extra',
            'lockin_period_months' => 6,
            'notice_period_days' => 30,
            'food_preference' => 'Pure Vegetarian Only',
            'pet_friendly' => false,
            'room_type' => '3BHK',
        ],
    ],
    [
        'purpose' => 'rent',
        'title' => 'Fully Furnished Modern 2BHK Flat near Vijay Nagar',
        'property_type_id' => 3, // Flat
        'property_category_id' => 9, // 2BHK
        'city' => 'Indore',
        'state' => 'Madhya Pradesh',
        'pincode' => '452010',
        'address' => 'Flat 402, Royal Palms, Scheme 54, Vijay Nagar',
        'landmarks' => ['Behind C21 Mall', 'Near Sayaji Hotel'],
        'latitude' => 22.7533,
        'longitude' => 75.8937,
        'rent' => 19500,
        'price' => null,
        'deposit' => 39000,
        'area_sqft' => 950,
        'furnishing_option_id' => 62, // Fully Furnished
        'tenant_option_id' => 65, // Anyone
        'is_featured' => true,
        'broker_fee' => 9750,
        'photos' => [
            'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?auto=format&fit=crop&w=1200&q=80',
            'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?auto=format&fit=crop&w=1200&q=80',
            'https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?auto=format&fit=crop&w=1200&q=80',
        ],
        'amenities' => ['Air Conditioner', 'Car & Bike Parking', 'Power Backup', 'Lift / Elevator', '24x7 Security Guard', 'CCTV Surveillance', '24hr Water Supply'],
        'description' => "Immaculate 2BHK designer apartment fully furnished with sofa set, double beds with orthopaedic mattresses, LED Smart TV, double door refrigerator, automatic washing machine, and 2 split ACs. Prime central location in Scheme 54, right behind C21 Mall. Ideal for working IT professionals or families. Society features 24x7 security, water supply, and reserved stilt parking.",
        'features' => [
            'carpet_area' => 950,
            'super_builtup_area' => 1200,
            'bathrooms' => 2,
            'balconies' => 1,
            'floor_no' => 4,
            'total_floors' => 9,
            'facing' => 'East',
            'parking_type' => 'Covered Car + Bike',
            'water_supply' => 'Both Corporation & Borewell',
            'available_from' => date('Y-m-d'),
            'maintenance_charges' => 1200,
            'maintenance_type' => 'included',
            'lockin_period_months' => 11,
            'notice_period_days' => 30,
            'food_preference' => 'No Preference',
            'pet_friendly' => true,
            'room_type' => '2BHK',
        ],
    ],
    [
        'purpose' => 'rent',
        'title' => 'Spacious 4BHK Independent Duplex Villa with Private Garden',
        'property_type_id' => 4, // House
        'property_category_id' => 13, // Villa
        'city' => 'Bhopal',
        'state' => 'Madhya Pradesh',
        'pincode' => '462039',
        'address' => 'Villa No. 12, Gulmohar Greens, Kolar Road',
        'landmarks' => ['Near D-Mart Kolar', 'Opposite Mandakini Colony'],
        'latitude' => 23.1764,
        'longitude' => 77.4246,
        'rent' => 38000,
        'price' => null,
        'deposit' => 76000,
        'area_sqft' => 2200,
        'furnishing_option_id' => 63, // Semi Furnished
        'tenant_option_id' => 66, // Family
        'is_featured' => false,
        'broker_fee' => 19000,
        'photos' => [
            'https://images.unsplash.com/photo-1613977257363-707ba9348227?auto=format&fit=crop&w=1200&q=80',
            'https://images.unsplash.com/photo-1580587771525-78b9dba3b914?auto=format&fit=crop&w=1200&q=80',
            'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?auto=format&fit=crop&w=1200&q=80',
        ],
        'amenities' => ['Car & Bike Parking', 'Power Backup', '24x7 Security Guard', 'CCTV Surveillance', '24hr Water Supply', 'Club House', 'Park / Green Area'],
        'description' => "Grand 4BHK duplex independent villa located in a premium gated society on Kolar Road. Features private landscaped front lawn, expansive drawing & dining hall, pooja room, 4 king-sized bedrooms with attached western bathrooms, and large private terrace. Covered 2-car porch inside boundary. 24x7 gated security, club house, and dedicated jogging tracks.",
        'features' => [
            'carpet_area' => 2200,
            'super_builtup_area' => 2700,
            'bathrooms' => 4,
            'balconies' => 3,
            'floor_no' => 0,
            'total_floors' => 2,
            'facing' => 'North',
            'parking_type' => 'Covered Car + Bike',
            'water_supply' => '24 Hours Corporation',
            'available_from' => date('Y-m-d'),
            'maintenance_charges' => 2500,
            'maintenance_type' => 'extra',
            'lockin_period_months' => 12,
            'notice_period_days' => 60,
            'food_preference' => 'No Preference',
            'pet_friendly' => true,
            'room_type' => '4BHK+',
        ],
    ],
    [
        'purpose' => 'rent',
        'title' => 'Prime Road-Facing Commercial Retail Shop for Lease',
        'property_type_id' => 5, // Shop
        'property_category_id' => 15, // Road Facing
        'city' => 'Indore',
        'state' => 'Madhya Pradesh',
        'pincode' => '452001',
        'address' => 'Ground Floor, Shop 4, MG Road Commercial Boulevard',
        'landmarks' => ['Next to Treasure Island Mall', 'Near Palasia Square'],
        'latitude' => 22.7244,
        'longitude' => 75.8839,
        'rent' => 45000,
        'price' => null,
        'deposit' => 150000,
        'area_sqft' => 550,
        'furnishing_option_id' => 64, // Unfurnished
        'tenant_option_id' => 70, // Company Lease
        'is_featured' => true,
        'broker_fee' => 45000,
        'photos' => [
            'https://images.unsplash.com/photo-1555396273-367ea4eb4db5?auto=format&fit=crop&w=1200&q=80',
            'https://images.unsplash.com/photo-1441986300917-64674bd600d8?auto=format&fit=crop&w=1200&q=80',
            'https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1200&q=80',
        ],
        'amenities' => ['Car & Bike Parking', 'Power Backup', '24x7 Security Guard', 'CCTV Surveillance', '24hr Water Supply'],
        'description' => "High-footfall ground floor commercial retail space with 22 ft broad frontage directly on Main MG Road. Excellent visibility for jewellery showroom, fashion boutique, optical chain, or branded cafe. Comes with private washroom, heavy-duty three-phase power line, glass frontage shutters, and 100% full generator power backup.",
        'features' => [
            'carpet_area' => 550,
            'super_builtup_area' => 650,
            'commercial_type' => 'Retail Shop',
            'frontage_width_ft' => 22,
            'washroom_type' => 'Private Washroom',
            'is_main_road_facing' => true,
            'is_corner_property' => true,
            'power_backup' => 'Full DG Backup',
            'suitable_for' => ['Retail Shop', 'Restaurant / Cafe', 'Salon / Spa', 'Doctor Clinic'],
            'available_from' => date('Y-m-d'),
            'maintenance_charges' => 2000,
            'maintenance_type' => 'included',
            'lockin_period_months' => 24,
            'notice_period_days' => 90,
        ],
    ],
    [
        'purpose' => 'rent',
        'title' => 'Cozy 1BHK Furnished Apartment near Crystal IT Park',
        'property_type_id' => 3, // Flat
        'property_category_id' => 8, // 1BHK
        'city' => 'Indore',
        'state' => 'Madhya Pradesh',
        'pincode' => '452014',
        'address' => 'Flat 204, IT Residency, Khandwa Road',
        'landmarks' => ['500m from Crystal IT Park', 'Near Rajiv Gandhi Circle'],
        'latitude' => 22.6868,
        'longitude' => 75.8698,
        'rent' => 11500,
        'price' => null,
        'deposit' => 20000,
        'area_sqft' => 500,
        'furnishing_option_id' => 62, // Fully Furnished
        'tenant_option_id' => 67, // Bachelor
        'is_featured' => false,
        'broker_fee' => 5000,
        'photos' => [
            'https://images.unsplash.com/photo-1598928506311-c55ded91a20c?auto=format&fit=crop&w=1200&q=80',
            'https://images.unsplash.com/photo-1505691938895-1758d7feb511?auto=format&fit=crop&w=1200&q=80',
            'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?auto=format&fit=crop&w=1200&q=80',
        ],
        'amenities' => ['High-speed WiFi', 'Car & Bike Parking', 'Air Conditioner', 'Power Backup', 'Lift / Elevator', '24x7 Security Guard'],
        'description' => "Perfect 1BHK fully-furnished pad tailored for IT professionals working at Crystal IT Park. Features comfortable bedroom with Queen size bed, wardrobes, AC, study table, mini-kitchen with induction & fridge, and high-speed Wi-Fi router included. Safe gated building with elevator and 24x7 security guard.",
        'features' => [
            'carpet_area' => 500,
            'super_builtup_area' => 620,
            'bathrooms' => 1,
            'balconies' => 1,
            'floor_no' => 2,
            'total_floors' => 5,
            'facing' => 'East',
            'parking_type' => 'Bike Only',
            'water_supply' => '24hr Water Supply',
            'available_from' => date('Y-m-d'),
            'maintenance_charges' => 800,
            'maintenance_type' => 'included',
            'lockin_period_months' => 3,
            'notice_period_days' => 30,
            'food_preference' => 'No Preference',
            'pet_friendly' => false,
            'room_type' => '1BHK',
        ],
    ],

    // ==========================================
    // 5 SELL PROPERTIES
    // ==========================================
    [
        'purpose' => 'sell',
        'title' => 'Luxurious 3BHK Premium High-Rise Apartment in Super Corridor',
        'property_type_id' => 3, // Flat
        'property_category_id' => 10, // 3BHK
        'city' => 'Indore',
        'state' => 'Madhya Pradesh',
        'pincode' => '452005',
        'address' => 'Flat 804, Tower B, Super Sky Greens, Super Corridor',
        'landmarks' => ['Near TCS & Infosys SEZ Campus', 'Opposite Metro Station Pillar 114'],
        'latitude' => 22.7758,
        'longitude' => 75.8209,
        'rent' => 7850000,
        'price' => 7850000, // 78.5 Lakhs
        'deposit' => null,
        'area_sqft' => 1250,
        'possession_status' => 'ready_to_move',
        'ownership_type' => 'Freehold',
        'furnishing_option_id' => 63, // Semi Furnished
        'tenant_option_id' => null,
        'is_featured' => true,
        'broker_fee' => 78500,
        'photos' => [
            'https://images.unsplash.com/photo-1567496898669-ee935f5f647a?auto=format&fit=crop&w=1200&q=80',
            'https://images.unsplash.com/photo-1502005229762-ae1b460020e2?auto=format&fit=crop&w=1200&q=80',
            'https://images.unsplash.com/photo-1545324418-cc1a3fa10c00?auto=format&fit=crop&w=1200&q=80',
        ],
        'amenities' => ['Swimming Pool', 'Fitness Gym', 'Club House', 'Park / Green Area', 'Lift / Elevator', 'CCTV Surveillance', '24x7 Security Guard', 'Piped Gas (PNG)', 'Power Backup'],
        'description' => "Exquisite 3BHK high-rise apartment on the 8th floor of premier high-rise township along Indore's booming Super Corridor. Features Italian marble living room flooring, 3 bedrooms with laminated wooden floors, 3 Kohler fitted bathrooms, and 2 sunset-facing wide balconies. 100% Vastu compliant, immediate registry with clear freehold title. Approved for up to 85% home loan by SBI, HDFC & ICICI.",
        'features' => [
            'carpet_area' => 1250,
            'super_builtup_area' => 1680,
            'bathrooms' => 3,
            'balconies' => 2,
            'floor_no' => 8,
            'total_floors' => 15,
            'facing' => 'East',
            'parking_type' => 'Covered Car + Bike',
            'water_supply' => 'Both Corporation & Borewell',
            'price_negotiable' => true,
            'possession_date' => 'Immediate Possession',
            'property_age' => 'Brand New',
            'ownership_type' => 'Freehold',
            'rera_id' => 'P-IND-24-4192',
            'is_bank_loan_approved' => true,
            'room_type' => '3BHK',
        ],
    ],
    [
        'purpose' => 'sell',
        'title' => 'Modern 4BHK Luxury Independent Bungalow with Private Lawn',
        'property_type_id' => 4, // House
        'property_category_id' => 12, // Independent House
        'city' => 'Bhopal',
        'state' => 'Madhya Pradesh',
        'pincode' => '462003',
        'address' => 'Villa 18, Lake View Enclave, Shamla Hills',
        'landmarks' => ['200m from VIP Road Lake Promenade', 'Near Hotel Lake View Ashok'],
        'latitude' => 23.2422,
        'longitude' => 77.3872,
        'rent' => 16500000,
        'price' => 16500000, // 1.65 Crore
        'deposit' => null,
        'area_sqft' => 2800,
        'possession_status' => 'ready_to_move',
        'ownership_type' => 'Freehold',
        'furnishing_option_id' => 63, // Semi Furnished
        'tenant_option_id' => null,
        'is_featured' => true,
        'broker_fee' => 150000,
        'photos' => [
            'https://images.unsplash.com/photo-1518780664697-55e3ad937233?auto=format&fit=crop&w=1200&q=80',
            'https://images.unsplash.com/photo-1570129477492-45c003edd2be?auto=format&fit=crop&w=1200&q=80',
            'https://images.unsplash.com/photo-1613977257363-707ba9348227?auto=format&fit=crop&w=1200&q=80',
        ],
        'amenities' => ['Car & Bike Parking', 'Power Backup', '24x7 Security Guard', 'CCTV Surveillance', '24hr Water Supply', 'Park / Green Area'],
        'description' => "Rare opportunity to acquire an ultra-luxury independent bungalow in the prestigious diplomatic zone of Shamla Hills, Bhopal. Boasting 2800 sq ft carpet area over 2 floors on a 3200 sq ft plot. Features front lawn garden, grand double-height foyer, teakwood doors and windows, modular German kitchen, and private terrace with Upper Lake views. Clean freehold registry with clear municipal map approval.",
        'features' => [
            'carpet_area' => 2800,
            'super_builtup_area' => 3400,
            'bathrooms' => 5,
            'balconies' => 3,
            'floor_no' => 0,
            'total_floors' => 2,
            'facing' => 'North-East',
            'parking_type' => 'Covered Car + Bike',
            'water_supply' => '24 Hours Corporation',
            'price_negotiable' => true,
            'possession_date' => 'Immediate',
            'property_age' => '1-5 Years',
            'ownership_type' => 'Freehold',
            'rera_id' => 'P-BPL-22-1089',
            'is_bank_loan_approved' => true,
            'room_type' => '4BHK+',
        ],
    ],
    [
        'purpose' => 'sell',
        'title' => 'Affordable 2BHK Ready to Move Apartment on Hoshangabad Road',
        'property_type_id' => 3, // Flat
        'property_category_id' => 9, // 2BHK
        'city' => 'Bhopal',
        'state' => 'Madhya Pradesh',
        'pincode' => '462026',
        'address' => 'Block C-302, Sagar Pearl, Main Hoshangabad Road',
        'landmarks' => ['Opposite Aashima Mall', 'Near Danish Nagar'],
        'latitude' => 23.1904,
        'longitude' => 77.4522,
        'rent' => 3800000,
        'price' => 3800000, // 38 Lakhs
        'deposit' => null,
        'area_sqft' => 820,
        'possession_status' => 'ready_to_move',
        'ownership_type' => 'Freehold',
        'furnishing_option_id' => 64, // Unfurnished
        'tenant_option_id' => null,
        'is_featured' => false,
        'broker_fee' => 38000,
        'photos' => [
            'https://images.unsplash.com/photo-1560185007-cde436f6a4d0?auto=format&fit=crop&w=1200&q=80',
            'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?auto=format&fit=crop&w=1200&q=80',
            'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?auto=format&fit=crop&w=1200&q=80',
        ],
        'amenities' => ['Lift / Elevator', '24x7 Security Guard', 'CCTV Surveillance', 'Power Backup', 'Park / Green Area', 'Fire Safety', '24hr Water Supply'],
        'description' => "Affordable ready-to-move-in 2BHK flat in the highly accessible Sagar Pearl project directly on main Hoshangabad Road. Cross ventilation with 2 sunlit balconies overlooking the internal society landscaped park. Low maintenance society with functioning elevator, 24x7 security, fire safety equipment, and open car parking. Ideal for first-time home buyers with PMAY subsidy eligibility.",
        'features' => [
            'carpet_area' => 820,
            'super_builtup_area' => 1050,
            'bathrooms' => 2,
            'balconies' => 2,
            'floor_no' => 3,
            'total_floors' => 6,
            'facing' => 'North',
            'parking_type' => 'Open Car Parking',
            'water_supply' => '24hr Water Supply',
            'price_negotiable' => true,
            'possession_date' => 'Immediate',
            'property_age' => '0-1 Year',
            'ownership_type' => 'Freehold',
            'rera_id' => 'P-BPL-23-3801',
            'is_bank_loan_approved' => true,
            'room_type' => '2BHK',
        ],
    ],
    [
        'purpose' => 'sell',
        'title' => 'Prime Residential Gated Community Corner Plot (1500 Sq.Ft)',
        'property_type_id' => 9, // Plot / Land
        'property_category_id' => 29, // Residential Plot
        'city' => 'Indore',
        'state' => 'Madhya Pradesh',
        'pincode' => '452016',
        'address' => 'Corner Plot No. 142, Silver Springs Township, AB Bypass Road',
        'landmarks' => ['Near Best Price Wholesale', 'Opposite Omaxe City Gate 1'],
        'latitude' => 22.7099,
        'longitude' => 75.9238,
        'rent' => 5250000,
        'price' => 5250000, // 52.5 Lakhs
        'deposit' => null,
        'area_sqft' => 1500,
        'possession_status' => 'ready_to_move',
        'ownership_type' => 'Freehold',
        'furnishing_option_id' => null,
        'tenant_option_id' => null,
        'is_featured' => true,
        'broker_fee' => 50000,
        'photos' => [
            'https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=1200&q=80',
            'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=1200&q=80',
            'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1200&q=80',
        ],
        'amenities' => ['24x7 Security Guard', 'Park / Green Area', 'CCTV Surveillance', '24hr Water Supply'],
        'description' => "Prime corner residential plot measuring 1500 sq ft (30 x 50) located inside fully developed Silver Springs gated township on AB Bypass Road, Indore. Corner property with two 40-ft wide cement roads on North & East sides. Boundary wall built, underground drainage & electricity lines active. Ready for immediate construction of your dream bungalow with 100% clear T&CP approvals.",
        'features' => [
            'plot_area' => 1500,
            'plot_area_unit' => 'sqft',
            'gated_community' => true,
            'facing' => 'North-East',
            'is_corner_property' => true,
            'is_main_road_facing' => true,
            'price_negotiable' => false,
            'possession_date' => 'Immediate Registry',
            'property_age' => 'Brand New',
            'ownership_type' => 'Freehold',
            'rera_id' => 'P-IND-23-8821',
            'is_bank_loan_approved' => true,
        ],
    ],
    [
        'purpose' => 'sell',
        'title' => 'Grade-A Corporate Office Space in Apollo Premier Commercial Hub',
        'property_type_id' => 6, // Office
        'property_category_id' => 20, // Private Office
        'city' => 'Indore',
        'state' => 'Madhya Pradesh',
        'pincode' => '452010',
        'address' => 'Suite 508, 5th Floor, Apollo Premier, PU-4, Commercial Scheme 54',
        'landmarks' => ['Near Radisson Blu Hotel', 'Walking distance from Vijay Nagar Square'],
        'latitude' => 22.7562,
        'longitude' => 75.8988,
        'rent' => 9500000,
        'price' => 9500000, // 95 Lakhs
        'deposit' => null,
        'area_sqft' => 1100,
        'possession_status' => 'ready_to_move',
        'ownership_type' => 'Co-operative Society',
        'furnishing_option_id' => 62, // Fully Furnished
        'tenant_option_id' => null,
        'is_featured' => true,
        'broker_fee' => 95000,
        'photos' => [
            'https://images.unsplash.com/photo-1497215728101-856f4ea42174?auto=format&fit=crop&w=1200&q=80',
            'https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1200&q=80',
            'https://images.unsplash.com/photo-1441986300917-64674bd600d8?auto=format&fit=crop&w=1200&q=80',
        ],
        'amenities' => ['Car & Bike Parking', 'Power Backup', 'Lift / Elevator', '24x7 Security Guard', 'CCTV Surveillance', 'Air Conditioner', 'Fire Safety'],
        'description' => "High-yield commercial asset: Premium fully fitted corporate office in Apollo Premier, Indore's top commercial destination. Features reception lounge, 1 director cabin, 1 conference room with AV projector, 18 modular workstations, pantry, and private washroom. High rental yield of 8% with strong corporate tenant demand. 100% DG power backup and 2 basement reserved car parkings.",
        'features' => [
            'carpet_area' => 1100,
            'super_builtup_area' => 1450,
            'commercial_type' => 'Office Space',
            'frontage_width_ft' => 35,
            'washroom_type' => 'Private Washroom',
            'is_main_road_facing' => true,
            'is_corner_property' => true,
            'power_backup' => 'Full DG Backup',
            'suitable_for' => ['IT Office', 'Corporate Office Space', 'Financial Advisory', 'Consulting Firm'],
            'price_negotiable' => true,
            'possession_date' => 'Immediate',
            'property_age' => '1-5 Years',
            'ownership_type' => 'Co-operative Society',
            'rera_id' => 'P-IND-21-0941',
            'is_bank_loan_approved' => true,
        ],
    ],
];

$count = 0;
foreach ($properties as $prop) {
    $title = $prop['title'];
    $slug = Room::generateUniqueSlug($title);
    $photos = $prop['photos'];
    $firstPhoto = $photos[0] ?? null;

    $roomData = [
        'slug' => $slug,
        'user_id' => $broker->id,
        'broker_id' => $broker->id,
        'listed_by' => 'broker',
        'listing_type' => 'broker',
        'status' => 'active',
        'listing_status' => 'approved',
        'listing_fee_paid' => true,
        'is_featured' => $prop['is_featured'],
        'title' => $title,
        'description' => $prop['description'],
        'purpose' => $prop['purpose'],
        'rent' => $prop['rent'],
        'price' => $prop['price'],
        'deposit' => $prop['deposit'],
        'area_sqft' => $prop['area_sqft'],
        'city' => $prop['city'],
        'state' => $prop['state'],
        'country' => 'India',
        'address' => $prop['address'],
        'landmarks' => $prop['landmarks'],
        'latitude' => $prop['latitude'],
        'longitude' => $prop['longitude'],
        'property_type_id' => $prop['property_type_id'],
        'property_category_id' => $prop['property_category_id'],
        'furnishing_option_id' => $prop['furnishing_option_id'],
        'tenant_option_id' => $prop['tenant_option_id'],
        'amenities' => $prop['amenities'],
        'features' => $prop['features'],
        'broker_fee' => $prop['broker_fee'],
        'photo' => $firstPhoto,
        'photos' => $photos,
        'possession_status' => $prop['possession_status'] ?? null,
        'ownership_type' => $prop['ownership_type'] ?? null,
        'expires_at' => now()->addDays(90),
    ];

    $room = Room::create($roomData);
    $count++;
    echo "[{$count}/10] Added {$prop['purpose']}: {$room->title} (ID: {$room->id}, Slug: {$room->slug})\n";
}

// Update broker stats
$totalListings = Room::where('broker_id', $broker->id)->count();
$activeListings = Room::where('broker_id', $broker->id)->where('status', 'active')->count();
$featuredListings = Room::where('broker_id', $broker->id)->where('is_featured', true)->count();

$broker->update([
    'broker_total_listings' => $totalListings,
    'broker_active_listings' => $activeListings,
    'broker_featured_listings' => $featuredListings,
]);

// Clear Cache
\Illuminate\Support\Facades\Cache::flush();

echo "\nSUCCESS! Added {$count} real-life properties for broker {$broker->email}.\n";
echo "Total Listings: {$totalListings}, Active: {$activeListings}, Featured: {$featuredListings}\n";
