{{-- Tour detail: /tours/{slug}. From WelcomeController: $type, $item, $related --}}
@php $service = $item; @endphp
@extends('theme::layouts.app')
@section('title')
<title>{{$service->seo_title ?: websiteTitle($service->name)}}</title>
@endsection
@section('SEO')
<meta name="description" property="og:description" content="{{\Str::limit(strip_tags((string)($service->seo_description ?: ($service->short_description ?: general()->meta_description))), 300)}}" />
<meta name="keywords" content="{{$service->seo_keyword ?: general()->meta_keyword}}" />
<meta property="og:title" content="{{$service->seo_title ?: websiteTitle($service->name)}}" />
<meta property="og:image" content="{{asset($service->image())}}" />
<meta property="og:url" content="{{$service->link()}}" />
<link rel="canonical" href="{{$service->link()}}">
@endsection

@section('contents')
@php
    $currency = general()->currency ?: '৳';
    $price = $service->meta('price');
    $discount = $service->meta('discount_price');
    if(is_numeric($discount) && is_numeric($price) && $discount < $price){ $oldPrice = $price; $price = $discount; } else { $oldPrice = null; }
    $category = $service->termsOf(20)->first();
    $toursPage = route('content.tours');
    $lines = fn($key) => array_values(array_filter(array_map('trim', preg_split('/\r?\n/', (string)$service->meta($key)))));
    $includes = $lines('includes');
    $excludes = $lines('excludes');
    // itinerary: "Day 1 | Title | Details" per line
    $itinerary = array_map(fn($l) => array_pad(array_map('trim', explode('|', $l, 3)), 3, ''), $lines('itinerary'));
    // main image + gallery images (Admin: Services > edit > Image / Gallery)
    $slides = collect();
    if($service->imageFile) $slides->push(asset($service->imageFile->file_url));
    foreach($service->galleryFiles as $file) $slides->push(asset($file->file_url));
    if($slides->isEmpty()) $slides->push(asset(assetLink().'/images/tour-default.jpg'));
    // short custom fields of the tour (packages/travel/package.php)
    $icons = ['duration' => 'bi-clock', 'location' => 'bi-geo-alt', 'group_size' => 'bi-people', 'days' => 'bi-calendar-range', 'start_date' => 'bi-calendar-event'];
    $facts = [];
    foreach(\App\Support\CustomFields::forPost($type['id']) as $key => $f){
        if(!isset($icons[$key])) continue;
        $value = \App\Support\CustomFields::display($f, $service->meta($key));
        if($value === null) continue;
        if($key == 'start_date') $value = \Carbon\Carbon::parse($value)->format('d M Y');
        if($key == 'group_size') $value = 'Max '.$value.' people';
        $facts[] = [$icons[$key] ?? 'bi-info-circle', $f['label'], $value];
    }
@endphp

@include('theme::includes.pageBanner', [
    'title' => $service->name,
    'image' => $service->bannerFile ? $service->banner() : null,
    'crumbs' => array_values(array_filter([['Packages', $toursPage], $category ? [$category->name, $category->link()] : null])),
])

<section class="section">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-8">
                <div class="swiper tour-gallery">
                    <div class="swiper-wrapper">
                        @foreach($slides as $src)
                        <div class="swiper-slide"><a href="{{$src}}" class="glightbox" data-gallery="tour"><img src="{{$src}}" alt="{{$service->name}}" @if(!$loop->first) loading="lazy" @endif></a></div>
                        @endforeach
                    </div>
                    @if($slides->count() > 1)
                    <div class="swiper-button-prev"></div>
                    <div class="swiper-button-next"></div>
                    @endif
                </div>
                @if($slides->count() > 1)
                <div class="swiper tour-thumbs mb-4">
                    <div class="swiper-wrapper">
                        @foreach($slides as $src)
                        <div class="swiper-slide"><img src="{{$src}}" alt="" loading="lazy"></div>
                        @endforeach
                    </div>
                </div>
                @endif

                <div class="tour-head mt-4">
                    <div class="d-flex flex-wrap gap-2 mb-2">
                        @foreach($service->terms as $cat)
                        <a href="{{$cat->link()}}" class="badge rounded-pill text-bg-light border fw-semibold">{{$cat->name}}</a>
                        @endforeach
                        @if($service->featured)<span class="badge rounded-pill" style="background: var(--theme-accent)">Featured</span>@endif
                    </div>
                    <h1>{{$service->name}}</h1>
                    <div class="d-flex flex-wrap gap-4">
                        @if($service->meta('location'))<span class="location"><i class="bi bi-geo-alt-fill me-1"></i>{{$service->meta('location')}}</span>@endif

                        <span class="text-muted"><i class="bi bi-eye me-1"></i>{{number_format($service->view + 1)}} views</span>
                    </div>
                </div>

                @if(count($facts))
                <div class="tour-facts">
                    @foreach($facts as [$icon, $label, $value])
                    <div class="tour-fact"><span class="icon"><i class="bi {{$icon}}"></i></span><div><small>{{$label}}</small><b>{{$value}}</b></div></div>
                    @endforeach
                </div>
                @else
                <div class="mb-4"></div>
                @endif

                <ul class="nav content-tabs" role="tablist">
                    <li class="nav-item" role="presentation"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tabOverview" type="button" role="tab">Overview</button></li>
                    <li class="nav-item" role="presentation"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tabIncluded" type="button" role="tab">Included</button></li>
                    @if($itinerary)<li class="nav-item" role="presentation"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tabItinerary" type="button" role="tab">Itinerary</button></li>@endif
                    @if($service->meta('map_url'))<li class="nav-item" role="presentation"><a class="nav-link" href="{{$service->meta('map_url')}}" target="_blank" rel="noopener">Map <i class="bi bi-box-arrow-up-right small"></i></a></li>@endif
                </ul>
                <div class="tab-content">
                    <div class="tab-pane fade show active" id="tabOverview" role="tabpanel">
                        @if($service->short_description)<p class="lead fs-6 fw-medium">{{strip_tags((string)($service->short_description))}}</p>@endif
                        <div class="rich-content">{!! $service->description ?: '<p>Details of this package will be updated soon. Please contact us for the full itinerary.</p>' !!}</div>
                    </div>
                    @if($itinerary)
                    <div class="tab-pane fade" id="tabItinerary" role="tabpanel">
                        <div class="itinerary">
                            @foreach($itinerary as [$day, $title, $details])
                            <div class="itinerary-day">
                                <span class="day">{{$day}}</span>
                                <div><h5>{{$title}}</h5>@if($details)<p class="mb-0">{{$details}}</p>@endif</div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif
                    <div class="tab-pane fade" id="tabIncluded" role="tabpanel">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <h5 class="mb-3">Included</h5>
                                @if($includes)
                                <ul class="check-list">
                                    @foreach($includes as $line)<li>{{$line}}</li>@endforeach
                                </ul>
                                @else
                                <p class="text-muted">Please contact us for details.</p>
                                @endif
                            </div>
                            <div class="col-md-6">
                                <h5 class="mb-3">Not Included</h5>
                                <ul class="list-unstyled">
                                    @forelse($excludes as $line)
                                    <li class="mb-2"><i class="bi bi-x-circle text-danger me-2"></i>{{$line}}</li>
                                    @empty
                                    <li class="text-muted">-</li>
                                    @endforelse
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <aside class="col-lg-4">
                <div class="sticky-side">
                    <div class="booking-card mb-4">
                        <div class="head">
                            @if(is_numeric($price))
                            <small>Starting from</small>
                            <div class="price">@if($oldPrice)<del class="fs-6 opacity-75 me-1">{{$currency}}{{number_format($oldPrice)}}</del>@endif{{$currency}}{{number_format($price)}} <small class="fs-6 fw-normal">/ person</small></div>
                            @else
                            <div class="price fs-4">Price on request</div>
                            <small>Send a request, we will reply with the best offer.</small>
                            @endif
                        </div>
                        <div class="body">
                            @include('frontend.inquiryForm', ['formType' => 1, 'post' => $service, 'title' => 'Book This Package', 'button' => 'Send Booking Request'])
                        </div>
                    </div>
                    <div class="sidebar-widget help-widget">
                        <div class="icon"><i class="bi bi-headset"></i></div>
                        <h4>Need Help?</h4>
                        <p>Call or WhatsApp us for quick help with this package.</p>
                        <a href="tel:{{preg_replace('/[^0-9+]/','',general()->mobile ?: '+8801700000000')}}" class="phone">{{general()->mobile ?: '+880 1700-000000'}}</a>
                    </div>
                </div>
            </aside>
        </div>

        @if($related->count())
        <div class="mt-5 pt-4">
            <div class="section-head">
                <span class="tag">You may also like</span>
                <h2>Related Packages</h2>
            </div>
            <div class="row g-4">
                @foreach($related as $rel)
                <div class="col-lg-4 col-md-6">
                    @include('theme::includes.tourCard', ['service' => $rel])
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</section>
@endsection
