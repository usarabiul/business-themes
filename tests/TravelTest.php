<?php

use App\Models\Inquiry;
use App\Models\Post;

beforeEach(function () {
    $this->freshSite('travel');
});

it('shows the travel website', function () {
    $tour = Post::where('type', 10)->where('status', 'active')->firstOrFail();
    $blog = Post::where('type', 1)->firstOrFail();

    foreach (['/', '/tours', '/tours/'.$tour->slug, '/tours?destination=bali', '/tours?sort=price_low&min_price=1000',
        '/destination/bali', '/tour-type/adventure', '/about-us', '/contact-us', '/blog', '/blog/'.$blog->slug,
        '/search?search=bali', '/login', '/register'] as $url) {
        $this->get($url)->assertOk();
    }
    $this->get('/tours/no-such-tour')->assertNotFound();
    $this->get('/nope-page')->assertNotFound();
});

it('shows the tour data on the detail page', function () {
    $tour = Post::where('type', 10)->where('slug', 'maldives-honeymoon-escape')->firstOrFail();
    $this->get('/tours/'.$tour->slug)->assertOk()->assertSee($tour->name)->assertSee('Itinerary')->assertSee('Book This Package');
});

it('has the travel admin pages', function () {
    $tour = Post::where('type', 10)->firstOrFail();
    $this->actingAs($this->admin());
    foreach (['/admin/content/tours', '/admin/content/tours/edit/'.$tour->id, '/admin/terms/destinations', '/admin/terms/tour-types', '/admin/dashboard'] as $url) {
        $this->get($url)->assertOk();
    }
});

it('saves a booking request from a logged in traveller', function () {
    $tour = Post::where('type', 10)->firstOrFail();
    $user = $this->userByEmail('traveller@example.com');

    $this->actingAs($user)->postJson('/inquiry', [
        'type' => 1, 'src_id' => $tour->id, 'name' => 'Demo Traveller', 'email' => 'traveller@example.com',
        'fields' => ['travel_date' => now()->addMonth()->format('Y-m-d'), 'adults' => 2, 'children' => 1],
    ])->assertOk()->assertJson(['success' => true]);

    $inquiry = Inquiry::latest('id')->firstOrFail();
    expect($inquiry->type)->toBe(1)
        ->and($inquiry->src_id)->toBe($tour->id)
        ->and($inquiry->user_id)->toBe($user->id);

    $this->get('/user/dashboard')->assertOk();
    $this->get('/user/requests/1')->assertOk()->assertSee($tour->name);
});

it('rejects a booking in the past', function () {
    $this->postJson('/inquiry', [
        'type' => 1, 'name' => 'Guest', 'email' => 'guest@example.com',
        'fields' => ['travel_date' => now()->subDay()->format('Y-m-d'), 'adults' => 2],
    ])->assertUnprocessable()->assertJsonValidationErrors('fields.travel_date');
});

it('opens the user panel for customers', function () {
    $this->actingAs($this->userByEmail('traveller@example.com'));
    foreach (['/user/dashboard', '/user/requests', '/user/profile', '/user/change-password'] as $url) {
        $this->get($url)->assertOk();
    }
    $this->get('/register')->assertRedirect(); // already logged in
});
