<?php

/*
| News / Blog / Magazine theme package
| Uses Basic Posts (posts.type 1) + Categories + Tags with extra post fields (subtitle, breaking, lead, video)
| Content: Ads (posts.type 16, no frontend page)  |  Roles: Reporter (pending posts) -> Editor (publish)
| No user panel (no frontend register)
| Install: php artisan package:install news
*/

return [
    'name' => 'News / Magazine',
    'description' => 'Breaking news, lead story, category blocks, most read, video news, ad manager and reporter -> editor approval.',

    'user_panel' => false,

    'menu' => ['label' => 'News Desk', 'icon' => 'fa-newspaper'],

    // extra fields on Admin > Content > Posts
    'post_fields' => [
        'subtitle' => ['label' => 'Sub Title (shoulder)', 'type' => 'text', 'max' => 200, 'col' => 12],
        'breaking' => ['label' => 'Breaking News (ticker)', 'type' => 'checkbox', 'col' => 4],
        'lead' => ['label' => 'Lead News (home top)', 'type' => 'checkbox', 'col' => 4],
        'video_url' => ['label' => 'YouTube Video Link', 'type' => 'url', 'col' => 12, 'help' => 'Post shows on the Video page'],
        'reporter' => ['label' => 'Reporter / Source', 'type' => 'text', 'max' => 100, 'col' => 12, 'placeholder' => 'e.g. Staff Correspondent, Chattogram'],
    ],

    'types' => [
        16 => [
            'key' => 'ads', 'label' => 'Ad Manager', 'singular' => 'Ad', 'icon' => 'fa-rectangle-ad',
            'slug' => null, 'excerpt' => false, 'editor' => false, 'columns' => ['position', 'end_date'],
            'name_label' => 'Ad Name', 'image_label' => 'Ad Banner',
            'fields' => [
                'position' => ['label' => 'Position', 'type' => 'select', 'required' => true, 'col' => 6, 'options' => [
                    'header' => 'Header (728x90)', 'home_middle' => 'Home Middle (970x150)', 'sidebar' => 'Sidebar (300x250)', 'article' => 'Inside Article (728x90)',
                ]],
                'link' => ['label' => 'Click Link', 'type' => 'url', 'col' => 6],
                'end_date' => ['label' => 'Show Until', 'type' => 'date', 'col' => 6],
                'code' => ['label' => 'Ad Code (Google AdSense etc., instead of banner)', 'type' => 'textarea', 'max' => 5000, 'col' => 12],
            ],
        ],
    ],
];
