@extends('theme::layouts.app')
@include('theme::includes.seo', ['seo' => null, 'title' => 'Notice Board'])
@section('contents')
@include('theme::includes.banner', ['title' => 'Notice Board'])
<section class="sc-section">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-8">
                <form class="sc-search mb-4" method="get"><input type="search" name="search" class="form-control" placeholder="Search notices" value="{{request('search')}}"><button class="btn btn-theme"><i class="bi bi-search"></i></button></form>
                <div class="sc-noticebox flat">
                    @forelse($items as $notice)
                    @include('theme::includes.noticeRow', ['notice' => $notice])
                    @empty
                    <p class="p-4 mb-0 text-muted">No notice found.</p>
                    @endforelse
                </div>
                @include('frontend.pagination', ['paginator' => $items])
            </div>
            <aside class="col-lg-4">
                <div class="sc-side">
                    <h4>Upcoming Events</h4>
                    @foreach(contentQuery('events')->latest()->limit(3)->get() as $event)
                    <a href="{{$event->link()}}" class="sc-mini"><span class="cal"><b>{{schoolDate($event,'event_date','d')}}</b>{{schoolDate($event,'event_date','M')}}</span>{{$event->name}}</a>
                    @endforeach
                </div>
            </aside>
        </div>
    </div>
</section>
@endsection
