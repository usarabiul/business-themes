@extends('theme::layouts.app')
@section('title')
<title>{{$page->seo_title ?: websiteTitle($page->name)}}</title>
@endsection
@section('SEO')
<meta name="description" property="og:description" content="{{\Str::limit(strip_tags((string)($page->seo_description ?: ($page->short_description ?: general()->meta_description))), 300)}}" />
<meta name="keywords" content="{{$page->seo_keyword ?: general()->meta_keyword}}" />
<meta property="og:title" content="{{$page->seo_title ?: websiteTitle($page->name)}}" />
<meta property="og:image" content="{{asset($page->image())}}" />
<meta property="og:url" content="{{route('pageView', $page->slug)}}" />
<link rel="canonical" href="{{route('pageView', $page->slug)}}">
@endsection

@section('contents')
@include('theme::includes.pageBanner', ['title' => $page->name, 'image' => $page->bannerFile ? $page->banner() : null])

<section class="section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10 col-xl-9">
                @if($page->imageFile)
                <img src="{{asset($page->imageFile->file_url)}}" alt="{{$page->name}}" class="post-hero-img">
                @endif
                @if($page->short_description)
                <p class="lead fw-medium text-dark">{{strip_tags((string)($page->short_description))}}</p>
                @endif
                <div class="rich-content">
                    {!! $page->description ?: '<p class="text-muted">Content of this page will be updated soon.</p>' !!}
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
