<?php

use App\Support\PackageDemo as Demo;

/*
| News / Magazine demo content (php artisan package:install news). Safe to run again.
| Roles: Reporter (writes, saved as Pending) and Editor (publishes) + demo logins.
*/
return function ($command = null) {

    Demo::settings([
        'title' => 'The Daily Ledger',
        'subtitle' => 'Independent news, every hour',
        'mobile' => '+880 1911-000000',
        'email' => 'newsroom@dailyledger.test',
        'address_one' => '45 Press Avenue, Tejgaon, Dhaka',
        'copyright_text' => '© '.date('Y').' The Daily Ledger. All rights reserved.',
        'register_status' => false,
    ]);

    // roles: reporter cannot publish (posts.publish), editor approves
    $reporter = Demo::role('Reporter', ['posts' => ['list', 'add'], 'postsOther' => ['tags'], 'medies' => ['list', 'add']]);
    $editor = Demo::role('Editor', [
        'posts' => ['list', 'add', 'publish', 'delete', 'all'], 'postsOther' => ['category', 'tags', 'comments'],
        'medies' => ['list', 'add', 'delete', 'all'], 'ads' => ['list', 'add', 'delete', 'all'], 'pages' => ['list', 'add'],
    ]);
    $rep = Demo::user('Ayesha Siddiqua', 'reporter@example.com', '12345678', $reporter->id);
    Demo::user('Mahmud Hasan', 'editor@example.com', '12345678', $editor->id);

    $colors = [
        'National' => ['#1e3a8a', '#0f172a', '🏛️'], 'Politics' => ['#7f1d1d', '#111827', '🗳️'], 'Business' => ['#065f46', '#0f172a', '📈'],
        'Sports' => ['#b45309', '#1f2937', '🏏'], 'Technology' => ['#4338ca', '#0f172a', '💡'], 'Entertainment' => ['#9d174d', '#1f2937', '🎬'],
        'World' => ['#0e7490', '#0f172a', '🌍'],
    ];
    $cats = [];
    foreach ($colors as $name => $c) {
        $cats[$name] = Demo::blogTerm($name);
    }
    $tags = [];
    foreach (['Election', 'Economy', 'Cricket', 'AI', 'Climate'] as $t) {
        $tags[$t] = Demo::blogTerm($t, 7);
    }

    $news = [
        ['Parliament passes new budget with focus on education and health', 'Politics', 'Budget '.date('Y'), true, true, null, 'Economy'],
        ['Metro rail extension to open for passengers next month', 'National', 'Transport', true, false, null, null],
        ['Stock market closes higher as banks lead the gain', 'Business', 'Markets', false, false, null, 'Economy'],
        ['National team clinch series with a last-over win', 'Sports', 'Cricket', true, false, 'https://www.youtube.com/watch?v=aqz-KE-bpKQ', 'Cricket'],
        ['Local startup launches AI tool for farmers', 'Technology', 'Innovation', false, false, null, 'AI'],
        ['Film festival opens with record number of entries', 'Entertainment', 'Culture', false, false, 'https://www.youtube.com/watch?v=ScMzIvxBSi4', null],
        ['World leaders agree on new climate finance plan', 'World', 'Climate Summit', false, false, null, 'Climate'],
        ['Election commission announces schedule for local polls', 'Politics', 'Election', true, false, null, 'Election'],
        ['Export earnings rise 12 percent in the first quarter', 'Business', 'Trade', false, false, null, 'Economy'],
        ['Flood warning issued for northern districts', 'National', 'Weather', false, false, null, 'Climate'],
        ['Young sprinter breaks 20-year-old national record', 'Sports', 'Athletics', false, false, null, null],
        ['Smartphone makers bet on cheaper 5G models', 'Technology', 'Gadgets', false, false, 'https://www.youtube.com/watch?v=LXb3EKWsInQ', 'AI'],
        ['Popular band announces nationwide concert tour', 'Entertainment', 'Music', false, false, null, null],
        ['Peace talks resume after two months of pause', 'World', 'Diplomacy', false, false, null, null],
        ['City corporation starts new waste recycling project', 'National', 'City', false, false, null, 'Climate'],
        ['Women\'s football team qualifies for Asian Cup', 'Sports', 'Football', false, false, 'https://www.youtube.com/watch?v=jNQXAC9IVRw', null],
    ];
    foreach ($news as $i => [$title, $cat, $subtitle, $breaking, $lead, $video, $tag]) {
        [$from, $to, $icon] = $colors[$cat];
        $img = Demo::svg('news-'.($i + 1).'.svg', $cat, $from, $to, $icon);
        Demo::post(1, [
            'name' => $title,
            'short' => 'Here is what happened, why it matters and what comes next, reported by our desk.',
            'description' => '<p>'.$title.'. Officials confirmed the news on '.now()->subHours($i * 5)->format('l').' and said details will be shared in the coming days.</p><p>Experts welcomed the step but asked for close monitoring. "This is a good start, but the real test is how it is carried out," one analyst told The Daily Ledger.</p><h3>What happens next</h3><p>The next update is expected later this week. Stay with us for more.</p>',
            'meta' => array_filter(['subtitle' => $subtitle, 'breaking' => $breaking ? '1' : null, 'lead' => $lead ? '1' : null, 'video_url' => $video, 'reporter' => $i % 3 == 0 ? 'Staff Correspondent' : null]),
            'categories' => [$cats[$cat]->id],
            'tags' => $tag ? [$tags[$tag]->id] : [],
            'image' => $img,
            'featured' => $i < 5,
            'view' => 500 - $i * 23,
            'author' => $i % 2 ? $rep->id : 1,
            'date' => now()->subHours(2 + $i * 7),
        ]);
    }
    // one reporter draft waiting for the editor
    Demo::post(1, ['name' => 'Draft: Bridge construction reaches final stage', 'status' => 'pending', 'categories' => [$cats['National']->id], 'author' => $rep->id,
        'description' => '<p>Reporter draft waiting for editor approval.</p>']);

    // ads
    // banner sized ads (728x90 header, 300x250 sidebar, 970x150 wide)
    $banner = function ($file, $w, $h, $title, $sub, $from, $to) {
        $fs = (int) min(34, $h * .3, $w / 12);
        $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="'.$w.'" height="'.$h.'" viewBox="0 0 '.$w.' '.$h.'"><defs><linearGradient id="g" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="'.$from.'"/><stop offset="1" stop-color="'.$to.'"/></linearGradient></defs>'
            .'<rect width="'.$w.'" height="'.$h.'" fill="url(#g)"/><circle cx="'.($w - 40).'" cy="10" r="'.($h * .8).'" fill="#fff" opacity=".08"/>'
            .'<text x="'.($w / 2).'" y="'.($h / 2).'" font-size="'.$fs.'" font-weight="800" text-anchor="middle" fill="#fff" font-family="Segoe UI, Arial, sans-serif">'.$title.'</text>'
            .'<text x="'.($w / 2).'" y="'.($h / 2 + $fs * .95).'" font-size="'.(int) ($fs * .5).'" text-anchor="middle" fill="#fff" opacity=".85" font-family="Segoe UI, Arial, sans-serif">'.$sub.'</text></svg>';
        file_put_contents(\App\Support\Package::path(null, 'demo/'.$file), $svg);
    };
    $banner('ad-header.svg', 728, 90, 'YOUR BRAND HERE', 'Advertise on The Daily Ledger', '#f59e0b', '#b45309');
    $banner('ad-side.svg', 300, 250, 'Advertise With Us', 'Reach 1M+ readers every month', '#0f766e', '#134e4a');
    $banner('ad-wide.svg', 970, 150, 'BIG SALE THIS WEEK', 'Up to 50% off · Shop now', '#be123c', '#7f1d1d');
    Demo::post(16, ['name' => 'Header Banner', 'image' => 'ad-header.svg', 'meta' => ['position' => 'header', 'link' => 'https://example.com']]);
    Demo::post(16, ['name' => 'Sidebar Box', 'image' => 'ad-side.svg', 'meta' => ['position' => 'sidebar', 'link' => 'https://example.com']]);
    Demo::post(16, ['name' => 'Home Middle Banner', 'image' => 'ad-wide.svg', 'meta' => ['position' => 'home_middle', 'link' => 'https://example.com']]);
    Demo::post(16, ['name' => 'Article Banner', 'image' => 'ad-wide.svg', 'meta' => ['position' => 'article', 'link' => 'https://example.com']]);

    Demo::page('Home', 'Front Page');
    Demo::page('About Us', 'About Us', '<p>The Daily Ledger is an independent online newspaper. Our reporters cover politics, business, sports, technology and life across the country, 24 hours a day.</p><p>Editor: Mahmud Hasan</p>');
    Demo::page('Contact Us', 'Contact Us', '<p>Send us news tips, corrections or feedback. Our desk reads every message.</p>');
    Demo::post(0, ['name' => 'Latest News', 'slug' => 'blog', 'template' => 'Latest Blog']);
    Demo::page('Privacy Policy', 'Privacy Policy', '<p>We respect your privacy.</p>');

    $nav = ['Home' => '/'];
    foreach (array_keys($colors) as $name) $nav[$name] = 'blog/category/'.\Str::slug($name);
    $nav['Video'] = 'video';
    Demo::menu('Header Menus', 'Main Menu', $nav);
    Demo::menu('Footer Two', 'Footer', ['About Us' => 'about-us', 'Contact' => 'contact-us', 'Privacy Policy' => 'privacy-policy', 'Archive' => 'blog/archives/'.date('Y-m')]);

    $command?->line('Newsroom logins: editor@example.com / reporter@example.com (12345678)');
};
