@extends('theme::layouts.app')
@include('theme::includes.seo', ['seo' => $item, 'title' => $item->name])
@section('contents')
@include('theme::includes.banner', ['title' => $item->name, 'crumbs' => [['Downloads', route('content.downloads')]]])
<section class="sc-section"><div class="container" style="max-width:800px">
    <div class="sc-attach">
        <i class="bi bi-file-earmark-arrow-down"></i>
        <div><b>{{$item->name}}</b><small>{{$item->short_description}}</small></div>
        @if($item->meta('file'))<a href="{{asset($item->meta('file'))}}" target="_blank" class="btn btn-theme ms-auto">Download</a>@endif
    </div>
</div></section>
@endsection
