@extends('theme::layouts.app')
@include('theme::includes.seo', ['seo' => $item, 'title' => $item->name])
@section('contents')
@include('theme::includes.banner', ['title' => $item->name, 'crumbs' => [['Events', route('content.events')]]])
<section class="sc-section">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-8">
                <img src="{{asset($item->image())}}" alt="{{$item->name}}" class="img-fluid rounded-4 mb-4 w-100" style="max-height:440px;object-fit:cover">
                <div class="rich">{!! $item->description !!}</div>
                @if($item->galleryFiles->count())
                <h4 class="mt-4 mb-3">Photos</h4>
                <div class="row g-2">@foreach($item->galleryFiles as $photo)<div class="col-4 col-md-3"><a href="{{asset($photo->file_url)}}" class="glightbox" data-gallery="ev"><img src="{{asset($photo->file_url)}}" class="img-fluid rounded" alt=""></a></div>@endforeach</div>
                @endif
            </div>
            <aside class="col-lg-4">
                <div class="sc-side">
                    <h4>Event Details</h4>
                    <ul class="sc-facts">
                        <li><span>Date</span><b>{{schoolDate($item,'event_date','d F Y')}}</b></li>
                        @if($item->meta('event_time'))<li><span>Time</span><b>{{\Carbon\Carbon::parse($item->meta('event_time'))->format('h:i A')}}</b></li>@endif
                        @if($item->meta('venue'))<li><span>Venue</span><b>{{$item->meta('venue')}}</b></li>@endif
                    </ul>
                </div>
            </aside>
        </div>
    </div>
</section>
@endsection
