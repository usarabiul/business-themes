@extends('theme::layouts.app')
@section('title')
<title>{{websiteTitle($search ? 'Search: '.$search : 'Search')}}</title>
@endsection
@section('SEO')
<meta name="robots" content="noindex, follow" />
@endsection

@section('contents')
@include('theme::includes.pageBanner', ['title' => 'Search'])

<section class="section">
    <div class="container">
        <form action="{{route('search')}}" method="get" class="widget-search mx-auto mb-5" style="max-width: 640px;">
            <input type="search" name="search" class="form-control form-control-lg" placeholder="Search tours, destinations, articles..." value="{{$search}}" required maxlength="100" aria-label="Search">
            <button type="submit" aria-label="Search"><i class="bi bi-search"></i></button>
        </form>

        @if($search === '')
        <div class="empty-state"><i class="bi bi-search"></i><p>Type something to search packages, pages and articles.</p></div>
        @elseif($results->isEmpty())
        <div class="empty-state">
            <i class="bi bi-emoji-frown"></i>
            <h4>No results for "{{$search}}"</h4>
            <p>Try another keyword or browse all packages.</p>
            <a href="{{route('content.tours')}}" class="btn btn-primary mt-2">Browse Packages</a>
        </div>
        @else
        <p class="fw-semibold text-dark mb-4">{{$results->total()}} result(s) for "{{$search}}"</p>
        <div class="row g-4">
            @foreach($results as $item)
            @php
                $itemUrl = $item->link();
                $itemType = [0 => 'Page', 1 => 'Article', 10 => 'Package'][$item->type] ?? 'Page';
            @endphp
            <div class="col-lg-4 col-md-6">
                <article class="blog-card">
                    <a href="{{$itemUrl}}" class="thumb">
                        <img src="{{$item->imageFile ? asset($item->imageFile->file_url) : asset(assetLink().'/images/tour-default.jpg')}}" alt="{{$item->name}}" loading="lazy">
                    </a>
                    <div class="body">
                        <div class="meta"><span><i class="bi bi-tag"></i>{{$itemType}}</span></div>
                        <h3><a href="{{$itemUrl}}">{{\Str::limit($item->name, 70)}}</a></h3>
                        @if($item->short_description)<p>{{\Str::limit(strip_tags((string)($item->short_description)), 110)}}</p>@endif
                        <a href="{{$itemUrl}}" class="read-more">View <i class="bi bi-arrow-right"></i></a>
                    </div>
                </article>
            </div>
            @endforeach
        </div>
        @include('frontend.pagination', ['paginator' => $results])
        @endif
    </div>
</section>
@endsection
