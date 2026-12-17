@extends('theme::layouts.app')
@include('theme::includes.seo', ['seo' => null, 'title' => general()->title])
@php
    $slider = slider('Front Page Slider');
    $slide = $slider ? $slider->subSliders->first() : null;
    $principal = pageTemplate('Principal Message');
    $notices = contentQuery('notices')->orderByDesc('created_at')->limit(6)->get();
    $events = contentQuery('events')->latest()->limit(3)->get();
    $courses = contentQuery('courses')->orderByDesc('featured')->latest()->limit(6)->get();
    $teachers = contentQuery('teachers')->orderByDesc('featured')->limit(4)->get();
    $stats = [
        ['bi-people', contentQuery('teachers')->count() ?: 0, 'Teachers'],
        ['bi-journal-bookmark', contentQuery('courses')->count(), 'Courses'],
        ['bi-mortarboard', '1,250+', 'Students'],
        ['bi-trophy', '98%', 'Pass Rate'],
    ];
@endphp
@section('contents')

<section class="sc-hero" @if($slide && ($slide->imageFile || $slide->bannerFile)) style="--hero:url('{{asset($slide->bannerFile ? $slide->banner() : $slide->image())}}')" @endif>
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <span class="kicker"><i class="bi bi-stars"></i> Admission open {{date('Y')}}-{{date('y') + 1}}</span>
                <h1>{{$slide->name ?? 'Building bright minds for a better tomorrow'}}</h1>
                <p>{{$slide ? strip_tags((string)$slide->description) : general()->subtitle}}</p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{$slide && $slide->seo_description ? url($slide->seo_description) : pageUrl('Admission','admission','#')}}" class="btn btn-theme btn-lg">{{$slide->seo_title ?? 'Apply For Admission'}}</a>
                    <a href="{{route('content.courses')}}" class="btn btn-outline-light btn-lg">Our Courses</a>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="sc-noticebox">
                    <div class="head"><i class="bi bi-megaphone"></i> Notice Board <a href="{{route('content.notices')}}">View all</a></div>
                    @forelse($notices->take(5) as $notice)
                    @include('theme::includes.noticeRow', ['notice' => $notice])
                    @empty
                    <p class="p-3 mb-0 text-muted">No notice yet.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</section>

<section class="sc-stats">
    <div class="container">
        <div class="row g-3">
            @foreach($stats as [$icon, $num, $label])
            <div class="col-6 col-lg-3"><div class="stat"><i class="bi {{$icon}}"></i><b>{{$num}}</b><span>{{$label}}</span></div></div>
            @endforeach
        </div>
    </div>
</section>

@if($principal)
<section class="sc-section">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-4 text-center">
                <img src="{{asset($principal->image())}}" alt="{{$principal->name}}" class="sc-principal-img">
            </div>
            <div class="col-lg-8">
                <span class="sc-kicker">Message</span>
                <h2 class="sc-title">{{$principal->name}}</h2>
                <div class="sc-quote">{{\Str::limit(strip_tags((string)$principal->description), 520)}}</div>
                @if($principal->short_description)<p class="fw-semibold mt-3 mb-0">{{$principal->short_description}}</p>@endif
                <a href="{{route('pageView', $principal->slug)}}" class="btn btn-outline-theme mt-3">Read Full Message</a>
            </div>
        </div>
    </div>
</section>
@endif

<section class="sc-section bg-soft">
    <div class="container">
        <div class="sc-head"><div><span class="sc-kicker">Academic</span><h2 class="sc-title">Popular Courses</h2></div><a href="{{route('content.courses')}}" class="btn btn-outline-theme">All Courses</a></div>
        <div class="row g-4">
            @forelse($courses as $course)
            <div class="col-lg-4 col-md-6">@include('theme::includes.courseCard', ['course' => $course])</div>
            @empty
            <div class="col-12 text-muted">Courses will be published soon.</div>
            @endforelse
        </div>
    </div>
</section>

<section class="sc-section">
    <div class="container">
        <div class="sc-head"><div><span class="sc-kicker">Campus Life</span><h2 class="sc-title">Upcoming Events</h2></div><a href="{{route('content.events')}}" class="btn btn-outline-theme">All Events</a></div>
        <div class="row g-4">
            @foreach($events as $event)
            <div class="col-lg-4 col-md-6">@include('theme::includes.eventCard', ['event' => $event])</div>
            @endforeach
        </div>
    </div>
</section>

@if($teachers->count())
<section class="sc-section bg-soft">
    <div class="container">
        <div class="sc-head"><div><span class="sc-kicker">Faculty</span><h2 class="sc-title">Meet Our Teachers</h2></div><a href="{{route('content.teachers')}}" class="btn btn-outline-theme">All Teachers</a></div>
        <div class="row g-4">
            @foreach($teachers as $teacher)
            <div class="col-lg-3 col-6">@include('theme::includes.teacherCard', ['teacher' => $teacher])</div>
            @endforeach
        </div>
    </div>
</section>
@endif

<section class="sc-section">
    <div class="container">
        <div class="sc-cta">
            <div><h2>Admission is going on</h2><p class="mb-0">Fill the online form in 3 minutes. Our office will call you for the next steps.</p></div>
            <a href="{{pageUrl('Admission','admission','#')}}" class="btn btn-theme btn-lg">Apply Online</a>
        </div>
    </div>
</section>

@if($latestPosts->count())
<section class="sc-section pt-0">
    <div class="container">
        <div class="sc-head"><div><span class="sc-kicker">News</span><h2 class="sc-title">Latest From Campus</h2></div><a href="{{pageUrl('Latest Blog','blog','#')}}" class="btn btn-outline-theme">All News</a></div>
        <div class="row g-4">
            @foreach($latestPosts->take(3) as $post)
            <div class="col-lg-4 col-md-6">@include('theme::includes.postCard', ['post' => $post])</div>
            @endforeach
        </div>
    </div>
</section>
@endif
@endsection
