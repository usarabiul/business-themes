{{-- Page template "Contact Us" (Admin: Pages > edit > Template). Form => Inquiries (type Contact) --}}
@extends('theme::layouts.app')
@section('title')
<title>{{$page->seo_title ?: websiteTitle($page->name)}}</title>
@endsection
@section('SEO')
<meta name="description" property="og:description" content="{{\Str::limit(strip_tags((string)($page->seo_description ?: general()->meta_description)), 300)}}" />
<meta name="keywords" content="{{$page->seo_keyword ?: general()->meta_keyword}}" />
<meta property="og:title" content="{{$page->seo_title ?: websiteTitle($page->name)}}" />
<link rel="canonical" href="{{route('pageView', $page->slug)}}">
@endsection

@section('contents')
@php
    $g = general();
    $address = $g->address_one ?: 'House 12, Road 5, Dhanmondi, Dhaka 1205, Bangladesh';
    $phone = $g->mobile ?: '+880 1700-000000';
    $email = $g->email ?: 'info@example.com';
@endphp
@include('theme::includes.pageBanner', ['title' => $page->name, 'image' => $page->bannerFile ? $page->banner() : null])

<section class="section pb-0">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4 reveal">
                <div class="contact-card">
                    <div class="icon"><i class="bi bi-telephone"></i></div>
                    <h4>Call Us</h4>
                    <a href="tel:{{preg_replace('/[^0-9+]/','',$phone)}}">{{$phone}}</a>
                    @if($g->mobile_two)<br><a href="tel:{{preg_replace('/[^0-9+]/','',$g->mobile_two)}}">{{$g->mobile_two}}</a>@endif
                </div>
            </div>
            <div class="col-md-4 reveal d1">
                <div class="contact-card">
                    <div class="icon"><i class="bi bi-envelope"></i></div>
                    <h4>Email Us</h4>
                    <a href="mailto:{{$email}}">{{$email}}</a>
                    @if($g->email_two)<br><a href="mailto:{{$g->email_two}}">{{$g->email_two}}</a>@endif
                </div>
            </div>
            <div class="col-md-4 reveal d2">
                <div class="contact-card">
                    <div class="icon"><i class="bi bi-geo-alt"></i></div>
                    <h4>Visit Us</h4>
                    <p>{{$address}}</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="row g-4 align-items-stretch">
            <div class="col-lg-6 reveal">
                <div class="form-panel h-100">
                    <div class="section-head mb-4">
                        <span class="tag">Get In Touch</span>
                        <h2>Send Us A Message</h2>
                        @if($page->short_description)<p>{{strip_tags((string)($page->short_description))}}</p>@else<p>Tell us about your travel plan. We usually reply within a few hours.</p>@endif
                    </div>
                    @include('frontend.inquiryForm', ['formType' => 0, 'button' => 'Send Message'])
                </div>
            </div>
            <div class="col-lg-6 reveal d1">
                <div class="map-box">
                    <iframe src="https://maps.google.com/maps?q={{urlencode($address)}}&z=14&output=embed" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Office location"></iframe>
                </div>
            </div>
        </div>
        @if($page->description)
        <div class="rich-content mt-5">{!! $page->description !!}</div>
        @endif
    </div>
</section>
@endsection
