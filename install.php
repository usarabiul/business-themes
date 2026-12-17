<?php

use App\Support\PackageDemo as Demo;
use App\Support\Package;

/*
| School / College demo content (php artisan package:install school). Safe to run again.
*/
return function ($command = null) {

    Demo::settings([
        'title' => 'Greenfield Model College',
        'subtitle' => 'Quality education, caring teachers and a safe campus since 1998.',
        'mobile' => '+880 1811-000000',
        'email' => 'info@greenfield.test',
        'address_one' => 'College Road, Mirpur 10, Dhaka 1216',
        'currency' => '৳',
        'copyright_text' => '© '.date('Y').' Greenfield Model College. All rights reserved.',
        'register_status' => true,
    ]);

    // demo pictures (svg, no stock photos needed)
    $pics = [
        'campus.svg' => ['Our Campus', '#14396b', '#2f6fb3', '🏫'],
        'principal.svg' => ['Principal', '#0c2547', '#14396b', '👩‍🏫'],
        'science.svg' => ['Science', '#0f766e', '#14396b', '🔬'],
        'commerce.svg' => ['Commerce', '#9a3412', '#f4a300', '📊'],
        'arts.svg' => ['Humanities', '#6d28d9', '#14396b', '🎨'],
        'ict.svg' => ['ICT', '#1d4ed8', '#0c2547', '💻'],
        'english.svg' => ['Spoken English', '#be123c', '#14396b', '🗣️'],
        'math.svg' => ['Math Olympiad', '#a16207', '#14396b', '➗'],
        'sports.svg' => ['Annual Sports', '#15803d', '#14396b', '🏆'],
        'science-fair.svg' => ['Science Fair', '#0e7490', '#14396b', '🧪'],
        'culture.svg' => ['Cultural Day', '#c2410c', '#6d28d9', '🎭'],
        'teacher-1.svg' => ['Teacher', '#334155', '#14396b', '👨‍🏫'],
        'teacher-2.svg' => ['Teacher', '#475569', '#0f766e', '👩‍🏫'],
        'news.svg' => ['Campus News', '#14396b', '#f4a300', '📰'],
    ];
    foreach ($pics as $file => [$title, $from, $to, $icon]) {
        Demo::svg($file, $title, $from, $to, $icon);
    }
    @mkdir(public_path(assetLink().'/images'), 0775, true);
    copy(Package::path(null, 'demo/campus.svg'), public_path(assetLink().'/images/campus.svg'));

    // sample PDF for notices / downloads
    @mkdir(public_path('medies/files'), 0775, true);
    $pdf = "%PDF-1.4\n1 0 obj<</Type/Catalog/Pages 2 0 R>>endobj 2 0 obj<</Type/Pages/Kids[3 0 R]/Count 1>>endobj 3 0 obj<</Type/Page/Parent 2 0 R/MediaBox[0 0 595 842]/Contents 4 0 R/Resources<</Font<</F1 5 0 R>>>>>>endobj 4 0 obj<</Length 60>>stream\nBT /F1 22 Tf 80 760 Td (Greenfield Model College - Notice) Tj ET\nendstream endobj 5 0 obj<</Type/Font/Subtype/Type1/BaseFont/Helvetica>>endobj\ntrailer<</Root 1 0 R>>\n%%EOF";
    file_put_contents(public_path('medies/files/sample-notice.pdf'), $pdf);
    $samplePdf = 'medies/files/sample-notice.pdf';

    // departments
    $dept = [];
    foreach (['Science' => 'science.svg', 'Business Studies' => 'commerce.svg', 'Humanities' => 'arts.svg', 'Computer & ICT' => 'ict.svg'] as $name => $img) {
        $dept[$name] = Demo::term(30, $name, ['image' => $img, 'description' => '<p>The '.$name.' department offers modern classrooms, labs and experienced teachers.</p>']);
    }

    // courses
    foreach ([
        ['HSC Science', 'Science', 'science.svg', '2 Years', 2500, 120, 'SSC pass with GPA 4.0 in Science'],
        ['HSC Business Studies', 'Business Studies', 'commerce.svg', '2 Years', 2200, 100, 'SSC pass with GPA 3.5'],
        ['HSC Humanities', 'Humanities', 'arts.svg', '2 Years', 2000, 80, 'SSC pass with GPA 3.0'],
        ['Diploma in Computer Science', 'Computer & ICT', 'ict.svg', '1 Year', 3000, 40, 'SSC / HSC pass'],
        ['Spoken English Course', 'Humanities', 'english.svg', '3 Months', 1500, 30, 'Open for all'],
        ['Math Olympiad Coaching', 'Science', 'math.svg', '4 Months', 1800, 25, 'Class 8 - 12 students'],
    ] as $i => [$name, $d, $img, $duration, $fee, $seats, $eligibility]) {
        Demo::post(11, [
            'name' => $name,
            'short' => 'Structured classes, regular tests and personal care to help every student reach their goal.',
            'description' => '<p>This course follows the national curriculum with extra support classes, model tests and lab work. Teachers track every student and share progress with guardians every month.</p><h4>What you get</h4><ul><li>Small class size</li><li>Weekly tests and solutions</li><li>Digital class notes</li><li>Career counselling</li></ul>',
            'meta' => ['duration' => $duration, 'fee' => $fee, 'seats' => $seats, 'class_time' => 'Sat - Thu, 8:00 AM - 1:30 PM', 'eligibility' => $eligibility],
            'terms' => [$dept[$d]->id], 'image' => $img, 'featured' => $i < 3, 'date' => now()->subDays(20 - $i),
        ]);
    }

    // teachers
    foreach ([
        ['Dr. Farzana Rahman', 'Principal', 'PhD in Education, University of Dhaka', 'Humanities', 'teacher-2.svg'],
        ['Md. Kamrul Hasan', 'Head of Science', 'MSc in Physics', 'Science', 'teacher-1.svg'],
        ['Nasrin Akter', 'Senior Lecturer, Accounting', 'MBA in Accounting', 'Business Studies', 'teacher-2.svg'],
        ['Tanvir Alam', 'Lecturer, ICT', 'BSc in CSE, BUET', 'Computer & ICT', 'teacher-1.svg'],
        ['Shirin Sultana', 'Lecturer, English', 'MA in English', 'Humanities', 'teacher-2.svg'],
        ['Rafiqul Islam', 'Lecturer, Mathematics', 'MSc in Mathematics', 'Science', 'teacher-1.svg'],
    ] as $i => [$name, $designation, $qualification, $d, $img]) {
        Demo::post(12, [
            'name' => $name,
            'description' => '<p>'.$name.' has been teaching for more than '.(8 + $i * 2).' years and is known for clear explanations and caring guidance.</p>',
            'meta' => ['designation' => $designation, 'qualification' => $qualification, 'email' => \Str::slug($name, '.').'@greenfield.test', 'serial' => $i + 1],
            'terms' => [$dept[$d]->id], 'image' => $img, 'featured' => $i < 4,
        ]);
    }

    // notices
    foreach ([
        ['Admission open for HSC session '.date('Y').'-'.(date('y') + 1), 1, true],
        ['Half-yearly exam routine published', 4, true],
        ['College will remain closed on Victory Day', 8, false],
        ['Guardian meeting for class XI students', 12, false],
        ['Science fair registration deadline extended', 16, true],
        ['New library timing from next month', 22, false],
    ] as [$name, $days, $important]) {
        Demo::post(13, [
            'name' => $name,
            'description' => '<p>All students and guardians are informed that '.lcfirst($name).'. Please see the attached file for details or contact the college office.</p><p>By order,<br>Principal</p>',
            'meta' => array_filter(['notice_date' => now()->subDays($days)->format('Y-m-d'), 'attachment' => $samplePdf, 'important' => $important ? '1' : null]),
            'date' => now()->subDays($days),
        ]);
    }

    // events
    foreach ([
        ['Annual Sports Day', 'sports.svg', 12, '09:00', 'College Playground'],
        ['Science Fair '.date('Y'), 'science-fair.svg', 25, '10:00', 'Main Auditorium'],
        ['Cultural Day & Prize Giving', 'culture.svg', -10, '15:00', 'Open Stage'],
    ] as $i => [$name, $img, $days, $time, $venue]) {
        Demo::post(14, [
            'name' => $name,
            'short' => 'Join us for '.$name.'. Students, guardians and guests are welcome.',
            'description' => '<p>'.$name.' is one of the most exciting days of our academic calendar. Students take part in many activities and the best performers receive prizes.</p>',
            'meta' => ['event_date' => now()->addDays($days)->format('Y-m-d'), 'event_time' => $time, 'venue' => $venue],
            'image' => $img, 'gallery' => ['sports.svg', 'culture.svg', 'science-fair.svg'], 'date' => now()->subDays(5 + $i),
        ]);
    }

    // downloads
    foreach ([['Admission Form', 'form'], ['HSC Syllabus', 'syllabus'], ['Class Routine - Class XI', 'routine'], ['Half-yearly Result', 'result']] as $i => [$name, $cat]) {
        Demo::post(15, ['name' => $name, 'short' => 'PDF file', 'meta' => ['file' => $samplePdf, 'category' => $cat], 'date' => now()->subDays($i * 3)]);
    }

    // news (blog)
    $news = Demo::blogTerm('Campus News');
    foreach (['Our students won the national debate championship', 'New computer lab opened for ICT students', 'Tree plantation week at Greenfield'] as $i => $name) {
        Demo::post(1, ['name' => $name, 'short' => 'Highlights from our campus this month.', 'description' => '<p>We are proud to share this news with our students, guardians and well wishers.</p>', 'categories' => [$news->id], 'image' => 'news.svg', 'date' => now()->subDays(2 + $i * 5)]);
    }

    // pages
    Demo::page('Home', 'Front Page');
    $principal = Demo::post(0, [
        'name' => 'Message From The Principal', 'slug' => 'principal-message', 'template' => 'Principal Message',
        'short' => 'Dr. Farzana Rahman, Principal',
        'description' => '<p>Welcome to Greenfield Model College. For more than two decades we have believed that every child can shine when they get the right care, the right teachers and the right environment.</p><p>Our teachers work hard to make classes interesting and to know every student by name. We focus on good results, but also on honesty, discipline, sports and culture, so our students grow into confident and kind citizens.</p><p>I invite you to visit our campus and become part of the Greenfield family.</p>',
        'image' => 'principal.svg',
    ]);
    Demo::page('About Us', 'About Us', '<h2>A place to learn and grow</h2><p>Greenfield Model College was founded in 1998 with only 60 students. Today more than 1,200 students study science, business studies, humanities and ICT with us.</p><p>Our campus has modern labs, a digital library, playground and a prayer room. Results are among the best in the district every year.</p>');
    Demo::page('Admission', 'Admission', '<h3>Admission '.date('Y').'</h3><p>Online application is open for HSC (Science, Business Studies, Humanities) and short courses. Seats are limited.</p>');
    Demo::page('Contact Us', 'Contact Us', '<p>Office hours: Saturday - Thursday, 8:00 AM - 4:00 PM.</p>');
    Demo::page('News', 'Latest Blog');

    Demo::menu('Header Menus', 'Main Menu', [
        'Home' => '/',
        'About' => ['#', ['About Us' => 'about-us', 'Principal Message' => 'principal-message', 'Teachers' => 'teachers']],
        'Academic' => ['#', ['Courses' => 'courses', 'Departments' => 'department/science', 'Downloads' => 'downloads']],
        'Notices' => 'notices',
        'Events' => 'events',
        'News' => 'news',
        'Contact' => 'contact-us',
    ]);
    Demo::slider('Front Page Slider', [
        ['title' => 'Building bright minds for a better tomorrow', 'text' => 'Science, Business Studies, Humanities and ICT with caring teachers and modern labs.', 'button' => 'Apply For Admission', 'link' => 'admission'],
    ]);

    Demo::user('Demo Student', 'student@example.com', '12345678');
    $command?->line('Demo user: student@example.com / 12345678');
};
