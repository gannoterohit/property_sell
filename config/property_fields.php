<?php

/**
 * Single Source of Truth for Property-Type-Specific Fields across:
 * - Admin Create & Edit forms
 * - Owner Multi-Step Create & Edit wizard
 * - Backend feature extraction & conditional validation
 * - Frontend Property Details display
 *
 * All dynamic fields store safely inside `rooms.features` JSON column
 * (zero destructive schema migrations, 100% backward compatible).
 */

return [
    'sections' => [
        'flat' => [
            'label' => 'Flat / Apartment Details',
            'icon' => 'fa-building',
            'fields' => [
                ['key' => 'bhk_type', 'label' => 'BHK Configuration', 'type' => 'select', 'options' => ['1RK', '1BHK', '2BHK', '3BHK', '4BHK+']],
                ['key' => 'society_name', 'label' => 'Society / Apartment Name', 'type' => 'text', 'placeholder' => 'e.g. Emerald Heights'],
                ['key' => 'bathrooms', 'label' => 'Bathrooms', 'type' => 'number', 'min' => 0, 'max' => 20, 'placeholder' => 'e.g. 2'],
                ['key' => 'balconies', 'label' => 'Balconies', 'type' => 'number', 'min' => 0, 'max' => 10, 'placeholder' => 'e.g. 1'],
                ['key' => 'floor_no', 'label' => 'Floor Number', 'type' => 'number', 'min' => -2, 'max' => 150, 'placeholder' => 'e.g. 4'],
                ['key' => 'total_floors', 'label' => 'Total Floors', 'type' => 'number', 'min' => 1, 'max' => 150, 'placeholder' => 'e.g. 12'],
                ['key' => 'carpet_area', 'label' => 'Carpet Area (sq ft)', 'type' => 'number', 'min' => 0, 'placeholder' => 'e.g. 850'],
                ['key' => 'super_builtup_area', 'label' => 'Built-up / Super Area (sq ft)', 'type' => 'number', 'min' => 0, 'placeholder' => 'e.g. 1100'],
                ['key' => 'facing', 'label' => 'Facing / Vastu', 'type' => 'select', 'options' => ['East', 'North', 'North-East', 'West', 'South', 'North-West', 'South-East', 'South-West']],
                ['key' => 'parking_type', 'label' => 'Parking', 'type' => 'select', 'options' => ['Covered Car + Bike', 'Covered Car Only', 'Open Car Parking', 'Bike Only', 'No Parking']],
                ['key' => 'water_supply', 'label' => 'Water Supply', 'type' => 'select', 'options' => ['24x7 Corporation + Borewell', 'Corporation / Municipal', 'Borewell Only', 'Tanker Supply']],
                ['key' => 'power_backup', 'label' => 'Power Backup', 'type' => 'select', 'options' => ['Full DG Backup', 'Partial / Inverter', 'No Backup']],
            ],
        ],

        'house' => [
            'label' => 'House / Villa / Duplex Details',
            'icon' => 'fa-house-chimney',
            'fields' => [
                ['key' => 'bhk_type', 'label' => 'BHK Configuration', 'type' => 'select', 'options' => ['1RK', '1BHK', '2BHK', '3BHK', '4BHK+']],
                ['key' => 'bathrooms', 'label' => 'Bathrooms', 'type' => 'number', 'min' => 0, 'max' => 20, 'placeholder' => 'e.g. 3'],
                ['key' => 'balconies', 'label' => 'Balconies / Sit-out', 'type' => 'number', 'min' => 0, 'max' => 10, 'placeholder' => 'e.g. 2'],
                ['key' => 'total_floors', 'label' => 'Total Floors', 'type' => 'number', 'min' => 1, 'max' => 20, 'placeholder' => 'e.g. 2'],
                ['key' => 'carpet_area', 'label' => 'Carpet Area (sq ft)', 'type' => 'number', 'min' => 0, 'placeholder' => 'e.g. 1400'],
                ['key' => 'super_builtup_area', 'label' => 'Built-up Area (sq ft)', 'type' => 'number', 'min' => 0, 'placeholder' => 'e.g. 1800'],
                ['key' => 'garden_terrace', 'label' => 'Garden / Terrace', 'type' => 'select', 'options' => ['Private Garden + Terrace', 'Private Terrace Only', 'Private Garden Only', 'No Garden / Terrace']],
                ['key' => 'facing', 'label' => 'Facing / Vastu', 'type' => 'select', 'options' => ['East', 'North', 'North-East', 'West', 'South', 'North-West', 'South-East', 'South-West']],
                ['key' => 'parking_type', 'label' => 'Parking', 'type' => 'select', 'options' => ['Covered Car + Bike', 'Covered Car Only', 'Open Car Parking', 'Bike Only', 'No Parking']],
                ['key' => 'water_supply', 'label' => 'Water Supply', 'type' => 'select', 'options' => ['24x7 Corporation + Borewell', 'Corporation / Municipal', 'Borewell Only', 'Tanker Supply']],
                ['key' => 'power_backup', 'label' => 'Power Backup', 'type' => 'select', 'options' => ['Full DG Backup', 'Partial / Inverter', 'No Backup']],
            ],
        ],

        'room' => [
            'label' => 'Room Details & Utilities',
            'icon' => 'fa-door-open',
            'fields' => [
                ['key' => 'room_sharing_type', 'label' => 'Room Type', 'type' => 'select', 'options' => ['Single Room', 'Shared / Twin', 'Studio']],
                ['key' => 'attached_bathroom', 'label' => 'Attached Bathroom', 'type' => 'select', 'options' => ['Yes (Private)', 'No (Shared)']],
                ['key' => 'attached_balcony', 'label' => 'Attached Balcony', 'type' => 'select', 'options' => ['Yes', 'No']],
                ['key' => 'bed_available', 'label' => 'Bed Availability', 'type' => 'select', 'options' => ['Bed with Mattress', 'Bed Frame Only', 'No Bed (Bring Own)']],
                ['key' => 'room_food_available', 'label' => 'Food Availability', 'type' => 'select', 'options' => ['Meals Included', 'Optional Paid Tiffin', 'Kitchen Access (Self Cook)', 'No Food']],
                ['key' => 'electricity_charges', 'label' => 'Electricity Charges', 'type' => 'select', 'options' => ['Included in Rent', 'As per Sub-meter', 'Fixed Monthly Charge', 'Excluded (Direct Bill)']],
                ['key' => 'water_charges', 'label' => 'Water Charges', 'type' => 'select', 'options' => ['Included in Rent', 'Excluded (Fixed Monthly)', 'Shared']],
                ['key' => 'floor_no', 'label' => 'Floor Number', 'type' => 'number', 'min' => 0, 'max' => 50, 'placeholder' => 'e.g. 1'],
                ['key' => 'parking_type', 'label' => 'Parking', 'type' => 'select', 'options' => ['Bike Only', 'Covered Car + Bike', 'Open Car Parking', 'No Parking']],
            ],
        ],

        'pg' => [
            'label' => 'PG / Co-Living Details',
            'icon' => 'fa-bed',
            'fields' => [
                ['key' => 'pg_sharing_type', 'label' => 'Sharing Type', 'type' => 'select', 'options' => ['Single Occupancy', 'Double Sharing', 'Triple Sharing', 'Multiple / Dormitory']],
                ['key' => 'pg_ac_type', 'label' => 'AC / Non-AC', 'type' => 'select', 'options' => ['AC Room', 'Non-AC Room', 'Both Available']],
                ['key' => 'pg_food_available', 'label' => 'Food Availability', 'type' => 'select', 'options' => ['Meals Included', 'Optional Paid Meals', 'No Food']],
                ['key' => 'pg_meals_included', 'label' => 'Meals Included', 'type' => 'select', 'options' => ['Breakfast + Lunch + Dinner', 'Breakfast + Dinner', 'Breakfast Only', 'Dinner Only', 'None']],
                ['key' => 'attached_bathroom', 'label' => 'Attached Bathroom', 'type' => 'select', 'options' => ['Yes (Private)', 'No (Common)']],
                ['key' => 'pg_laundry', 'label' => 'Laundry Service', 'type' => 'select', 'options' => ['Included', 'Paid Service', 'Washing Machine Access', 'Not Available']],
                ['key' => 'pg_wifi', 'label' => 'Wi-Fi', 'type' => 'select', 'options' => ['High-speed Included', 'Paid Add-on', 'Not Available']],
                ['key' => 'pg_security', 'label' => 'Security', 'type' => 'select', 'options' => ['CCTV + Guard', 'CCTV Only', 'Biometric Entry', 'Basic Gate Lock']],
                ['key' => 'pg_gate_timings', 'label' => 'Entry Restrictions / Timings', 'type' => 'text', 'placeholder' => 'e.g. No curfew / 10:30 PM gate close'],
            ],
        ],

        'office' => [
            'label' => 'Office Space Details',
            'icon' => 'fa-briefcase',
            'fields' => [
                ['key' => 'carpet_area', 'label' => 'Carpet Area (sq ft)', 'type' => 'number', 'min' => 0, 'placeholder' => 'e.g. 900'],
                ['key' => 'super_builtup_area', 'label' => 'Built-up Area (sq ft)', 'type' => 'number', 'min' => 0, 'placeholder' => 'e.g. 1200'],
                ['key' => 'floor_no', 'label' => 'Floor Number', 'type' => 'number', 'min' => -2, 'max' => 150, 'placeholder' => 'e.g. 3'],
                ['key' => 'total_floors', 'label' => 'Total Floors', 'type' => 'number', 'min' => 1, 'max' => 150, 'placeholder' => 'e.g. 8'],
                ['key' => 'office_cabins', 'label' => 'Private Cabins', 'type' => 'number', 'min' => 0, 'max' => 50, 'placeholder' => 'e.g. 2'],
                ['key' => 'office_conference_room', 'label' => 'Conference Room', 'type' => 'select', 'options' => ['Yes', 'No', 'Shared in Building']],
                ['key' => 'office_reception', 'label' => 'Reception Area', 'type' => 'select', 'options' => ['Yes', 'No']],
                ['key' => 'washroom_type', 'label' => 'Washrooms', 'type' => 'select', 'options' => ['Private Washroom', 'Shared Complex Washroom', 'No Washroom']],
                ['key' => 'parking_type', 'label' => 'Parking', 'type' => 'select', 'options' => ['Covered Car + Bike', 'Open Car Parking', 'Bike Only', 'No Parking']],
                ['key' => 'power_backup', 'label' => 'Power Backup', 'type' => 'select', 'options' => ['Full DG Backup', 'Partial / Inverter', 'No Backup']],
            ],
        ],

        'shop' => [
            'label' => 'Retail Shop Details',
            'icon' => 'fa-store',
            'fields' => [
                ['key' => 'carpet_area', 'label' => 'Carpet Area (sq ft)', 'type' => 'number', 'min' => 0, 'placeholder' => 'e.g. 350'],
                ['key' => 'frontage_width_ft', 'label' => 'Frontage Width (ft)', 'type' => 'number', 'min' => 0, 'placeholder' => 'e.g. 16'],
                ['key' => 'floor_no', 'label' => 'Floor Number', 'type' => 'number', 'min' => -2, 'max' => 50, 'placeholder' => '0 for Ground Floor'],
                ['key' => 'is_ground_floor', 'label' => 'Ground Floor Availability', 'type' => 'select', 'options' => ['Yes (Ground Floor)', 'Upper Ground / First Floor', 'Basement / Other']],
                ['key' => 'is_main_road_facing', 'label' => 'Main Road Facing', 'type' => 'boolean_select'],
                ['key' => 'is_corner_property', 'label' => 'Corner Shop', 'type' => 'boolean_select'],
                ['key' => 'washroom_type', 'label' => 'Washroom', 'type' => 'select', 'options' => ['Private Washroom', 'Shared Complex Washroom', 'No Washroom']],
                ['key' => 'electricity_load', 'label' => 'Electricity Connection', 'type' => 'text', 'placeholder' => 'e.g. 3-Phase / 5 KW'],
                ['key' => 'commercial_usage', 'label' => 'Ideal Commercial Usage', 'type' => 'text', 'placeholder' => 'e.g. Retail, Pharmacy, Bakery, Salon'],
                ['key' => 'parking_type', 'label' => 'Parking', 'type' => 'select', 'options' => ['Customer Car + Bike', 'Bike Only', 'Street Parking', 'No Parking']],
            ],
        ],

        'showroom' => [
            'label' => 'Showroom Details',
            'icon' => 'fa-shop',
            'fields' => [
                ['key' => 'carpet_area', 'label' => 'Showroom Area (sq ft)', 'type' => 'number', 'min' => 0, 'placeholder' => 'e.g. 1500'],
                ['key' => 'frontage_width_ft', 'label' => 'Frontage Width (ft)', 'type' => 'number', 'min' => 0, 'placeholder' => 'e.g. 30'],
                ['key' => 'floor_no', 'label' => 'Floor Number', 'type' => 'number', 'min' => 0, 'max' => 50, 'placeholder' => '0 for Ground Floor'],
                ['key' => 'display_area_sqft', 'label' => 'Display Area (sq ft)', 'type' => 'number', 'min' => 0, 'placeholder' => 'e.g. 1000'],
                ['key' => 'glass_frontage', 'label' => 'Glass Frontage', 'type' => 'select', 'options' => ['Yes (Full Glass)', 'Partial Glass', 'No']],
                ['key' => 'is_main_road_facing', 'label' => 'Main Road Facing', 'type' => 'boolean_select'],
                ['key' => 'is_corner_property', 'label' => 'Corner Showroom', 'type' => 'boolean_select'],
                ['key' => 'washroom_type', 'label' => 'Washroom', 'type' => 'select', 'options' => ['Private Washroom', 'Shared Complex Washroom', 'No Washroom']],
                ['key' => 'parking_type', 'label' => 'Parking', 'type' => 'select', 'options' => ['Dedicated Car + Bike', 'Open Car Parking', 'Street Parking', 'No Parking']],
                ['key' => 'power_backup', 'label' => 'Power Backup', 'type' => 'select', 'options' => ['Full DG Backup', 'Partial / Inverter', 'No Backup']],
            ],
        ],

        'warehouse' => [
            'label' => 'Warehouse / Godown Details',
            'icon' => 'fa-warehouse',
            'fields' => [
                ['key' => 'carpet_area', 'label' => 'Warehouse Area (sq ft)', 'type' => 'number', 'min' => 0, 'placeholder' => 'e.g. 3000'],
                ['key' => 'ceiling_height_ft', 'label' => 'Ceiling Height (ft)', 'type' => 'number', 'min' => 0, 'placeholder' => 'e.g. 18'],
                ['key' => 'loading_unloading', 'label' => 'Loading / Unloading Facility', 'type' => 'select', 'options' => ['Yes (Dedicated Dock)', 'Open Yard Loading', 'Manual Only', 'Not Available']],
                ['key' => 'truck_access', 'label' => 'Truck Accessibility', 'type' => 'select', 'options' => ['Heavy Container / 40ft', 'Medium Truck / 20ft', 'Mini Truck / Tempo Only']],
                ['key' => 'shutter_available', 'label' => 'Rolling Shutter', 'type' => 'select', 'options' => ['Motorized Shutter', 'Manual Shutter', 'Multiple Shutters', 'No']],
                ['key' => 'storage_type', 'label' => 'Storage Type', 'type' => 'select', 'options' => ['Dry Storage / Godown', 'Cold Storage', 'Industrial Shed', 'E-commerce / Fulfillment']],
                ['key' => 'electricity_load', 'label' => 'Electricity Connection', 'type' => 'text', 'placeholder' => 'e.g. 3-Phase / 15 KW'],
                ['key' => 'road_width_ft', 'label' => 'Approach Road Width (ft)', 'type' => 'number', 'min' => 0, 'placeholder' => 'e.g. 40'],
                ['key' => 'warehouse_security', 'label' => 'Security', 'type' => 'select', 'options' => ['24x7 Guard + CCTV', 'CCTV Only', 'Boundary Wall + Gate', 'Basic']],
                ['key' => 'parking_type', 'label' => 'Truck / Vehicle Parking', 'type' => 'select', 'options' => ['Heavy Vehicle Yard', 'Open Parking', 'Roadside Only']],
            ],
        ],

        'plot-land' => [
            'label' => 'Plot / Land Details',
            'icon' => 'fa-layer-group',
            'fields' => [
                ['key' => 'plot_area', 'label' => 'Plot Area', 'type' => 'number', 'min' => 0, 'placeholder' => 'e.g. 1500'],
                ['key' => 'plot_area_unit', 'label' => 'Area Unit', 'type' => 'select', 'options' => ['sqft', 'sqyd', 'gaj', 'acre', 'bigha']],
                ['key' => 'facing', 'label' => 'Plot Facing', 'type' => 'select', 'options' => ['East', 'North', 'North-East', 'West', 'South', 'North-West', 'South-East', 'South-West']],
                ['key' => 'road_width_ft', 'label' => 'Road Width (ft)', 'type' => 'number', 'min' => 0, 'placeholder' => 'e.g. 30'],
                ['key' => 'is_corner_property', 'label' => 'Corner Plot', 'type' => 'boolean_select'],
                ['key' => 'land_usage', 'label' => 'Land Usage', 'type' => 'select', 'options' => ['Residential', 'Commercial', 'Agricultural / Farm', 'Industrial', 'Mixed Use']],
                ['key' => 'gated_community', 'label' => 'Boundary Wall / Gated', 'type' => 'boolean_select'],
                ['key' => 'plot_water', 'label' => 'Water Availability', 'type' => 'select', 'options' => ['Municipal Connection', 'Borewell Available', 'Nearby Source', 'Not Available']],
                ['key' => 'plot_electricity', 'label' => 'Electricity Availability', 'type' => 'select', 'options' => ['Connection Available', 'Pole Nearby', 'Not Available']],
            ],
        ],
    ],

    /**
     * All feature keys allowed to be merged into `rooms.features`.
     */
    'all_feature_keys' => [
        'bhk_type',
        'room_sharing_type',
        'society_name',
        'garden_terrace',
        'attached_bathroom',
        'attached_balcony',
        'bed_available',
        'room_food_available',
        'electricity_charges',
        'water_charges',
        'pg_sharing_type',
        'pg_ac_type',
        'pg_food_available',
        'pg_meals_included',
        'pg_laundry',
        'pg_wifi',
        'pg_security',
        'pg_gate_timings',
        'office_cabins',
        'office_conference_room',
        'office_reception',
        'is_ground_floor',
        'electricity_load',
        'commercial_usage',
        'display_area_sqft',
        'glass_frontage',
        'ceiling_height_ft',
        'loading_unloading',
        'truck_access',
        'shutter_available',
        'storage_type',
        'road_width_ft',
        'warehouse_security',
        'land_usage',
        'plot_water',
        'plot_electricity',
    ],
];
