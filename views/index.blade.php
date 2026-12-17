@extends('theme::layouts.app')
@section('title')
<title>{{websiteTitle()}}</title>
@endsection
@section('SEO')
<meta name="title" property="og:title" content="{{general()->meta_title ?: websiteTitle()}}" />
<meta name="description" property="og:description" content="{{strip_tags((string)((string)general()->meta_description))}}" />
<meta name="keywords" content="{{general()->meta_keyword}}" />
<meta property="og:image" content="{{asset(general()->logo())}}" />
<meta property="og:url" content="{{route('index')}}" />
<link rel="canonical" href="{{route('index')}}">
<script type="application/ld+json">
{"@@context":"https://schema.org","@type":"TravelAgency","name":@json(general()->title),"url":@json(route('index')),"telephone":@json(general()->mobile),"email":@json(general()->email),"address":@json(general()->address_one)}
</script>
@endsection

@section('contents')
@php
    // home data (helpers: contentQuery / termList from Basic, see packages/travel/package.php)
    $categories = termList('destinations');
    $tourTypes = termList('tour-types');
    $featuredServices = contentQuery('tours')->orderByDesc('featured')->latest()->limit(6)->get();
    $gallery = \App\Models\Attribute::where('type',4)->where('status','active')->where('location','Front Page Gallery')->with('galleryImages')->latest()->first();
    $partners = \App\Models\Attribute::whereIn('type',[2,3])->where('status','active')->with('imageFile')->orderByDesc('featured')->latest()->limit(12)->get();
    $img = fn($file) => asset(assetLink().'/images/'.$file);
    $toursUrl = route('content.tours');
    $contactUrl = pageUrl('Contact Us', 'contact-us', '#');
    $aboutUrl = pageUrl('About Us', 'about-us', '#');
    $heroSlider = slider('Front Page Slider');
    // slides without a title and image are skipped
    $heroSlides = $heroSlider ? $heroSlider->subSliders->filter(fn($s) => $s->name || $s->imageFile || $s->bannerFile) : collect();
@endphp

{{-- ================= HERO (Admin: General Widget > Sliders, location "Front Page Slider") ================= --}}
<section class="hero">
    <div class="swiper">
        <div class="swiper-wrapper">
            @forelse($heroSlides as $slide)
            @php
                $slideBg = $slide->bannerFile ? asset($slide->banner()) : ($slide->imageFile ? asset($slide->image()) : $img('hero-beach.jpg'));
            @endphp
            <div class="swiper-slide">
                <div class="hero-slide" style="background-image:url('{{$slideBg}}')">
                    <div class="bg-zoom"></div>
                    <div class="container">
                        <div class="hero-content">
                            <span class="tag">Explore the world with us</span>
                            @if($slide->name)<h1>{{$slide->name}}</h1>@endif
                            @if($slide->description)<p>{{\Str::limit(strip_tags((string)($slide->description)), 180)}}</p>@endif
                            <div>
                                <a href="{{$slide->seo_description ? url($slide->seo_description) : $toursUrl}}" class="btn btn-accent btn-lg">{{$slide->seo_title ?: 'Explore Packages'}} <i class="bi bi-arrow-right ms-1"></i></a>
                                <a href="{{$contactUrl}}" class="btn btn-outline-light btn-lg">Contact Us</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            @foreach([
                ['hero-beach.jpg', 'Discover Your Next Dream Destination', 'Handpicked tour packages, flights, hotels and visa support. We take care of every detail so you can simply enjoy the journey.'],
                ['hero-mountain.jpg', 'Adventure Awaits Beyond The Mountains', 'From snowy peaks to calm lakes, explore breathtaking places with expert guides and comfortable stays.'],
                ['hero-balloon.jpg', 'Make Every Trip A Lifetime Memory', 'Family holidays, honeymoon trips and group tours designed around your budget and your time.'],
            ] as [$bg, $title, $text])
            <div class="swiper-slide">
                <div class="hero-slide" style="background-image:url('{{$img($bg)}}')">
                    <div class="bg-zoom"></div>
                    <div class="container">
                        <div class="hero-content">
                            <span class="tag">Explore the world with us</span>
                            <h1>{{$title}}</h1>
                            <p>{{$text}}</p>
                            <div>
                                <a href="{{$toursUrl}}" class="btn btn-accent btn-lg">Explore Packages <i class="bi bi-arrow-right ms-1"></i></a>
                                <a href="{{$contactUrl}}" class="btn btn-outline-light btn-lg">Contact Us</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
            @endforelse
        </div>
        <div class="swiper-pagination"></div>
    </div>
    <div class="hero-nav">
        <button type="button" class="hero-prev" aria-label="Previous slide"><i class="bi bi-arrow-left"></i></button>
        <button type="button" class="hero-next" aria-label="Next slide"><i class="bi bi-arrow-right"></i></button>
    </div>
</section>

{{-- ================= TOUR SEARCH ================= --}}
<section class="tour-search-wrap">
    <div class="container">
        <form action="{{route('content.tours')}}" method="get" class="tour-search reveal">
            <div class="field">
                <label><i class="bi bi-geo-alt"></i> Destination</label>
                <select name="destination" class="form-select">
                    <option value="">Where to?</option>
                    @foreach($categories as $c)<option value="{{$c->slug}}">{{$c->name}}</option>@endforeach
                </select>
            </div>
            <div class="field">
                <label><i class="bi bi-compass"></i> Tour Type</label>
                <select name="tour-type" class="form-select">
                    <option value="">Any type</option>
                    @foreach($tourTypes as $t)<option value="{{$t->slug}}">{{$t->name}}</option>@endforeach
                </select>
            </div>
            <div class="field">
                <label><i class="bi bi-cash-coin"></i> Max Budget</label>
                <input type="number" name="max_price" class="form-control" placeholder="e.g. 80000" min="0">
            </div>
            <div class="field">
                <label><i class="bi bi-search"></i> Keyword</label>
                <input type="search" name="search" class="form-control" placeholder="Package name" maxlength="100">
            </div>
            <button type="submit" class="btn btn-accent"><i class="bi bi-search me-1"></i> Search</button>
        </form>
    </div>
</section>

{{-- ================= DESTINATIONS (Admin: Travel > Destinations) ================= --}}
<section class="section" id="destinations">
    <div class="container">
        <div class="row align-items-end section-head">
            <div class="col-lg-7 reveal">
                <span class="tag">Top Destinations</span>
                <h2>Popular Places To Explore</h2>
                <p>Choose from our most loved destinations and travel styles. Every trip is planned with local experts.</p>
            </div>
            <div class="col-lg-5 text-lg-end mt-3 mt-lg-0 reveal">
                <a href="{{$toursUrl}}" class="btn btn-outline-primary">View All Packages <i class="bi bi-arrow-right ms-1"></i></a>
            </div>
        </div>

        @php
            $destImages = ['dest-maldives.jpg','dest-bali.jpg','dest-dubai.jpg','dest-paris.jpg','dest-india.jpg','dest-vietnam.jpg','dest-turkey.jpg','dest-italy.jpg'];
            $destinations = $categories->count()
                ? $categories->take(5)->values()->map(fn($c, $i) => [
                    'name' => $c->name,
                    'url' => $c->link(),
                    'image' => $c->imageFile ? asset($c->image()) : $img($destImages[$i % 8]),
                    'count' => $c->items_count.' '.\Str::plural('Package', $c->items_count),
                ])
                : collect([
                    ['name' => 'Maldives', 'url' => $toursUrl, 'image' => $img('dest-maldives.jpg'), 'count' => '12 Packages'],
                    ['name' => 'Bali, Indonesia', 'url' => $toursUrl, 'image' => $img('dest-bali.jpg'), 'count' => '8 Packages'],
                    ['name' => 'Dubai, UAE', 'url' => $toursUrl, 'image' => $img('dest-dubai.jpg'), 'count' => '10 Packages'],
                    ['name' => 'Paris, France', 'url' => $toursUrl, 'image' => $img('dest-paris.jpg'), 'count' => '6 Packages'],
                    ['name' => 'Agra, India', 'url' => $toursUrl, 'image' => $img('dest-india.jpg'), 'count' => '9 Packages'],
                ]);
            $firstDest = $destinations->first();
        @endphp
        @if($destinations->count() < 5)
        {{-- fewer destinations: simple equal grid --}}
        <div class="row g-4 justify-content-center">
            @foreach($destinations as $i => $dest)
            <div class="col-lg-{{$destinations->count() >= 3 ? 3 : 4}} col-sm-6 reveal d{{$i}}">
                <a href="{{$dest['url']}}" class="dest-card" style="min-height:380px">
                    <img src="{{$dest['image']}}" alt="{{$dest['name']}}" loading="lazy">
                    <span class="go"><i class="bi bi-arrow-right"></i></span>
                    <div class="info"><h3>{{$dest['name']}}</h3><span class="count">{{$dest['count']}}</span></div>
                </a>
            </div>
            @endforeach
        </div>
        @else
        <div class="row g-4">
            @if($firstDest)
            <div class="col-lg-4 reveal">
                <a href="{{$firstDest['url']}}" class="dest-card tall">
                    <img src="{{$firstDest['image']}}" alt="{{$firstDest['name']}}" loading="lazy">
                    <span class="go"><i class="bi bi-arrow-right"></i></span>
                    <div class="info"><h3>{{$firstDest['name']}}</h3><span class="count">{{$firstDest['count']}}</span></div>
                </a>
            </div>
            @endif
            <div class="col-lg-8">
                <div class="row g-4">
                    @foreach($destinations->slice(1) as $i => $dest)
                    <div class="col-sm-6 reveal d{{$i}}">
                        <a href="{{$dest['url']}}" class="dest-card">
                            <img src="{{$dest['image']}}" alt="{{$dest['name']}}" loading="lazy">
                            <span class="go"><i class="bi bi-arrow-right"></i></span>
                            <div class="info"><h3>{{$dest['name']}}</h3><span class="count">{{$dest['count']}}</span></div>
                        </a>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif
    </div>
</section>

{{-- ================= ABOUT ================= --}}
<section class="section bg-light-theme" id="about">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6 reveal">
                <div class="about-collage">
                    <img src="{{$img('about-1.jpg')}}" alt="Planning a trip" class="img-main" loading="lazy">
                    <img src="{{$img('about-3.jpg')}}" alt="Traveller at airport" class="img-small" loading="lazy">
                    <div class="exp-badge"><strong><span data-count="15">15</span>+</strong><span>Years of<br>Experience</span></div>
                </div>
            </div>
            <div class="col-lg-6 reveal d1">
                <div class="section-head mb-4">
                    <span class="tag">About Us</span>
                    <h2>We Make Your Travel Simple, Safe & Memorable</h2>
                    <p>{{general()->subtitle ?: 'We are a full service travel agency. From the first idea to the day you come back home, our team plans tours, books flights and hotels and handles visa paperwork for you.'}}</p>
                </div>
                <ul class="check-list">
                    <li>Customised holiday packages for every budget</li>
                    <li>Air tickets, hotels & visa under one roof</li>
                    <li>24/7 support before and during your trip</li>
                </ul>
                <div class="row">
                    <div class="col-sm-6">
                        <div class="feature-item"><div class="icon"><i class="bi bi-shield-check"></i></div><div><h4>Trusted & Safe</h4><p>Licensed agency with verified partners.</p></div></div>
                    </div>
                    <div class="col-sm-6">
                        <div class="feature-item"><div class="icon"><i class="bi bi-cash-coin"></i></div><div><h4>Best Price</h4><p>Transparent pricing, no hidden cost.</p></div></div>
                    </div>
                </div>
                <a href="{{$aboutUrl}}" class="btn btn-primary">Discover More <i class="bi bi-arrow-right ms-1"></i></a>
            </div>
        </div>
    </div>
</section>

{{-- ================= FEATURED TOURS (Admin: Travel > Tour Packages) ================= --}}
<section class="section" id="tours">
    <div class="container">
        <div class="section-head text-center reveal">
            <span class="tag">Featured Tours</span>
            <h2>Most Popular Tour Packages</h2>
            <p>Hand-picked packages loved by our travellers. Book now or ask us to customise any of them.</p>
        </div>
        <div class="row g-4">
            @forelse($featuredServices as $i => $service)
            <div class="col-lg-4 col-md-6 reveal d{{$i % 3}}">
                @include('theme::includes.tourCard', ['service' => $service])
            </div>
            @empty
            @foreach([
                ['dest-maldives.jpg', 'Maldives', 'Maldives Honeymoon Escape', '4 Days 3 Nights', 85000],
                ['dest-bali.jpg', 'Bali, Indonesia', 'Bali Island Discovery Tour', '5 Days 4 Nights', 62000],
                ['dest-dubai.jpg', 'Dubai, UAE', 'Dubai City & Desert Safari', '4 Days 3 Nights', 55000],
                ['dest-vietnam.jpg', 'Ha Long Bay, Vietnam', 'Vietnam Ha Long Bay Cruise', '6 Days 5 Nights', 78000],
                ['dest-turkey.jpg', 'Cappadocia, Turkey', 'Turkey Highlights With Balloon Ride', '7 Days 6 Nights', 125000],
                ['dest-italy.jpg', 'Dolomites, Italy', 'Italian Alps & Lakes Adventure', '8 Days 7 Nights', 165000],
            ] as $i => [$demoImg, $demoLoc, $demoName, $demoDays, $demoPrice])
            <div class="col-lg-4 col-md-6 reveal d{{$i % 3}}">
                <article class="tour-card">
                    <a href="{{$contactUrl}}" class="thumb"><img src="{{$img($demoImg)}}" alt="{{$demoName}}" loading="lazy">@if($i < 2)<span class="badge-tag">Featured</span>@endif</a>
                    <div class="body">
                        <div class="location"><i class="bi bi-geo-alt-fill me-1"></i>{{$demoLoc}}</div>
                        <h3><a href="{{$contactUrl}}">{{$demoName}}</a></h3>
                        <div class="meta"><span><i class="bi bi-clock"></i>{{$demoDays}}</span><span><i class="bi bi-people"></i>Group & Private</span></div>
                        <div class="foot">
                            <div class="price"><small>Starting from</small><strong>{{general()->currency ?: '৳'}}{{number_format($demoPrice)}}</strong></div>
                            <a href="{{$contactUrl}}" class="btn btn-sm btn-outline-primary">Details</a>
                        </div>
                    </div>
                </article>
            </div>
            @endforeach
            @endforelse
        </div>
        <div class="text-center mt-5 reveal">
            <a href="{{$toursUrl}}" class="btn btn-primary btn-lg">View All Packages <i class="bi bi-arrow-right ms-1"></i></a>
        </div>
    </div>
</section>

{{-- ================= SERVICES WE OFFER (static) ================= --}}
<section class="section bg-light-theme">
    <div class="container">
        <div class="section-head text-center reveal">
            <span class="tag">What We Offer</span>
            <h2>Complete Travel Solutions</h2>
            <p>Everything you need for a smooth trip, handled by one experienced team.</p>
        </div>
        <div class="row g-4">
            @foreach([
                ['bi-luggage', 'Holiday Packages', 'Ready and custom tour packages for families, couples and groups.'],
                ['bi-airplane', 'Air Ticketing', 'Best fares on domestic and international flights with instant confirmation.'],
                ['bi-passport', 'Visa Processing', 'Complete visa guidance, document check and appointment support.'],
                ['bi-building', 'Hotel Booking', 'Comfortable stays from budget hotels to luxury resorts worldwide.'],
                ['bi-moon-stars', 'Hajj & Umrah', 'Guided Hajj and Umrah packages with trusted service providers.'],
                ['bi-heart-pulse', 'Travel Insurance', 'Stay protected against medical emergencies and trip delays.'],
            ] as $i => [$icon, $title, $text])
            <div class="col-lg-4 col-md-6 reveal d{{$i % 3}}">
                <div class="service-box">
                    <div class="icon"><i class="bi {{$icon}}"></i></div>
                    <h4>{{$title}}</h4>
                    <p>{{$text}}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ================= STATS (static) ================= --}}
<section class="section-sm">
    <div class="container">
        <div class="stats-band reveal">
            <div class="row g-4">
                <div class="col-6 col-lg-3"><div class="stat-item"><div class="num"><span data-count="12000">12000</span><span>+</span></div><p>Happy Travellers</p></div></div>
                <div class="col-6 col-lg-3"><div class="stat-item"><div class="num"><span data-count="350">350</span><span>+</span></div><p>Tour Packages</p></div></div>
                <div class="col-6 col-lg-3"><div class="stat-item"><div class="num"><span data-count="45">45</span><span>+</span></div><p>Destinations</p></div></div>
                <div class="col-6 col-lg-3"><div class="stat-item"><div class="num"><span data-count="15">15</span><span>+</span></div><p>Years Experience</p></div></div>
            </div>
        </div>
    </div>
</section>

{{-- ================= HOW IT WORKS (static) ================= --}}
<section class="section pt-5">
    <div class="container">
        <div class="section-head text-center reveal">
            <span class="tag">Easy Steps</span>
            <h2>Plan Your Trip In 4 Simple Steps</h2>
        </div>
        <div class="row g-4 steps-row">
            @foreach([
                ['bi-search', 'Choose Destination', 'Browse our tours or tell us where you want to go.'],
                ['bi-chat-dots', 'Send Request', 'Share your dates, travellers and budget with us.'],
                ['bi-clipboard-check', 'Get Your Plan', 'Receive a custom plan and the best price offer.'],
                ['bi-emoji-sunglasses', 'Enjoy The Trip', 'Pack your bags, we handle the rest for you.'],
            ] as $i => [$icon, $title, $text])
            <div class="col-lg-3 col-sm-6 reveal d{{$i}}">
                <div class="step-item">
                    <div class="num"><i class="bi {{$icon}}"></i><b>{{$i + 1}}</b></div>
                    <h4>{{$title}}</h4>
                    <p>{{$text}}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ================= GALLERY (Admin: General Widget > Galleries, location "Front Page Gallery") ================= --}}
@php
    $galleryItems = $gallery && $gallery->galleryImages->count()
        ? $gallery->galleryImages->take(12)->map(fn($m) => ['src' => asset($m->file_url), 'alt' => $m->alt_text ?: $gallery->name])
        : collect(['dest-maldives.jpg','dest-paris.jpg','dest-bali.jpg','dest-italy.jpg','dest-dubai.jpg','beach-aerial.jpg'])->map(fn($f) => ['src' => $img($f), 'alt' => 'Travel gallery']);
@endphp
<section class="section bg-light-theme">
    <div class="container">
        <div class="section-head text-center reveal">
            <span class="tag">Gallery</span>
            <h2>{{$gallery->name ?? 'Moments From Our Trips'}}</h2>
            <p>Real memories captured by our travellers around the world.</p>
        </div>
        <div class="gallery-grid reveal">
            @foreach($galleryItems as $item)
            <a href="{{$item['src']}}" class="glightbox" data-gallery="home-gallery" aria-label="Open image"><img src="{{$item['src']}}" alt="{{$item['alt']}}" loading="lazy"></a>
            @endforeach
        </div>
    </div>
</section>

{{-- ================= TESTIMONIALS ================= --}}
@php
    // theme content (change per client)
    $testimonials = collect([
            ['name' => 'Nusrat Jahan', 'sub' => 'Maldives Honeymoon', 'text' => 'Everything was perfectly arranged, from airport pickup to the water villa. Their team answered every question quickly. Highly recommended!', 'rating' => 5],
            ['name' => 'Tanvir Ahmed', 'sub' => 'Dubai Family Trip', 'text' => 'We travelled with kids and parents. Hotels, desert safari and city tour were all smooth. Great value for the price we paid.', 'rating' => 5],
            ['name' => 'Farhana Akter', 'sub' => 'Bali Group Tour', 'text' => 'Friendly guides, clean hotels and a well planned itinerary. Visa processing was also super easy with their help.', 'rating' => 4],
            ['name' => 'Rakib Hasan', 'sub' => 'Umrah Package', 'text' => 'Very caring service for my parents. Hotel near Haram and good transport. Thank you for making it peaceful.', 'rating' => 5],
        ]);
@endphp
<section class="section">
    <div class="container">
        <div class="section-head text-center reveal">
            <span class="tag">Testimonials</span>
            <h2>What Our Travellers Say</h2>
        </div>
        <div class="swiper swiper-testimonials reveal">
            <div class="swiper-wrapper">
                @foreach($testimonials as $t)
                <div class="swiper-slide">
                    <div class="testimonial-card">
                        <i class="bi bi-quote quote"></i>
                        <div class="stars">@for($s = 1; $s <= 5; $s++)<i class="bi bi-star{{$s <= $t['rating'] ? '-fill' : ''}}"></i>@endfor</div>
                        <p>{{\Str::limit($t['text'], 220)}}</p>
                        <div class="person">
                            <span class="avatar">{{mb_substr($t['name'], 0, 1)}}</span>
                            <div><h5>{{$t['name']}}</h5><small>{{\Str::limit($t['sub'], 40)}}</small></div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="swiper-pagination"></div>
        </div>
    </div>
</section>

{{-- ================= CTA ================= --}}
<section class="pb-5">
    <div class="container">
        <div class="cta-band reveal" style="background-image:url('{{$img('cta-plane.jpg')}}')">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <h2>Ready For Your Next Adventure?</h2>
                    <p class="mb-0">Tell us your dream destination and get a free custom travel plan within 24 hours.</p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a href="{{$contactUrl}}" class="btn btn-accent btn-lg">Get Free Quote <i class="bi bi-arrow-right ms-1"></i></a>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ================= BLOG (Admin: Posts) ================= --}}
@if($latestPosts->count())
<section class="section" id="blog">
    <div class="container">
        <div class="row align-items-end section-head">
            <div class="col-lg-7 reveal">
                <span class="tag">Travel Blog</span>
                <h2>Latest Travel Stories & Tips</h2>
            </div>
            <div class="col-lg-5 text-lg-end mt-3 mt-lg-0 reveal">
                <a href="{{pageUrl('Latest Blog', 'blog', route('blogSearch'))}}" class="btn btn-outline-primary">All Articles <i class="bi bi-arrow-right ms-1"></i></a>
            </div>
        </div>
        <div class="row g-4">
            @foreach($latestPosts as $i => $post)
            <div class="col-lg-4 col-md-6 reveal d{{$i}}">
                @include('theme::includes.blogCard', ['post' => $post])
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ================= PARTNERS (Admin: General Widget > Brands / Clients) ================= --}}
@if($partners->count())
<section class="section-sm partners">
    <div class="container">
        <div class="swiper swiper-partners">
            <div class="swiper-wrapper">
                @foreach($partners as $partner)
                <div class="swiper-slide">
                    <div class="partner-logo" title="{{$partner->name}}">
                        @if($partner->imageFile)
                        <img src="{{asset($partner->image())}}" alt="{{$partner->name}}" loading="lazy">
                        @else
                        <span>{{$partner->name}}</span>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
@endif

@endsection
