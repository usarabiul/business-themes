<?php

/*
| School / College / Coaching theme package
| Content: Courses (11), Teachers (12), Notices (13), Events (14), Downloads (15) + Departments (term 30)
| Forms:   Admission (inquiries.type 2) => admin Inquiries, user panel "My Admission"
| Install: php artisan package:install school
*/

return [
    'name' => 'School / College',
    'description' => 'Courses, teachers, notice board, events, downloads and online admission.',

    'user_panel' => true,
    'user_menu' => [
        ['label' => 'My Admission', 'icon' => 'bi-mortarboard', 'type' => 2],
    ],
    'user_panel_text' => 'Follow your admission application and keep your profile up to date.',
    'user_cta' => ['label' => 'Apply For Admission', 'url' => 'admission'],

    'auth' => ['tag' => 'Student & Guardian Portal', 'title' => 'Learning starts with one step', 'text' => 'Sign in to apply for admission and follow your application.'],

    'menu' => ['label' => 'Academic', 'icon' => 'fa-graduation-cap'],

    'types' => [
        11 => [
            'key' => 'courses', 'label' => 'Courses', 'singular' => 'Course', 'icon' => 'fa-book-open',
            'slug' => 'courses', 'terms' => [30], 'columns' => ['duration', 'fee'], 'per_page' => 9,
            'fields' => [
                'duration' => ['label' => 'Duration', 'type' => 'text', 'max' => 100, 'col' => 4, 'placeholder' => 'e.g. 2 Years / 6 Months'],
                'fee' => ['label' => 'Monthly Fee', 'type' => 'number', 'min' => 0, 'col' => 4],
                'seats' => ['label' => 'Seats', 'type' => 'number', 'min' => 0, 'col' => 4],
                'class_time' => ['label' => 'Class Time', 'type' => 'text', 'max' => 100, 'col' => 6, 'placeholder' => 'e.g. Sun - Thu, 8:00 AM'],
                'eligibility' => ['label' => 'Eligibility', 'type' => 'text', 'max' => 200, 'col' => 6],
            ],
        ],
        12 => [
            'key' => 'teachers', 'label' => 'Teachers', 'singular' => 'Teacher', 'icon' => 'fa-chalkboard-user',
            'slug' => 'teachers', 'terms' => [30], 'columns' => ['designation'], 'per_page' => 12, 'excerpt' => false,
            'name_label' => 'Teacher Name', 'editor_label' => 'Biography', 'image_label' => 'Photo',
            'order_by' => ['serial', 'asc'],
            'fields' => [
                'designation' => ['label' => 'Designation', 'type' => 'text', 'max' => 100, 'col' => 6, 'required' => true],
                'qualification' => ['label' => 'Qualification', 'type' => 'text', 'max' => 200, 'col' => 6],
                'phone' => ['label' => 'Phone', 'type' => 'tel', 'max' => 30, 'col' => 4],
                'email' => ['label' => 'Email', 'type' => 'email', 'col' => 4],
                'serial' => ['label' => 'Serial (order)', 'type' => 'number', 'min' => 0, 'col' => 4],
            ],
        ],
        13 => [
            'key' => 'notices', 'label' => 'Notices', 'singular' => 'Notice', 'icon' => 'fa-bullhorn',
            'slug' => 'notices', 'columns' => ['notice_date', 'important'], 'per_page' => 15, 'excerpt' => false,
            'name_label' => 'Notice Title', 'image_label' => 'Image (optional)',
            'order_by' => ['notice_date', 'desc'],
            'fields' => [
                'notice_date' => ['label' => 'Notice Date', 'type' => 'date', 'col' => 4, 'required' => true],
                'attachment' => ['label' => 'Attachment (PDF)', 'type' => 'file', 'mimes' => 'pdf,doc,docx,jpg,jpeg,png', 'col' => 5],
                'important' => ['label' => 'Show in top ticker', 'type' => 'checkbox', 'col' => 3],
            ],
        ],
        14 => [
            'key' => 'events', 'label' => 'Events', 'singular' => 'Event', 'icon' => 'fa-calendar-days',
            'slug' => 'events', 'columns' => ['event_date', 'venue'], 'per_page' => 9, 'gallery' => true,
            'order_by' => ['event_date', 'desc'],
            'fields' => [
                'event_date' => ['label' => 'Event Date', 'type' => 'date', 'col' => 4, 'required' => true],
                'event_time' => ['label' => 'Time', 'type' => 'time', 'col' => 4],
                'venue' => ['label' => 'Venue', 'type' => 'text', 'max' => 200, 'col' => 4],
            ],
        ],
        15 => [
            'key' => 'downloads', 'label' => 'Downloads', 'singular' => 'Download', 'icon' => 'fa-file-arrow-down',
            'slug' => 'downloads', 'columns' => ['category'], 'per_page' => 20, 'excerpt' => true, 'editor' => false,
            'name_label' => 'File Title',
            'fields' => [
                'file' => ['label' => 'File', 'type' => 'file', 'col' => 6],
                'category' => ['label' => 'Category', 'type' => 'select', 'col' => 6, 'options' => ['form' => 'Forms', 'syllabus' => 'Syllabus', 'routine' => 'Class Routine', 'result' => 'Results', 'other' => 'Others']],
            ],
        ],
    ],

    'terms' => [
        30 => ['key' => 'departments', 'label' => 'Departments', 'singular' => 'Department', 'icon' => 'fa-building-columns', 'slug' => 'department', 'parent' => false],
    ],

    'inquiries' => [
        2 => [
            'label' => 'Admission',
            'message_required' => false,
            'fields' => [
                'course' => ['label' => 'Class / Course', 'type' => 'select', 'options' => 'posts:11', 'required' => true, 'col' => 6],
                'birth_date' => ['label' => 'Date of Birth', 'type' => 'date', 'required' => true, 'col' => 6],
                'guardian_name' => ['label' => 'Guardian Name', 'type' => 'text', 'max' => 150, 'required' => true, 'col' => 6],
                'guardian_phone' => ['label' => 'Guardian Phone', 'type' => 'tel', 'max' => 30, 'required' => true, 'col' => 6],
                'previous_school' => ['label' => 'Previous School', 'type' => 'text', 'max' => 200, 'col' => 12],
                'address' => ['label' => 'Present Address', 'type' => 'textarea', 'max' => 500, 'col' => 12],
            ],
        ],
    ],

    // page templates => theme views
    'templates' => [
        'Principal Message' => 'pages.principal',
        'Admission' => 'pages.admission',
    ],
];
