<?php

/*
| Travel Agency theme package
| Content: Tour Packages (posts.type 10) + Destinations (attributes.type 20) + Tour Types (21)
| Forms:   Booking (inquiries.type 1) => admin Inquiries, user panel "My Bookings"
| Install: php artisan package:install travel
*/

return [
    'name' => 'Travel Agency',
    'description' => 'Tour packages, destinations, booking requests and a user panel for travellers.',

    // frontend user panel (/user/*) + register page
    'user_panel' => true,
    'user_menu' => [
        ['label' => 'My Bookings', 'icon' => 'bi-suitcase-lg', 'type' => 1],
    ],
    'user_panel_text' => 'Track your booking requests and manage your account from here.',
    'user_cta' => ['label' => 'Find A Tour', 'url' => 'tours'],

    // auth pages side text
    'auth' => ['tag' => 'Welcome traveller', 'title' => 'Your next journey starts here', 'text' => 'Sign in to track your booking requests and get faster support from our team.'],

    // admin sidebar group
    'menu' => ['label' => 'Travel', 'icon' => 'fa-plane-departure'],

    'types' => [
        10 => [
            'key' => 'tours',
            'label' => 'Tour Packages',
            'singular' => 'Tour Package',
            'icon' => 'fa-suitcase-rolling',
            'slug' => 'tours',               // /tours  /tours/{slug}
            'terms' => [20, 21],
            'gallery' => true,
            'columns' => ['price', 'duration'],
            'per_page' => 9,
            'fields' => [
                'price' => ['label' => 'Price (per person)', 'type' => 'number', 'min' => 0, 'col' => 4, 'placeholder' => 'e.g. 15000'],
                'discount_price' => ['label' => 'Discount Price', 'type' => 'number', 'min' => 0, 'col' => 4, 'help' => 'Leave empty if no discount'],
                'duration' => ['label' => 'Duration', 'type' => 'text', 'max' => 100, 'col' => 4, 'placeholder' => 'e.g. 3 Days 2 Nights'],
                'days' => ['label' => 'Days', 'type' => 'number', 'min' => 1, 'max' => 365, 'col' => 3],
                'group_size' => ['label' => 'Max Group Size', 'type' => 'number', 'min' => 1, 'col' => 3],
                'start_date' => ['label' => 'Next Departure', 'type' => 'date', 'col' => 3],
                'location' => ['label' => 'Start From', 'type' => 'text', 'max' => 200, 'col' => 3, 'placeholder' => 'e.g. Dhaka'],
                'includes' => ['label' => 'Includes (one per line)', 'type' => 'textarea', 'max' => 3000, 'col' => 6],
                'excludes' => ['label' => 'Excludes (one per line)', 'type' => 'textarea', 'max' => 3000, 'col' => 6],
                'itinerary' => ['label' => 'Itinerary (one day per line: Day 1 | Title | Details)', 'type' => 'textarea', 'max' => 8000, 'col' => 12],
                'map_url' => ['label' => 'Google Map Link', 'type' => 'url', 'col' => 12],
            ],
        ],
    ],

    'terms' => [
        20 => ['key' => 'destinations', 'label' => 'Destinations', 'singular' => 'Destination', 'icon' => 'fa-map-location-dot', 'slug' => 'destination'],
        21 => ['key' => 'tour-types', 'label' => 'Tour Types', 'singular' => 'Tour Type', 'icon' => 'fa-compass', 'slug' => 'tour-type', 'parent' => false],
    ],

    // inquiry forms (inquiries table, fields saved as json)
    'inquiries' => [
        1 => [
            'label' => 'Booking',
            'message_required' => false,
            'fields' => [
                'travel_date' => ['label' => 'Travel Date', 'type' => 'date', 'required' => true, 'future' => true, 'col' => 6],
                'adults' => ['label' => 'Adults', 'type' => 'number', 'min' => 1, 'max' => 100, 'required' => true, 'col' => 3],
                'children' => ['label' => 'Children', 'type' => 'number', 'min' => 0, 'max' => 100, 'col' => 3],
            ],
        ],
    ],

    // page templates (admin Pages > Template) => theme view
    'templates' => [],
];
