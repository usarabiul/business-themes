@extends('theme::layouts.app')
@include('theme::includes.seo', ['seo' => $category ?? $page ?? null, 'title' => $heading])
@section('contents')
<div class="container">
    <div class="row g-4">
        <div class="col-lg-8">
            @if(isset($author))
            <div class="nw-author mb-4"><img src="{{asset($author->image())}}" alt=""><div><small>Author</small><h1>{{$author->name}}</h1><span>{{$posts->total()}} articles</span></div></div>
            @else
            <h1 class="nw-page-title">{{$heading}}</h1>
            @endif
            @if(isset($search))
            <form action="{{route('blogSearch')}}" class="nw-search big mb-4"><input type="search" name="search" value="{{$search}}" placeholder="Search news"><button><i class="bi bi-search"></i></button></form>
            <p class="text-muted">{{$posts->total()}} result(s)</p>
            @endif
            @if($posts->count())
            @if($posts->onFirstPage() && !isset($search))
            <div class="mb-4">@include('theme::includes.card', ['post' => $posts->first(), 'size' => 'big'])</div>
            @endif
            <div class="row g-3">
                @foreach(($posts->onFirstPage() && !isset($search)) ? $posts->slice(1) : $posts as $p)
                <div class="col-md-6">@include('theme::includes.card', ['post' => $p, 'size' => 'list'])</div>
                @endforeach
            </div>
            @else
            <div class="nw-box text-center py-5 text-muted">No news found.</div>
            @endif
            <div class="mt-4">@include('frontend.pagination', ['paginator' => $posts])</div>
        </div>
        <div class="col-lg-4">@include('theme::includes.sidebar')</div>
    </div>
</div>
@endsection
