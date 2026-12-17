<?php

use App\Support\PackageDemo as Demo;

/*
| Travel Agency demo content (php artisan package:install travel).
| Safe to run again: items are found by slug and updated.
*/
return function ($command = null) {

    Demo::settings([
        'title' => 'Roamly Travels',
        'subtitle' => 'Handpicked tours, honest prices and friendly support from the first idea to the trip home.',
        'mobile' => '+880 1711-000000',
        'email' => 'hello@roamly.test',
        'address_one' => 'House 12, Road 5, Dhanmondi, Dhaka',
        'currency' => '৳',
        'copyright_text' => '© '.date('Y').' Roamly Travels. All rights reserved.',
        'register_status' => true,
    ]);

    // Destinations (20) + Tour Types (21)
    $dest = [];
    foreach ([
        ['Maldives', 'dest-maldives.jpg', 'Turquoise lagoons, water villas and the softest white sand.'],
        ['Bali', 'dest-bali.jpg', 'Temples, rice terraces and beach sunsets on the Island of Gods.'],
        ['Dubai', 'dest-dubai.jpg', 'Skyscrapers, desert safaris and world class shopping.'],
        ['Paris', 'dest-paris.jpg', 'Cafés, museums and evening walks by the Seine.'],
        ['Turkey', 'dest-turkey.jpg', 'Balloons over Cappadocia and the history of Istanbul.'],
        ['Vietnam', 'dest-vietnam.jpg', 'Ha Long Bay cruises, lanterns and street food.'],
    ] as $i => [$name, $image, $text]) {
        $dest[$name] = Demo::term(20, $name, ['image' => $image, 'banner' => $image, 'description' => '<p>'.$text.'</p>', 'featured' => $i < 3]);
    }
    $types = [];
    foreach (['Honeymoon', 'Family', 'Adventure', 'Group Tour'] as $name) {
        $types[$name] = Demo::term(21, $name);
    }

    $includes = "Return air ticket\nHotel accommodation with breakfast\nAirport pickup & drop\nSightseeing by private car\nEnglish speaking guide";
    $excludes = "Visa fee\nLunch & dinner\nPersonal expenses\nTravel insurance";

    foreach ([
        ['Maldives Honeymoon Escape', 'Maldives', 'Honeymoon', 'dest-maldives.jpg', 85000, 76500, '4 Days 3 Nights', 4, 2, true,
            "Day 1 | Arrival in Malé | Speedboat transfer to the resort and sunset dinner.\nDay 2 | Island Life | Snorkelling tour and couple spa.\nDay 3 | Sandbank Picnic | Private sandbank lunch and free evening.\nDay 4 | Departure | Breakfast and transfer to the airport."],
        ['Bali Island Discovery', 'Bali', 'Family', 'dest-bali.jpg', 62000, null, '5 Days 4 Nights', 5, 12, true,
            "Day 1 | Arrival | Hotel check-in in Kuta.\nDay 2 | Ubud | Rice terraces, monkey forest and art market.\nDay 3 | Temples | Tanah Lot and Uluwatu sunset.\nDay 4 | Beach Day | Nusa Dua water sports.\nDay 5 | Departure | Airport transfer."],
        ['Dubai City & Desert Safari', 'Dubai', 'Family', 'dest-dubai.jpg', 55000, 49900, '4 Days 3 Nights', 4, 15, true,
            "Day 1 | Arrival | Dhow cruise dinner at Marina.\nDay 2 | City Tour | Burj Khalifa, Dubai Mall and Old Souk.\nDay 3 | Desert Safari | Dune bashing, BBQ dinner and shows.\nDay 4 | Departure | Free morning and airport transfer."],
        ['Paris Romantic Getaway', 'Paris', 'Honeymoon', 'dest-paris.jpg', 145000, null, '6 Days 5 Nights', 6, 2, false,
            "Day 1 | Arrival | Check-in and Seine river cruise.\nDay 2 | Classic Paris | Eiffel Tower and Louvre.\nDay 3 | Versailles | Palace and gardens.\nDay 4 | Montmartre | Artists' hill and Sacré-Cœur.\nDay 5 | Free Day | Shopping on Champs-Élysées.\nDay 6 | Departure | Airport transfer."],
        ['Turkey Highlights with Balloon Ride', 'Turkey', 'Adventure', 'dest-turkey.jpg', 125000, 115000, '7 Days 6 Nights', 7, 20, true,
            "Day 1 | Istanbul | Arrival and Bosphorus cruise.\nDay 2 | Old City | Hagia Sophia, Blue Mosque, Grand Bazaar.\nDay 3 | Fly to Cappadocia | Underground city.\nDay 4 | Balloon Ride | Sunrise balloon and valley hike.\nDay 5 | Pamukkale | Travertine terraces.\nDay 6 | Back to Istanbul | Free evening.\nDay 7 | Departure | Airport transfer."],
        ['Vietnam Ha Long Bay Cruise', 'Vietnam', 'Group Tour', 'dest-vietnam.jpg', 78000, null, '6 Days 5 Nights', 6, 18, false,
            "Day 1 | Hanoi | Arrival and Old Quarter walk.\nDay 2 | Ha Long Bay | Overnight cruise.\nDay 3 | Caves & Kayak | Sung Sot cave and kayaking.\nDay 4 | Hoi An | Lantern town.\nDay 5 | My Son | Temple ruins.\nDay 6 | Departure | Airport transfer."],
        ['Bali Adventure Week', 'Bali', 'Adventure', 'beach-aerial.jpg', 70000, null, '7 Days 6 Nights', 7, 10, false,
            "Day 1 | Arrival | Check-in.\nDay 2 | Mount Batur | Sunrise trek.\nDay 3 | Rafting | Ayung river rafting.\nDay 4 | Nusa Penida | Island hopping.\nDay 5 | Diving | Intro dive.\nDay 6 | Free Day | Beach clubs.\nDay 7 | Departure | Airport transfer."],
    ] as $i => [$name, $d, $t, $image, $price, $discount, $duration, $days, $group, $featured, $itinerary]) {
        Demo::post(10, [
            'name' => $name,
            'short' => 'A '.strtolower($duration).' trip to '.$d.' with hotels, transfers and guided sightseeing planned by our team.',
            'description' => '<p>Enjoy '.$d.' without the planning stress. This package covers comfortable hotels, private transfers and the best experiences, with our support team one call away during the whole trip.</p><p>Need different dates or a bigger group? Send a booking request and we will customise it for you.</p>',
            'meta' => array_filter([
                'price' => $price, 'discount_price' => $discount, 'duration' => $duration, 'days' => $days, 'group_size' => $group,
                'start_date' => now()->addDays(20 + $i * 9)->format('Y-m-d'), 'location' => 'Dhaka',
                'includes' => $includes, 'excludes' => $excludes, 'itinerary' => $itinerary,
            ]),
            'terms' => [$dest[$d]->id, $types[$t]->id],
            'image' => $image,
            'gallery' => array_values(array_diff(['dest-maldives.jpg', 'dest-bali.jpg', 'beach-aerial.jpg', 'hero-mountain.jpg'], [$image])),
            'featured' => $featured,
            'view' => 40 + $i * 13,
            'date' => now()->subDays(10 - $i),
        ]);
    }

    // blog
    $tips = Demo::blogTerm('Travel Tips');
    $stories = Demo::blogTerm('Stories');
    foreach ([
        ['10 Packing Tips For Your First International Trip', $tips, 'hero-beach.jpg'],
        ['How To Plan A Honeymoon On A Budget', $tips, 'dest-maldives.jpg'],
        ['Our Team\'s Favourite Street Food In Vietnam', $stories, 'dest-vietnam.jpg'],
    ] as $i => [$name, $cat, $image]) {
        Demo::post(1, [
            'name' => $name,
            'short' => 'Simple, practical advice from our travel experts to make your next journey easier.',
            'description' => '<p>Travel is better when the small things are sorted. In this article our team shares what we learned from planning hundreds of trips.</p><h3>Start early</h3><p>Book flights and hotels early for the best prices, and keep digital copies of every document.</p><h3>Pack light</h3><p>Choose clothes you can mix and match, and leave space for souvenirs.</p>',
            'categories' => [$cat->id],
            'image' => $image,
            'date' => now()->subDays(3 + $i * 4),
        ]);
    }

    // pages
    Demo::page('Home', 'Front Page');
    Demo::page('About Us', 'About Us', '<p>Roamly Travels is a full service travel agency based in Dhaka. Since 2010 we have planned holidays, honeymoons, family trips and group tours for thousands of happy travellers.</p><p>Our promise is simple: honest prices, carefully chosen hotels and a real person to help you at any hour of the trip.</p>');
    Demo::page('Contact Us', 'Contact Us', '<p>Tell us where you want to go. Our team replies within a few hours.</p>');
    Demo::page('Blog', 'Latest Blog');
    Demo::page('Privacy Policy', 'Privacy Policy', '<p>We only use your information to answer your requests and manage your bookings.</p>');

    // menus + slider
    Demo::menu('Header Menus', 'Main Menu', [
        'Home' => '/',
        'Tour Packages' => 'tours',
        'Destinations' => ['#', [
            'Maldives' => 'destination/maldives',
            'Bali' => 'destination/bali',
            'Dubai' => 'destination/dubai',
            'Turkey' => 'destination/turkey',
        ]],
        'About' => 'about-us',
        'Blog' => 'blog',
        'Contact' => 'contact-us',
    ]);
    Demo::menu('Footer Two', 'Quick Links', [
        'About Us' => 'about-us',
        'Tour Packages' => 'tours',
        'Blog' => 'blog',
        'Contact Us' => 'contact-us',
        'Privacy Policy' => 'privacy-policy',
    ]);
    Demo::slider('Front Page Slider', [
        ['title' => 'Discover Your Next Dream Destination', 'text' => 'Handpicked tour packages, hotels and visa support. We take care of every detail.', 'button' => 'Explore Tours', 'link' => 'tours', 'image' => 'hero-beach.jpg'],
        ['title' => 'Adventure Awaits Beyond The Mountains', 'text' => 'From snowy peaks to calm lakes, explore with expert guides.', 'button' => 'Adventure Tours', 'link' => 'tour-type/adventure', 'image' => 'hero-mountain.jpg'],
    ]);

    // demo traveller (user panel)
    Demo::user('Demo Traveller', 'traveller@example.com', '12345678');

    $command?->line('Demo user: traveller@example.com / 12345678');
};
