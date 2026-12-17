@extends('theme::layouts.app')
@include('theme::includes.seo', ['seo' => $page, 'title' => $page->name])
@section('contents')
@include('theme::includes.banner', ['title' => $page->name])
<section class="sc-section">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6"><img src="{{asset($page->imageFile ? $page->image() : assetLink().'/images/campus.svg')}}" alt="{{$page->name}}" class="img-fluid rounded-4"></div>
            <div class="col-lg-6"><span class="sc-kicker">About Us</span><div class="rich">{!! $page->description !!}</div></div>
        </div>
        <div class="row g-4 mt-4">
            @foreach([['bi-bullseye','Our Mission','Quality education with care, discipline and modern teaching for every student.'],['bi-eye','Our Vision','To build confident, honest and skilled citizens for a changing world.'],['bi-heart','Our Values','Respect, curiosity, hard work and service to the community.']] as [$i,$h,$t])
            <div class="col-md-4"><div class="sc-side h-100"><i class="bi {{$i}} fs-2 text-theme"></i><h4 class="mt-2">{{$h}}</h4><p class="mb-0">{{$t}}</p></div></div>
            @endforeach
        </div>
    </div>
</section>
@endsection
