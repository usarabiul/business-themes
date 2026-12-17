<?php

use App\Models\Inquiry;
use App\Models\Post;

beforeEach(function () {
    $this->freshSite('school');
});

it('shows the school website', function () {
    $slugs = fn ($type) => Post::where('type', $type)->where('status', 'active')->value('slug');

    foreach (['/', '/courses', '/courses/'.$slugs(11), '/teachers', '/teachers/'.$slugs(12), '/notices', '/notices/'.$slugs(13),
        '/events', '/events/'.$slugs(14), '/downloads', '/department/science', '/principal-message', '/admission',
        '/about-us', '/contact-us', '/news', '/blog/'.$slugs(1), '/search?search=science'] as $url) {
        $this->get($url)->assertOk();
    }
    $this->get('/tours')->assertNotFound(); // travel package is not active
});

it('shows the notice ticker and principal message on home', function () {
    $notice = Post::where('type', 13)->latest()->firstOrFail();
    $this->get('/')->assertOk()->assertSee($notice->name)->assertSee('Message From The Principal');
});

it('has the school admin pages', function () {
    $this->actingAs($this->admin());
    foreach (['/admin/content/courses', '/admin/content/teachers', '/admin/content/notices', '/admin/content/events',
        '/admin/content/downloads', '/admin/terms/departments'] as $url) {
        $this->get($url)->assertOk();
    }
    $notice = Post::where('type', 13)->firstOrFail();
    $this->get('/admin/content/notices/edit/'.$notice->id)->assertOk();
});

it('saves an admission application', function () {
    $course = Post::where('type', 11)->firstOrFail();
    $user = $this->userByEmail('student@example.com');

    $this->actingAs($user)->postJson('/inquiry', [
        'type' => 2, 'name' => 'Demo Student', 'mobile' => '01711000000',
        'fields' => ['course' => $course->name, 'birth_date' => '2009-05-10', 'guardian_name' => 'Karim', 'guardian_phone' => '01811000000'],
    ])->assertOk()->assertJson(['success' => true]);

    expect(Inquiry::where('type', 2)->where('user_id', $user->id)->count())->toBe(1);
    $this->get('/user/requests/2')->assertOk()->assertSee('Karim');
});

it('rejects an admission for an unknown course', function () {
    $this->postJson('/inquiry', [
        'type' => 2, 'name' => 'Guest', 'mobile' => '01711000000',
        'fields' => ['course' => 999999, 'birth_date' => '2009-05-10', 'guardian_name' => 'Karim', 'guardian_phone' => '01811000000'],
    ])->assertUnprocessable()->assertJsonValidationErrors('fields.course');
});
