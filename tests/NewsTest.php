<?php

use App\Models\Post;

beforeEach(function () {
    $this->freshSite('news');
});

it('shows the news website', function () {
    $post = Post::where('type', 1)->where('status', 'active')->latest()->firstOrFail();
    $reporter = $this->userByEmail('reporter@example.com');

    foreach (['/', '/blog', '/blog/'.$post->slug, '/blog/category/sports', '/blog/tag/economy', '/blog/archives/'.now()->format('Y-m'),
        '/blog/search?search=metro', '/blog/author/'.$reporter->id.'/'.\Str::slug($reporter->name), '/video',
        '/about-us', '/contact-us', '/privacy-policy', '/search?search=film'] as $url) {
        expect($this->get($url)->status())->toBe(200, $url);
    }
});

it('shows breaking news, lead news and ads on home', function () {
    $lead = Post::where('type', 1)->whereHas('metas', fn ($q) => $q->where('name', 'lead')->where('description', '1'))->firstOrFail();
    $this->get('/')->assertOk()->assertSee('Breaking')->assertSee($lead->name)->assertSee('medies/demo/news-ad-header.svg');
});

it('counts article views', function () {
    $post = Post::where('type', 1)->where('status', 'active')->firstOrFail();
    $views = (int) $post->view;
    $this->get('/blog/'.$post->slug)->assertOk();
    expect((int) $post->fresh()->view)->toBeGreaterThan($views);
});

it('has no user panel or registration', function () {
    $this->get('/register')->assertNotFound();
    $this->actingAs($this->admin())->get('/user/dashboard')->assertNotFound();
});

it('hides pending posts from readers', function () {
    $draft = Post::where('type', 1)->where('status', 'pending')->firstOrFail();
    $this->get('/blog/'.$draft->slug)->assertNotFound();
});

it('saves a reporter post as pending and an editor post as active', function () {
    foreach (['reporter@example.com' => 'pending', 'editor@example.com' => 'active'] as $email => $status) {
        $this->actingAs($this->userByEmail($email));
        $edit = $this->get('/admin/posts/create')->assertRedirect()->headers->get('Location');
        $id = (int) basename($edit);

        $this->withHeader('X-Requested-With', 'XMLHttpRequest')->postJson('/admin/posts/update/'.$id, ['name' => 'Story by '.$email, 'description' => '<p>Text</p>', 'status' => 'active'])
            ->assertOk()->assertJson(['success' => true]);

        expect(Post::find($id)->status)->toBe($status);
    }
});

it('limits the reporter role', function () {
    $this->actingAs($this->userByEmail('reporter@example.com'));
    $this->get('/admin/posts')->assertOk();
    $this->get('/admin/content/ads')->assertForbidden();
    $this->get('/admin/pages')->assertForbidden();

    $this->actingAs($this->userByEmail('editor@example.com'));
    $this->get('/admin/content/ads')->assertOk();
});
