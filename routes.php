<?php

use Illuminate\Support\Facades\Route;

// News theme extra page: /video (posts with a YouTube link)
Route::get('/video', function () {
    $posts = newsPosts()->whereHas('metas', fn($q) => $q->where('name', 'video_url'))->latest()->paginate(12);
    return view('theme::video', compact('posts'));
})->name('news.video');
