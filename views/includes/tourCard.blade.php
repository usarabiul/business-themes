{{-- Tour card. Needs: $service (tour post with imageFile, metas, terms). Fields: packages/travel/package.php types.10.fields --}}
@php
    $tcImage = $service->imageFile ? asset($service->imageFile->file_url) : asset(assetLink().'/images/tour-default.jpg');
    $tcPrice = $service->meta('price');
    $tcDiscount = $service->meta('discount_price');
    $tcHasDiscount = is_numeric($tcDiscount) && is_numeric($tcPrice) && $tcDiscount < $tcPrice;
    $tcCategory = $service->termsOf(20)->first();
    $tcUrl = $service->link();
@endphp
<article class="tour-card">
    <a href="{{$tcUrl}}" class="thumb">
        <img src="{{$tcImage}}" alt="{{$service->name}}" loading="lazy">
        @if($tcHasDiscount)<span class="badge-tag">-{{round(100 - $tcDiscount * 100 / $tcPrice)}}%</span>@elseif($service->featured)<span class="badge-tag">Featured</span>@endif
        @if($tcCategory)<span class="badge-cat">{{$tcCategory->name}}</span>@endif
    </a>
    <div class="body">
        @if($service->meta('location'))
        <div class="location"><i class="bi bi-geo-alt-fill me-1"></i>{{$service->meta('location')}}</div>
        @endif
        <h3><a href="{{$tcUrl}}">{{\Str::limit($service->name, 60)}}</a></h3>
        @if($service->short_description)
        <p class="desc">{{\Str::limit(strip_tags((string)($service->short_description)), 120)}}</p>
        @endif
        <div class="meta">
            @if($service->meta('duration'))<span><i class="bi bi-clock"></i>{{$service->meta('duration')}}</span>@endif
            @if($service->meta('group_size'))<span><i class="bi bi-people"></i>Max {{$service->meta('group_size')}}</span>@endif
        </div>
        <div class="foot">
            <div class="price">
                @if(is_numeric($tcPrice))
                <small>Starting from</small>
                @if($tcHasDiscount)<del class="text-muted small">{{general()->currency ?: '৳'}}{{number_format($tcPrice)}}</del>@endif
                <strong>{{general()->currency ?: '৳'}}{{number_format($tcHasDiscount ? $tcDiscount : $tcPrice)}}</strong>
                @else
                <span class="ask">Price on request</span>
                @endif
            </div>
            <a href="{{$tcUrl}}" class="btn btn-sm btn-outline-primary">Details</a>
        </div>
    </div>
</article>
