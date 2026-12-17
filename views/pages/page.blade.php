@extends('theme::layouts.app')
@include('theme::includes.seo', ['seo' => $page, 'title' => $page->name])
@section('contents')
@include('theme::includes.banner', ['title' => $page->name])
<section class="sc-section"><div class="container" style="max-width:960px">
    @if($page->imageFile)<img src="{{asset($page->image())}}" alt="{{$page->name}}" class="img-fluid rounded-4 mb-4">@endif
    <div class="rich">{!! $page->description !!}</div>
</div></section>
@endsection
