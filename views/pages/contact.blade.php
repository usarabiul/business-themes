@extends('theme::layouts.app')
@include('theme::includes.seo', ['seo' => $page, 'title' => $page->name])
@section('contents')
@include('theme::includes.banner', ['title' => $page->name])
<section class="sc-section">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-5">
                <div class="rich mb-4">{!! $page->description !!}</div>
                <div class="sc-side">
                    <ul class="sc-facts">
                        @if(general()->address_one)<li><span><i class="bi bi-geo-alt"></i> Address</span><b>{{general()->address_one}}</b></li>@endif
                        @if(general()->mobile)<li><span><i class="bi bi-telephone"></i> Phone</span><b>{{general()->mobile}}</b></li>@endif
                        @if(general()->email)<li><span><i class="bi bi-envelope"></i> Email</span><b>{{general()->email}}</b></li>@endif
                    </ul>
                </div>
            </div>
            <div class="col-lg-7"><div class="sc-side">@include('frontend.inquiryForm', ['formType' => 0, 'title' => 'Send us a message', 'button' => 'Send Message'])</div></div>
        </div>
    </div>
</section>
@endsection
