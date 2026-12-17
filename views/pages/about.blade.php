{{-- Page template "About Us" (Admin: Pages > edit > Template) --}}
@extends('theme::layouts.app')
@section('title')
<title>{{$page->seo_title ?: websiteTitle($page->name)}}</title>
@endsection
@section('SEO')
<meta name="description" property="og:description" content="{{\Str::limit(strip_tags((string)($page->seo_description ?: ($page->short_description ?: general()->meta_description))), 300)}}" />
<meta name="keywords" content="{{$page->seo_keyword ?: general()->meta_keyword}}" />
<meta property="og:title" content="{{$page->seo_title ?: websiteTitle($page->name)}}" />
<meta property="og:image" content="{{asset($page->image())}}" />
<link rel="canonical" href="{{route('pageView', $page->slug)}}">
@endsection

@section('contents')
@php
    $img = fn($file) => asset(assetLink().'/images/'.$file);
    $contactUrl = pageUrl('Contact Us', 'contact-us', '#');
@endphp
@include('theme::includes.pageBanner', ['title' => $page->name, 'image' => $page->bannerFile ? $page->banner() : null])

<section class="section">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6 reveal">
                <div class="about-collage">
                    <img src="{{$page->imageFile ? asset($page->imageFile->file_url) : $img('about-2.jpg')}}" alt="{{$page->name}}" class="img-main">
                    <img src="{{$img('about-3.jpg')}}" alt="Traveller" class="img-small" loading="lazy">
                    <div class="exp-badge"><strong><span data-count="15">15</span>+</strong><span>Years of<br>Experience</span></div>
                </div>
            </div>
            <div class="col-lg-6 reveal d1">
                <div class="section-head mb-4">
                    <span class="tag">Who We Are</span>
                    <h2>{{$page->short_description ? \Str::limit(strip_tags((string)($page->short_description)), 90) : 'Your Trusted Travel Partner Since 2010'}}</h2>
                </div>
                <div class="rich-content mb-4">
                    {!! $page->description ?: '<p>We are a passionate team of travel experts. We design tours, book flights and hotels and help with visa paperwork so our travellers can enjoy every moment without stress.</p><p>Thousands of families, couples and companies trust us for safe, well planned and fairly priced trips.</p>' !!}
                </div>
                <a href="{{$contactUrl}}" class="btn btn-primary">Plan Your Trip <i class="bi bi-arrow-right ms-1"></i></a>
            </div>
        </div>
    </div>
</section>

<section class="section bg-light-theme">
    <div class="container">
        <div class="section-head text-center reveal">
            <span class="tag">Why Choose Us</span>
            <h2>Travel With Confidence</h2>
        </div>
        <div class="row g-4">
            @foreach([
                ['bi-award', 'Experienced Team', 'Years of experience planning trips across Asia, Europe and the Middle East.'],
                ['bi-wallet2', 'Fair Pricing', 'Clear quotes with everything listed. No hidden charges, ever.'],
                ['bi-headset', '24/7 Support', 'Our team is one call or message away during your whole trip.'],
                ['bi-hand-thumbs-up', 'Handpicked Partners', 'Hotels, guides and transport partners we have personally verified.'],
            ] as $i => [$icon, $title, $text])
            <div class="col-lg-3 col-md-6 reveal d{{$i}}">
                <div class="service-box text-center">
                    <div class="icon mx-auto"><i class="bi {{$icon}}"></i></div>
                    <h4>{{$title}}</h4>
                    <p>{{$text}}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<section class="section-sm">
    <div class="container">
        <div class="stats-band reveal">
            <div class="row g-4">
                <div class="col-6 col-lg-3"><div class="stat-item"><div class="num"><span data-count="12000">12000</span><span>+</span></div><p>Happy Travellers</p></div></div>
                <div class="col-6 col-lg-3"><div class="stat-item"><div class="num"><span data-count="350">350</span><span>+</span></div><p>Tour Packages</p></div></div>
                <div class="col-6 col-lg-3"><div class="stat-item"><div class="num"><span data-count="45">45</span><span>+</span></div><p>Destinations</p></div></div>
                <div class="col-6 col-lg-3"><div class="stat-item"><div class="num"><span data-count="98">98</span><span>%</span></div><p>Satisfied Clients</p></div></div>
            </div>
        </div>
    </div>
</section>

@if(false)
<section class="section pt-4">
    <div class="container">
        <div class="section-head text-center reveal">
            <span class="tag">Testimonials</span>
            <h2>What Our Travellers Say</h2>
        </div>
        <div class="swiper swiper-testimonials reveal">
            <div class="swiper-wrapper">
                @foreach($reviews as $review)
                <div class="swiper-slide">
                    <div class="testimonial-card">
                        <i class="bi bi-quote quote"></i>
                        <div class="stars">@for($s = 1; $s <= 5; $s++)<i class="bi bi-star{{$s <= $review->rating ? '-fill' : ''}}"></i>@endfor</div>
                        <p>{{\Str::limit(strip_tags((string)($review->description)), 220)}}</p>
                        <div class="person"><span class="avatar">{{mb_substr($review->name ?: 'G', 0, 1)}}</span><div><h5>{{$review->name ?: 'Guest'}}</h5><small>Traveller</small></div></div>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="swiper-pagination"></div>
        </div>
    </div>
</section>
@endif

<section class="pb-5 pt-4">
    <div class="container">
        <div class="cta-band reveal" style="background-image:url('{{$img('cta-plane.jpg')}}')">
            <div class="row align-items-center g-4">
                <div class="col-lg-8"><h2>Let's Plan Your Next Trip Together</h2><p class="mb-0">Share your idea, we will send a free custom plan.</p></div>
                <div class="col-lg-4 text-lg-end"><a href="{{$contactUrl}}" class="btn btn-accent btn-lg">Contact Us <i class="bi bi-arrow-right ms-1"></i></a></div>
            </div>
        </div>
    </div>
</section>
@endsection
