@extends('theme::layouts.app')
@include('theme::includes.seo', ['seo' => $item, 'title' => $item->name])
@section('contents')
@include('theme::includes.banner', ['title' => $item->name, 'crumbs' => [['Teachers', route('content.teachers')]]])
<section class="sc-section">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-4">
                <div class="sc-side text-center">
                    <img src="{{asset($item->image())}}" alt="{{$item->name}}" class="sc-profile-img">
                    <h3 class="mt-3 mb-1">{{$item->name}}</h3>
                    <p class="text-theme fw-semibold mb-3">{{$item->meta('designation')}}</p>
                    <ul class="sc-facts text-start">
                        @if($item->meta('qualification'))<li><span>Qualification</span><b>{{$item->meta('qualification')}}</b></li>@endif
                        @foreach($item->termsOf(30) as $d)<li><span>Department</span><b><a href="{{$d->link()}}">{{$d->name}}</a></b></li>@endforeach
                        @if($item->meta('phone'))<li><span>Phone</span><b><a href="tel:{{$item->meta('phone')}}">{{$item->meta('phone')}}</a></b></li>@endif
                        @if($item->meta('email'))<li><span>Email</span><b><a href="mailto:{{$item->meta('email')}}">{{$item->meta('email')}}</a></b></li>@endif
                    </ul>
                </div>
            </div>
            <div class="col-lg-8">
                <h3 class="sc-title">Biography</h3>
                <div class="rich">{!! $item->description ?: '<p>Profile will be updated soon.</p>' !!}</div>
            </div>
        </div>
    </div>
</section>
@endsection
