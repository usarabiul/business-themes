@extends('theme::layouts.app')
@include('theme::includes.seo', ['seo' => null, 'title' => general()->title])
@php
    $lead = newsFlag('lead', 1)->first() ?: newsPosts()->latest()->first();
    $top = newsPosts()->when($lead, fn($q) => $q->where('id', '<>', $lead->id))->orderByDesc('featured')->latest()->limit(4)->get();
    $shown = $top->pluck('id')->push($lead->id ?? 0);
    $latest = newsPosts()->whereNotIn('id', $shown)->latest()->limit(8)->get();
    $blocks = newsCategories(4)->map(fn($c) => ['cat' => $c, 'posts' => newsPosts()->whereHas('ctgPosts', fn($q) => $q->where('reff_id', $c->id))->latest()->limit(5)->get()])->filter(fn($b) => $b['posts']->count());
    $videos = newsVideos(4);
@endphp
@section('contents')
<div class="container">
    @if($lead)
    <section class="row g-4 mb-4">
        <div class="col-lg-6">@include('theme::includes.card', ['post' => $lead, 'size' => 'big'])</div>
        <div class="col-lg-6">
            <div class="row g-3">
                @foreach($top as $p)<div class="col-6">@include('theme::includes.card', ['post' => $p])</div>@endforeach
            </div>
        </div>
    </section>
    @else
    <div class="nw-box text-center py-5">No news published yet.</div>
    @endif

    {!! newsAd('home_middle') !!}

    <div class="row g-4">
        <div class="col-lg-8">
            <h3 class="nw-head"><span>Latest News</span></h3>
            <div class="row g-3 mb-4">
                @foreach($latest as $p)<div class="col-md-6">@include('theme::includes.card', ['post' => $p, 'size' => 'list'])</div>@endforeach
            </div>

            @foreach($blocks as $block)
            <section class="mb-4">
                <h3 class="nw-head"><span>{{$block['cat']->name}}</span><a href="{{route('blogCategory',$block['cat']->slug)}}">More <i class="bi bi-chevron-right"></i></a></h3>
                <div class="row g-3">
                    <div class="col-md-7">@include('theme::includes.card', ['post' => $block['posts']->first(), 'size' => 'medium'])</div>
                    <div class="col-md-5">
                        @foreach($block['posts']->slice(1) as $p)@include('theme::includes.card', ['post' => $p, 'size' => 'list'])@endforeach
                    </div>
                </div>
            </section>
            @endforeach
        </div>
        <div class="col-lg-4">@include('theme::includes.sidebar')</div>
    </div>

    @if($videos->count())
    <section class="nw-videos mt-4">
        <h3 class="nw-head light"><span>Video</span><a href="{{route('news.video')}}">All videos <i class="bi bi-chevron-right"></i></a></h3>
        <div class="row g-3">
            @foreach($videos as $p)<div class="col-md-3 col-6">@include('theme::includes.card', ['post' => $p])</div>@endforeach
        </div>
    </section>
    @endif
</div>
@endsection
