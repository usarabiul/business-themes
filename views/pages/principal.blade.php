@extends('theme::layouts.app')
@include('theme::includes.seo', ['seo' => $page, 'title' => $page->name])
@section('contents')
@include('theme::includes.banner', ['title' => $page->name])
<section class="sc-section">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-4 text-center">
                <img src="{{asset($page->image())}}" alt="{{$page->name}}" class="sc-principal-img">
                @if($page->short_description)<h4 class="mt-3">{{$page->short_description}}</h4>@endif
            </div>
            <div class="col-lg-8"><div class="sc-quote big">{!! $page->description !!}</div></div>
        </div>
    </div>
</section>
@endsection
