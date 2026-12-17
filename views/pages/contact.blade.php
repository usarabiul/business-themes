@extends('theme::layouts.app')
@include('theme::includes.seo', ['seo' => $page, 'title' => $page->name])
@section('contents')
<div class="container">
    <h1 class="nw-page-title">{{$page->name}}</h1>
    <div class="row g-4">
        <div class="col-lg-5 nw-article"><div class="body">{!! $page->description !!}</div>
            <p><i class="bi bi-geo-alt"></i> {{general()->address_one}}<br><i class="bi bi-envelope"></i> {{general()->email}}<br><i class="bi bi-telephone"></i> {{general()->mobile}}</p></div>
        <div class="col-lg-7"><div class="nw-box">@include('frontend.inquiryForm', ['formType' => 0, 'title' => 'Send news tips or feedback', 'button' => 'Send'])</div></div>
    </div>
</div>
@endsection
